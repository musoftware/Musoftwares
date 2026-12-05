<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\CommunityComment;
use App\Models\CommunityPost;
use App\Models\User;
use App\Services\Community;
use App\Services\CommunityBot;
use App\Support\CommunityText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CommunityController extends Controller
{
    private const POSTS_A_DAY = 5;

    private const COMMENTS_A_DAY = 30;

    public function __construct(private readonly Community $community, private readonly CommunityBot $bot) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json($this->community->feed($user) + ['me' => $this->community->me($user)]);
    }

    public function join(Request $request): JsonResponse
    {
        $this->community->join($request->user());

        return response()->json(['me' => $this->community->me($request->user())]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->writer($request);
        $this->limit($user, CommunityPost::query(), self::POSTS_A_DAY);
        $post = CommunityPost::create(['user_id' => $user->id, 'body' => $this->body($request, 1000)]);
        $this->bot->afterPost($post);

        return response()->json($this->community->post($post->refresh(), $user), 201);
    }

    public function comments(Request $request, CommunityPost $post): JsonResponse
    {
        $this->seen($request, $post);

        return response()->json(['rows' => $this->community->comments($post, $request->user())]);
    }

    public function comment(Request $request, CommunityPost $post): JsonResponse
    {
        $user = $this->writer($request);
        $this->seen($request, $post);
        $this->limit($user, CommunityComment::query(), self::COMMENTS_A_DAY);
        $this->community->comment($post, $user, $this->body($request, 500));
        $this->bot->afterComment($post, $user);

        return response()->json(['rows' => $this->community->comments($post, $user)], 201);
    }

    public function like(Request $request, CommunityPost $post): JsonResponse
    {
        $user = $this->writer($request);
        $this->seen($request, $post);

        return response()->json($this->community->toggleLike($post, $user));
    }

    public function destroy(Request $request, CommunityPost $post): JsonResponse
    {
        return $this->remove($request, $post);
    }

    public function destroyComment(Request $request, CommunityComment $comment): JsonResponse
    {
        return $this->remove($request, $comment);
    }

    public function report(Request $request, CommunityPost $post): JsonResponse
    {
        $this->community->report($post, $request->user());

        return response()->json(['ok' => true]);
    }

    public function reportComment(Request $request, CommunityComment $comment): JsonResponse
    {
        $this->community->report($comment, $request->user());

        return response()->json(['ok' => true]);
    }

    public function block(Request $request, User $user): JsonResponse
    {
        abort_if($user->id === $request->user()->id || $user->isAdmin(), 422);
        $this->community->block($request->user(), $user);

        return response()->json(['ok' => true]);
    }

    public function unblockAll(Request $request): JsonResponse
    {
        $this->community->unblockAll($request->user());

        return response()->json(['ok' => true]);
    }

    /** Admin only (see the route). */
    public function ban(User $user): JsonResponse
    {
        abort_if($user->isAdmin(), 422);
        $this->community->ban($user);

        return response()->json(['ok' => true]);
    }

    /** Admin only (see the route): the verified mark beside a member's name, on or off. */
    public function verify(User $user): JsonResponse
    {
        $user->forceFill(['community_verified' => ! $user->community_verified])->saveQuietly();

        return response()->json(['verified' => $user->community_verified]);
    }

    /** Admin only (see the route). */
    public function restore(CommunityPost $post): JsonResponse
    {
        $this->community->restore($post);

        return response()->json(['ok' => true]);
    }

    private function remove(Request $request, CommunityPost|CommunityComment $item): JsonResponse
    {
        abort_unless((int) $item->user_id === (int) $request->user()->id || $request->user()->isAdmin(), 403);
        $this->community->delete($item);

        return response()->json(['ok' => true]);
    }

    /** Writing needs a joined member who was not stopped. */
    private function writer(Request $request): User
    {
        $user = $request->user();
        abort_if($user->community_banned_at !== null, 403, __('community.banned'));
        abort_if($user->community_joined_at === null, 403, __('community.join_first'));

        return $user;
    }

    private function seen(Request $request, CommunityPost $post): void
    {
        $user = $request->user();
        abort_if($post->hidden_at !== null && (int) $post->user_id !== (int) $user->id && ! $user->isAdmin(), 404);
    }

    /** Deleted ones count too, so deleting does not open the door again. */
    private function limit(User $user, Builder $items, int $perDay): void
    {
        $today = $items->withoutGlobalScopes()->where('user_id', $user->id)->where('created_at', '>=', now()->subDay());
        if (! $user->isAdmin() && $today->count() >= $perDay) {
            throw ValidationException::withMessages(['body' => __('community.too_many')]);
        }
    }

    private function body(Request $request, int $max): string
    {
        $body = trim((string) $request->validate(['body' => ['required', 'string', 'min:2', "max:{$max}"]])['body']);
        $problem = $request->user()->isAdmin() ? null : CommunityText::problem($body);
        if ($problem) {
            throw ValidationException::withMessages(['body' => __($problem)]);
        }

        return $body;
    }
}
