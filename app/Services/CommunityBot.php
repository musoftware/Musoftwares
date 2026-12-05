<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\CommunityBotReply;
use App\Models\CommunityComment;
use App\Models\CommunityPost;
use App\Models\User;
use App\Services\AI\CommunityReplyWriter;
use App\Support\CommunityText;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * The community's AI member: one account, marked as AI, that answers each new post once
 * and the post's writer once more when they answer it back.
 */
class CommunityBot
{
    /** The bot's picture in the app. */
    public const AVATAR = 'images/mobile-app-icon.png';

    private const EMAIL = 'community-bot@musoftwares.invalid';

    public function __construct(private readonly Community $community, private readonly CommunityReplyWriter $writer) {}

    /** The bot's account, made the first time. Null when the admin deleted it, which turns the bot off. */
    public function account(): ?User
    {
        $bot = User::withTrashed()->where('community_bot', true)->first() ?? $this->createAccount();
        if ($bot->trashed()) {
            return null;
        }
        if ($bot->name !== config('community.ai.name')) {
            $bot->forceFill(['name' => config('community.ai.name')])->saveQuietly();
        }

        return $bot;
    }

    public function afterPost(CommunityPost $post): void
    {
        if (config('community.ai.enabled')) {
            CommunityBotReply::dispatch($post->id)->delay($this->delay())->afterCommit();
        }
    }

    /** The post's writer answered the bot: one more reply, once per post. */
    public function afterComment(CommunityPost $post, User $commenter): void
    {
        if (! config('community.ai.enabled') || (int) $post->user_id !== (int) $commenter->id) {
            return;
        }
        $bot = $this->account();
        if ($bot && $this->botReplies($post, $bot) === 1) {
            CommunityBotReply::dispatch($post->id, true)->delay($this->delay())->afterCommit();
        }
    }

    /** Runs in the queue. Every rule is checked again here, because things change during the wait. */
    public function reply(int $postId, bool $followUp): void
    {
        $bot = $this->account();
        $post = CommunityPost::with('author')->find($postId);
        $reason = $this->skipReason($post, $bot, $followUp);
        if ($reason !== null) {
            Log::info('community_bot.skipped', ['post_id' => $postId, 'follow_up' => $followUp, 'reason' => $reason]);

            return;
        }

        $text = $this->writer->write($this->conversation($post, $bot, $followUp));
        if ($text === null || CommunityText::problem($text) !== null) {
            Log::info('community_bot.no_reply', ['post_id' => $postId, 'filtered' => $text !== null]);

            return;
        }
        $this->community->comment($post, $bot, $text);
    }

    /** Why the bot stays quiet on this post, or null when it may reply. */
    private function skipReason(?CommunityPost $post, ?User $bot, bool $followUp): ?string
    {
        if (! config('community.ai.enabled')) {
            return 'switched_off';
        }
        if ($post === null || $bot === null || $bot->community_banned_at !== null) {
            return 'missing';
        }
        $checks = [
            'hidden' => fn () => $post->hidden_at !== null || $post->author === null,
            'own_post' => fn () => (int) $post->user_id === (int) $bot->id,
            'flagged_text' => fn () => CommunityText::problem($post->body) !== null,
            'reported' => fn () => DB::table('community_reports')->where(['kind' => 'post', 'item_id' => $post->id])->exists(),
            'already_replied' => fn () => $this->botReplies($post, $bot) !== ($followUp ? 1 : 0),
            'not_answered' => fn () => $followUp && ! $this->writerAnsweredLast($post),
            'daily_cap' => fn () => $this->repliesToday($bot) >= (int) config('community.ai.replies_per_day'),
            'member_cap' => fn () => $this->repliesToday($bot, $post->user_id) >= (int) config('community.ai.replies_per_member'),
        ];

        return collect($checks)->search(fn (callable $check) => $check()) ?: null;
    }

    /**
     * The post, and for a second reply the bot's first answer and the writer's comment after it.
     *
     * @return list<array{role: string, content: string}>
     */
    private function conversation(CommunityPost $post, User $bot, bool $followUp): array
    {
        $messages = [['role' => 'user', 'content' => $post->body]];
        if (! $followUp) {
            return $messages;
        }
        $first = $post->comments()->where('user_id', $bot->id)->oldest('id')->value('body');
        $answer = $post->comments()->whereNull('hidden_at')->latest('id')->value('body');

        return [...$messages, ['role' => 'assistant', 'content' => (string) $first], ['role' => 'user', 'content' => (string) $answer]];
    }

    /** Deleted replies count too, so the bot never answers the same post twice. */
    private function botReplies(CommunityPost $post, User $bot): int
    {
        return CommunityComment::withTrashed()->where('community_post_id', $post->id)->where('user_id', $bot->id)->count();
    }

    private function writerAnsweredLast(CommunityPost $post): bool
    {
        $last = $post->comments()->whereNull('hidden_at')->latest('id')->first();

        return $last !== null && (int) $last->user_id === (int) $post->user_id;
    }

    /** The bot's replies in the last day, all of them or only on one member's posts. */
    private function repliesToday(User $bot, ?int $postWriter = null): int
    {
        return CommunityComment::withTrashed()
            ->where('user_id', $bot->id)
            ->where('created_at', '>=', now()->subDay())
            ->when($postWriter, fn ($query) => $query->whereHas('post', fn ($posts) => $posts->withTrashed()->where('user_id', $postWriter)))
            ->count();
    }

    private function delay(): int
    {
        $min = (int) config('community.ai.delay_min_seconds');

        return random_int($min, max($min, (int) config('community.ai.delay_max_seconds')));
    }

    private function createAccount(): User
    {
        $bot = new User;
        $bot->forceFill([
            'name' => config('community.ai.name'),
            'email' => self::EMAIL,
            'password' => Str::random(48),
            'email_verified_at' => now(),
            'community_joined_at' => now(),
            'community_bot' => true,
            'community_verified' => true,
        ])->saveQuietly();

        return $bot;
    }
}
