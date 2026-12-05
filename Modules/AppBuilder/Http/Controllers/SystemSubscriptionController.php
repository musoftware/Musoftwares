<?php

namespace Modules\AppBuilder\Http\Controllers;

use App\Exceptions\MissingExchangeRateException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Modules\AppBuilder\Models\SystemSubscription;
use Modules\AppBuilder\Services\SystemSubscriptionAlerts;
use Modules\AppBuilder\Services\SystemSubscriptions;
use Modules\SoftwareStore\Models\SoftwareProduct;

/** The customer's page for renting a ready system by the month: ask, pay the first month, then the copy's link. */
class SystemSubscriptionController extends Controller
{
    public function __construct(private readonly SystemSubscriptions $subscriptions) {}

    public function show(Request $request, string $slug): View
    {
        $product = $this->product($slug);
        $subscription = $this->subscriptions->latest($request->user(), $slug);
        $invoice = $subscription?->status === SystemSubscription::WAITING_PAYMENT ? $this->subscriptions->unpaidInvoice($subscription) : null;

        return view('appbuilder::system-subscription', [
            'product' => $product,
            'subscription' => $subscription?->isOpen() ? $subscription : null,
            'monthly' => $this->subscriptions->monthlyPrice($product),
            'plans' => $this->planCards($product),
            'payUrl' => $invoice ? $this->subscriptions->payUrl($invoice) : null,
            'refusal' => $this->subscriptions->refusal($request->user(), $product),
            'canTry' => $this->subscriptions->canTry($request->user(), $product),
            'trialDays' => $this->subscriptions->trialDays(),
            'domain' => config('saas_hosting.domain'),
        ]);
    }

    public function start(Request $request, string $slug): RedirectResponse
    {
        $product = $this->product($slug);
        $data = $request->validate([
            'business_name' => ['required', 'string', 'min:2', 'max:120'],
            'subdomain' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/'],
            'plan' => ['required', 'string', fn ($attribute, $value, $fail) => $this->subscriptions->isPlan($value) || $fail(__('builder.subscription.plan_unknown'))],
        ], [], ['business_name' => __('builder.subscription.business_name'), 'subdomain' => __('builder.subscription.address'), 'plan' => __('builder.subscription.plan')]);
        $refusal = $this->subscriptions->refusal($request->user(), $product);
        if ($refusal !== null) {
            return back()->with('subscription_error', __('builder.subscription.refused.'.$refusal));
        }
        $trial = $request->boolean('trial');
        if ($trial && ! $this->subscriptions->canTry($request->user(), $product)) {
            return back()->withInput()->with('subscription_error', __('builder.subscription.trial_used'));
        }
        $problem = $this->subscriptions->addressProblem($data['subdomain']);
        if ($problem !== null) {
            return back()->withInput()->withErrors(['subdomain' => __('builder.subscription.'.$problem)]);
        }

        try {
            $subscription = $this->subscriptions->start($request->user(), $product, $data['plan'], trim($data['business_name']), $data['subdomain'], app()->getLocale(), $trial);
        } catch (MissingExchangeRateException $error) {
            Log::warning('System subscription: no exchange rate for the first bill', ['user' => $request->user()->id, 'product' => $slug, 'error' => $error->getMessage()]);

            return back()->withInput()->with('subscription_error', __('builder.subscription.refused.billing'));
        }
        app(SystemSubscriptionAlerts::class)->created($subscription);
        $invoice = $this->subscriptions->unpaidInvoice($subscription);

        return $invoice ? redirect()->to($this->subscriptions->payUrl($invoice)) : redirect()->route('system-subscriptions.show', $slug);
    }

    /** The page asks every few seconds while the copy is being made. */
    public function status(Request $request, string $slug): JsonResponse
    {
        $this->product($slug);

        return response()->json(['status' => $this->subscriptions->latest($request->user(), $slug)?->status]);
    }

    public function end(Request $request, string $slug): RedirectResponse
    {
        $this->product($slug);
        $subscription = $this->subscriptions->latest($request->user(), $slug);
        if ($subscription?->isOpen()) {
            $this->subscriptions->end($subscription);
        }

        return redirect()->route('system-subscriptions.show', $slug)->with('subscription_notice', __('builder.subscription.ended'));
    }

    /** A running (or paid) subscription moves to another plan; the new price starts with the next bill. */
    public function changePlan(Request $request, string $slug): RedirectResponse
    {
        $product = $this->product($slug);
        $data = $request->validate(['plan' => ['required', 'string', fn ($attribute, $value, $fail) => $this->subscriptions->isPlan($value) || $fail(__('builder.subscription.plan_unknown'))]]);
        $subscription = $this->subscriptions->latest($request->user(), $slug);
        if ($subscription?->isOpen() !== true || $subscription->plan === $data['plan']) {
            return redirect()->route('system-subscriptions.show', $slug);
        }
        $this->subscriptions->changePlan($subscription, $product, $data['plan']);

        return redirect()->route('system-subscriptions.show', $slug)->with('subscription_notice', __('builder.subscription.plan_changed', [
            'plan' => __('builder.subscription.plans.'.$data['plan'].'.name'),
            'price' => $product->money($this->subscriptions->monthlyPrice($product, $data['plan'])).' '.$product->saleCurrency(),
        ]));
    }

    /** @return list<array{key: string, price: string, users: int, storage_gb: float}> each plan with its price for this system */
    private function planCards(SoftwareProduct $product): array
    {
        return collect($this->subscriptions->plans())->map(fn (array $plan, string $key) => [
            'key' => $key,
            'price' => $product->money($this->subscriptions->monthlyPrice($product, $key)).' '.$product->saleCurrency(),
            'users' => (int) $plan['users'],
            'storage_gb' => round($plan['storage_mb'] / 1024, 1),
        ])->values()->all();
    }

    private function product(string $slug): SoftwareProduct
    {
        $product = SoftwareProduct::where('slug', $slug)->where('is_active', true)->firstOrFail();
        abort_unless($this->subscriptions->offers($product), 404);

        return $product;
    }
}
