<?php

namespace App\Services\AI;

use App\Models\InvoiceItem;
use App\Services\ServicePricing;

/** Asks Claude for one fair final price for a timed task, judged as a service and not as minutes. */
class TaskPriceAdvisor
{
    private const SCHEMA = [
        'type' => 'object',
        'properties' => [
            'market_minutes' => ['type' => 'integer', 'description' => 'Minutes a normal freelancer needs for this task'],
            'price' => ['type' => 'number', 'description' => 'The fair final price in the invoice currency'],
            'reason' => ['type' => 'string', 'description' => 'Two or three short sentences explaining the price'],
        ],
        'required' => ['market_minutes', 'price', 'reason'],
        'additionalProperties' => false,
    ];

    public function __construct(private readonly ClaudeJsonWriter $claude) {}

    public static function available(): bool
    {
        return ClaudeJsonWriter::available();
    }

    /** @return array{market_minutes: int, price: float, reason: string, sessions_total: float}|null */
    public function suggest(InvoiceItem $item): ?array
    {
        $facts = ServicePricing::facts($item);
        $answer = $this->claude->write($this->prompt($facts), self::SCHEMA);
        if (! $answer || ! is_numeric($answer['price'] ?? null)) {
            return null;
        }

        $minimum = (float) ($facts['minimum_price'] ?? 0);

        return [
            'market_minutes' => max(0, (int) $answer['market_minutes']),
            'price' => round(max((float) $answer['price'], $minimum, 0), 2),
            'reason' => trim((string) $answer['reason']),
            'sessions_total' => $facts['sessions_total'],
        ];
    }

    private function prompt(array $facts): string
    {
        $language = app()->getLocale() === 'ar' ? 'Egyptian Arabic' : 'simple English';

        return implode("\n", [
            'You price one finished software support task for a small software company in Egypt.',
            'The task is sold as a service, not by the minute. Judge the fair final price the client should pay.',
            'Rules:',
            '- Start from how long a normal freelancer needs for this task (market time), times the hourly rate.',
            '- Every task also costs the setup minutes (reading the request, connecting by AnyDesk, checking the result).',
            '- Fast work is not cheaper: when the real time is short, still charge the market time.',
            '- When the real time is much longer than the task needs, the price may be lower than the sessions total.',
            '- Good earlier ratings from this client may raise the price a little; no ratings change nothing.',
            '- Never go below minimum_price when it is set.',
            "- Write the reason in {$language}, plain and short, with the numbers you used.",
            'Task facts (JSON):',
            json_encode($facts, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
        ]);
    }
}
