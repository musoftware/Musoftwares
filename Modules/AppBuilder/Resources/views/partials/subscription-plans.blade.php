{{-- The plans as radio cards: name, price for this system, users and file space. $selected is the checked key. --}}
<fieldset class="space-y-3">
    <legend class="font-semibold mb-2">{{ __('builder.subscription.plan') }}</legend>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        @foreach ($plans as $plan)
            <label class="relative flex cursor-pointer flex-col gap-1 rounded-xl border border-black/15 p-4 has-[:checked]:border-[var(--sw-accent)] has-[:checked]:ring-2 has-[:checked]:ring-[var(--sw-accent)] has-[:focus-visible]:outline has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-blue-600">
                <input type="radio" name="plan" value="{{ $plan['key'] }}" class="sr-only" @checked($plan['key'] === $selected)>
                <span class="font-bold">{{ __('builder.subscription.plans.'.$plan['key'].'.name') }}</span>
                <span class="text-lg font-extrabold" dir="ltr">{{ $plan['price'] }}<span class="text-sm font-medium text-black/60"> / {{ __('builder.subscription.month') }}</span></span>
                <span class="text-sm text-black/70">{{ __('builder.subscription.plan_users', ['count' => $plan['users']]) }}</span>
                <span class="text-sm text-black/70">{{ __('builder.subscription.plan_storage', ['size' => rtrim(rtrim(number_format($plan['storage_gb'], 1), '0'), '.')]) }}</span>
                <span class="text-sm text-black/60">{{ __('builder.subscription.plans.'.$plan['key'].'.for') }}</span>
            </label>
        @endforeach
    </div>
    @error('plan')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
</fieldset>
