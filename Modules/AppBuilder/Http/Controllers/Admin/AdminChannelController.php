<?php

namespace Modules\AppBuilder\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\ChannelLink;

/** The owner's change to a channel (follow a WhatsApp group, test Instinct): queued here, done by the build PC. */
class AdminChannelController extends Controller
{
    public function command(Request $request, BuilderProject $project, ChannelLink $channels): JsonResponse|RedirectResponse
    {
        abort_unless($project->isOwnerImport(), 404);
        $data = $request->validate([
            'action' => ['required', 'string'],
            'group' => ['nullable', 'string', 'max:60'],
            'name' => ['nullable', 'string', 'max:100'],
            'project' => ['nullable', 'uuid'],
            'announce' => ['nullable', 'boolean'],
            'budget' => ['nullable', 'integer'],
            'days' => ['nullable', 'integer'],
        ]);
        // a group followed from a project's page is that project's group, whatever the form says
        $channels->queue($data['action'], ['project' => $project->uuid] + $data);

        return $request->wantsJson() ? response()->json(['ok' => true]) : back();
    }
}
