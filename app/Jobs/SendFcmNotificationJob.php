<?php

namespace App\Jobs;

use App\Models\DeviceToken;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\MulticastSendReport;

/**
 * Sends one push to a person's phones and browsers. Tokens are always sent as a multicast, which reports each
 * token on its own instead of failing the job: a token Firebase no longer knows (the app was removed, or the
 * browser forgot it) is deleted, so it is not tried again on every push.
 */
class SendFcmNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private const TOKENS_PER_REQUEST = 500;

    public array $tokens;

    public array $messageData;

    /**
     * @param  array  $tokens  List of destination device tokens (empty for topic messages)
     * @param  array  $messageData  Array representation of the CloudMessage
     */
    public function __construct(array $tokens, array $messageData)
    {
        $this->tokens = $tokens;
        $this->messageData = $messageData;
    }

    public function handle(Messaging $messaging): void
    {
        $message = CloudMessage::fromArray($this->messageData);
        if (empty($this->tokens)) {
            // a topic or condition target embedded in messageData
            $messaging->send($message);

            return;
        }

        $tokens = array_values(array_unique(array_filter($this->tokens, fn ($t) => is_string($t) && $t !== '')));
        foreach (array_chunk($tokens, self::TOKENS_PER_REQUEST) as $chunk) {
            $this->forgetDeadTokens($messaging->sendMulticast($message, $chunk));
        }
    }

    private function forgetDeadTokens(MulticastSendReport $report): void
    {
        $dead = array_values(array_unique([...$report->unknownTokens(), ...$report->invalidTokens()]));
        if ($dead === []) {
            return;
        }

        $removed = DeviceToken::whereIn('token', $dead)->delete();
        Log::info('FCM: removed tokens Firebase no longer knows', ['count' => $removed]);
    }
}
