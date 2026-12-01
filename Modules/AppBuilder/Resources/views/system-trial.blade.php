@extends('layouts.public', [
    'title' => __('builder.system_trial.title', ['name' => $product->localized('name')]),
    'robots' => 'noindex,nofollow',
])

@php
    $colors = $product->themeColors();
    $status = $state['status'] ?? null;
    $waiting = in_array($status, ['requested', 'starting'], true);
    $canStart = $refusal === null;
@endphp

@section('content')
<div class="w-full overflow-x-clip bg-[#fafbfc] text-[#111827] min-h-[70vh]"
     style="--sw-accent: {{ $colors['accent'] }}; --sw-ink: {{ $colors['ink'] }};">
    <div class="max-w-[640px] mx-auto px-4 sm:px-6 py-12 sm:py-16 space-y-6">
        <div class="space-y-3">
            <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight">{{ __('builder.system_trial.title', ['name' => $product->localized('name')]) }}</h1>
            <p class="text-lg text-black/70 leading-relaxed">{{ __('builder.system_trial.intro', ['hours' => $hours]) }}</p>
        </div>

        @if (session('trial_error'))
            <p role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">{{ session('trial_error') }}</p>
        @endif

        @if ($status === 'live')
            <section class="rounded-2xl border border-black/10 bg-white p-6 space-y-5 shadow-sm" aria-labelledby="trial-live">
                <h2 id="trial-live" class="text-xl font-bold">{{ __('builder.system_trial.live') }}</h2>
                @php
                    // a system with several kinds of account shows each one; the others show the one login
                    $logins = collect($state['accounts'] ?? [])->mapWithKeys(fn ($email, $role) => [__('builder.system_trial.accounts.'.$role) => $email])
                        ->whenEmpty(fn ($none) => collect([__('builder.system_trial.login') => $state['login']]));
                @endphp
                <dl class="space-y-3">
                    @foreach ([...$logins->all(), __('builder.system_trial.password') => $state['password']] as $label => $value)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-black/10 p-3">
                            <dt class="text-sm text-black/60">{{ $label }}</dt>
                            <dd class="flex items-center gap-2 min-w-0">
                                <code class="font-mono text-base break-all" dir="ltr">{{ $value }}</code>
                                <button type="button" data-copy="{{ $value }}" class="min-h-11 min-w-11 rounded-lg border border-black/15 px-3 text-sm font-semibold">{{ __('builder.system_trial.copy') }}</button>
                            </dd>
                        </div>
                    @endforeach
                </dl>
                <p class="text-sm text-black/60">{{ __('builder.system_trial.all_accounts') }}</p>
                @if (! empty($state['note']))
                    <p class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">{{ $state['note'] }}</p>
                @endif
                <a href="{{ $state['url'] }}" target="_blank" rel="noopener"
                   class="h-12 px-8 inline-flex w-full items-center justify-center rounded-xl bg-[var(--sw-accent)] text-white font-semibold">
                    {{ __('builder.system_trial.open') }}
                </a>
                @if (! empty($state['app_url']))
                    <a href="{{ $state['app_url'] }}" target="_blank" rel="noopener"
                       class="h-12 px-8 inline-flex w-full items-center justify-center rounded-xl border-2 border-[var(--sw-ink)] text-[var(--sw-ink)] font-semibold">
                        {{ __('builder.system_trial.open_app') }}
                    </a>
                    <p class="text-sm text-black/60">{{ __('builder.system_trial.app_note') }}</p>
                @endif
                <p class="text-sm text-black/60">
                    {{ __('builder.system_trial.until') }}
                    <time datetime="{{ $state['expires_at'] }}" data-local-time dir="ltr">{{ \Illuminate\Support\Carbon::parse($state['expires_at'])->timezone('Africa/Cairo')->format('Y-m-d H:i') }}</time>
                </p>
            </section>
        @elseif ($waiting)
            <section class="rounded-2xl border border-black/10 bg-white p-6 space-y-3 shadow-sm" aria-live="polite" data-trial-status="{{ $status }}"
                     data-status-url="{{ route('system-trials.status', $product->slug) }}">
                <p class="text-lg font-semibold">{{ __('builder.system_trial.'.$status) }}</p>
                @if ($status === 'requested' && ($state['ahead'] ?? 0) > 0)
                    <p class="text-black/70">{{ __('builder.system_trial.ahead', ['count' => $state['ahead']]) }}</p>
                @endif
                <div class="h-2 w-full overflow-hidden rounded bg-black/5" aria-hidden="true">
                    <div class="h-2 w-1/3 rounded bg-[var(--sw-accent)] motion-safe:animate-pulse"></div>
                </div>
                <p class="text-sm text-black/60">{{ __('builder.system_trial.wait_note') }}</p>
            </section>
        @else
            @if ($status === 'ended' || $status === 'failed')
                <p class="rounded-xl border border-black/10 bg-white p-4 text-black/70">{{ __('builder.system_trial.'.$status) }}</p>
            @endif
            @if ($canStart)
                <form method="POST" action="{{ route('system-trials.start', $product->slug) }}">
                    @csrf
                    <button type="submit" class="h-12 px-8 inline-flex w-full items-center justify-center rounded-xl bg-[var(--sw-accent)] text-white font-semibold">
                        {{ $status ? __('builder.system_trial.again') : __('builder.system_trial.start') }}
                    </button>
                </form>
            @elseif (! session('trial_error'))
                <p class="rounded-xl border border-black/10 bg-white p-4 text-black/70">{{ __('builder.system_trial.refused.'.$refusal) }}</p>
            @endif
        @endif

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('website-services.show', $product->slug) }}" class="h-12 px-6 inline-flex items-center justify-center rounded-xl border border-black/15 font-semibold">{{ __('builder.system_trial.back') }}</a>
            <a href="{{ route('website-services.show', $product->slug) }}#order" class="h-12 px-6 inline-flex items-center justify-center rounded-xl border border-black/15 font-semibold">{{ __('builder.system_trial.buy') }}</a>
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
        document.querySelectorAll('[data-local-time]').forEach(function (node) {
            var date = new Date(node.getAttribute('datetime'));
            if (!isNaN(date)) node.textContent = date.toLocaleString();
        });
        // while the trial is being prepared, the page asks every few seconds and reloads once it moves on
        var box = document.querySelector('[data-trial-status]');
        if (!box) return;
        var shown = box.dataset.trialStatus;
        setInterval(function () {
            fetch(box.dataset.statusUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
                .then(function (response) { return response.ok ? response.json() : null; })
                .then(function (state) { if (state && state.status !== shown) location.reload(); })
                .catch(function () {});
        }, 8000);
    })();
</script>
@endpush
