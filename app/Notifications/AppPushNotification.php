<?php

namespace App\Notifications;

use App\Notifications\Traits\BuildsFcmMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Kreait\Firebase\Messaging\CloudMessage;

/**
 * A push to the phones and browsers where a client signed in to the app. `type` tells the app which screen a tap
 * opens: daily_gift, apk (with slug), balance, invoice (with id).
 */
class AppPushNotification extends Notification implements ShouldQueue
{
    use BuildsFcmMessage, Queueable;

    /** @param  array<string, string|int>  $data */
    public function __construct(public string $title, public string $body, public array $data = [])
    {
        $this->afterCommit();
    }

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['fcm'];
    }

    public function toFcm(object $notifiable): CloudMessage
    {
        return $this->fcmMessage($this->title, $this->body, $this->data);
    }
}
