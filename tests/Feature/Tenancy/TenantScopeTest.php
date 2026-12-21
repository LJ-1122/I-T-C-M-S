<?php

namespace Tests\Feature\Tenancy;

use App\Models\Tenant;
use App\Models\User;
use App\Rules\TenantRule;
use App\Tenancy\CurrentTenant;
use App\Tenancy\MissingTenantException;
use App\Tenancy\TenantMismatchException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Tests\Concerns\CreatesTenants;
use Tests\Fixtures\TenantWidget;
use Tests\TestCase;

class TenantScopeTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    private User $alice;

    private User $bob;

    protected function setUp(): void
    {
        parent::setUp();

        TenantWidget::createTable();

        $this->alice = $this->userInTenant();
        $this->bob = $this->userInTenant();
    }

    private function widgetFor(User $user, string $name): TenantWidget
    {
        return app(CurrentTenant::class)->run(
            $user->tenant_id,
            fn () => TenantWidget::create(['name' => $name]),
        );
    }

    public function test_queries_return_only_the_signed_in_users_company(): void
    {
        $this->widgetFor($this->alice, 'alice-1');
        $this->widgetFor($this->alice, 'alice-2');
        $this->widgetFor($this->bob, 'bob-1');

        $this->actingAs($this->alice);

        $this->assertSame(['alice-1', 'alice-2'], TenantWidget::orderBy('name')->pluck('name')->all());
        $this->assertSame(2, TenantWidget::count());
    }

    public function test_finding_another_companys_row_by_id_returns_nothing(): void
    {
        $bobs = $this->widgetFor($this->bob, 'bob-1');

        $this->actingAs($this->alice);

        $this->assertNull(TenantWidget::find($bobs->id));
    }

    public function test_creating_fills_the_company_of_the_signed_in_user(): void
    {
        $this->actingAs($this->alice);

        $widget = TenantWidget::create(['name' => 'new']);

        $this->assertSame($this->alice->tenant_id, $widget->tenant_id);
    }

    public function test_the_company_cannot_be_mass_assigned(): void
    {
        $this->assertFalse((new TenantWidget)->isFillable('tenant_id'));
    }

    public function test_creating_a_row_for_another_company_is_refused(): void
    {
        $this->actingAs($this->alice);

        $this->expectException(TenantMismatchException::class);

        (new TenantWidget(['name' => 'sneaky']))->forceFill(['tenant_id' => $this->bob->tenant_id])->save();
    }

    public function test_moving_a_row_to_another_company_is_refused(): void
    {
        $this->actingAs($this->alice);
        $widget = TenantWidget::create(['name' => 'mine']);

        $this->expectException(TenantMismatchException::class);

        $widget->forceFill(['tenant_id' => $this->bob->tenant_id])->save();
    }

    public function test_queries_without_a_company_fail_closed(): void
    {
        $this->expectException(MissingTenantException::class);

        TenantWidget::count();
    }

    public function test_run_sets_the_company_and_restores_the_previous_one(): void
    {
        $this->widgetFor($this->alice, 'alice-1');
        $this->widgetFor($this->bob, 'bob-1');
        $current = app(CurrentTenant::class);
        $this->actingAs($this->alice);

        $insideRun = $current->run($this->bob->tenant, fn () => TenantWidget::pluck('name')->all());

        try {
            $current->run($this->bob->tenant_id, fn () => throw new RuntimeException('failed job'));
        } catch (RuntimeException) {
            // The company must be restored even when the callback fails.
        }

        $this->assertSame(['bob-1'], $insideRun);
        $this->assertSame(['alice-1'], TenantWidget::pluck('name')->all());
    }

    public function test_route_binding_gives_404_for_another_companys_row(): void
    {
        Route::middleware('web')->get('/test/widgets/{widget}', fn (TenantWidget $widget) => $widget->name);
        $bobs = $this->widgetFor($this->bob, 'bob-1');

        $this->actingAs($this->bob)->get("/test/widgets/{$bobs->id}")->assertOk()->assertSee('bob-1');
        $this->actingAs($this->alice)->get("/test/widgets/{$bobs->id}")->assertNotFound();
    }

    public function test_route_binding_gives_404_for_a_user_of_another_company(): void
    {
        Route::middleware('web')->get('/test/users/{user}', fn (User $user) => $user->email);
        $colleague = $this->userInTenant(tenant: $this->alice->tenant);

        $this->actingAs($this->alice)->get("/test/users/{$colleague->id}")->assertOk();
        $this->actingAs($this->alice)->get("/test/users/{$this->bob->id}")->assertNotFound();
    }

    public function test_users_can_be_filtered_to_the_current_company(): void
    {
        $colleague = $this->userInTenant(tenant: $this->alice->tenant);
        $this->actingAs($this->alice);

        $this->assertEqualsCanonicalizing(
            [$this->alice->id, $colleague->id],
            User::query()->inCurrentTenant()->pluck('id')->all(),
        );
    }

    public function test_the_exists_rule_refuses_an_id_from_another_company(): void
    {
        $alices = $this->widgetFor($this->alice, 'alice-1');
        $bobs = $this->widgetFor($this->bob, 'bob-1');
        $this->actingAs($this->alice);
        $rules = ['widget_id' => ['required', TenantRule::exists('tenant_widgets')]];

        $this->assertTrue(Validator::make(['widget_id' => $alices->id], $rules)->passes());
        $this->assertTrue(Validator::make(['widget_id' => $bobs->id], $rules)->fails());
    }

    public function test_the_unique_rule_only_compares_within_the_company(): void
    {
        $this->widgetFor($this->alice, 'Fiber');
        $this->widgetFor($this->bob, 'Splicing');
        $this->actingAs($this->alice);
        $rules = ['name' => [TenantRule::unique('tenant_widgets', 'name')]];

        $this->assertTrue(Validator::make(['name' => 'Fiber'], $rules)->fails());
        $this->assertTrue(Validator::make(['name' => 'Splicing'], $rules)->passes());
    }

    public function test_the_tenant_rules_fail_closed_without_a_company(): void
    {
        $this->expectException(MissingTenantException::class);

        TenantRule::exists('tenant_widgets');
    }

    public function test_the_database_refuses_a_link_to_another_companys_user(): void
    {
        $this->expectException(QueryException::class);

        // Written past the model on purpose: the composite foreign key is the last line of defence.
        DB::transaction(fn () => DB::table('tenant_widgets')->insert([
            'tenant_id' => $this->alice->tenant_id,
            'owner_id' => $this->bob->id,
            'name' => 'cross-company link',
        ]));
    }

    public function test_the_database_accepts_a_link_to_a_user_of_the_same_company(): void
    {
        $this->actingAs($this->alice);

        $widget = TenantWidget::create(['name' => 'owned', 'owner_id' => $this->alice->id]);

        $this->assertTrue($widget->owner->is($this->alice));
    }

    public function test_the_tenant_relation_returns_the_company(): void
    {
        $widget = $this->widgetFor($this->alice, 'alice-1');

        $this->assertInstanceOf(Tenant::class, $widget->tenant);
        $this->assertSame($this->alice->tenant_id, $widget->tenant->id);
    }
}
