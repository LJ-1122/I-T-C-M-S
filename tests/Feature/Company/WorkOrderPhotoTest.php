<?php

namespace Tests\Feature\Company;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderPhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Mockery;
use Tests\Concerns\CreatesWorkOrders;
use Tests\TestCase;

class WorkOrderPhotoTest extends TestCase
{
    use CreatesWorkOrders, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake();
        Storage::fake('public');
        $this->setUpCompany();
    }

    public function test_the_technician_adds_a_photo_to_private_storage(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::InProgress);

        $this->upload($this->technician, $workOrder)->assertSessionHasNoErrors();

        $photo = $this->inCompany(fn () => WorkOrderPhoto::query()->sole());
        Storage::assertExists($photo->path);
        $this->assertStringStartsWith("photos/{$this->admin->tenant_id}/{$workOrder->id}/", $photo->path);
        $this->assertSame(storage_path('app/private'), config('filesystems.disks.local.root'));
        Storage::disk('public')->assertMissing($photo->path);
    }

    public function test_only_images_that_browsers_show_up_to_10_mb_are_accepted(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::InProgress);

        foreach ([['a.pdf', 10, 'application/pdf'], ['a.svg', 10, 'image/svg+xml'], ['a.heic', 10, 'image/heic'], ['a.php', 10, 'image/jpeg'], ['a.jpg', 10241, 'image/jpeg']] as [$name, $size, $type]) {
            $this->upload($this->technician, $workOrder, UploadedFile::fake()->create($name, $size, $type))
                ->assertSessionHasErrors(['photo' => $size > 10240 ? 'The photo is larger than 10 MB.' : 'This file cannot be used. Send a JPG, PNG or WebP photo.']);
        }

        $this->upload($this->technician, $workOrder, UploadedFile::fake()->create('a.jpg', 10240, 'image/jpeg'))->assertSessionHasNoErrors();
    }

    public function test_a_photo_that_the_disk_does_not_save_is_not_recorded(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::InProgress);
        $disk = Mockery::mock(Storage::disk())->makePartial();
        $disk->shouldReceive('putFileAs')->andReturnFalse();
        Storage::set(config('filesystems.default'), $disk);

        $this->upload($this->technician, $workOrder)->assertSessionHasErrors(['photo' => __('messages.photo_not_saved')]);

        $this->assertSame(0, $this->inCompany(fn () => WorkOrderPhoto::query()->count()));
    }

    public function test_a_round_holds_up_to_30_photos(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::InProgress);

        for ($i = 0; $i < 29; $i++) {
            $this->photoFor($workOrder);
        }

        $this->upload($this->technician, $workOrder)->assertSessionHasNoErrors();
        $files = Storage::allFiles();
        $this->assertCount(30, $files);

        $this->upload($this->technician, $workOrder)->assertSessionHasErrors(['photo' => __('messages.too_many_photos', ['max' => 30])]);

        $this->assertSame($files, Storage::allFiles());
        $this->assertSame(30, $this->inCompany(fn () => WorkOrderPhoto::query()->count()));
    }

    public function test_photos_are_added_only_while_the_technician_works(): void
    {
        foreach ([WorkOrderStatus::Assigned, WorkOrderStatus::Submitted, WorkOrderStatus::Approved] as $status) {
            $this->upload($this->technician, $this->workOrder($status))->assertSessionHasErrors('work_order');
        }

        $this->upload($this->technician, $this->workOrder(WorkOrderStatus::Returned))->assertSessionHasNoErrors();
    }

    public function test_nobody_else_adds_or_deletes_a_photo(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::InProgress);
        $photo = $this->photoFor($workOrder);

        foreach ([[$this->admin, 403], [$this->followUp, 403], [$this->technicianIn($this->team), 404], [$this->userInTenant(CompanyRole::Technician), 404]] as [$user, $status]) {
            $this->upload($user, $workOrder)->assertStatus($status);
            $this->delete(route('photos.destroy', $photo))->assertStatus($status);
        }

        $this->assertModelExists($photo);
        Storage::assertExists($photo->path);
    }

    public function test_a_photo_opens_only_for_those_who_see_the_work_order(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::InProgress);
        $photo = $this->photoFor($workOrder);
        $open = fn (User $user) => $this->actingAs($user->fresh())->get(route('photos.show', $photo));

        foreach ([$this->admin, $this->followUp, $this->technician] as $user) {
            $open($user)->assertOk()->assertHeader('Content-Type', 'image/jpeg')->assertHeader('X-Content-Type-Options', 'nosniff');
        }

        foreach ([$this->technicianIn($this->team), $this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant), $this->userInTenant()] as $user) {
            $open($user)->assertNotFound();
        }

        $this->app['auth']->forgetGuards();
        $this->get(route('photos.show', $photo))->assertRedirect(route('login'));
    }

    public function test_a_photo_of_the_open_round_can_be_deleted_but_a_submitted_one_is_frozen(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::Returned);
        $submitted = $this->inCompany(fn () => WorkOrderPhoto::query()->sole());
        $current = $this->photoFor($workOrder);
        $this->actingAs($this->technician->fresh());

        $this->delete(route('photos.destroy', $submitted))->assertForbidden();
        $this->delete(route('photos.destroy', $current))->assertSessionHasNoErrors();

        $this->assertModelExists($submitted);
        Storage::assertExists($submitted->path);
        $this->assertModelMissing($current);
        Storage::assertMissing($current->path);
    }

    public function test_photos_of_an_abandoned_round_are_for_the_office_only(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::InProgress);
        $photo = $this->photoFor($workOrder);
        $new = $this->technicianIn($this->team);
        $this->press($this->admin, $workOrder, 'assign', ['technician_id' => $new->id]);

        $this->actingAs($new->fresh())->get(route('photos.show', $photo))->assertNotFound();
        $this->delete(route('photos.destroy', $photo))->assertNotFound();
        $this->actingAs($this->followUp->fresh())->get(route('photos.show', $photo))->assertOk();
        $this->assertModelExists($photo);
    }

    private function upload(User $user, WorkOrder $workOrder, ?UploadedFile $file = null): TestResponse
    {
        return $this->actingAs($user->fresh())->post(route('work-orders.photos.store', $workOrder), [
            'photo' => $file ?? UploadedFile::fake()->create('site.jpg', 300, 'image/jpeg'),
        ]);
    }
}
