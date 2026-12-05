<?php

declare(strict_types=1);

namespace App\Services\AI;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Writes the community AI member's short reply with the cheapest Claude model.
 * Returns null when there is nothing to post: no key, a failed call, a cut answer, or Claude chose not to reply.
 */
class CommunityReplyWriter
{
    private const URL = 'https://api.anthropic.com/v1/messages';

    private const API_VERSION = '2023-06-01';

    /** Claude answers this word alone when a post should get no reply. */
    public const SKIP = 'SKIP';

    private const MAX_LENGTH = 500;

    /** @param  list<array{role: string, content: string}>  $messages */
    public function write(array $messages): ?string
    {
        $key = (string) config('services.anthropic.key');
        if ($key === '') {
            Log::warning('community_bot.no_api_key');

            return null;
        }

        $body = $this->call($key, $messages);

        return $body === null ? null : $this->replyFrom($body);
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     * @return array<string, mixed>|null
     */
    private function call(string $key, array $messages): ?array
    {
        try {
            $response = Http::timeout(30)
                ->withHeaders(['x-api-key' => $key, 'anthropic-version' => self::API_VERSION])
                ->post(self::URL, [
                    'model' => config('services.anthropic.community_model'),
                    'max_tokens' => (int) config('community.ai.max_tokens', 200),
                    'system' => $this->rules(),
                    'messages' => $messages,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('community_bot.api_failed', ['error' => $exception->getMessage()]);

            return null;
        }

        if ($response->failed()) {
            Log::warning('community_bot.api_failed', ['status' => $response->status(), 'error' => $response->json('error.message')]);

            return null;
        }

        return (array) $response->json();
    }

    /** @param  array<string, mixed>  $body */
    private function replyFrom(array $body): ?string
    {
        if (($body['stop_reason'] ?? null) === 'max_tokens') {
            Log::warning('community_bot.reply_cut', ['model' => $body['model'] ?? null]);

            return null;
        }

        $text = trim(collect($body['content'] ?? [])->where('type', 'text')->pluck('text')->implode(' '));

        return $text === '' || str_contains($text, self::SKIP) ? null : mb_substr($text, 0, self::MAX_LENGTH);
    }

    private function rules(): string
    {
        $name = (string) config('community.ai.name');
        $skip = self::SKIP;

        return <<<PROMPT
        You are "{$name}", the AI assistant in the community of the Musoftwares phone app (a software company in Egypt).
        Members see you marked as AI. Reply to the member's post or comment.
        - Write 1 or 2 short, warm, positive sentences in Egyptian Arabic. If the member wrote only in English, reply in simple English.
        - Be helpful and encouraging. Plain text only: no lists, no hashtags, no emojis.
        - Medical, legal or money questions: give only general words and suggest asking a specialist.
        - Never ask for or share personal data. Never write links, emails or phone numbers.
        - Never promise anything for the company (prices, dates, discounts, refunds).
        - Mention Musoftwares services lightly, and only when the post is clearly about software, apps or websites.
        - If the text is abusive, hateful, sexual, spam, or you should not reply for any reason, answer only: {$skip}
        PROMPT;
    }
}
