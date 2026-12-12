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
    /**
     * "Publish to production": the project's main branch (everything merged) goes to the live server, done by the build
     * PC with a database backup first. Typed on purpose, the owner only, and one at a time.
     */
    public function production(Request $request, BuilderProject $project, OwnerAlerts $alerts): JsonResponse|RedirectResponse
    {
        abort_unless($project->isOwnerImport(), 404);
        $word = mb_strtolower(trim((string) $request->input('confirm')));
        $refusal = match (true) {
            ! in_array($word, ['publish', 'انشر'], true) => [422, 'اكتب PUBLISH للتأكيد. / Type PUBLISH to confirm.'],
            in_array($project->production_status, ['requested', 'running'], true) => [409, 'فيه نشر شغال بالفعل. / A publish is already under way.'],
            default => null,
        };
        if ($refusal !== null) {
            abort_if($request->wantsJson(), $refusal[0], $refusal[1]);

            return back()->with('error', $refusal[1]);
        }

        $project->update(['production_status' => 'requested', 'production_note' => null, 'production_requested_at' => now(), 'production_finished_at' => null]);
        $alerts->send($project, __('builder.production_requested'));

        return $request->wantsJson() ? response()->json(['ok' => true]) : back();
    }

    public function store(Request $request, BuilderProject $project, int $id, IntakeRequests $requests, OwnerAlerts $alerts): JsonResponse|RedirectResponse
    {
        abort_unless($project->isOwnerImport(), 404);
        $item = BuilderIntake::where('project_uuid', $project->uuid)->where('local_id', $id)->whereNotNull('request_id')->firstOrFail();
        // typed on purpose: a click alone never changes the live program (PUBLISH in any case, or the Arabic word)
        $word = mb_strtolower(trim((string) $request->input('confirm')));
        $refusal = match (true) {
            ! in_array($word, ['publish', 'انشر'], true) => [422, 'اكتب PUBLISH للتأكيد. / Type PUBLISH to confirm.'],
            $requests->state($item)['status'] !== 'done' => [409, 'التعديل لسه ما خلصش. / The change is not finished.'],
            ! in_array($item->publish_status, [null, 'failed'], true) => [409, 'التعديل ده اتطلب نشره قبل كده. / It is already being published or published.'],
            default => null,
        };
        if ($refusal !== null) {
            // the admin page stays where it is and shows why; an error page there would leave the browser on this address
            abort_if($request->wantsJson(), $refusal[0], $refusal[1]);

            return back()->with('error', $refusal[1]);
        }

        $item->update(['publish_status' => 'requested', 'publish_note' => null, 'publish_requested_at' => now()]);
        $alerts->send($project, __('builder.publish_asked', ['id' => $item->local_id]));

        return $request->wantsJson() ? response()->json(['ok' => true]) : back();
    }
}
