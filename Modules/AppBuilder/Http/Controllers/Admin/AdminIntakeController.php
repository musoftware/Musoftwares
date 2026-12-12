<?php

namespace Modules\AppBuilder\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\IntakeRequests;

/** The owner approves or drops a request that came from outside, from its card on the site, without opening anything else. */
class AdminIntakeController extends Controller
{
    public function approve(BuilderProject $project, int $id, IntakeRequests $requests): JsonResponse|RedirectResponse
    {
        $requests->approve($this->find($project, $id), 'site');

        return request()->wantsJson() ? response()->json(['ok' => true]) : back();
    }

    public function ignore(BuilderProject $project, int $id, IntakeRequests $requests): JsonResponse|RedirectResponse
    {
        $requests->ignore($this->find($project, $id));

        return request()->wantsJson() ? response()->json(['ok' => true]) : back();
    }

    private function find(BuilderProject $project, int $id): BuilderIntake
    {
        abort_unless($project->isOwnerImport(), 404);

        return BuilderIntake::where('project_uuid', $project->uuid)->where('local_id', $id)->whereNotNull('request_id')->firstOrFail();
    }
}
