<?php

namespace Modules\AppBuilder\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\AppBuilder\Models\SystemSubscription;

/** The copy takes a few minutes to make after the payment. The password is not in the email; the page shows it. */
class SystemSubscriptionReady extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public SystemSubscription $subscription, public string $systemName) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('builder.subscription.mail.subject', ['name' => $this->systemName]))
            ->line(__('builder.subscription.mail.ready', ['name' => $this->systemName, 'url' => $this->subscription->url]))
            ->action(__('builder.subscription.mail.open'), route('system-subscriptions.show', $this->subscription->product_slug));
    }
}
