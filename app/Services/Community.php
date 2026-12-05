<?php

namespace App\Services;

use App\Helpers\FcmHelper;
use App\Models\CommunityComment;
use App\Models\CommunityPost;
use App\Models\DeviceToken;
use App\Models\User;
use App\Support\CommunityShareLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** The clients' community: everyone who joined sees the same posts, under first names, level badges and the bot/verified marks. */
class Community
{
    private const PER_PAGE = 20;

    /** This many different people reporting something hides it until the admin looks. */
    private const REPORTS_TO_HIDE = 3;

    /** @var array<int, array<string, mixed>> authors repeat on one page */
    private array $authors = [];

    public function __construct(private readonly BadgeCardService $badges) {}

    /** @return array<string, mixed> */
    public function me(User $user): array
    {
        return $this->author($user) + [
            'joined' => $user->community_joined_at !== null,
            'banned' => $user->community_banned_at !== null,
            'moderator' => $user->isAdmin(),
        ];
    }

    public function join(User $user): void
    {
        $user->forceFill(['community_joined_at' => $user->community_joined_at ?? now()])->saveQuietly();
    }

    /** @return array{rows: Collection<int, array<string, mixed>>, next: string|null} */
    public function feed(User $viewer): array
    {
        $page = $this->visible(CommunityPost::query(), $viewer)->with('author.loyaltyTier')->latest('id')->cursorPaginate(self::PER_PAGE);
        $liked = DB::table('community_likes')->where('user_id', $viewer->id)
            ->whereIn('community_post_id', collect($page->items())->pluck('id'))->pluck('community_post_id')->flip();

        return [
            'rows' => collect($page->items())->map(fn (CommunityPost $post) => $this->post($post, $viewer, $liked->has($post->id))),
            'next' => $page->nextCursor()?->encode(),
        ];
    }

    /** @return array<string, mixed> */
    public function post(CommunityPost $post, User $viewer, bool $liked = false): array
    {
        return $this->entry($post, $viewer) + [
            'likes' => $post->likes_count,
            'comments' => $post->comments_count,
            'liked' => $liked,
            'share_url' => $post->hidden_at === null ? CommunityShareLink::for($post) : null,
        ];
    }

    /** @return Collection<int, array<string, mixed>> the newest hundred, oldest first */
    public function comments(CommunityPost $post, User $viewer): Collection
    {
        return $this->visible(CommunityComment::query()->where('community_post_id', $post->id), $viewer)
            ->with('author.loyaltyTier')->latest('id')->limit(100)->get()
            ->reverse()->values()->map(fn (CommunityComment $comment) => $this->entry($comment, $viewer));
    }

    public function comment(CommunityPost $post, User $author, string $body): void
    {
        $post->comments()->create(['user_id' => $author->id, 'body' => $body]);
        $post->increment('comments_count');
        $this->tellAuthor($post, $author);
    }

    /** @return array{liked: bool, likes: int} */
    public function toggleLike(CommunityPost $post, User $user): array
    {
        return DB::transaction(function () use ($post, $user) {
            $key = ['community_post_id' => $post->id, 'user_id' => $user->id];
            $removed = DB::table('community_likes')->where($key)->delete() > 0;
            if (! $removed) {
                DB::table('community_likes')->insertOrIgnore($key);
            }
            $likes = DB::table('community_likes')->where('community_post_id', $post->id)->count();
            $post->forceFill(['likes_count' => $likes])->saveQuietly();

            return ['liked' => ! $removed, 'likes' => $likes];
        });
    }

    public function delete(CommunityPost|CommunityComment $item): void
    {
        $item->delete();
        if ($item instanceof CommunityComment) {
            CommunityPost::whereKey($item->community_post_id)->decrement('comments_count');
        }
    }

    public function report(CommunityPost|CommunityComment $item, User $reporter): void
    {
        $key = ['kind' => $item instanceof CommunityPost ? 'post' : 'comment', 'item_id' => $item->id];
        DB::table('community_reports')->insertOrIgnore($key + ['user_id' => $reporter->id, 'created_at' => now(), 'updated_at' => now()]);
        // the admin's own report is enough
        if ($reporter->isAdmin() || DB::table('community_reports')->where($key)->count() >= self::REPORTS_TO_HIDE) {
            $item->forceFill(['hidden_at' => $item->hidden_at ?? now()])->saveQuietly();
        }
    }

    /** The admin looked and it is fine: it shows again and its reports are cleared. */
    public function restore(CommunityPost $post): void
    {
        DB::table('community_reports')->where(['kind' => 'post', 'item_id' => $post->id])->delete();
        $post->forceFill(['hidden_at' => null])->saveQuietly();
    }

    public function block(User $user, User $other): void
    {
        DB::table('community_blocks')->insertOrIgnore(['user_id' => $user->id, 'blocked_user_id' => $other->id]);
    }

    public function unblockAll(User $user): void
    {
        DB::table('community_blocks')->where('user_id', $user->id)->delete();
    }

    /** Stops a client from writing and takes their posts down. The rest of the account is not touched. */
    public function ban(User $user): void
    {
        $user->forceFill(['community_banned_at' => now()])->saveQuietly();
        CommunityPost::where('user_id', $user->id)->update(['hidden_at' => now()]);
        CommunityComment::where('user_id', $user->id)->update(['hidden_at' => now()]);
    }

    /**
     * Hidden things show only to their writer and the admin; people the viewer blocked do not show at all.
     *
     * @template TModel of CommunityPost|CommunityComment
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    private function visible(Builder $query, User $viewer): Builder
    {
        $blocked = DB::table('community_blocks')->where('user_id', $viewer->id)->select('blocked_user_id');
        $query->whereNotIn('user_id', $blocked);
        if (! $viewer->isAdmin()) {
            $query->where(fn ($own) => $own->whereNull('hidden_at')->orWhere('user_id', $viewer->id));
        }

        return $query;
    }

    /** @return array<string, mixed> */
    private function entry(CommunityPost|CommunityComment $item, User $viewer): array
    {
        return [
            'id' => $item->id,
            'body' => $item->body,
            'author' => $this->author($item->author),
            'mine' => (int) $item->user_id === (int) $viewer->id,
            'hidden' => $item->hidden_at !== null,
            'date' => $item->created_at->toIso8601String(),
        ];
    }

    /**
     * Only the first name leaves the server: no email, phone or full name.
     * [badges] holds the keys of the small icons beside the name: 'bot' and 'verified'.
     *
     * @return array<string, mixed>
     */
    public function author(User $user): array
    {
        $team = $user->isAdmin();

        return $this->authors[$user->id] ??= [
            'id' => $user->id,
            'name' => $this->shownName($user, $team),
            'team' => $team,
            'bot' => (bool) $user->community_bot,
            'badges' => array_keys(array_filter(['bot' => $user->community_bot, 'verified' => $team || $user->community_bot || $user->community_verified])),
            'avatar' => $user->community_bot ? asset(CommunityBot::AVATAR) : null,
            'badge' => $this->badges->badgeOf($user),
        ];
    }

    /** The team shows as the company and the AI member under its full name; everyone else by first name. */
    private function shownName(User $user, bool $team): string
    {
        return match (true) {
            $team => 'Musoftwares',
            (bool) $user->community_bot => (string) $user->name,
            default => explode(' ', trim((string) $user->name))[0] ?: '-',
        };
    }

    private function tellAuthor(CommunityPost $post, User $commenter): void
    {
        $tokens = (int) $post->user_id === (int) $commenter->id ? [] : DeviceToken::where('user_id', $post->user_id)->pluck('token')->all();
        if ($tokens === []) {
            return;
        }
        $locale = $post->author->lang === 'en' ? 'en' : 'ar';
        FcmHelper::send_push_notif_to_device($tokens, [
            'title' => __('community.push_title', ['name' => $this->author($commenter)['name']], $locale),
            'description' => __('community.push_body', [], $locale),
            'type' => 'community',
        ]);
    }
}
