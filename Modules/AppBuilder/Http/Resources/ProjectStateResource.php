<?php

namespace Modules\AppBuilder\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AppBuilder\Models\BuilderMessage;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\DeliveryStore;
use Modules\AppBuilder\Services\LiveTrials;

/**
 * Everything the chat page draws: the lines, the open quote, the build progress and the delivered program.
 * The spec, the customer's contact data and the costs never leave the server.
 *
 * @mixin BuilderProject
 */
class ProjectStateResource extends JsonResource
{
    public static $wrap = null;

    private const ANSWER_MINUTES = 3;

    /** Lines whose pictures are shown to the customer: the build's screenshots and a site tour's pages. */
    private const PICTURE_ROLES = [BuilderMessage::PROGRESS, BuilderMessage::TOUR];

    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'status' => $this->status,
            'open_for_chat' => $this->isOpenForChat(),
            'messages' => $this->messages->map(fn (BuilderMessage $message) => $this->line($message))->values(),
            // once the project takes requests, prices live in the list; an old single price is never shown beside it
            'quote' => $this->status === BuilderProject::QUOTED && ! $this->takesRequests() ? $this->quote() : null,
            'study' => $this->study(),
            'progress' => in_array($this->status, [BuilderProject::QUEUED, BuilderProject::BUILDING, BuilderProject::DESIGNING], true) && ! $this->awaiting_answer ? $this->progressLine() : null,
            // the bar shows once the build has said how far it is
            'progress_percent' => $this->status === BuilderProject::BUILDING && ! $this->awaiting_answer ? $this->progress_percent : null,
            'phases' => $this->status === BuilderProject::BUILDING ? $this->phases() : [],
            'waiting_for_answer' => $this->isWaitingForAnswer(),
            // what the customer waits for: a link being opened or a file being read
            'looking' => $this->awaiting_look ? (app(\Modules\AppBuilder\Services\LinkLooks::class)->isReadingAFile($this->resource) ? 'file' : 'link') : null,
            // the look is done and the answer is being written in another request, so the page keeps asking
            'answering' => ! $this->awaiting_look && $this->isAnsweringAfterLook(),
            // the chat asked the programmer something and brings the answer when it comes
            'asking_engineer' => app(\Modules\AppBuilder\Services\EngineerQuestions::class)->isAsking($this->resource),
            // the worker is walking through the site the customer wants copied; its pictures come into the chat
            'touring' => app(\Modules\AppBuilder\Services\SiteTours::class)->isTouring($this->resource),
            'trial' => $this->hasDelivery() ? $this->trial() : null,
            // after payment: the build waits a while for the full-quality originals of the pictures sent smaller
            'originals' => $this->originals(),
            // asked from the first message: replies, a discount, a problem and the delivery all reach the customer
            'push' => \Modules\AppBuilder\Services\BuilderPush::enabled() && ! $this->push_token ? route('builder.push', $this->resource) : null,
            'balance' => $this->hasBalanceDue() ? [
                'due' => number_format($this->balanceDue(), 2),
                'currency' => $this->currency,
                'pay_url' => route('builder.pay', $this->resource),
            ] : null,
            // a signed-in customer can pay the open price from their site wallet
            'wallet' => app(\Modules\AppBuilder\Services\WalletPayment::class)->offer($this->resource, $request->user()),
            // only an admin sees the button that marks the open price as paid
            'admin_paid_url' => $request->user()?->isAdmin() ? route('admin.builder.mark-paid', $this->resource) : null,
            'delivery' => $this->hasDelivery() ? $this->delivery() : null,
            'failed' => $this->status === BuilderProject::FAILED,
            // what the build machine did, as system lines: for the owner (an admin) only, and never for the customer
            ...($request->user()?->isAdmin() ? $this->ownerFeed() : []),
            'requests' => $this->requestList($request),
            // every price on the page is also shown in the customer's own money, at the rate the gateway charges
            'local_price' => app(\Modules\AppBuilder\Services\LocalPrice::class)->for($this->resource),
            'inspection' => $this->inspection($request),
            // the paperclip offers "a project of my own" while no paid build has started
            'bring_url' => app(\Modules\AppBuilder\Services\ProjectInspection::class)->canOffer($this->resource) ? route('builder.inspect', $this->resource) : null,
        ];
    }

    /** @return array{owner_events: list<array<string, mixed>>, owner_active: bool} */
    private function ownerFeed(): array
    {
        $feed = app(\Modules\AppBuilder\Services\OwnerFeed::class)->for($this->resource);

        return ['owner_events' => $feed['events'], 'owner_active' => $feed['active']];
    }

    /** A customer's own project: the inspection fee to pay, the inspection running, or failed. A done one shows as its report. */
    private function inspection(Request $request): ?array
    {
        $status = $this->inspection_status;
        if ($status !== \Modules\AppBuilder\Services\ProjectInspection::OFFER) {
            return null;
        }

        return [
            'status' => $status,
            'price' => number_format(\Modules\AppBuilder\Services\ProjectInspection::price(), 2),
            'currency' => $this->currency,
            'pay_url' => route('builder.inspect.pay', $this->resource),
            'admin_paid_url' => $request->user()?->isAdmin() ? route('admin.builder.inspect.mark-paid', $this->resource) : null,
        ];
    }

    /** The list beside the chat, once the project started and was paid: each change, its price or free, and its state. */
    private function requestList(Request $request): ?array
    {
        if (! $this->takesRequests() && ! $this->requests()->exists()) {
            return null;
        }

        return [
            'items' => $this->requests()->latest('id')->limit(50)->get()->map(fn (\Modules\AppBuilder\Models\BuilderRequest $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'kind' => $item->kind,
                'free' => $item->free,
                'amount' => number_format((float) $item->amount, 2, '.', ''),
                // paid or free, and the engineer reads it before starting
                'status' => $item->waitsForOwner() ? 'reviewing' : $item->status,
                // only the owner sees the way to the request's review on the admin page
                'review_url' => $request->user()?->isAdmin() && $item->waitsForOwner() ? route('admin.builder.show', $this->resource).'#request-'.$item->id : null,
                // only what the engineer has not started can be taken back
                'cancel_url' => in_array($item->status, [\Modules\AppBuilder\Models\BuilderRequest::UNPAID, \Modules\AppBuilder\Models\BuilderRequest::LOCKED, \Modules\AppBuilder\Models\BuilderRequest::READY], true)
                    ? route('builder.requests.cancel', [$this->resource, $item->id]) : null,
            ])->values(),
            'currency' => $this->currency,
            // fixes are free until this day; after it a fix is priced like new work
            'warranty' => $this->warranty_until ? [
                'until' => $this->warranty_until->timezone('Africa/Cairo')->translatedFormat('j F Y'),
                'active' => $this->isUnderWarranty(),
                // free new work in the first days: how many are left of how many; null once those days are over
                'changes' => $this->isUnderWarranty() && $this->freeChangesUntil()?->isFuture()
                    ? ['left' => $this->freeChangesLeft(), 'total' => (int) config('builder.free_changes'), 'pack' => $this->needsChangesPack() ? number_format($this->changesPackPrice(), 2, '.', '') : null] : null,
            ] : null,
            'pay_url' => route('builder.requests.pay', $this->resource),
            'admin_paid_url' => $request->user()?->isAdmin() ? route('admin.builder.requests.mark-paid', $this->resource) : null,
        ];
    }

    private function line(BuilderMessage $message): array
    {
        return [
            'id' => $message->id,
            'role' => $message->role,
            'text' => $message->content,
            'delivered_version' => $message->payload['delivered_version'] ?? null,
            'ideas' => $message->payload['ideas'] ?? [],
            // what was tried before this delivery, as a small table
            'checks' => $message->payload['checks'] ?? [],
            // the ready program this answer offered as the starting point, with its picture
            'starter' => app(\Modules\AppBuilder\Services\Starters::class)->card($message->payload['starter'] ?? null, app()->getLocale()),
            // the free designs this answer offered, as pictures the customer picks from
            'designs' => collect($message->payload['designs'] ?? [])->map(fn ($slug) => app(\Modules\AppBuilder\Services\Starters::class)->card($slug, app()->getLocale()))->filter()->values(),
            'files' => $this->fileNames($message),
            'images' => $this->images($message),
        ];
    }

    /**
     * A customer's own files under their message: a picture with its preview, any other file by name. Pictures a
     * shared link made are for Claude, not shown again.
     *
     * @return list<array{name: string, url: string|null}>
     */
    private function fileNames(BuilderMessage $message): array
    {
        if (in_array($message->role, self::PICTURE_ROLES, true)) {
            return [];
        }
        $looks = collect($message->payload['looks'] ?? []);
        $madeHere = $looks->pluck('full_id')->merge($looks->pluck('piece_ids')->flatten())->filter();

        return $message->attachments->reject(fn ($file) => $madeHere->contains($file->id))->map(fn ($file) => [
            'name' => $file->original_name,
            'url' => $file->isImage() ? route('builder.file', [$this->resource, $file->id]) : null,
        ])->values()->all();
    }

    /**
     * Only the build's own screenshots are shown as pictures. A shared link's page is photographed for Claude to
     * read, not for the customer, who already knows the page they sent.
     *
     * @return list<string>
     */
    private function images(BuilderMessage $message): array
    {
        // pictures of the work the chat chose to show under its answer (checked against this project when saved)
        if ($message->role === BuilderMessage::ASSISTANT) {
            return collect($message->payload['screenshots'] ?? [])->map(fn ($id) => route('builder.file', [$this->resource, (int) $id]))->values()->all();
        }
        if (! in_array($message->role, self::PICTURE_ROLES, true)) {
            return [];
        }

        return $message->attachments->filter->isImage()->pluck('id')
            ->map(fn ($id) => route('builder.file', [$this->resource, $id]))->values()->all();
    }

    private function quote(): array
    {
        return [
            'title' => $this->title,
            'amount' => number_format((float) $this->amount, 2),
            'currency' => $this->currency,
            'free' => (bool) $this->free_fix,
            // the estimate around the price; the customer pays the price now
            'range' => (float) $this->price_max > 0 ? [
                'from' => number_format(\Modules\AppBuilder\Services\PriceRange::around((float) $this->amount)['from'], 2),
                'to' => number_format((float) $this->price_max, 2),
            ] : null,
            'design_fee' => (float) $this->design_fee > 0 ? number_format((float) $this->design_fee, 2) : null,
            'shares' => array_values((array) config('builder.deposit_shares')),
            // offered once if the customer starts to leave; the page asks before it takes it
            'leave_offer' => app(\Modules\AppBuilder\Services\LeaveDiscount::class)->offerFor($this->resource),
            'discount_url' => route('builder.discount', $this->resource),
            'left_url' => route('builder.left', $this->resource),
            // the customer came back from the discount notification: show the offer at once
            'offer_now' => $this->leave_reminder_at !== null,
            'discount' => $this->leave_discount_at && (float) $this->leave_discount_usd > 0 && ! $this->free_fix ? [
                'percent' => $this->leave_discount_percent,
                'before' => number_format((float) $this->amount + (float) $this->leave_discount_usd, 2),
            ] : null,
            'pay_url' => route('builder.pay', $this->resource),
            'fix_url' => route('builder.fix', $this->resource),
            // an invited customer's first small program is free; nothing shows when any check fails
            'free_build' => app(\Modules\AppBuilder\Services\InvitedFreeBuild::class)->availableTo($this->resource, request()->user(), request()->ip(), request()->userAgent())
                ? ['url' => route('builder.free', $this->resource)] : null,
        ];
    }

    /**
     * The feasibility study: offered for its price next to an open quote, then being written, ready or failed once
     * bought. A bought study stays on the page whatever happens to the price.
     */
    private function study(): ?array
    {
        $study = app(\Modules\AppBuilder\Services\Study\FeasibilityStudy::class);
        $viewer = request()->user();
        if ($study->canBuy($this->resource)) {
            // everyone pays for it, signed in or not
            return [
                'status' => 'offer',
                'price' => number_format($study::price(), 2),
                'currency' => $this->currency,
                'pay_url' => route('builder.study.pay', $this->resource),
            ];
        }
        if ($this->study_status === null) {
            return null;
        }

        return [
            'status' => $this->study_status,
            'url' => $this->study_status === \Modules\AppBuilder\Services\Study\FeasibilityStudy::READY && $this->studyOpensFor($viewer) ? route('builder.study', $this->resource) : null,
            // what was paid for it, taken off the first price
            'credit' => (float) $this->study_paid > 0 ? number_format((float) $this->study_paid, 2) : null,
            'currency' => $this->currency,
        ];
    }

    /**
     * The build's phases in the customer's words: finished ones, the one being built now (the first not finished),
     * and the ones still to come.
     *
     * @return list<array{title: string, state: string}>
     */
    private function phases(): array
    {
        $items = $this->progress_phases['items'] ?? [];
        $now = array_search(false, array_column($items, 'done'), true);

        return array_map(fn (array $item, int $index) => [
            'title' => (string) $item['title'],
            'state' => $item['done'] ? 'done' : ($index === $now ? 'now' : 'next'),
        ], $items, array_keys($items));
    }

    private function progressLine(): string
    {
        $step = match (true) {
            // an import or a release is not a paid build: it says what it really does
            $this->job_kind === BuilderProject::JOB_IMPORT && $this->customer_project => 'inspecting',
            $this->job_kind === BuilderProject::JOB_IMPORT => 'importing',
            in_array($this->job_kind, [BuilderProject::JOB_RELEASE, BuilderProject::JOB_ROLLBACK], true) => 'releasing',
            $this->waitsForOwner() => 'owner_review',
            $this->status === BuilderProject::QUEUED => 'queued',
            $this->status === BuilderProject::DESIGNING => 'designing',
            default => $this->progress_step ?: 'started',
        };
        // the engineer's own plain line on the last finished part reads better than a step and a file name
        if ($this->status === BuilderProject::BUILDING && $this->progress_note) {
            return $this->progress_note;
        }

        return __('builder.steps.'.$step);
    }

    private function delivery(): array
    {
        $preview = $this->previewUrl();
        // an imported project's code goes to its GitHub repo and server, so there is nothing to download here
        $source = $this->hasBalanceDue() || $this->isOwnerImport() ? null : route('builder.download', $this->resource);
        $apk = $this->releaseUrl(DeliveryStore::APK_FILE);

        return [
            'version' => $this->version,
            // a server program (Laravel, WordPress) has no page to open here, only files and SETUP.md
            'preview_url' => $preview,
            'download_url' => $source,
            'apk_url' => $apk,
            'actions' => $this->deliveryActions($preview, $source, $apk),
        ];
    }

    /**
     * The buttons under the delivery, the main one first. A Windows program gets how to install, the file that runs
     * it at once, the optional installer, and the source code; other programs open, install the app, or download.
     *
     * @return list<array{label: string, url: string, main: bool}>
     */
    private function deliveryActions(?string $preview, ?string $source, ?string $apk): array
    {
        // what kind of program it is comes from its files, whether or not they are open yet
        $isWindows = app(DeliveryStore::class)->file($this->resource, DeliveryStore::WINDOWS_EXE_FILE) !== null;
        $buttons = $isWindows
            ? [
                'run_exe' => $this->releaseUrl(DeliveryStore::WINDOWS_EXE_FILE),
                'installer' => $this->releaseUrl(DeliveryStore::WINDOWS_SETUP_FILE),
                'how_to_install' => $preview,
                'source_code' => $source,
            ]
            : ['download_apk' => $apk, 'open_program' => $preview, 'download' => $source];

        return collect($buttons)->filter()->map(fn (string $url, string $key) => ['label' => __('builder.'.$key), 'url' => $url])
            ->values()->map(fn (array $button, int $index) => $button + ['main' => $index === 0])->all();
    }

    /** The live trial: the link and its password only while it is live, and only on this customer's page. */
    private function trial(): array
    {
        $trials = app(LiveTrials::class);
        $live = $trials->isLive($this->resource);

        return [
            'can_request' => $trials->canRequest($this->resource),
            'waiting' => $trials->isWaiting($this->resource),
            'failed' => $this->demo_status === LiveTrials::FAILED,
            'url' => $live ? $this->demo_url : null,
            'password' => $live ? $this->demo_password : null,
            'until' => $live ? $this->demo_expires_at?->timezone('Africa/Cairo')->format('H:i') : null,
            'request_url' => route('builder.trial', $this->resource),
        ];
    }

    /** A ready app file (Android app, Windows program or installer), once it is fully paid. */
    private function releaseUrl(string $path): ?string
    {
        if ($this->hasBalanceDue() || app(DeliveryStore::class)->file($this->resource, $path) === null) {
            return null;
        }

        return route('builder.preview', ['project' => $this->resource, 'path' => $path]);
    }

    private function previewUrl(): ?string
    {
        $store = app(DeliveryStore::class);
        $entry = collect([DeliveryStore::ENTRY_FILE, DeliveryStore::BUILT_ENTRY_FILE, DeliveryStore::APP_PREVIEW_FILE])->first(fn (string $path) => $store->file($this->resource, $path) !== null);

        return $entry ? route('builder.preview', ['project' => $this->resource, 'path' => $entry]) : null;
    }

    /** The last line is the customer's, sent with a link or a file, and its answer is still on its way (a few minutes at most). */
    private function isAnsweringAfterLook(): bool
    {
        $last = $this->messages->last();

        return $last instanceof BuilderMessage
            && $last->role === BuilderMessage::USER
            && ($last->payload['looks'] ?? []) !== []
            && $last->created_at?->gt(now()->subMinutes(self::ANSWER_MINUTES)) === true;
    }

    /** @return array{names: list<string>, url: string, skip_url: string, max_mb: int}|null */
    private function originals(): ?array
    {
        $originals = app(\Modules\AppBuilder\Services\OriginalFiles::class);
        if (! $originals->isWaiting($this->resource)) {
            return null;
        }

        return [
            'names' => $originals->previews($this->resource)->pluck('original_name')->values()->all(),
            'url' => route('builder.originals', $this->resource),
            'skip_url' => route('builder.originals.skip', $this->resource),
            'max_mb' => intdiv((int) config('builder.limits.original_file_kb'), 1024),
        ];
    }
}
