<?php

namespace Modules\AppBuilder\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Services\IntakeRequests;

/** The build machine's side of the requests it takes in outside the site (IntakeRequests). */
class IntakeController extends Controller
{
    private const SHOWN = 100;

    public function __construct(private readonly IntakeRequests $requests) {}

    /** The latest requests of one source and where each one is. */
    public function index(Request $request): JsonResponse
    {
        $source = $request->validate(['source' => ['required', Rule::in(IntakeRequests::SOURCES)]])['source'];

        return response()->json(['requests' => BuilderIntake::where('source', $source)->whereNotNull('request_id')->latest('id')->limit(self::SHOWN)->get()
            ->map(fn (BuilderIntake $item) => $this->requests->state($item))->values()]);
    }

    public function store(Request $request): JsonResponse
    {
        $report = $request->validate([
            'source' => ['required', Rule::in(IntakeRequests::SOURCES)],
            'id' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['waiting'])],
            'project' => ['required', 'uuid'],
            'group' => ['nullable', 'string', 'max:120'],
            'text' => ['required', 'string', 'max:20000'],
            // the column holds 64 KB, so a longer brief is refused rather than cut
            'spec' => ['required', 'string', 'max:16000'],
            'budget_usd' => ['required', 'numeric'],
            // talk from before the group was followed: listed for the owner, never started by the standing approval
            'old' => ['sometimes', 'boolean'],
        ]);

        return $this->stateOf($this->requests->put($report));
    }

    /** The changes the owner asked to publish, for the build machine to do. */
    public function publishes(): JsonResponse
    {
        $requests = BuilderIntake::where('publish_status', 'requested')->orderBy('id')->limit(10)->get()->map(fn (BuilderIntake $item) => [
            'source' => $item->source,
            'id' => $item->local_id,
            'project' => $item->project_uuid,
            'branch' => $item->reviewBranch(),
            'group' => $item->group_name,
        ]);
        // a whole project's main branch, asked from its settings ("publish to production")
        $projects = \Modules\AppBuilder\Models\BuilderProject::where('production_status', 'requested')->orderBy('production_requested_at')->limit(3)->get()
            ->map(fn (\Modules\AppBuilder\Models\BuilderProject $project) => ['source' => 'project', 'id' => $project->id, 'project' => $project->uuid, 'branch' => 'main', 'group' => '']);

        return response()->json(['publishes' => $requests->concat($projects)->values()]);
    }

    /** How the publishing went; the owner hears it. */
    public function publishState(Request $request, string $source, int $id, \Modules\AppBuilder\Services\OwnerAlerts $alerts): JsonResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['running', 'done', 'failed'])], 'note' => ['nullable', 'string', 'max:4000']]);
        if ($source === 'project') {
            $project = \Modules\AppBuilder\Models\BuilderProject::whereKey($id)->firstOrFail();
            abort_unless(in_array($project->production_status, ['requested', 'running'], true), 409);
            $project->update(['production_status' => $data['status'], 'production_note' => $data['note'] ?? null] + ($data['status'] === 'running' ? [] : ['production_finished_at' => now()]));
            if ($data['status'] !== 'running') {
                $alerts->send($project, __('builder.production_'.$data['status']).($data['note'] ? "\n".\Illuminate\Support\Str::limit($data['note'], 500) : ''));
            }

            return response()->json(['ok' => true]);
        }
        $item = $this->find($source, $id);
        abort_unless(in_array($item->publish_status, ['requested', 'running'], true), 409);
        $item->update(['publish_status' => $data['status'], 'publish_note' => $data['note'] ?? null]);
        $project = $item->project_uuid ? \Modules\AppBuilder\Models\BuilderProject::where('uuid', $item->project_uuid)->first() : null;
        if ($project && $data['status'] !== 'running') {
            $alerts->send($project, __('builder.publish_'.$data['status'], ['id' => $item->local_id]).($data['note'] ? "\n".\Illuminate\Support\Str::limit($data['note'], 500) : ''));
        }

        return $this->stateOf($item);
    }

    /** What happened in the outside conversation, for the owner's timeline: it replaces the list, at any stage of the request. */
    public function events(Request $request, string $source, int $id): JsonResponse
    {
        $data = $request->validate([
            'events' => ['required', 'array', 'max:150'],
            'events.*.at' => ['required', 'integer', 'min:1'],
            'events.*.kind' => ['required', Rule::in(['client', 'sent', 'system'])],
            'events.*.from' => ['nullable', 'string', 'max:60'],
            'events.*.text' => ['nullable', 'string', 'max:1200'],
            // a line of our own (kind system): the channel it came through, for the owner's timeline
            'events.*.channel' => ['nullable', Rule::in(['telegram', 'site', 'builder'])],
            // a message's pictures, voice notes and videos: names of files that stay on the build machine
            'events.*.media' => ['nullable', 'array', 'max:10'],
            'events.*.media.*.kind' => ['required', Rule::in(['image', 'video', 'audio'])],
            'events.*.media.*.file' => ['required', 'string', 'regex:/^[A-Za-z0-9]+\.(jpg|mp4|ogg)$/'],
            // where the owner's page loads those files from: the build machine's own tunnel on our domain
            'media_base' => ['nullable', 'string', 'regex:/^https:\/\/[a-z0-9-]+\.musoftwares\.com$/'],
        ]);
        $item = $this->find($source, $id);
        $item->update(['events' => array_values($data['events'])]);
        if (! empty($data['media_base'])) {
            \Illuminate\Support\Facades\Cache::forever(\Modules\AppBuilder\Services\IntakeMedia::BASE_KEY, $data['media_base']);
        }

        return $this->stateOf($item);
    }

    public function approve(string $source, int $id): JsonResponse
    {
        $item = $this->find($source, $id);
        $this->requests->approve($item);

        return $this->stateOf($item);
    }

    public function ignore(string $source, int $id): JsonResponse
    {
        $item = $this->find($source, $id);
        $this->requests->ignore($item);

        return $this->stateOf($item);
    }

    public function answer(Request $request, string $source, int $id): JsonResponse
    {
        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'text' => ['required', 'string', 'max:3000'],
            'from' => ['required', Rule::in(['owner', 'group'])],
        ]);
        $item = $this->find($source, $id);
        $this->requests->answer($item, (int) $data['question_id'], $data['text'], $data['from']);

        return $this->stateOf($item);
    }

    private function find(string $source, int $id): BuilderIntake
    {
        return BuilderIntake::where('source', $source)->where('local_id', $id)->whereNotNull('request_id')->firstOrFail();
    }

    private function stateOf(BuilderIntake $item): JsonResponse
    {
        return response()->json(['request' => $this->requests->state($item)]);
    }
}
