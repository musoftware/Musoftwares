@extends('layouts.public', [
    'title' => __('builder.subscription.title', ['name' => $product->localized('name')]),
    'robots' => 'noindex,nofollow',
])

@php
    $colors = $product->themeColors();
    $price = $product->money($monthly).' '.$product->saleCurrency();
    $status = $subscription?->status;
    // paid, and the host has not finished the copy yet
    $preparing = $status === 'setting_up' || ($status === 'waiting_payment' && $payUrl === null);
@endphp

@section('content')
<div class="w-full overflow-x-clip bg-[#fafbfc] text-[#111827] min-h-[70vh]"
     style="--sw-accent: {{ $colors['accent'] }}; --sw-ink: {{ $colors['ink'] }};">
    <div class="max-w-[640px] mx-auto px-4 sm:px-6 py-12 sm:py-16 space-y-6">
        <div class="space-y-3">
            <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight">{{ __('builder.subscription.title', ['name' => $product->localized('name')]) }}</h1>
            <p class="text-lg text-black/70 leading-relaxed">{{ __('builder.subscription.intro', ['price' => $price]) }}</p>
        </div>

        @foreach (['subscription_error' => 'border-red-200 bg-red-50 text-red-800', 'subscription_notice' => 'border-black/10 bg-white text-black/80'] as $key => $tone)
            @if (session($key))
                <p role="{{ $key === 'subscription_error' ? 'alert' : 'status' }}" class="rounded-xl border p-4 {{ $tone }}">{{ session($key) }}</p>
            @endif
        @endforeach

        @if ($status === 'live')
            <section class="rounded-2xl border border-black/10 bg-white p-6 space-y-5 shadow-sm" aria-labelledby="subscription-live">
                <h2 id="subscription-live" class="text-xl font-bold">{{ __('builder.subscription.live') }}</h2>
                <dl class="space-y-3">
                    @foreach ([__('builder.subscription.address') => $subscription->url, __('builder.subscription.login') => $subscription->login_email, __('builder.subscription.password') => $subscription->password] as $label => $value)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-black/10 p-3">
                            <dt class="text-sm text-black/60">{{ $label }}</dt>
                            <dd class="flex items-center gap-2 min-w-0">
                                <code class="font-mono text-base break-all" dir="ltr">{{ $value }}</code>
                                <button type="button" data-copy="{{ $value }}" class="min-h-11 min-w-11 rounded-lg border border-black/15 px-3 text-sm font-semibold">{{ __('builder.subscription.copy') }}</button>
                            </dd>
                        </div>
                    @endforeach
                </dl>
                <p class="text-sm text-black/60">{{ __('builder.subscription.change_password') }}</p>
                <a href="{{ $subscription->url }}" target="_blank" rel="noopener"
                   class="h-12 px-8 inline-flex w-full items-center justify-center rounded-xl bg-[var(--sw-accent)] text-white font-semibold">
                    {{ __('builder.subscription.open') }}
                </a>
                @if ($subscription->onTrial())
                    <p class="text-sm text-black/60">{{ __('builder.subscription.trial_until', ['date' => $subscription->trial_ends_at->translatedFormat('j F Y'), 'price' => $price]) }}</p>
                @else
                    <p class="text-sm text-black/60">{{ __('builder.subscription.billing_note', ['price' => $price, 'days' => config('saas_hosting.grace_days')]) }}</p>
                @endif
            </section>
        @elseif ($preparing)
            <section class="rounded-2xl border border-black/10 bg-white p-6 space-y-3 shadow-sm" aria-live="polite"
                     data-subscription-status="{{ $status }}" data-status-url="{{ route('system-subscriptions.status', $product->slug) }}">
                <p class="text-lg font-semibold">{{ __('builder.subscription.preparing') }}</p>
                <div class="h-2 w-full overflow-hidden rounded bg-black/5" aria-hidden="true">
                    <div class="h-2 w-1/3 rounded bg-[var(--sw-accent)] motion-safe:animate-pulse"></div>
                </div>
                <p class="text-sm text-black/60">{{ __('builder.subscription.preparing_note') }}</p>
            </section>
        @elseif ($status === 'waiting_payment')
            <section class="rounded-2xl border border-black/10 bg-white p-6 space-y-4 shadow-sm">
                <p class="text-lg font-semibold">{{ __('builder.subscription.pay_first', ['price' => $price]) }}</p>
                <p class="text-black/70">{{ __('builder.subscription.pay_first_note', ['address' => $subscription->subdomain.'.'.$domain]) }}</p>
                <a href="{{ $payUrl }}" class="h-12 px-8 inline-flex w-full items-center justify-center rounded-xl bg-[var(--sw-accent)] text-white font-semibold">
                    {{ __('builder.subscription.pay') }}
                </a>
            </section>
        @elseif ($status === 'failed')
            <p class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900">{{ __('builder.subscription.failed') }}</p>
        @elseif ($refusal === null)
            @include('appbuilder::partials.subscription-form')
        @elseif (! session('subscription_error'))
            <p class="rounded-xl border border-black/10 bg-white p-4 text-black/70">{{ __('builder.subscription.refused.'.$refusal) }}</p>
        @endif

        @if ($subscription && $subscription->status !== 'failed')
            <details class="rounded-2xl border border-black/10 bg-white p-6 shadow-sm">
                <summary class="cursor-pointer font-semibold min-h-11 flex items-center">
                    {{ __('builder.subscription.current_plan', ['plan' => __('builder.subscription.plans.'.$subscription->plan.'.name')]) }} · {{ __('builder.subscription.change_plan') }}
                </summary>
                <form method="POST" action="{{ route('system-subscriptions.plan', $product->slug) }}" class="space-y-4 pt-4">
                    @csrf
                    @include('appbuilder::partials.subscription-plans', ['selected' => $subscription->plan])
                    <p class="text-sm text-black/60">{{ __('builder.subscription.change_plan_note') }}</p>
                    <button type="submit" class="h-12 px-8 inline-flex w-full items-center justify-center rounded-xl border-2 border-[var(--sw-ink)] font-semibold">{{ __('builder.subscription.save_plan') }}</button>
                </form>
            </details>
        @endif

        @if ($subscription)
            <form method="POST" action="{{ route('system-subscriptions.end', $product->slug) }}" data-confirm="{{ __('builder.subscription.end_confirm') }}">
                @csrf
                <button type="submit" class="min-h-11 text-sm font-semibold text-red-700 underline">{{ __('builder.subscription.end') }}</button>
            </form>
        @endif

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('website-services.show', $product->slug) }}" class="h-12 px-6 inline-flex items-center justify-center rounded-xl border border-black/15 font-semibold">{{ __('builder.system_trial.back') }}</a>
            <a href="{{ route('website-services.show', $product->slug) }}#order" class="h-12 px-6 inline-flex items-center justify-center rounded-xl border border-black/15 font-semibold">{{ __('builder.subscription.buy_instead') }}</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('[data-copy]').forEach(function (button) {
            button.addEventListener('click', function () { navigator.clipboard && navigator.clipboard.writeText(button.dataset.copy); });
        });
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) { if (!confirm(form.dataset.confirm)) event.preventDefault(); });
        });
        // the address field shows only letters, numbers and dashes, in small letters
        var address = document.querySelector('[data-subdomain]');
        if (address) address.addEventListener('input', function () { address.value = address.value.toLowerCase().replace(/[^a-z0-9-]/g, ''); });
        // while the copy is being made, the page asks every few seconds and reloads once it moves on
        var box = document.querySelector('[data-subscription-status]');
        if (!box) return;
        var shown = box.dataset.subscriptionStatus;
        setInterval(function () {
            fetch(box.dataset.statusUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
                .then(function (response) { return response.ok ? response.json() : null; })
                .then(function (state) { if (state && state.status !== shown) location.reload(); })
                .catch(function () {});
        }, 8000);
    })();
</script>
@endpush
