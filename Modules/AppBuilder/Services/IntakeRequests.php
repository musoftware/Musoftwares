<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Models\BuilderMessage;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Models\BuilderRequest;

/**
 * Work that reaches the build machine outside the site (a WhatsApp work group) is a real request on the site, built by
 * the normal job flow. It lives in a work chat of its own under the project (BuilderProject::isOutsideWork), so the
 * project's customer sees nothing of it, and the site never releases it: the worker pushes it to a review branch.
 */
class IntakeRequests
{
    public const SOURCES = ['whatsapp'];

    public const MIN_BUDGET_USD = 1;

    public const MAX_BUDGET_USD = 30;

    /** A group's requests are built together: up to this many in one job, started once the group was quiet a while. */
    public const BATCH_MAX = 6;

    public function __construct(private readonly IntakeAlerts $alerts, private readonly WorkFiles $works) {}

    /**
     * A new request, or more messages for one still waiting. Once the owner approved or ignored it nothing changes:
     * words that arrive later never slip into work the owner already read.
     *
     * @param  array{source: string, id: int, project: string, group?: string|null, text: string, spec: string, budget_usd: float}  $report
     */
    public function put(array $report): BuilderIntake
    {
        $item = BuilderIntake::firstOrNew(['source' => $report['source'], 'local_id' => $report['id']]);
        if ($item->request_id !== null && $this->status($item) !== 'waiting') {
            return $item;
        }
        $project = BuilderProject::where('uuid', $report['project'])->first();
        abort_unless($project?->isOwnerImport() && $project->hasDelivery(), 422, 'The project is not an imported project of the owner.');
        abort_if($item->request_id !== null && $item->project_uuid !== $project->uuid, 422, 'A request cannot move to another project.');

        $words = Str::limit((string) $report['text'], 12000);
        $work = ['spec' => $report['spec'], 'customer_words' => $words, 'budget_usd' => min(self::MAX_BUDGET_USD, max(self::MIN_BUDGET_USD, (float) $report['budget_usd']))];
        $before = ['status' => $item->request_id !== null ? $item->status : null, 'text' => $item->text, 'question' => null];

        DB::transaction(function () use ($item, $project, $report, $words, $work): void {
            $item->fill(['project_uuid' => $project->uuid, 'group_name' => (string) ($report['group'] ?? ''), 'text' => $words, 'status' => 'waiting']);
            // talk from before the system worked is kept but never listed
            if ($item->request_id === null && ($report['old'] ?? false)) {
                $item->hidden = true;
            }
            if ($item->request_id === null) {
                $batch = $this->openBatch($project);
                $item->request_id = ($batch ? $this->addTo($batch, $item, $work) : $this->open($project, $item, $work))->id;
            } else {
                $item->request->update($work);
            }
            $item->save();
        });
        // a new request joins the file of the part of the program it is about (or opens one)
        $talk = false;
        if ($before['status'] === null) {
            $talk = $this->works->assign($item, $project) === null;
            if ($talk) {
                // only conversation (a greeting, the owner asking the client for files...): never a request. It stays in the
                // ignored list, so a wrong guess of the AI can be seen
                $this->ignore($item);
            }
        }
        // the owner's standing yes on the project: a new request starts by itself (later ones wait their turn in the queue)
        $old = (bool) ($report['old'] ?? false);
        if ($before['status'] === null && $project->intake_pre_approved && ! $old && ! $talk) {
            $this->approve($item, 'auto');
        }
        // old talk is only listed: the owner is not alerted about each piece of it
        if (! $old && ! $talk) {
            $this->alerts->tell($item, $before);
        }

        return $item;
    }

    /** The project's work chat that has not started yet and has room: a new request joins it, to be built together. */
    private function openBatch(BuilderProject $project): ?BuilderProject
    {
        return BuilderProject::where('parent_id', $project->id)->whereNotNull('outside_source')->where('status', BuilderProject::READY)->whereNull('error')
            ->whereDoesntHave('requests', fn ($request) => $request->where('status', '!=', BuilderRequest::READY))
            ->has('requests', '<', self::BATCH_MAX)->has('requests', '>', 0)
            ->latest('id')->first();
    }

    private function addTo(BuilderProject $chat, BuilderIntake $item, array $work): BuilderRequest
    {
        return $chat->requests()->create($work + [
            'title' => Str::limit('WhatsApp request #'.$item->local_id.': '.$chat->parent?->title, 250),
            'kind' => BuilderRequest::BUILD,
            'free' => true,
            'amount' => 0,
            'model' => (string) config('builder.build_models.standard.model'),
            'status' => BuilderRequest::READY,
        ]);
    }

    /**
     * Whether a work chat's approved requests start now: when the batch is full, or when the group has been quiet for
     * a while (a client often sends several things one after the other).
     */
    public function batchDue(BuilderProject $chat): bool
    {
        $items = $this->items($chat);
        if ($items->isEmpty()) {
            return true;
        }
        $approved = $chat->requests()->where('status', BuilderRequest::READY)->whereNotNull('approved_at')->count();
        $quiet = (int) config('builder.intake_batch_quiet_minutes', 20);

        return $approved >= self::BATCH_MAX || $items->max('updated_at') <= now()->subMinutes($quiet);
    }

    /**
     * The engineer's plan names one line per request ("- [ ] wa-7: ..."), worked in order: a ticked line is done, the
     * first open one is being worked on. The group hears each, as a reply to that request's message.
     */
    public function points(BuilderProject $chat, string $plan): void
    {
        preg_match_all('/^\s*[-*]\s*\[( |x|X)\]\s*(?:wa|#)-?(\d+)\b/m', $plan, $matches, PREG_SET_ORDER);
        $done = [];
        foreach ($matches as $m) {
            $done[(int) $m[2]] = strtolower($m[1]) === 'x';
        }
        $working = collect($done)->filter(fn ($ticked) => ! $ticked)->keys()->first();
        foreach ($this->items($chat) as $item) {
            if (! array_key_exists($item->local_id, $done)) {
                continue;
            }
            $point = $done[$item->local_id] ? 'done' : ($item->local_id === $working ? 'working' : 'waiting');
            if ($item->point !== $point) {
                $item->update(['point' => $point]);
            }
        }
    }

    /** The work chat under the project, and its one request, waiting for the owner. */
    private function open(BuilderProject $project, BuilderIntake $item, array $work): BuilderRequest
    {
        // the group's name is other people's text, so it is not in the title the worker gets
        $title = Str::limit('WhatsApp request #'.$item->local_id.': '.$project->title, 250);
        $chat = BuilderProject::create([
            'outside_source' => $item->source,
            'parent_id' => $project->id,
            'ip' => 'worker',
            'locale' => $project->locale,
            'currency' => $project->currency,
            'title' => $title,
            'spec' => $work['spec'],
            'project_type' => $project->project_type,
            'import_url' => $project->import_url,
            'github_repo' => $project->github_repo,
            'import_profile' => $project->import_profile,
            // the switch on the project's page; a new import has it on
            'own_work' => $project->refresh()->own_work,
            'release_mode' => BuilderProject::RELEASE_MANUAL,
            'deploy_enabled' => false,
            'status' => BuilderProject::READY,
            'job_kind' => BuilderProject::JOB_BUILD,
            'version' => 1,
            'released_version' => 1,
            'imported_at' => now(),
        ]);

        return $chat->requests()->create($work + [
            'title' => $title,
            'kind' => BuilderRequest::BUILD,
            'free' => true,
            'amount' => 0,
            'model' => (string) config('builder.build_models.standard.model'),
            'status' => BuilderRequest::READY,
        ]);
    }

    /** The owner's yes: a waiting request starts, and a failed one is tried again. Asking twice changes nothing. */
    public function approve(BuilderIntake $item, string $via = 'telegram'): void
    {
        $status = $this->status($item);
        abort_if($status === 'ignored', 409, 'This request was ignored.');
        if (! in_array($status, ['waiting', 'failed'], true)) {
            return;
        }
        $item->update(['approved_via' => $via]);
        $request = $item->request()->first();
        $request->project->status === BuilderProject::FAILED
            ? app(JobQueue::class)->requeue($request->project)
            : app(OwnerReview::class)->approve($request->project, $request, []);
    }

    /** The owner does not want it: possible until the worker takes it. */
    public function ignore(BuilderIntake $item): void
    {
        if ($this->status($item) === 'ignored') {
            return;
        }
        DB::transaction(function () use ($item): void {
            $request = $item->request()->first();
            $chat = BuilderProject::whereKey($request->project_id)->lockForUpdate()->firstOrFail();
            abort_if($chat->status === BuilderProject::BUILDING || $this->status($item) === 'done', 409, 'The work already started or is done.');
            $request->delete();
            // nothing is left to build, also by the automatic retry of a failed build
            $chat->update(['status' => BuilderProject::READY, 'error' => null]);
        });
    }

    /** The answer to the engineer's open question: the owner's own, or one the machine read in the group. */
    public function answer(BuilderIntake $item, int $questionId, string $text, string $from): void
    {
        $chat = $item->request()->first()?->project;
        abort_unless($chat !== null && $this->question($chat)?->id === $questionId, 409, 'This question is not waiting for an answer.');
        // a group's reply reaches the engineer marked as the customer's, never as the team's
        app(BuildQuestions::class)->answer($chat, $text, $from === 'owner' ? BuilderMessage::TEAM : BuilderMessage::USER);
    }

    /** Where the request really is: waiting, queued, running, asking, done, failed or ignored. */
    public function status(BuilderIntake $item): string
    {
        $request = $item->request()->first();
        $chat = $request?->project;
        if ($chat === null || $request->trashed()) {
            return 'ignored';
        }

        return match (true) {
            $request->status === BuilderRequest::DONE => 'done',
            $chat->status === BuilderProject::FAILED || $request->not_made_at !== null => 'failed',
            $chat->status === BuilderProject::BUILDING => $chat->awaiting_answer ? 'asking' : 'running',
            $chat->status === BuilderProject::QUEUED || $request->approved_at !== null => 'queued',
            default => 'waiting',
        };
    }

    /** @return array<string, mixed> the request as the machine and the owner's page read it */
    public function state(BuilderIntake $item): array
    {
        $status = $this->status($item);
        $chat = $item->request()->first()?->project;
        $question = $status === 'asking' ? $this->question($chat) : null;
        $delivery = $chat?->messages()->where('role', BuilderMessage::ASSISTANT)->get()
            ->last(fn (BuilderMessage $message) => isset($message->payload['delivered_version']));

        return [
            'source' => $item->source,
            'id' => $item->local_id,
            'status' => $status,
            'project' => $item->project_uuid,
            'job' => $chat?->uuid,
            'title' => $chat?->title,
            'question' => $question ? ['id' => $question->id, 'text' => $question->content] : null,
            'summary' => $delivery?->payload['engineer_note'] ?? null,
            'error' => $chat?->error,
            'review_branch' => $item->reviewBranch(),
            'branch_url' => $item->branch_url,
            // where the engineer is with this one inside its batch: waiting, working or done
            'point' => $item->point,
            'publish' => ['status' => $item->publish_status, 'note' => $item->publish_note],
            'progress_percent' => $status === 'running' ? $chat->progress_percent : null,
            'updated_at' => ($chat?->updated_at ?? $item->updated_at)?->toIso8601String(),
        ];
    }

    /** What a claimed job carries more, or differently, when it is outside work. @return array<string, mixed> */
    public function jobFields(BuilderProject $chat): array
    {
        $item = $this->of($chat);
        if ($item === null) {
            return [];
        }

        return [
            'intake' => ['source' => $item->source, 'id' => $item->local_id],
            // every request this job carries (a batch from the same group), each with its own number
            'intakes' => $this->items($chat)->filter(fn (BuilderIntake $one) => ! $one->request?->trashed())->map(fn (BuilderIntake $one) => ['source' => $one->source, 'id' => $one->local_id])->values()->all(),
            // the project whose folder the worker copies; `uuid` stays the one it reports to
            'project_uuid' => $chat->parent?->uuid,
            'review_branch' => $item->reviewBranch(),
        ];
    }

    /** The build ended: the review branch's address is kept, and the owner hears. */
    public function delivered(BuilderProject $chat, ?string $reviewUrl, ?string $error): void
    {
        $this->items($chat)->each->update(['branch_url' => $reviewUrl]);
        if ($error !== null && $error !== '') {
            $chat->update(['error' => mb_substr($error, 0, 4000)]);
        }
        $this->tell($chat);
    }

    /** After the worker's step on a job: the owner hears what is new. Other projects have nothing to say here. */
    public function tell(BuilderProject $chat): void
    {
        foreach ($this->items($chat) as $item) {
            $this->tellOne($item);
        }
    }

    private function tellOne(BuilderIntake $item): void
    {
        $before = ['status' => $item->status, 'text' => $item->text, 'question' => $item->question];
        $state = $this->state($item);
        $item->update([
            'status' => $state['status'],
            'question' => $state['question']['text'] ?? null,
            'summary' => Str::limit((string) ($state['summary'] ?? $state['error']), 3000) ?: null,
        ]);
        $this->alerts->tell($item, $before);
    }

    /** For the admin page: the outside requests of a project, or the one a work chat is for. @return list<array<string, mixed>> */
    public function forAdmin(BuilderProject $project): array
    {
        $items = $project->isOutsideWork()
            ? $this->items($project)->all()
            : BuilderIntake::where('project_uuid', $project->uuid)->whereNotNull('request_id')->where('hidden', false)->latest('id')->limit(30)->get()->all();

        return array_values(array_map(function (BuilderIntake $item): array {
            $chat = $item->request()->first()?->project;
            $state = $this->state($item);

            return $state + [
                'group' => $item->group_name,
                'text' => $item->text,
                'url' => $chat ? route('admin.builder.show', $chat) : null,
                // the owner's "publish this change" and the trial copy to look at first
                'publish_url' => $state['status'] === 'done' && in_array($item->publish_status, [null, 'failed'], true) ? route('admin.builder.publish', [$this->parentOf($item) ?? $chat, $item->local_id]) : null,
                // approving from the card: while it waits (or to try again after a failure); dropping only while it waits
                'approve_url' => in_array($state['status'], ['waiting', 'failed'], true) ? route('admin.builder.intake.approve', [$this->parentOf($item) ?? $chat, $item->local_id]) : null,
                'ignore_url' => $state['status'] === 'waiting' ? route('admin.builder.intake.ignore', [$this->parentOf($item) ?? $chat, $item->local_id]) : null,
                'staging_url' => $this->parentOf($item)?->staging_url,
                // the group's conversation with its pictures, voice notes and videos (loaded from the build machine)
                'messages' => app(IntakeMedia::class)->messages($item),
                'project_url' => $chat?->parent ? route('admin.builder.show', $chat->parent) : null,
            ];
        }, $items));
    }

    /** The customer's project this request belongs to (its own page holds the release settings and the trial address). */
    private function parentOf(BuilderIntake $item): ?BuilderProject
    {
        return $item->project_uuid ? BuilderProject::where('uuid', $item->project_uuid)->first() : null;
    }

    private function of(BuilderProject $chat): ?BuilderIntake
    {
        // the first live request of the chat; one that was ignored (soft deleted) only when nothing else is left
        $items = $this->items($chat);

        return $items->first(fn (BuilderIntake $one) => ! $one->request?->trashed()) ?? $items->first();
    }

    /** @return \Illuminate\Support\Collection<int, BuilderIntake> the requests a work chat carries, in their order */
    public function items(BuilderProject $chat): \Illuminate\Support\Collection
    {
        return $chat->isOutsideWork() ? BuilderIntake::whereIn('request_id', $chat->requests()->withTrashed()->select('id'))->orderBy('local_id')->get() : collect();
    }

    /** The engineer's question that still waits. */
    private function question(BuilderProject $chat): ?BuilderMessage
    {
        if (! $chat->isWaitingForAnswer()) {
            return null;
        }

        return $chat->messages()->reorder('id', 'desc')->where('payload->question', true)->first();
    }
}
