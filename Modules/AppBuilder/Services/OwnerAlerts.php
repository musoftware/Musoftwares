<?php

namespace Modules\AppBuilder\Services;

use App\Models\User;
use App\Services\Telegram\TelegramApi;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Notifications\BuilderOwnerAlert;
use Throwable;

/**
 * The owner's alerts about the AI builder: a Telegram message with a button that opens the page to act on (the
 * channel that reliably reaches the owner's phone), and a push to every admin's browsers and apps. A failed alert
 * is logged and never stops the work that caused it.
 */
class OwnerAlerts
{
    /**
     * @param  array{text: string, actions: list<array>, links: list<array>}|null  $card  an approval card: Telegram gets it with its buttons
     * @return int how many channels took the alert (Telegram counts as one, plus one per admin pushed to)
     */
    public function send(BuilderProject $project, string $line, ?string $url = null, ?array $card = null): int
    {
        // outside work is told by IntakeAlerts, so each step is said once
        if ($project->isOutsideWork()) {
            return 0;
        }
        $title = mb_substr((string) ($project->title ?: 'AI builder'), 0, 120);
        $url ??= route('admin.builder.show', $project);
        $card ??= ['text' => $title."\n\n".mb_substr($line, 0, 900), 'actions' => [], 'links' => [['افتح', $url]]];

        return (int) $this->telegram($card) + $this->push($title, mb_substr($line, 0, 400), $url, ['project_id' => $project->id]);
    }

    /** An alert that belongs to no chat (a system trial, for example). */
    public function plain(string $title, string $line, string $url, ?array $card = null): int
    {
        $card ??= ['text' => $title."\n\n".mb_substr($line, 0, 900), 'actions' => [], 'links' => [['افتح', $url]]];

        return (int) $this->telegram($card) + $this->push($title, mb_substr($line, 0, 400), $url, ['title' => $title]);
    }

    /** Every admin who linked Telegram from their settings gets it there, with its buttons. */
    private function telegram(array $card): bool
    {
        $telegram = app(TelegramApi::class);
        if (! $telegram->configured()) {
            return false;
        }

        return $this->admins()->pluck('telegram_chat_id')->filter()->unique()
            ->map(fn (string $chatId) => $telegram->send($chatId, $card['text'], $card['links'], actions: $card['actions']))
            ->contains(true);
    }

    /** @param  array<string, mixed>  $context  for the log line when the push fails */
    private function push(string $title, string $line, string $url, array $context): int
    {
        $admins = $this->admins();
        if ($admins->isEmpty()) {
            return 0;
        }

        try {
            Notification::send($admins, new BuilderOwnerAlert($title, $line, $url));
        } catch (Throwable $error) {
            Log::warning('App builder: owner push failed', $context + ['error' => $error->getMessage()]);

            return 0;
        }

        return $admins->count();
    }

    private function admins()
    {
        // whereHas, not User::role(), because role() throws when the "admin" role does not exist yet
        return User::whereHas('roles', fn ($roles) => $roles->where('name', 'admin'))->get();
    }
}
