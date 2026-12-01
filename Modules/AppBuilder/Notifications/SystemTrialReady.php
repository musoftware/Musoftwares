<?php

namespace Modules\AppBuilder\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\AppBuilder\Models\SystemTrial;
use Modules\AppBuilder\Services\SystemTrials;

/**
 * The trial takes a few minutes to start, so the visitor may have left the page: the email brings them back to it.
 * The password is not in the email; the page shows it to the signed-in account only.
 */
class SystemTrialReady extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public SystemTrial $trial, public string $systemName) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('builder.system_trial.mail.subject', ['name' => $this->systemName]))
            ->line(__('builder.system_trial.mail.ready', ['name' => $this->systemName, 'hours' => SystemTrials::HOURS]))
            ->action(__('builder.system_trial.mail.open'), route('system-trials.show', $this->trial->product_slug));
    }
}
