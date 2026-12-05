<?php

namespace Modules\AppBuilder\Services;

use Illuminate\Support\Facades\Log;
use Modules\AppBuilder\Models\SystemSubscription;
use Modules\AppBuilder\Notifications\SystemSubscriptionReady;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Throwable;

/** Who hears about a subscription: the owner when one starts or fails, the customer when the copy is ready. */
class SystemSubscriptionAlerts
{
    public function created(SystemSubscription $subscription): void
    {
        $this->owner('اشتراك جديد', ($subscription->user?->name ?? '').' اشترك في '.$this->name($subscription, 'ar').' ('.$subscription->subdomain.')');
    }

    public function failed(SystemSubscription $subscription): void
    {
        $this->owner('اشتراك وقف', 'السيرفر معرفش يجهز '.$this->name($subscription, 'ar').' لـ '.($subscription->user?->name ?? '').': '.$subscription->failure);
    }

    public function live(SystemSubscription $subscription): void
    {
        try {
            $subscription->user?->notify((new SystemSubscriptionReady($subscription, $this->name($subscription, $subscription->locale)))->locale($subscription->locale));
        } catch (Throwable $error) {
            Log::warning('System subscription: ready email failed', ['subscription' => $subscription->uuid, 'error' => $error->getMessage()]);
        }
    }

    /** The system's name as its /services page shows it, or its address when the page is gone. */
    public function name(SystemSubscription $subscription, string $locale): string
    {
        $product = SoftwareProduct::where('slug', $subscription->product_slug)->first();

        return (string) ($product?->localized('name', $locale) ?: $subscription->product_slug);
    }

    private function owner(string $title, string $line): void
    {
        rescue(fn () => app(OwnerAlerts::class)->plain($title, $line, route('admin.builder.subscriptions')), report: true);
    }
}
