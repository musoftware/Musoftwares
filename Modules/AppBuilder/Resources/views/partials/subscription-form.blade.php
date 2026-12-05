{{-- The subscribe form: what the customer gets, their business name and the copy's address. --}}
<section class="rounded-2xl border border-black/10 bg-white p-6 space-y-5 shadow-sm" aria-labelledby="subscription-start">
    <h2 id="subscription-start" class="text-xl font-bold">{{ __('builder.subscription.what_you_get') }}</h2>
    <ul class="space-y-2 text-black/80 list-disc ps-5">
        @foreach (__('builder.subscription.points', ['days' => config('saas_hosting.grace_days')]) as $point)
            <li>{{ $point }}</li>
        @endforeach
    </ul>
    <form method="POST" action="{{ route('system-subscriptions.start', $product->slug) }}" class="space-y-4" novalidate>
        @csrf
        @include('appbuilder::partials.subscription-plans', ['selected' => old('plan', $plans[0]['key'] ?? null)])
        <div class="space-y-1">
            <label for="business_name" class="block font-semibold">{{ __('builder.subscription.business_name') }}</label>
            <input id="business_name" name="business_name" type="text" required maxlength="120" value="{{ old('business_name') }}" autocomplete="organization"
                   class="h-12 w-full rounded-xl border border-black/20 px-4 text-base" @error('business_name') aria-invalid="true" aria-describedby="business_name_error" @enderror>
            @error('business_name')<p id="business_name_error" class="text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div class="space-y-1">
            <label for="subdomain" class="block font-semibold">{{ __('builder.subscription.address') }}</label>
            <div class="flex items-stretch rounded-xl border border-black/20 overflow-hidden" dir="ltr">
                <input id="subdomain" name="subdomain" type="text" required minlength="3" maxlength="30" value="{{ old('subdomain') }}" data-subdomain
                       autocapitalize="none" spellcheck="false" inputmode="url" class="h-12 min-w-0 flex-1 px-4 text-base outline-none"
                       aria-describedby="subdomain_hint @error('subdomain') subdomain_error @enderror" @error('subdomain') aria-invalid="true" @enderror>
                <span class="flex items-center bg-black/5 px-3 text-sm text-black/60 shrink-0">.{{ $domain }}</span>
            </div>
            <p id="subdomain_hint" class="text-sm text-black/60">{{ __('builder.subscription.address_hint') }}</p>
            @error('subdomain')<p id="subdomain_error" class="text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        @if ($canTry)
            <button type="submit" name="trial" value="1" class="h-12 px-8 inline-flex w-full items-center justify-center rounded-xl bg-[var(--sw-accent)] text-white font-semibold">
                {{ __('builder.subscription.try', ['days' => $trialDays]) }}
            </button>
            <p class="text-sm text-black/60 text-center">{{ __('builder.subscription.try_note', ['days' => $trialDays]) }}</p>
        @endif
        <button type="submit" class="h-12 px-8 inline-flex w-full items-center justify-center rounded-xl font-semibold {{ $canTry ? 'border border-black/20 bg-white' : 'bg-[var(--sw-accent)] text-white' }}">
            {{ __('builder.subscription.start') }}
        </button>
    </form>
</section>
