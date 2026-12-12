<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\AppBuilder\Models\BuilderIntake;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Models\BuilderWork;
use Modules\AppBuilder\Services\Chat\ChatModel;
use Throwable;

/**
 * The owner's work files of a project. A request from outside joins the file of the part of the program it is about
 * (another change to the same menu goes into the menu's file) or opens a new file; the owner can move it. Each file
 * reads as one timeline across all its requests.
 */
class WorkFiles
{
    /** How many of the project's latest files the AI is shown when it decides where a request belongs. */
    private const CANDIDATES = 12;

    private const RULES = <<<'TEXT'
You file work requests of one software project into "work files". A work file is one part of the program that is
changed again and again (the main menu, the daily close screen, user permissions, imports...). You get the numbered
open work files (possibly none) and a new request: the lines people wrote in the project's WhatsApp group. The owner's
own lines are marked «المالك». Answer with exactly one line:

- `TALK` when the lines are ordinary conversation and not a request to change, add, fix or explain something in the
  program: greetings, thanks, "تمام", scheduling, the owner asking the client for files or information, questions about
  the business, jokes, replies between people. When in doubt between a small request and talk, choose the request;
  choose TALK only when nothing in the lines asks for work on the program;
- `FILE <number>` when the request is another change to the same part of the program as that work file;
- `NEW <title>` when it is about something else. The title is written like the title of a chat in a chat app: three to
  six words in the language of the request, naming the part of the program and what is being done to it ("اعتماد
  المصروفات بنفسك", "تقسيمة القايمة الرئيسية", "ملفات استيراد الداتا"). Never copy the first sentence, never a greeting,
  no names of people, no quotes, no punctuation at the end.

Put that line in `reply`. `quote.ready` is false, `needs_team` false, `ask_engineer` '', `release_now` false,
`not_serious` false, `replaces_request` 0, and every list is empty.
TEXT;

    private const TITLE_RULES = <<<'TEXT'
You name a "work file" of a software project: one part of the program that people ask to change. You get what the
requests in it say (WhatsApp lines, possibly with greetings and chatter). Answer with exactly one line, `TITLE <title>`:
three to six words in the language of the requests, like the title of a chat in a chat app, naming the part of the
program and what is being done to it. Never copy the first sentence, never a greeting, no names of people, no quotes,
no punctuation at the end.

Put that line in `reply`. `quote.ready` is false, `needs_team` false, `ask_engineer` '', `release_now` false,
`not_serious` false, `replaces_request` 0, and every list is empty.
TEXT;

    public function __construct(private readonly ChatModel $model) {}

    /**
     * Puts a new request into a work file; never fails the request itself. Null when the lines are only conversation
     * (the AI said so): nothing is filed, and the caller drops the request.
     */
    public function assign(BuilderIntake $item, BuilderProject $project): ?BuilderWork
    {
        $text = Str::limit((string) $item->text, 1500, '');
        $open = BuilderWork::where('project_id', $project->id)->latest('updated_at')->limit(self::CANDIDATES)->get();
        $work = null;
        $title = null;

        if (config('builder.group_works', true)) {
            [$work, $title, $talk] = $this->ask($open, $text);
            if ($talk) {
                return null;
            }
        }
        $work ??= BuilderWork::create(['project_id' => $project->id, 'title' => $title ?: $this->titleFrom($text, $item->local_id), 'auto_title' => true]);
        $work->touch();
        $item->update(['work_id' => $work->id]);

        return $work;
    }

    /** Moves a request into another file of the same project, or into a new one. */
    public function move(BuilderIntake $item, BuilderProject $project, ?int $workId, ?string $title): BuilderWork
    {
        $work = $workId
            ? BuilderWork::where('project_id', $project->id)->findOrFail($workId)
            : BuilderWork::create(['project_id' => $project->id, 'title' => Str::limit(trim((string) $title) ?: $this->titleFrom((string) $item->text, $item->local_id), 160, ''), 'auto_title' => trim((string) $title) === '']);
        $before = $item->work_id;
        $item->update(['work_id' => $work->id]);
        $work->touch();
        // a file left with nothing in it goes away
        if ($before && $before !== $work->id && ! BuilderIntake::where('work_id', $before)->exists()) {
            BuilderWork::whereKey($before)->delete();
        }

        return $work;
    }

    public function rename(BuilderWork $work, string $title): void
    {
        // a name the owner wrote is never replaced by a suggested one
        $work->update(['title' => Str::limit(trim($title), 160, ''), 'auto_title' => false]);
    }

    /**
     * A suggested title for a file from what its requests say, like a chat's title in a chat app. False when the AI
     * did not answer (the old title stays).
     */
    public function retitle(BuilderWork $work): bool
    {
        $texts = $work->intakes->map(fn (BuilderIntake $item) => Str::limit((string) $item->text, 500, ''))->implode("\n---\n");
        if (trim($texts) === '') {
            return false;
        }
        try {
            $turn = $this->model->reply(self::TITLE_RULES, [['role' => 'user', 'content' => Str::limit($texts, 2500, '')]]);
        } catch (Throwable $error) {
            Log::warning('App builder: a work file could not be titled by the AI', ['error' => $error->getMessage()]);

            return false;
        }
        $title = trim(Str::before(trim($turn->reply), "\n"), " \t\"'`*.");
        $title = preg_replace('/^TITLE\s*[:：]?\s*/iu', '', $title) ?: '';
        if ($title === '' || mb_strlen($title) > 80) {
            return false;
        }
        $work->update(['title' => $title]);

        return true;
    }

    /**
     * The files for the admin page: newest activity first, each with its requests and the whole timeline.
     *
     * @return list<array<string, mixed>>
     */
    public function forAdmin(BuilderProject $project, OwnerFeed $feed, IntakeRequests $requests): array
    {
        $cards = collect($requests->forAdmin($project))->keyBy(fn (array $card) => $card['source'].'-'.$card['id']);

        return BuilderWork::where('project_id', $project->id)->with('intakes')->get()
            // files with nothing the owner should see (all hidden or all ignored) are not listed
            ->filter(fn (BuilderWork $work) => $work->intakes->contains(fn (BuilderIntake $item) => ! $item->hidden && ($cards->get($item->source.'-'.$item->local_id)['status'] ?? 'ignored') !== 'ignored'))
            ->map(function (BuilderWork $work) use ($project, $feed, $cards): array {
                $events = [];
                foreach ($work->intakes->reject(fn (BuilderIntake $item) => $item->hidden) as $item) {
                    array_push($events, ...array_map(fn (array $event) => $event + ['request' => $item->local_id], $feed->eventsOf($item, $project)));
                }
                usort($events, fn (array $a, array $b) => strcmp($a['at'], $b['at']));
                $items = $work->intakes->reject(fn (BuilderIntake $item) => $item->hidden)->map(fn (BuilderIntake $item) => $cards->get($item->source.'-'.$item->local_id))->filter()->values();
                $live = $items->reject(fn (array $card) => $card['status'] === 'ignored');

                return [
                    'id' => $work->id,
                    'title' => $work->title,
                    'status' => $this->statusOf($live->pluck('status')->all()),
                    'requests' => $items->all(),
                    'timeline' => $events,
                    'updated_at' => ($events === [] ? $work->updated_at : \Illuminate\Support\Carbon::parse(end($events)['at']))->toIso8601String(),
                    'move_url' => route('admin.builder.works.move', $project),
                    'rename_url' => route('admin.builder.works.rename', [$project, $work]),
                ];
            })
            ->sortByDesc('updated_at')->values()->all();
    }

    /** What the file as a whole is doing: waiting for the owner, in progress, done, or nothing live. */
    private function statusOf(array $statuses): string
    {
        return match (true) {
            $statuses === [] => 'ignored',
            (bool) array_intersect($statuses, ['waiting', 'asking', 'failed']) => 'needs_owner',
            (bool) array_intersect($statuses, ['queued', 'running']) => 'in_progress',
            default => 'done',
        };
    }

    /** @return array{0: ?BuilderWork, 1: ?string, 2: bool} the file the request belongs to, or the title of a new one, or that it is only talk */
    private function ask($open, string $text): array
    {
        $list = $open->isEmpty() ? '(none yet)' : $open->values()->map(fn (BuilderWork $work, int $index) => ($index + 1).'. '.$work->title.' — '.Str::limit((string) optional($work->intakes()->latest('local_id')->first())->text, 160, ''))->implode("\n");
        try {
            $turn = $this->model->reply(self::RULES, [['role' => 'user', 'content' => "Open work files:\n".$list."\n\nNew request:\n".$text]]);
        } catch (Throwable $error) {
            Log::warning('App builder: a request could not be filed into a work file by the AI', ['error' => $error->getMessage()]);

            return [null, null, false];
        }
        $line = trim(Str::before(trim($turn->reply), "\n"));
        if (preg_match('/^TALK\b/i', $line)) {
            return [null, null, true];
        }
        if (preg_match('/^FILE\s+(\d+)/i', $line, $match) && isset($open[(int) $match[1] - 1])) {
            return [$open[(int) $match[1] - 1], null, false];
        }

        return [null, preg_match('/^NEW\s+(.+)$/iu', $line, $match) ? Str::limit(trim($match[1], " \t\"'`*"), 80, '') : null, false];
    }

    private function titleFrom(string $text, int $number): string
    {
        $first = trim((string) strtok($text, "\n"));
        $first = preg_replace('/^[^:]{1,40}:\s*/u', '', $first) ?: '';

        return Str::limit($first !== '' ? $first : '#'.$number, 80, '');
    }
}
