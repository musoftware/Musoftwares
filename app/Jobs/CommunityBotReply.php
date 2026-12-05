<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\CommunityBot;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

/** The community AI member's reply to one post, a minute or two after it was written. Tried once only. */
class CommunityBotReply implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 1;

    public function __construct(public int $postId, public bool $followUp = false) {}

    public function handle(CommunityBot $bot): void
    {
        $bot->reply($this->postId, $this->followUp);
    }
}
