<?php

namespace Modules\AppBuilder\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ClientSystems\SystemStatus;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Modules\AppBuilder\Models\SystemSubscription;
use Modules\AppBuilder\Services\SubscriptionHosting;
use Modules\AppBuilder\Services\SystemSubscriptions;

/** Every monthly subscription: who, which system, its copy, whether it is paid, and the owner's end and retry. */
class AdminSystemSubscriptionController extends Controller
{
    private const PER_PAGE = 40;

    public function index(SystemSubscriptions $subscriptions): Response
    {
        $rows = SystemSubscription::with(['user:id,name,email,phone', 'clientSystem.currency'])->latest('id')->paginate(self::PER_PAGE)->withQueryString();
        $rows->through(fn (SystemSubscription $subscription) => $this->row($subscription));

        return Inertia::render('Admin/Builder/SystemSubscriptions', [
            'subscriptions' => $rows,
            'hostOnline' => $subscriptions->hostOnline(),
            'counts' => [
                'live' => SystemSubscription::where('status', SystemSubscription::LIVE)->count(),
                'waiting' => SystemSubscription::whereIn('status', [SystemSubscription::WAITING_PAYMENT, SystemSubscription::SETTING_UP])->count(),
                'failed' => SystemSubscription::where('status', SystemSubscription::FAILED)->count(),
            ],
        ]);
    }

    public function end(SystemSubscription $subscription, SystemSubscriptions $subscriptions): RedirectResponse
    {
        $subscriptions->end($subscription);

        return back();
    }

    public function retry(SystemSubscription $subscription, SubscriptionHosting $hosting): RedirectResponse
    {
        $hosting->retry($subscription);

        return back();
    }

    private function row(SystemSubscription $subscription): array
    {
        $system = $subscription->clientSystem;

        return [
            'uuid' => $subscription->uuid,
            'system' => $subscription->product_slug,
            'business' => $subscription->business_name,
            'status' => $subscription->status,
            'plan' => $subscription->plan,
            'billing' => $system ? SystemStatus::of($system, now())->state : null,
            'monthly' => $system ? (float) $system->monthly_price : null,
            'currency' => $system?->currency?->currency,
            'client_system_url' => $system ? '/admin/client-systems/'.$system->id : null,
            'address' => $subscription->subdomain.'.'.config('saas_hosting.domain'),
            'url' => $subscription->url,
            'login' => $subscription->login_email,
            'failure' => $subscription->failure,
            'user' => $subscription->user ? ['name' => $subscription->user->name, 'email' => $subscription->user->email, 'phone' => $subscription->user->phone, 'url' => '/admin/users/'.$subscription->user->id] : null,
            'created_at' => $subscription->created_at?->toIso8601String(),
            'started_at' => $subscription->started_at?->toIso8601String(),
        ];
    }
}
