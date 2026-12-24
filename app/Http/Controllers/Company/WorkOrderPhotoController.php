<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderPhoto;
use App\Models\WorkOrderRound;
use App\WorkOrders\WorkOrderWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Photos are in private storage. The only way to one is show(), which first
 * checks that the user may see its work order.
 */
class WorkOrderPhotoController extends Controller
{
    private const MAX_PER_ROUND = 30;

    private const MAX_MEGABYTES = 10;

    public function __construct(private readonly WorkOrderWorkflow $workflow) {}

    /**
     * One photo per request, so that a weak connection loses one at most.
     */
    public function store(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        Gate::authorize('perform', $workOrder);

        // Types that every browser can show.
        $photo = $request->validate([
            'photo' => ['required', File::image()->extensions(['jpg', 'jpeg', 'png', 'webp'])->max(self::MAX_MEGABYTES * 1024), 'mimes:jpg,png,webp'],
        ], [
            'photo.max' => __('messages.photo_too_large', ['max' => self::MAX_MEGABYTES]),
            ...array_fill_keys(['photo.image', 'photo.mimes', 'photo.extensions'], __('messages.not_a_photo')),
        ])['photo'];

        $this->workflow->onOpenRound($workOrder, $this->user($request), function (WorkOrderRound $round) use ($photo, $workOrder): void {
            if ($round->photos()->count() >= self::MAX_PER_ROUND) {
                throw ValidationException::withMessages(['photo' => __('messages.too_many_photos', ['max' => self::MAX_PER_ROUND])]);
            }

            $path = $photo->store("photos/{$workOrder->tenant_id}/{$workOrder->id}");

            // A full disk or a storage service that does not answer: false, not an exception.
            if ($path === false) {
                throw ValidationException::withMessages(['photo' => __('messages.photo_not_saved')]);
            }

            try {
                (new WorkOrderPhoto)->forceFill([
                    'work_order_round_id' => $round->id,
                    'path' => $path,
                    'mime_type' => $photo->getMimeType(),
                    'size' => $photo->getSize(),
                ])->save();
            } catch (Throwable $exception) {
                Storage::delete($path);

                throw $exception;
            }
        });

        return back();
    }

    public function show(WorkOrderPhoto $photo): StreamedResponse
    {
        $round = $photo->round()->firstOrFail();

        Gate::authorize('viewRound', [$round->workOrder()->firstOrFail(), $round]);

        return Storage::response($photo->path, "photo-{$photo->id}", [
            'Content-Type' => $photo->mime_type,
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Only a photo of the round that is still open: a submitted round is frozen.
     */
    public function destroy(Request $request, WorkOrderPhoto $photo): RedirectResponse
    {
        $photoRound = $photo->round()->firstOrFail();
        $workOrder = $photoRound->workOrder()->firstOrFail();

        Gate::authorize('viewRound', [$workOrder, $photoRound]);
        Gate::authorize('perform', $workOrder);

        $this->workflow->onOpenRound($workOrder, $this->user($request), function (WorkOrderRound $round) use ($photo): void {
            abort_unless($photo->work_order_round_id === $round->id, 403, __('auth.forbidden'));

            $photo->delete();
        });

        Storage::delete($photo->path);

        return back();
    }

    private function user(Request $request): User
    {
        return $request->user('web') ?? abort(403);
    }
}
