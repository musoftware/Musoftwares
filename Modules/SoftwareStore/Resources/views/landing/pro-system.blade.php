{{-- The full page of one PRO system; $lang names its language file. The trial button joins the demo request when its trial copy is ready. The "link" block (a link to another PRO system) shows only when the language file has one. --}}
@php
    $whatsapp = 'https://wa.me/'.app(\Modules\SoftwareStore\Services\SoftwareOrderService::class)->ownerWhatsappNumber().'?text='.rawurlencode(__($lang.'.whatsapp_text'));
    $faq = __($lang.'.faq');
@endphp

<div class="max-w-[1100px] mx-auto px-4 sm:px-6">
    <section class="rounded-[28px] bg-[#1d1d1f] text-white p-6 sm:p-10 scroll-mt-24">
        <p class="text-sm font-semibold text-white/60">{{ __($lang.'.kicker') }}</p>
        <h1 class="mt-2 text-3xl sm:text-5xl font-bold tracking-tight">{{ __($lang.'.name') }}</h1>
        <p class="mt-4 text-xl sm:text-2xl font-semibold leading-snug">{{ __($lang.'.headline') }}</p>
        <p class="mt-4 max-w-2xl text-base text-white/70 leading-relaxed">{{ __($lang.'.lead') }}</p>
        <p class="mt-6 text-3xl font-bold">@include('softwarestore::landing.deal', ['full' => (float) config('pro_systems.'.$system.'.price'), 'format' => fn ($amount) => __('software.deal.egp', ['amount' => number_format($amount)]), 'noteColor' => '#ffb4ab'])</p>
        <p class="mt-1 text-sm text-white/60">{{ __($lang.'.price_note') }}</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="#deposit" class="inline-flex min-h-12 items-center justify-center rounded-full bg-white px-6 text-base font-semibold text-[#1d1d1f] hover:bg-white/90">{{ __($lang.'.demo_action') }}</a>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-white/30 px-6 text-base font-semibold text-white hover:bg-white/10"><i class="ri-whatsapp-line" aria-hidden="true"></i> {{ __($lang.'.whatsapp_action') }}</a>
            @if ($hasDocs ?? false)
                <a href="{{ route('services.pro.docs', $system) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-white/30 px-6 text-base font-semibold text-white hover:bg-white/10"><i class="ri-book-open-line" aria-hidden="true"></i> {{ __('software.docs.read_action') }}</a>
            @endif
        </div>
        <p class="mt-4 text-sm text-white/60">{{ __($lang.'.first_companies') }}</p>
    </section>

    @include('softwarestore::landing.pro-gallery', ['lang' => $lang, 'system' => $system, 'hasDocs' => $hasDocs ?? false])

    <section class="mt-6 rounded-[24px] bg-white border border-black/5 shadow-sm p-6 flex flex-wrap items-center justify-between gap-4">
        <span class="min-w-0 max-w-2xl">
            <h2 class="text-xl font-bold">{{ __($lang.'.trial_title') }}</h2>
            <span class="block mt-2 text-sm text-[#1d1d1f]/60 leading-relaxed">{{ __($lang.'.trial_text') }}</span>
        </span>
        <span class="inline-flex min-h-11 items-center rounded-full bg-black/5 px-5 text-sm font-semibold text-[#1d1d1f]/70">{{ __($lang.'.trial_soon') }}</span>
    </section>

    <section id="deposit" class="mt-6 rounded-[24px] bg-white border border-black/5 shadow-sm p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6 scroll-mt-24">
        <div>
            <h2 class="text-2xl font-bold">{{ __($lang.'.deposit_title', ['amount' => $deposit->money($deposit->salePrice()).' '.$deposit->saleCurrency()]) }}</h2>
            <p class="mt-3 text-sm text-[#1d1d1f]/70 leading-relaxed">{{ __($lang.'.deposit_text') }}</p>
            <p class="mt-3 text-sm text-[#1d1d1f]/60">{{ __($lang.'.deposit_note') }}</p>
        </div>
        <form method="POST" action="{{ route('software.orders.store', $deposit->slug) }}" class="space-y-4">
            @csrf
            @if (session('error'))<p class="text-sm text-red-600" role="alert">{{ session('error') }}</p>@endif
            @foreach ([['client_name', 'name', 'text', 'name'], ['client_email', 'email', 'email', 'email'], ['client_whatsapp', 'whatsapp', 'tel', 'tel']] as [$field, $label, $type, $autocomplete])
                <div>
                    <label for="deposit-{{ $field }}" class="block text-sm font-medium mb-1">{{ __('software.'.$label) }}</label>
                    <input id="deposit-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" value="{{ old($field) }}" required dir="ltr"
                           class="w-full h-12 px-4 rounded-xl border border-black/15 text-base focus:outline-none focus:ring-2 focus:ring-[#0071e3]">
                    @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
            @include('partials.guest-order-captcha')
            <button type="submit" class="w-full min-h-12 rounded-xl bg-[#1d1d1f] px-4 text-base font-semibold text-white hover:bg-black">{{ __($lang.'.deposit_action') }} &middot; {{ $deposit->money($deposit->salePrice()) }} {{ $deposit->saleCurrency() }}</button>
        </form>
    </section>

    <section class="mt-16">
        <h2 class="text-2xl sm:text-3xl font-bold">{{ __($lang.'.modules_title') }}</h2>
        <p class="mt-2 text-base text-[#1d1d1f]/60">{{ __($lang.'.modules_text') }}</p>
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @foreach (__($lang.'.modules') as $module)
                <div class="rounded-[24px] bg-white border border-black/5 shadow-sm p-5">
                    <span class="flex w-11 h-11 items-center justify-center rounded-2xl bg-[#0071e3]/10 text-xl text-[#0071e3]"><i class="{{ $module['icon'] }}" aria-hidden="true"></i></span>
                    <h3 class="mt-4 text-lg font-bold">{{ $module['title'] }}</h3>
                    <p class="mt-2 text-sm text-[#1d1d1f]/60 leading-relaxed">{{ $module['text'] }}</p>
                    @if (! empty($module['later']))
                        <p class="mt-3 flex gap-1.5 text-sm font-semibold text-[#b45309]">
                            <i class="ri-time-line" aria-hidden="true"></i>
                            <span>{{ $module['later'] === true ? __('software.pro_later') : __('software.pro_later_items', ['items' => $module['later']]) }}</span>
                        </p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    @if ($hasDocs ?? false)
        <a href="{{ route('services.pro.docs', $system) }}" class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-[24px] bg-white border border-black/5 shadow-sm p-6 hover:shadow-md transition-shadow">
            <span class="min-w-0">
                <span class="block text-xl font-bold">{{ __('software.docs.title') }}</span>
                <span class="block mt-1 text-sm text-[#1d1d1f]/60">{{ __('software.docs.lead') }}</span>
            </span>
            <span class="inline-flex min-h-11 items-center rounded-full bg-[#1d1d1f] px-5 text-sm font-semibold text-white">{{ __('software.docs.read_action') }}</span>
        </a>
    @endif

    <section class="mt-16">
        <h2 class="text-2xl sm:text-3xl font-bold">{{ __($lang.'.templates_title') }}</h2>
        <p class="mt-2 max-w-3xl text-base text-[#1d1d1f]/60 leading-relaxed">{{ __($lang.'.templates_text') }}</p>
        <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
            @foreach (__($lang.'.templates') as $template)
                <li class="rounded-2xl bg-white border border-black/5 px-4 py-3 text-sm font-semibold">{{ $template }}</li>
            @endforeach
        </ul>
    </section>

    <section class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold">{{ __($lang.'.custom_title') }}</h2>
            <p class="mt-2 text-base text-[#1d1d1f]/60 leading-relaxed">{{ __($lang.'.custom_text') }}</p>
            <ul class="mt-4 space-y-2">
                @foreach (__($lang.'.custom_points') as $point)
                    <li class="flex gap-2 text-sm"><i class="ri-check-line text-[#0071e3]" aria-hidden="true"></i><span>{{ $point }}</span></li>
                @endforeach
            </ul>
        </div>
        <figure class="rounded-[24px] bg-[#1d1d1f] text-white p-6">
            <figcaption class="text-sm text-white/60">{{ __($lang.'.code_caption') }}</figcaption>
            <pre class="mt-3 whitespace-pre-wrap font-sans text-lg font-semibold" dir="auto"><code class="font-sans">{{ __($lang.'.code') }}</code></pre>
        </figure>
    </section>

    <section class="mt-16">
        <h2 class="text-2xl sm:text-3xl font-bold">{{ __($lang.'.tax_title') }}</h2>
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach (__($lang.'.tax_points') as $point)
                <div class="rounded-[24px] bg-white border border-black/5 shadow-sm p-5">
                    <h3 class="text-lg font-bold">{{ $point['title'] }}</h3>
                    <p class="mt-2 text-sm text-[#1d1d1f]/60 leading-relaxed">{{ $point['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    @if (\Illuminate\Support\Facades\Lang::has($lang.'.link'))
        @php $link = __($lang.'.link'); @endphp
        <section id="link" class="mt-16 rounded-[28px] bg-white border border-black/5 shadow-sm p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6 scroll-mt-24">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-[#0071e3]">{{ $link['kicker'] }}</p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-bold">{{ $link['title'] }}</h2>
                <p class="mt-3 text-base text-[#1d1d1f]/60 leading-relaxed">{{ $link['text'] }}</p>
                <p class="mt-3 text-sm text-[#1d1d1f]/60">{{ $link['note'] }}</p>
                <a href="{{ route('services.pro.show', $link['system']) }}" class="mt-5 inline-flex min-h-12 items-center justify-center rounded-full bg-[#1d1d1f] px-6 text-base font-semibold text-white hover:bg-black">{{ $link['action'] }}</a>
            </div>
            <ul class="space-y-3">
                @foreach ($link['points'] as $point)
                    <li class="flex gap-2 text-sm"><i class="ri-check-line text-[#0071e3]" aria-hidden="true"></i><span>{{ $point }}</span></li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-16">
        <h2 class="text-2xl sm:text-3xl font-bold">{{ __($lang.'.api_title') }}</h2>
        <p class="mt-2 max-w-3xl text-base text-[#1d1d1f]/60 leading-relaxed">{{ __($lang.'.api_text') }}</p>
        <ul class="mt-4 space-y-2">
            @foreach (__($lang.'.api_points') as $point)
                <li class="flex gap-2 text-sm"><i class="ri-check-line text-[#0071e3]" aria-hidden="true"></i><span>{{ $point }}</span></li>
            @endforeach
        </ul>
    </section>

    <section class="mt-16 rounded-[28px] bg-white border border-black/5 shadow-sm p-6 sm:p-8">
        <h2 class="text-2xl sm:text-3xl font-bold">{{ __($lang.'.includes_title') }}</h2>
        <ul class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
            @foreach (__($lang.'.includes') as $item)
                <li class="flex gap-2 text-base"><i class="ri-check-line text-[#0071e3]" aria-hidden="true"></i><span>{{ $item }}</span></li>
            @endforeach
        </ul>
    </section>

    <section class="mt-16">
        <h2 class="text-2xl sm:text-3xl font-bold">{{ __($lang.'.steps_title') }}</h2>
        <ol class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @foreach (__($lang.'.steps') as $step)
                <li class="rounded-[24px] bg-white border border-black/5 shadow-sm p-5">
                    <span class="text-sm font-semibold text-[#0071e3]">{{ __('software.step', ['number' => $loop->iteration]) }}</span>
                    <h3 class="mt-1 text-lg font-bold">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm text-[#1d1d1f]/60 leading-relaxed">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="mt-16">
        <h2 class="text-2xl sm:text-3xl font-bold">{{ __($lang.'.faq_title') }}</h2>
        <div class="mt-6 space-y-3">
            @foreach ($faq as $item)
                <details class="rounded-[20px] bg-white border border-black/5 p-5">
                    <summary class="cursor-pointer text-base font-semibold">{{ $item['q'] }}</summary>
                    <p class="mt-3 text-sm text-[#1d1d1f]/70 leading-relaxed">{{ $item['a'] }}</p>
                </details>
            @endforeach
        </div>
    </section>

    <section class="mt-16 text-center">
        <a href="#deposit" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#1d1d1f] px-8 text-base font-semibold text-white hover:bg-black">{{ __($lang.'.demo_action') }}</a>
    </section>
</div>
