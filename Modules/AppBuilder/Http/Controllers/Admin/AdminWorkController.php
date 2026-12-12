<?php

namespace Modules\AppBuilder\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Models\BuilderWork;
use Modules\AppBuilder\Services\WorkFiles;

/** The owner's work files of an imported project: move a request into another file (or a new one) and rename a file. */
class AdminWorkController extends Controller
{
    public function move(Request $request, BuilderProject $project, WorkFiles $works): JsonResponse|RedirectResponse
    {
        abort_unless($project->isOwnerImport(), 404);
        $data = $request->validate([
            'request' => ['required', 'integer'],
            'work_id' => ['nullable', 'integer'],
            'title' => ['nullable', 'string', 'max:160'],
        ]);
        $item = BuilderIntake::where('project_uuid', $project->uuid)->where('local_id', $data['request'])->whereNotNull('request_id')->firstOrFail();
        $works->move($item, $project, $data['work_id'] ?? null, $data['title'] ?? null);

        return $request->wantsJson() ? response()->json(['ok' => true]) : back();
    }

    public function rename(Request $request, BuilderProject $project, BuilderWork $work, WorkFiles $works): JsonResponse|RedirectResponse
    {
        abort_unless($project->isOwnerImport() && $work->project_id === $project->id, 404);
        $works->rename($work, $request->validate(['title' => ['required', 'string', 'max:160']])['title']);

        return $request->wantsJson() ? response()->json(['ok' => true]) : back();
    }
}
