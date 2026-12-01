<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Facades\Log;
use Modules\AppBuilder\Models\SystemTrial;
use Modules\AppBuilder\Notifications\SystemTrialReady;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Throwable;

/** Who hears about a system trial: the owner when one is asked for, the visitor when theirs is ready. */
class SystemTrialAlerts
{
    public function requested(SystemTrial $trial): void
    {
        $who = trim(($trial->user?->name ?? '').' '.($trial->user?->email ?? ''));
        app(OwnerAlerts::class)->plain('تجربة نظام', $who.' طلب يجرب '.$this->name($trial, 'ar'), route('admin.builder.system-trials'));
    }

    public function live(SystemTrial $trial): void
    {
        $user = $trial->user;
        if ($user === null) {
            return;
        }

        try {
            $user->notify((new SystemTrialReady($trial, $this->name($trial, $trial->locale)))->locale($trial->locale));
        } catch (Throwable $error) {
            Log::warning('System trial: ready email failed', ['trial' => $trial->uuid, 'error' => $error->getMessage()]);
        }
    }

    /** The system's name as its /services page shows it, or its address when the page is gone. */
    public function name(SystemTrial $trial, string $locale): string
    {
        $product = SoftwareProduct::where('slug', $trial->product_slug)->first();

        return (string) ($product?->localized('name', $locale) ?: $trial->product_slug);
    }
}
