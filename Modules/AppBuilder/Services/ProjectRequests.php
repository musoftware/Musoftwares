<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\AppBuilder\Models\BuilderMessage;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Models\BuilderRequest;
use Modules\AppBuilder\Services\Chat\ChatTurn;

/**
 * A project that started and was paid works like a messaging app: the customer writes whenever they like, and the
 * chat turns each change into a request in a list beside the chat. A change to what the program has is free and
 * waits only for the engineer; something new gets its own price and waits until the customer pays for it. The
 * engineer takes every ready request together as soon as the last build is done.
 */
class ProjectRequests
{
    /** The most requests paid in one payment; their ids ride in the gateway's order id. */
    public const MAX_PER_PAYMENT = 20;

    /** How many of the customer's lines before a request are read as its own words. */
    private const MAX_WORDS_MESSAGES = 6;

    /** Below this length two titles are the same thing only when they are equal. */
    private const SAME_THING_CHARS = 12;

    public function __construct(private readonly QuotePricer $pricer, private readonly ProjectPayment $payment) {}

    /** The chat's brief for one request becomes an item in the list; a free one goes to the engineer at once. */
    public function add(BuilderProject $project, ChatTurn $turn, BuilderMessage $question): BuilderRequest
    {
        $this->withdrawReplaced($project, $turn->replacesRequest);
        // the same request sent again ("yes, start") stays one item
        $same = $this->openWithTitle($project, $turn->title);
        if ($same !== null) {
            return $same;
        }
        // work the team ordered: approved by writing it, free for the customer, and none of the customer's free changes
        $ordered = $question->role === BuilderMessage::TEAM;
        // a fix is free, however many, while the warranty lasts; new work is free only while free changes are left
        $free = $ordered || $project->changeIsFree($turn->isFix, $turn->isNewProject);
        // the free changes are used: new work waits until the customer opens more of them
        $locked = ! $free && ! $turn->isFix && ! $turn->isNewProject && $project->needsChangesPack();
        // priced by its own work, never by the minimum of the whole project's type
        $price = $free ? $this->pricer->freeFix($turn->estimatedTokens, $turn->complex) : $this->pricer->change($turn->estimatedTokens, $turn->complex);

        $request = $project->requests()->create([
            'message_id' => $question->id,
            'title' => mb_substr($turn->title, 0, 255) ?: mb_substr($question->content, 0, 80),
            'spec' => $turn->spec,
            // the engineer reads the team's order word for word, like a customer's own lines
            'customer_words' => $ordered ? trim($question->content) : $this->customerWords($project, $question),
            'kind' => match (true) {
                $turn->isFix => BuilderRequest::FIX,
                $turn->isNewProject => BuilderRequest::NEW_PROJECT,
                default => BuilderRequest::BUILD,
            },
            'free' => $free,
            'complex' => $turn->complex,
            'estimated_tokens' => $price['tokens'],
            'amount' => $price['amount'],
            'budget_usd' => $price['budget'],
            'model' => $price['model'],
            'status' => match (true) {
                $free => BuilderRequest::READY,
                $locked => BuilderRequest::LOCKED,
                default => BuilderRequest::UNPAID,
            },
            'approved_at' => $ordered ? now() : null,
        ]);
        if ($free && ! $ordered) {
            $project->increment('free_fixes_used');
        }
        if ($locked) {
            $this->offerPack($project);

            return $request;
        }
        // the owner reads it first; without that rule a free change only tells the owner and starts
        if (! $request->isApproved()) {
            app(OwnerReview::class)->ask($project, $request);
        } elseif ($free) {
            $this->payment->tellOwner($project, 'Free change added: '.$request->title);
        }
        if ($free) {
            $this->startNext($project);
        }

        return $request;
    }

    /** One item in the list that the customer pays to open more free changes; never two at once. */
    private function offerPack(BuilderProject $project): void
    {
        if ($project->requests()->where('kind', BuilderRequest::PACK)->where('status', BuilderRequest::UNPAID)->exists()) {
            return;
        }

        $project->requests()->create([
            'title' => __('builder.requests.pack_title', ['count' => (int) config('builder.free_changes')], $project->customerLanguage()),
            'spec' => '',
            'kind' => BuilderRequest::PACK,
            'free' => false,
            'amount' => $project->changesPackPrice(),
            'model' => (string) config('builder.build_models.standard.model'),
            'status' => BuilderRequest::UNPAID,
            // nothing for the engineer to read: it is a payment, not work
            'approved_at' => now(),
        ]);
        $this->payment->tellOwner($project, 'The free changes are used: '.$project->title.'. The customer was offered more for '.$project->changesPackPrice().' '.$project->currency.'.');
    }

    /** A paid pack is done at once, and the new work that waited for it becomes free, up to the new count. */
    private function openPacks(BuilderProject $project, Collection $paid): void
    {
        $packs = $paid->where('kind', BuilderRequest::PACK);
        if ($packs->isEmpty()) {
            return;
        }

        $packs->each->update(['status' => BuilderRequest::DONE]);
        $this->freeInFirstPeriod($project->refresh());
    }

    /**
     * The customer changed an open request (for example "that is a fix, not new work"): the old item leaves the list.
     * Only one nobody paid for and the engineer has not started; a paid one stays for the owner to settle.
     */
    private function withdrawReplaced(BuilderProject $project, int $id): void
    {
        if ($id <= 0) {
            return;
        }

        $project->requests()->whereKey($id)
            ->where(fn ($open) => $open->where('status', BuilderRequest::UNPAID)->orWhere(fn ($free) => $free->where('status', BuilderRequest::READY)->where('free', true)))
            ->first()?->delete();
    }

    /** An item for the same thing that is not done yet (waiting, paid or being built), or null. */
    private function openWithTitle(BuilderProject $project, string $title, ?int $except = null): ?BuilderRequest
    {
        return $project->requests()->whereIn('status', [BuilderRequest::UNPAID, BuilderRequest::LOCKED, BuilderRequest::READY, BuilderRequest::BUILDING])
            ->when($except, fn ($others) => $others->whereKeyNot($except))->get()
            ->first(fn (BuilderRequest $request) => $this->sameThing((string) $request->title, $title));
    }

    /**
     * Two titles for the same thing: equal, or one holds the other ("زرار التعليق" and "تصليح زرار التعليق"). Very
     * short titles only count when equal, so "Plus" never swallows every Plus request.
     */
    private function sameThing(string $first, string $second): bool
    {
        [$a, $b] = [mb_strtolower(trim($first)), mb_strtolower(trim($second))];
        if ($a === '' || $b === '') {
            return false;
        }

        return $a === $b || (min(mb_strlen($a), mb_strlen($b)) >= self::SAME_THING_CHARS && (str_contains($a, $b) || str_contains($b, $a)));
    }

    /**
     * The free first period also covers what was priced before the rule: an unpaid piece of new work within the
     * idea becomes free and goes to the owner like any free change. One that only repeats another open item leaves.
     */
    public function freeInFirstPeriod(BuilderProject $project): int
    {
        $changed = 0;
        foreach ($this->waitingNewWork($project->requests())->orderBy('id')->get() as $request) {
            // each one made free uses a free change; the rest keep their price
            if (! $project->hasFreeChanges()) {
                break;
            }
            if ($this->openWithTitle($project, (string) $request->title, $request->id) !== null) {
                $request->delete();
                $changed++;

                continue;
            }
            $price = $this->pricer->freeFix((int) $request->estimated_tokens, (bool) $request->complex);
            $request->update(['free' => true, 'amount' => 0, 'budget_usd' => $price['budget'], 'status' => BuilderRequest::READY]);
            app(OwnerReview::class)->ask($project, $request->refresh());
            $changed++;
        }
        $this->unlockWithoutPack($project);
        $this->startNext($project);

        return $changed;
    }

    /** New work that waits for more free changes when no more can be opened (their days ended): it gets its own price. */
    private function unlockWithoutPack(BuilderProject $project): void
    {
        if ($project->hasFreeChanges() || $project->needsChangesPack()) {
            return;
        }

        $project->requests()->where('status', BuilderRequest::LOCKED)->update(['status' => BuilderRequest::UNPAID]);
        $project->requests()->where('kind', BuilderRequest::PACK)->where('status', BuilderRequest::UNPAID)->delete();
    }

    /** New work the customer has not paid for: priced, or waiting for more free changes. */
    private function waitingNewWork($query)
    {
        return $query->whereIn('status', [BuilderRequest::UNPAID, BuilderRequest::LOCKED])->where('kind', BuilderRequest::BUILD);
    }

    /** Every project with new work that waits, each minute: it becomes free while free changes are left. */
    public function freeAllInFirstPeriod(): int
    {
        return BuilderProject::whereHas('requests', fn ($waiting) => $this->waitingNewWork($waiting))
            ->get()->sum(fn (BuilderProject $project) => $this->freeInFirstPeriod($project));
    }

    /**
     * The customer's lines for this request, as they wrote them: the messages they sent since the last reply
     * (one request split over a few messages), never older questions the chat already answered.
     */
    private function customerWords(BuilderProject $project, BuilderMessage $question): string
    {
        $lastReply = (int) $project->messages()->where('role', '!=', BuilderMessage::USER)->where('id', '<', $question->id)->max('id');
        $after = max($lastReply, (int) $project->requests()->whereNotNull('message_id')->max('message_id'));

        return $project->messages()
            ->reorder('id', 'desc')
            ->where('role', BuilderMessage::USER)
            ->where('id', '>', $after)
            ->where('id', '<=', $question->id)
            ->limit(self::MAX_WORDS_MESSAGES)
            ->pluck('content')
            ->reverse()
            ->map(fn ($text) => trim((string) $text))
            ->filter()
            ->unique()
            ->implode("\n\n");
    }

    /** @param list<int> $ids */
    public function unpaid(BuilderProject $project, array $ids): Collection
    {
        return $project->requests()->where('status', BuilderRequest::UNPAID)->whereIn('id', $ids)->limit(self::MAX_PER_PAYMENT)->get();
    }

    /**
     * The chosen requests were paid: they wait for the engineer and the project's total grows. The gateway may report
     * the same payment twice, so only requests that are still unpaid are counted.
     *
     * @param  list<int>  $ids
     */
    /** $amount is what the payment really paid; requests whose price rose above it since the link was made stay unpaid. */
    public function markPaid(BuilderProject $project, array $ids, ?string $reference, ?float $amount = null): int
    {
        $paid = DB::transaction(function () use ($project, $ids, $reference, $amount): Collection {
            $requests = $project->requests()->where('status', BuilderRequest::UNPAID)->whereIn('id', $ids)->lockForUpdate()->get();
            if ($amount !== null && (float) $requests->sum('amount') > $amount + 0.01) {
                $this->payment->tellOwner($project, 'A payment of '.$amount.' '.$project->currency.' did not cover the requests it was for (their price changed). Check it in Kashier and settle it by hand.');

                return collect();
            }
            $requests->each->update(['status' => BuilderRequest::READY, 'paid_at' => now(), 'payment_reference' => $reference]);
            $project->update(['paid_total' => (float) $project->paid_total + (float) $requests->sum('amount')]);

            return $requests;
        });
        if ($paid->isEmpty()) {
            Log::warning('App builder: payment for requests that are not open', ['project_id' => $project->id, 'ids' => $ids, 'reference' => $reference]);

            return 0;
        }

        $this->openPacks($project, $paid);
        // a paid request the owner has not approved yet waits for them; the push opens it
        $waiting = $paid->first(fn (BuilderRequest $request) => ! $request->isApproved());
        $this->payment->tellOwner(
            $project,
            'Paid requests: '.$project->title.' ('.$paid->pluck('title')->implode(', ').')'.($waiting ? ', waiting for your approval' : ''),
            $waiting ? app(OwnerReview::class)->url($project, $waiting) : null,
        );
        app(ProjectAccount::class)->linkAfterFee($project);
        app(PaymentInvoices::class)->requestsPaid($project->refresh(), $paid);
        $this->startNext($project->refresh());

        return $paid->count();
    }

    /**
     * When the engineer is free, every ready request goes to it as one build: the budgets add up, and the strongest
     * model any of them needs does the work. Nothing starts while a build, an import or a release runs.
     */
    public function startNext(BuilderProject $project): bool
    {
        $project->refresh();
        if ($project->status !== BuilderProject::READY || ($project->job_kind ?: BuilderProject::JOB_BUILD) !== BuilderProject::JOB_BUILD) {
            return false;
        }
        // the customer asked to put the changes live while the last build ran: that goes first
        if ($project->release_asked_at !== null && app(ProjectImports::class)->queueRelease($project)) {
            return true;
        }
        $ready = $this->approvedReady($project->requests())->get();
        if ($ready->isEmpty()) {
            return false;
        }
        // a group's requests wait a little to be built together (checked again each minute)
        if ($project->isOutsideWork() && ! app(IntakeRequests::class)->batchDue($project)) {
            return false;
        }

        DB::transaction(function () use ($project, $ready): void {
            $ready->each->update(['status' => BuilderRequest::BUILDING]);
            $project->update([
                'status' => BuilderProject::QUEUED,
                'job_kind' => BuilderProject::JOB_BUILD,
                'paid_at' => now(),
                'attempts' => 0,
                'error' => null,
                'progress_step' => null,
                'progress_file' => null,
                'progress_percent' => 0,
                'progress_phases' => null,
                'progress_note' => null,
                'job_cost_usd' => 0,
                'budget_usd' => round((float) $ready->sum('budget_usd'), 4),
                'build_model' => $this->modelFor($ready),
                'estimated_tokens' => (int) $ready->sum('estimated_tokens'),
                'free_fix' => $ready->every(fn (BuilderRequest $request) => $request->free),
                // each request was priced on its own; the old quote is never settled again by this build
                'quote_paid' => 0,
                'payment_due' => 0,
            ]);
        });

        return true;
    }

    /** @param Collection<int, BuilderRequest> $requests */
    private function modelFor(Collection $requests): string
    {
        $strong = $requests->contains(fn (BuilderRequest $request) => $request->complex);

        return (string) config('builder.build_models.'.($strong ? 'strong' : 'standard').'.model');
    }

    /** The customer takes back a request the engineer has not started: one waiting for payment, or one in line. */
    public function cancel(BuilderProject $project, int $id): bool
    {
        return $project->requests()->whereKey($id)->whereIn('status', [BuilderRequest::UNPAID, BuilderRequest::LOCKED, BuilderRequest::READY])->first()?->delete() ?? false;
    }

    /** Every project with a request waiting for a free engineer; run every minute in case a start was missed. */
    public function startAllWaiting(): int
    {
        return BuilderProject::query()
            ->where('status', BuilderProject::READY)
            ->where(fn ($query) => $query->whereNotNull('release_asked_at')->orWhereHas('requests', fn ($requests) => $this->approvedReady($requests)))
            ->get()
            ->filter(fn (BuilderProject $project) => $this->startNext($project))
            ->count();
    }

    /** Paid or free, and approved by the owner when the site asks the owner first. */
    private function approvedReady($query)
    {
        return $query->where('status', BuilderRequest::READY)->whereNull('not_made_at')
            ->where(fn ($either) => $either->whereNotNull('approved_at')->orWhereHas('project', fn ($project) => $project->whereNull('outside_source')))
            ->when(config('builder.owner_approval'), fn ($approved) => $approved->whereNotNull('approved_at'));
    }

    /**
     * The build that carried these requests was delivered: they are done, in this version. The commits it made in the
     * project's git (from the one before it to its last) are kept, so the owner can roll the change back.
     */
    public function finish(BuilderProject $project, ?string $gitFrom = null, ?string $gitTo = null, array $notDone = []): void
    {
        $building = $this->building($project);
        // the engineer said these could not be made: they stay open and wait for the owner, never shown as delivered
        $open = $building->filter(fn (BuilderRequest $request, int $index) => in_array($index + 1, $notDone, true));
        $open->each->update(['status' => BuilderRequest::READY, 'approved_at' => null, 'not_made_at' => now()]);
        $building->diffKeys($open)->each->update(['status' => BuilderRequest::DONE, 'built_in_version' => $project->version, 'git_from' => $gitFrom, 'git_to' => $gitTo]);
        if ($open->isNotEmpty()) {
            $this->payment->tellOwner($project, 'Not made in this build (the engineer gave the reason in the delivery): '.$open->pluck('title')->implode(', ').'. They wait for you on the admin page.');
        }
        $this->startNext($project);
    }

    /** The requests the current build carries, always in the same order, so "request 2" means the same one on both sides. */
    private function building(BuilderProject $project): \Illuminate\Support\Collection
    {
        return $project->requests()->where('status', BuilderRequest::BUILDING)->orderBy('id')->get()->values();
    }

    /** The current build's name: the requests it carries, or null for a first build (which keeps the project's title). */
    public function buildTitle(BuilderProject $project): ?string
    {
        $titles = $this->building($project)->pluck('title');

        return $titles->isEmpty() ? null : mb_substr($titles->implode(' + '), 0, 250);
    }

    /**
     * What the engineer works from: the requests in order, each in the customer's own words (like a client writing to
     * their developer) with the chat's short note. Null when the build carries no requests.
     */
    public function briefFor(BuilderProject $project): ?string
    {
        $building = $this->building($project);
        if ($building->isEmpty()) {
            return null;
        }
        // the build machine already wrote the brief around the outside words: it goes to the engineer unchanged
        if ($project->isOutsideWork()) {
            return $building->pluck('spec')->implode("\n\n");
        }

        return "The customer asked for these changes, in this order. Make every one of them, and confirm each one in /work/.cb/requests.md (see \"Every request\" in your instructions).\n\n"
            .$building->values()->map(fn (BuilderRequest $request, int $index) => '### '.($index + 1).'. '.$request->title
                ."\n\nThe customer's own words:\n\n".($request->customer_words ?: '(see the note)')
                ."\n\nNote from the chat:\n\n".trim($request->spec))->implode("\n\n");
    }

    /** The list for the chat's prompt, so a request already there is never added twice. */
    public function forPrompt(BuilderProject $project): string
    {
        $lines = $project->requests()->latest('id')->limit(30)->get()->reverse()
            ->map(fn (BuilderRequest $request) => '- #'.$request->id.' '.$request->title.' ('.($request->free ? 'free' : number_format((float) $request->amount, 2).' '.$project->currency).'): '.$this->stateForPrompt($request));

        return $lines->isEmpty() ? '(empty)' : $lines->implode("\n");
    }

    /** Where a request is, in words the chat cannot misread (a bare "ready" was taken for "not paid"). */
    private function stateForPrompt(BuilderRequest $request): string
    {
        return match (true) {
            $request->rolled_back_at !== null => 'delivered, then taken back by the team',
            $request->status === BuilderRequest::DONE => 'done and delivered',
            $request->status === BuilderRequest::BUILDING => 'the engineer is working on it now',
            $request->waitsForOwner() => ($request->free ? 'free fix' : 'PAID').'; the engineer is reviewing it and starts it soon',
            $request->status === BuilderRequest::READY => ($request->free ? 'free fix' : 'PAID').'; it starts as soon as the engineer is free',
            $request->status === BuilderRequest::LOCKED => 'not started: it waits until the customer pays the item that opens more free changes',
            $request->kind === BuilderRequest::PACK => 'not work: the payment that opens more free changes, waiting for the customer to pay it from the list',
            default => 'waiting for the customer to pay it from the list',
        };
    }
}
