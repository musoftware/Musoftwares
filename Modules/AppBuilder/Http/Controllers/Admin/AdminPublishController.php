<?php

namespace Modules\AppBuilder\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\IntakeRequests;
use Modules\AppBuilder\Services\OwnerAlerts;

/** "Publish this change": the owner asks, after looking at the trial copy; the build machine does it and says how it went. */
class AdminPublishController extends Controller
{
    public function store(Request $request, BuilderProject $project, int $id, IntakeRequests $requests, OwnerAlerts $alerts): JsonResponse|RedirectResponse
    {
        abort_unless($project->isOwnerImport(), 404);
        // typed on purpose: a click alone never changes the live program
        abort_unless(trim((string) $request->input('confirm')) === 'PUBLISH', 422, 'Type PUBLISH to confirm.');
        $item = BuilderIntake::where('project_uuid', $project->uuid)->where('local_id', $id)->whereNotNull('request_id')->firstOrFail();
        abort_unless($requests->state($item)['status'] === 'done', 409, 'The change is not finished.');
        abort_unless(in_array($item->publish_status, [null, 'failed'], true), 409, 'It is already being published or published.');

        $item->update(['publish_status' => 'requested', 'publish_note' => null, 'publish_requested_at' => now()]);
        $alerts->send($project, __('builder.publish_asked', ['id' => $item->local_id]));

        return $request->wantsJson() ? response()->json(['ok' => true]) : back();
    }
}
