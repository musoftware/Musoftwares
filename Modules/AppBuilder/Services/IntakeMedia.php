<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Facades\Cache;
use Modules\AppBuilder\Models\BuilderIntake;

/**
 * A WhatsApp request's pictures, voice notes and videos stay on the build machine; the owner's page loads them from
 * there through its own tunnel. Each address is signed for a few hours with a key both sides derive from the worker
 * token, so a copied link stops working and nothing is stored on this hosting.
 */
class IntakeMedia
{
    public const BASE_KEY = 'builder.intake_media_base';

    private const HOURS = 6;

    /** @return list<array{at: int, kind: string, from: string, text: string, media: list<array{kind: string, url: string}>}> */
    public function messages(BuilderIntake $item): array
    {
        $base = Cache::get(self::BASE_KEY);
        $token = (string) config('builder.worker_token');

        return array_values(array_map(fn (array $event) => [
            'at' => (int) ($event['at'] ?? 0),
            'kind' => (string) ($event['kind'] ?? ''),
            'from' => (string) ($event['from'] ?? ''),
            'text' => (string) ($event['text'] ?? ''),
            'media' => $base && $token !== '' ? array_map(fn (array $media) => ['kind' => $media['kind'], 'url' => $this->url($base, $token, $media['file'])], $event['media'] ?? []) : [],
        ], array_filter((array) $item->events, fn ($event) => is_array($event))));
    }

    private function url(string $base, string $token, string $file): string
    {
        // rounded to the hour, so the browser keeps a file it already loaded
        $expires = now()->addHours(self::HOURS)->startOfHour()->getTimestamp();
        $key = hash_hmac('sha256', 'whatsapp-media', $token);

        return $base.'/signed/'.rawurlencode($file).'?e='.$expires.'&s='.hash_hmac('sha256', $file.'|'.$expires, $key);
    }
}
