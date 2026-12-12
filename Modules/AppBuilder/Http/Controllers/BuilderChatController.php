<?php

namespace Modules\AppBuilder\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Modules\AppBuilder\Http\Requests\SendMessageRequest;
use Modules\AppBuilder\Http\Resources\ProjectStateResource;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\Chat\ChatLimitReached;
use Modules\AppBuilder\Services\Chat\ChatUnavailable;
use Modules\AppBuilder\Models\BuilderMessage;
use Modules\AppBuilder\Services\AttachmentStore;
use Modules\AppBuilder\Services\BuildQuestions;
use Modules\AppBuilder\Services\Chat\ProjectChat;

class BuilderChatController extends Controller
{
    use OpensChat;

    public function __construct(
        private readonly ProjectChat $chat,
        private readonly BuildQuestions $questions,
        private readonly AttachmentStore $attachments,
    ) {}

    /** The start page: how it works, a way to reach a programmer, and the signed-in customer's own projects. */
    public function index(\Illuminate\Http\Request $request): View
    {
        return view('appbuilder::chat', [
            'state' => null,
            'push' => \Modules\AppBuilder\Services\BuilderPush::webConfig(),
            'projects' => $this->ownProjects($request),
        ]);
    }

    public function show(\Illuminate\Http\Request $request, BuilderProject $project): View
    {
        // whoever has the link and is signed in keeps the project in their account; an admin only looks at it
        if ($request->user() && ! $request->user()->isAdmin() && $project->user_id === null) {
            $project->update(['user_id' => $request->user()->id]);
        }

        $this->speakCustomerLanguage($project);

        return view('appbuilder::chat', [
            'state' => $this->stateOf($project),
            'push' => \Modules\AppBuilder\Services\BuilderPush::webConfig(),
            'projects' => $this->ownProjects($request),
            // the owner who opens a customer's chat is shown the way to their own page; nobody else is
            'ownerLinks' => $request->user()?->isAdmin() ? ['page' => route('admin.builder.show', $project), 'staging' => $project->staging_url] : null,
        ]);
    }

    /** Buttons and notes follow the language the customer writes in; a chat with no message yet keeps the site's. */
    private function speakCustomerLanguage(BuilderProject $project): void
    {
        if ($project->messages()->where('role', BuilderMessage::USER)->exists()) {
            app()->setLocale($project->customerLanguage());
        }
    }

    /** A screenshot the build sent to this chat; only images that belong to this project. */
    public function file(BuilderProject $project, \Modules\AppBuilder\Models\BuilderAttachment $attachment): \Illuminate\Http\Response
    {
        abort_unless($attachment->project_id === $project->id && $attachment->isImage(), 404);
        $data = $this->attachments->contents($attachment);
        abort_if($data === null, 404);

        return response($data, 200, [
            'Content-Type' => $attachment->mime,
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** The signed-in customer's chats for the side list, newest first. @return list<array{uuid: string, title: string, status: string, url: string}> */
    private function ownProjects(\Illuminate\Http\Request $request): array
    {
        if (! $request->user()) {
            return [];
        }

        return BuilderProject::where('user_id', $request->user()->id)->whereNull('customer_deleted_at')->latest('updated_at')->limit(30)->get()
            ->map(fn (BuilderProject $project) => [
                'uuid' => $project->uuid,
                'title' => $project->title ?: __('builder.untitled'),
                'status' => __('builder.status_labels.'.$project->status),
                'url' => route('builder.show', $project),
                // a chat with nothing paid can be deleted by its customer (it is only hidden: the owner still has it)
                'delete_url' => $project->deletableByCustomer() ? route('builder.forget', $project) : null,
            ])->all();
    }

    /** The customer deletes an unpaid chat: it disappears for them, nothing more is sent to them, the owner keeps it. */
    public function forget(\Illuminate\Http\Request $request, BuilderProject $project): \Illuminate\Http\RedirectResponse
    {
        abort_unless($request->user() && $request->user()->id === $project->user_id, 404);
        abort_unless($project->deletableByCustomer(), 409, __('builder.delete_chat_paid'));
        $project->update(['customer_deleted_at' => now()]);

        return redirect()->route('builder.index');
    }

    public function state(BuilderProject $project, \Modules\AppBuilder\Services\LinkLooks $looks): JsonResponse
    {
        // the browser took too long with a shared link: the chat answers with what this server could read
        if ($looks->finishLate($project)) {
            $this->chat->continueAfterLook($project);
        }
        // the walk through a site to copy ran out of time: the chat goes on without it
        $lateTour = app(\Modules\AppBuilder\Services\SiteTours::class)->finishLate($project);
        if ($lateTour !== null) {
            $this->chat->continueAfterTour($lateTour);
        }
        $this->speakCustomerLanguage($project);

        return response()->json($this->stateOf($project));
    }

    /** The customer took the discount offered as they were leaving the price. */
    public function discount(BuilderProject $project, \Modules\AppBuilder\Services\LeaveDiscount $discount): JsonResponse
    {
        if (! $discount->take($project)) {
            return $this->refuse('builder.errors.no_discount', 409);
        }

        return response()->json($this->stateOf($project->refresh()));
    }

    /** The full-quality design pictures and PDFs, uploaded after payment for the build. */
    public function originals(\Illuminate\Http\Request $request, BuilderProject $project, \Modules\AppBuilder\Services\OriginalFiles $originals): JsonResponse
    {
        if (! $originals->isWaiting($project)) {
            return $this->refuse('builder.errors.no_originals', 409);
        }
        $limits = config('builder.limits');
        $request->validate([
            'files' => ['required', 'array', 'max:'.(int) $limits['original_files']],
            'files.*' => ['file', 'max:'.(int) $limits['original_file_kb'], function (string $attribute, mixed $file, \Closure $fail): void {
                $type = \Modules\AppBuilder\Services\ChatFileTypes::of($file);
                if ($type === null || \Modules\AppBuilder\Services\ChatFileTypes::isReadByWorker($type)) {
                    $fail(__('builder.originals.type'));
                }
            }],
        ]);
        $originals->store($project, array_values($request->file('files', [])));

        return response()->json($this->stateOf($project->refresh()));
    }

    /** The customer goes on with the pictures they already sent; the build starts now. */
    public function skipOriginals(BuilderProject $project, \Modules\AppBuilder\Services\OriginalFiles $originals): JsonResponse
    {
        $originals->stopWaiting($project);

        return response()->json($this->stateOf($project->refresh()));
    }

    /** The page was closed with the price open (sent by the browser as it leaves, so no answer is read). */
    public function left(BuilderProject $project, \Modules\AppBuilder\Services\LeaveDiscount $discount): \Illuminate\Http\Response
    {
        $discount->markLeft($project);

        return response()->noContent();
    }

    /** The first message opens the chat, so visitors who only look never create a project. */
    public function start(SendMessageRequest $request): JsonResponse
    {
        try {
            $project = $this->openChat($request);
        } catch (\Modules\AppBuilder\Services\Chat\ChatBanned) {
            return $this->refuse('builder.errors.banned', 403);
        } catch (ChatLimitReached) {
            return $this->refuse('builder.errors.limit', 429);
        }

        return $this->send($request, $project);
    }

    public function send(SendMessageRequest $request, BuilderProject $project): JsonResponse
    {
        if (! $project->isOpenForChat()) {
            return $this->refuse('builder.errors.busy', 409);
        }
        if ($project->isWaitingForAnswer()) {
            return $this->answerTheBuild($request, $project);
        }
        if ($project->awaiting_look) {
            return $this->refuse('builder.errors.looking', 409);
        }
        if ($project->hasBalanceDue() && $project->hasDelivery()) {
            return $this->refuse('builder.errors.balance_due', 409);
        }

        try {
            $this->chat->send($project, $request->text(), $request->uploads(), $request->previewNames());
        } catch (\Modules\AppBuilder\Services\Chat\SignInNeeded) {
            // signing in (the link at the top of the page) brings the customer back here, and the chat goes on
            return $this->refuse('builder.errors.sign_in', 403);
        } catch (\Modules\AppBuilder\Services\Chat\ChatBanned) {
            return $this->refuse('builder.errors.banned', 403);
        } catch (ChatLimitReached) {
            return $this->refuse('builder.errors.limit', 429);
        } catch (ChatUnavailable) {
            return $this->refuse('builder.errors.unavailable', 503);
        }

        return response()->json($this->stateOf($project->refresh()));
    }

    /** The feasibility study as a printable page; the browser saves it as a PDF with Arabic shaped correctly. */
    public function study(BuilderProject $project): View
    {
        abort_unless($project->study_status === \Modules\AppBuilder\Services\Study\FeasibilityStudy::READY && $project->studyOpensFor(request()->user()), 404);

        return view('appbuilder::study', ['project' => $project]);
    }

    /** The customer allowed notifications: their browser's token is kept with the project. */
    public function push(\Illuminate\Http\Request $request, BuilderProject $project, \Modules\AppBuilder\Services\BuilderPush $push): JsonResponse
    {
        $push->register($project, (string) $request->validate(['token' => ['required', 'string', 'max:500']])['token']);

        return response()->json(['ok' => true]);
    }

    /** The build asked something; this line goes to the engineer, not to the chat. */
    private function answerTheBuild(SendMessageRequest $request, BuilderProject $project): JsonResponse
    {
        $answer = $this->questions->answer($project, $request->text(), BuilderMessage::USER);
        $this->attachments->attach($answer, $request->uploads());

        return response()->json($this->stateOf($project->refresh()));
    }

    private function stateOf(BuilderProject $project): array
    {
        return (new ProjectStateResource($project->load('messages.attachments')))->resolve();
    }

    private function refuse(string $key, int $status): JsonResponse
    {
        return response()->json(['message' => __($key)], $status);
    }
}
