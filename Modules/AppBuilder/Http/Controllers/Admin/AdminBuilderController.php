<?php

namespace Modules\AppBuilder\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Modules\AppBuilder\Http\Resources\ProjectStateResource;
use Modules\AppBuilder\Models\BuilderAttachment;
use Modules\AppBuilder\Models\BuilderMessage;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Models\BuilderRequest;
use Modules\AppBuilder\Models\BuilderSecret;
use Modules\AppBuilder\Services\AdminChats;
use Modules\AppBuilder\Services\AdminChatViews;
use Modules\AppBuilder\Services\BuildCostHistory;
use Modules\AppBuilder\Services\BuildQuestions;
use Modules\AppBuilder\Services\Chat\ProjectChat;
use Modules\AppBuilder\Services\ChatBans;
use Modules\AppBuilder\Services\DeliveryStats;
use Modules\AppBuilder\Services\JobQueue;
use Modules\AppBuilder\Services\ProjectPayment;
use Modules\AppBuilder\Services\ProjectRequests;
use Modules\AppBuilder\Services\ProjectSecrets;
use Modules\AppBuilder\Services\RequestStages;
use Modules\AppBuilder\Services\WorkerActivity;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The owner's view of the AI builder: every chat, what it cost, and a way to step in when the customer or the
 * AI is stuck, by writing as the team or adding an access detail (SSH, FTP, a key).
 */
class AdminBuilderController extends Controller
{
    private const PER_PAGE = 30;

    /** Messages people wrote: the customer, the AI and the team (not build progress or tour lines). */
    private const TALK_ROLES = [BuilderMessage::USER, BuilderMessage::ASSISTANT, BuilderMessage::TEAM];

    /** When a chat last had a real message, or when it started if it has none. */
    private const ACTIVE_AT = 'coalesce((select max(m.created_at) from builder_messages m where m.project_id = builder_projects.id and m.role in (?, ?, ?)), builder_projects.created_at)';

    public function __construct(
        private readonly ProjectSecrets $secrets,
        private readonly BuildQuestions $questions,
        private readonly AdminChatViews $views,
    ) {}

    public function index(Request $request): Response
    {
        $chats = app(AdminChats::class);
        $tab = in_array($request->query('tab'), $chats::TABS, true) ? (string) $request->query('tab') : 'customers';
        $projects = $chats->tab(BuilderProject::query(), $tab)
            ->with(['user', 'referrer'])
            ->when($request->boolean('waiting'), fn ($query) => $query->where('awaiting_answer', true))
            ->select(['id', 'uuid', 'title', 'status', 'awaiting_answer', 'amount', 'paid_total', 'currency', 'build_cost_usd', 'chat_input_tokens', 'chat_output_tokens', 'client_name', 'ip', 'country', 'user_agent', 'user_id', 'referrer_user_id', 'created_at', 'updated_at', 'customer_deleted_at'])
            ->addSelect(['last_customer_at' => BuilderMessage::select('created_at')->whereColumn('project_id', 'builder_projects.id')->where('role', BuilderMessage::USER)->latest('id')->limit(1)])
            // newest conversation first, by its last real message: updated_at also moves when nobody wrote anything
            ->selectRaw(self::ACTIVE_AT.' as active_at', self::TALK_ROLES)
            ->orderByRaw(self::ACTIVE_AT.' desc', self::TALK_ROLES)
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();
        $seen = $this->views->seenTimes((int) $request->user()->id, $projects->pluck('id')->all());
        $projects->through(fn (BuilderProject $project) => $this->listRow($project, $seen[$project->id] ?? null));

        return Inertia::render('Admin/Builder/Index', [
            'projects' => $projects,
            'today' => now('Africa/Cairo')->toDateString(),
            'waitingOnly' => $request->boolean('waiting'),
            'tab' => $tab,
            'tabCounts' => $chats->counts(),
            'learning' => app(BuildCostHistory::class)->summary(),
            'deliveryStats' => app(DeliveryStats::class)->summary(),
            'defaultFactor' => (float) config('builder.pricing.work_factor'),
        ]);
    }

    /** One chat in the list; is_new when the customer wrote after this admin last opened it. */
    private function listRow(BuilderProject $project, ?CarbonInterface $seenAt): array
    {
        $lastCustomerAt = $project->last_customer_at ? Carbon::parse($project->last_customer_at) : null;

        return $project->only(['id', 'uuid', 'title', 'status', 'awaiting_answer', 'amount', 'paid_total', 'currency', 'build_cost_usd', 'client_name']) + [
            'active_at' => Carbon::parse($project->active_at)->timezone('Africa/Cairo')->toDateTimeString(),
            'is_new' => $this->views->isNew($lastCustomerAt, $seenAt),
            'chat_cost_usd' => $project->chatCostUsd(),
            'visitor' => $this->visitor($project),
        ];
    }

    public function show(Request $request, BuilderProject $project): Response
    {
        $this->views->markSeen((int) $request->user()->id, (int) $project->id);
        $project->load(['messages.attachments', 'user', 'referrer']);

        return Inertia::render('Admin/Builder/Show', [
            'project' => $project->only(['uuid', 'title', 'status', 'design_fee', 'design_url', 'awaiting_answer', 'amount', 'leave_discount_percent', 'leave_discount_usd', 'paid_total', 'quote_paid', 'price_max', 'currency', 'build_cost_usd', 'budget_usd', 'build_model', 'price_scope', 'client_name', 'client_email', 'client_whatsapp', 'spec', 'error', 'version'])
                + ['chat_cost_usd' => $project->chatCostUsd(), 'visitor' => $this->visitor($project), 'waits_for_owner' => $project->waitsForOwner(), 'chat_banned' => app(ChatBans::class)->isBanned($project->user_id, $project->ip)],
            'messages' => $project->messages->map(fn (BuilderMessage $message) => [
                'id' => $message->id,
                'role' => $message->role,
                'text' => $message->content,
                'question' => (bool) ($message->payload['question'] ?? false),
                'files' => $message->attachments->map(fn ($file) => ['name' => $file->original_name, 'url' => route('admin.builder.file', [$project, $file->id])])->values(),
                'at' => $message->created_at?->toDateTimeString(),
            ])->values(),
            'secrets' => $this->secrets->listing($project),
            'chatUrl' => route('builder.show', $project),
            'import' => $this->importState($project),
            'requests' => $this->requestsToReview($project),
            'workerEvents' => fn () => app(WorkerActivity::class)->forAdmin($project),
            // what the owner did on this project, from the admin pages and the Telegram buttons
            'ownerActions' => fn () => app(\Modules\AppBuilder\Services\OwnerActions::class)->forAdmin($project),
            'outsideWork' => $project->isOutsideWork(),
            'outside' => app(\Modules\AppBuilder\Services\IntakeRequests::class)->forAdmin($project),
            // WhatsApp and Telegram (Instinct) live on the build PC: what it reported, and the owner's changes waiting for it
            'channels' => $project->isOwnerImport() ? app(\Modules\AppBuilder\Services\ChannelLink::class)->forAdmin() : null,
            // the owner's work files: the requests grouped by the part of the program, each with its whole timeline
            'works' => $project->isOwnerImport() ? app(\Modules\AppBuilder\Services\WorkFiles::class)->forAdmin($project, app(\Modules\AppBuilder\Services\OwnerFeed::class), app(\Modules\AppBuilder\Services\IntakeRequests::class)) : [],
        ]);
    }

    /** Every request with exactly what the engineer will read, newest first; the owner approves the open ones. */
    private function requestsToReview(BuilderProject $project): array
    {
        if (! $project->requests()->exists()) {
            return [];
        }
        $stages = new RequestStages($project);

        // a payment that opens more free changes is not work: nothing for the owner to review
        return $project->requests()->where('kind', '!=', BuilderRequest::PACK)->latest('id')->limit(30)->get()->map(fn (BuilderRequest $item) => [
            'id' => $item->id,
            'title' => $item->title,
            'kind' => $item->kind,
            'status' => $item->status,
            'free' => $item->free,
            'amount' => (float) $item->amount,
            'paid' => $item->paid_at !== null,
            'model' => $item->model,
            'spec' => $item->spec,
            'customer_words' => $item->customer_words,
            'approved' => $item->isApproved(),
            // a delivered change of an imported project can be undone from here
            'can_rollback' => $project->isOwnerImport() && $item->canRollBack(),
            'rolling_back' => $item->rollback_asked_at !== null,
            'rolled_back' => $item->rolled_back_at !== null,
            'version' => $item->built_in_version,
            'stages' => $stages->of($item),
            'open' => in_array($item->status, [BuilderRequest::UNPAID, BuilderRequest::READY], true),
            'at' => $item->created_at?->timezone('Africa/Cairo')->toDateTimeString(),
        ])->values()->all();
    }

    /** An imported project's release rule, what waits to go out, and the last pull request. */
    private function importState(BuilderProject $project): ?array
    {
        if (! $project->isOwnerImport()) {
            return null;
        }

        return [
            'github_repo' => $project->github_repo,
            'release_mode' => $project->release_mode,
            'release_after_changes' => $project->release_after_changes,
            'release_quiet_minutes' => $project->release_quiet_minutes,
            'deploy_enabled' => $project->deploy_enabled,
            'own_work' => $project->own_work,
            // the last "publish to production" of the whole project and where it stands
            'production' => ['status' => $project->production_status, 'note' => $project->production_note, 'requested_at' => $project->production_requested_at?->toIso8601String(), 'finished_at' => $project->production_finished_at?->toIso8601String()],
            'intake_pre_approved' => $project->intake_pre_approved,
            'staging_url' => $project->staging_url,
            'has_customer_account' => $project->hasCustomerAccount(),
            // the build deploys by itself only with a way into the server among the access details
            'server_access' => $project->secrets()->whereIn('name', ['ssh_host', 'ftp_host'])->exists(),
            'version' => (int) $project->version,
            'released_version' => (int) $project->released_version,
            'imported_at' => $project->imported_at?->timezone('Africa/Cairo')->toDateTimeString(),
            'released_at' => $project->released_at?->timezone('Africa/Cairo')->toDateTimeString(),
            'changes_waiting' => $project->changesWaiting(),
            'pull_request_url' => $project->pull_request_url,
            'can_release' => $project->status === BuilderProject::READY,
        ];
    }

    /** Who started the chat: the signed-in account if any, the address and device, and whose link they came from. */
    private function visitor(BuilderProject $project): array
    {
        return [
            'ip' => $project->ip,
            'country' => $project->country,
            'user_agent' => $project->user_agent,
            'started_at' => $project->created_at?->timezone('Africa/Cairo')->toDateTimeString(),
            'user' => $this->person($project->user),
            'referrer' => $this->person($project->referrer),
        ];
    }

    /** @return array{id: int, name: string, email: string|null, phone: string|null, url: string}|null */
    private function person(?User $user): ?array
    {
        if ($user === null) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => (string) $user->name,
            'email' => $user->email,
            'phone' => $user->mobile_1 ?: $user->whatsapp_number ?: $user->phone ?: null,
            'url' => route('admin.users.show', $user->id),
        ];
    }

    /** A line from the team. While the build waits it is the answer; otherwise the chat reads it now, and work it asks for starts. */
    public function message(Request $request, BuilderProject $project): RedirectResponse
    {
        $text = trim((string) $request->validate(['text' => ['required', 'string', 'max:3000']])['text']);
        // the owner stepped into a build: that delivery does not count as done without a person
        if (in_array($project->status, [BuilderProject::QUEUED, BuilderProject::BUILDING, BuilderProject::FAILED], true)) {
            $project->update(['owner_touched' => true]);
        }

        $project->isWaitingForAnswer()
            ? $this->questions->answer($project, $text, BuilderMessage::TEAM)
            : app(ProjectChat::class)->fromTeam($project, $text);

        return back()->with('success', __('builder.admin.sent'));
    }

    /** The designer's work is ready: the link to the design starts the build of a project that waits for it. */
    public function design(Request $request, BuilderProject $project): RedirectResponse
    {
        $url = $request->validate(['design_url' => ['required', 'url:https', 'max:500']])['design_url'];
        $project->update(['design_url' => $url]);
        if ($project->status === BuilderProject::DESIGNING) {
            $project->update(['status' => BuilderProject::QUEUED, 'attempts' => 0]);
        }

        return back()->with('success', __('builder.admin.design_saved'));
    }

    /** A paid build that failed goes back to the worker, keeping the work already done. */
    public function retry(BuilderProject $project): RedirectResponse
    {
        abort_unless($project->status === BuilderProject::FAILED, 409);
        $project->update(['owner_touched' => true]);
        app(JobQueue::class)->requeue($project);

        return back()->with('success', __('builder.admin.retried'));
    }

    /** The owner marks the open price as paid, from the customer's chat page; the build starts as after a real payment. */
    public function markPaid(Request $request, BuilderProject $project, ProjectPayment $payment): JsonResponse
    {
        if (! $payment->markPaidByAdmin($project, (int) $request->user()->id)) {
            return response()->json(['message' => __('builder.errors.no_quote')], 409);
        }

        return response()->json(new ProjectStateResource($project->refresh()->load('messages.attachments')));
    }

    /** The owner marks the requests ticked in the customer's list as paid (paid by hand, or a test). */
    public function markRequestsPaid(Request $request, BuilderProject $project, ProjectRequests $requests): JsonResponse
    {
        $ids = array_map('intval', explode(',', (string) $request->validate(['ids' => ['required', 'string', 'max:200', 'regex:/^\d+(,\d+)*$/']])['ids']));
        if ($requests->markPaid($project, $ids, ProjectPayment::ADMIN_REFERENCE.$request->user()->id.'-'.now()->timestamp) === 0) {
            return response()->json(['message' => __('builder.errors.no_requests')], 409);
        }

        return response()->json(new ProjectStateResource($project->refresh()->load('messages.attachments')));
    }

    /** The work turned out bigger: ask the customer for more, up to the top of the range they saw. */
    public function extra(Request $request, BuilderProject $project, ProjectPayment $payment): RedirectResponse
    {
        $extra = (float) $request->validate(['amount' => ['required', 'numeric', 'min:1', 'max:100000']])['amount'];
        abort_if($payment->askForMore($project, $extra) <= 0, 409);

        return back()->with('success', __('builder.admin.extra_asked'));
    }

    /** The owner closes this visitor's chat, or opens it again after the chat closed it. */
    public function chatBan(Request $request, BuilderProject $project, ChatBans $bans): RedirectResponse
    {
        $request->validate(['banned' => ['required', 'boolean']])['banned'] ? $bans->ban($project) : $bans->lift($project);

        return back()->with('success', __('builder.admin.secret_saved'));
    }

    public function storeSecret(Request $request, BuilderProject $project): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', 'regex:/^[a-zA-Z][a-zA-Z0-9_ ]*$/'],
            'value' => ['required', 'string', 'max:10000'],
        ]);
        $this->secrets->save($project, [$data], BuilderSecret::FROM_TEAM);

        return back()->with('success', __('builder.admin.secret_saved'));
    }

    public function destroySecret(BuilderProject $project, BuilderSecret $secret): RedirectResponse
    {
        abort_unless($secret->project_id === $project->id, 404);
        $secret->delete();

        return back()->with('success', __('builder.admin.secret_removed'));
    }

    /** The file as the customer sent it, under its own name; a picture or a PDF opens in the browser. */
    public function file(BuilderProject $project, int $attachment): StreamedResponse
    {
        $file = $project->attachments()->findOrFail($attachment);
        abort_unless(Storage::disk('local')->exists($file->path), 404);
        $inline = $file->isImage() || $file->mime === BuilderAttachment::PDF;

        return Storage::disk('local')->response($file->path, $file->original_name, ['Content-Type' => $file->mime], $inline ? 'inline' : 'attachment');
    }
}
