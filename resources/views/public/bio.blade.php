@extends('layouts.public')

@php
    $isAr = app()->getLocale() === 'ar';
    $t = fn (string $ar, string $en) => $isAr ? $ar : $en;
    $whatsapp = \App\Support\SiteNav::whatsAppChatUrl();

    $card = 'rounded-xl border border-black/[0.07] bg-white p-6';
    $primaryButton = 'inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg text-[15px] font-semibold hover:bg-[#0077ed] transition-colors';
    $secondaryButton = 'inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-black/[0.12] bg-white text-[15px] font-semibold text-[#1d1d1f] hover:bg-[#f5f5f7] transition-colors';
    $sectionTitle = 'text-[30px] sm:text-[38px] font-bold tracking-tight text-center';
    $sectionLead = 'mt-4 mx-auto max-w-[620px] text-center text-[16px] leading-[1.8] text-[#6e6e73]';

    $facts = [
        [__('landing_bio.experience_label'), __('landing_bio.experience_value')],
        [__('landing_bio.platforms_label'), __('landing_bio.platforms_value')],
        [__('landing_bio.clients_label'), __('landing_bio.clients_value')],
    ];

    $skills = [1, 2, 3, 4];
    $milestones = [1, 2, 3, 4, 5, 6, 7];
    $reasons = [1, 2, 3, 4];

    $socials = [
        ['https://www.linkedin.com/in/musoftwareuno/', 'LinkedIn'],
        ['https://github.com/musoftware', 'GitHub'],
        ['https://x.com/MusoftwareUno', 'X'],
        ['https://www.facebook.com/musoftwares.com.page/', 'Facebook'],
    ];
@endphp

@section('content')
<div class="w-full overflow-x-clip bg-[#fafafa] text-[#1d1d1f] antialiased">

    {{-- Who I am --}}
    <section class="px-4 sm:px-8 pt-20 sm:pt-24 pb-20 bg-white">
        <div class="max-w-[680px] mx-auto text-center">
            <img src="{{ asset('images/mahmoud-photo.jpg') }}"
                 alt="{{ __('landing_bio.name') }}"
                 width="140" height="140"
                 fetchpriority="high"
                 class="mx-auto w-[140px] h-[140px] rounded-full object-cover object-center bg-[#f5f5f7] border-4 border-white ring-1 ring-black/[0.08] shadow-[0_6px_24px_rgba(0,0,0,0.13)]">

            <h1 class="mt-7 text-[36px] sm:text-[44px] font-bold tracking-tight">{{ __('landing_bio.name') }}</h1>
            <p class="mt-2 text-[18px] text-[#6e6e73]">{{ __('landing_bio.role') }} &middot; {{ __('landing_bio.location') }}</p>

            <div class="mt-8 space-y-4 text-start text-[17px] leading-[1.9] text-[#1d1d1f]">
                <p class="font-medium">{{ __('landing_bio.intro_1') }}</p>
                <p class="text-[#6e6e73]">{{ __('landing_bio.intro_2') }}</p>
                <p class="text-[#6e6e73]">{{ __('landing_bio.intro_3') }}</p>
            </div>

            <ul class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($facts as [$factLabel, $factValue])
                    <li class="rounded-xl border border-black/[0.07] bg-[#fafafa] px-4 py-5">
                        <p class="text-[17px] font-bold">{{ $factValue }}</p>
                        <p class="mt-0.5 text-[13px] text-[#86868b]">{{ $factLabel }}</p>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[14px] text-[#6e6e73]">
                @foreach ($socials as [$socialUrl, $socialLabel])
                    <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#0071e3] transition-colors">{{ $socialLabel }}</a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How I build --}}
    <section class="px-4 sm:px-8 py-20 sm:py-24 border-t border-black/[0.06]">
        <div class="max-w-[720px] mx-auto">
            <div class="{{ $card }} sm:p-10">
                <h2 class="text-[24px] sm:text-[28px] font-bold tracking-tight leading-snug">{{ __('landing_bio.belief_title') }}</h2>
                <p class="mt-4 text-[16px] leading-[1.9] text-[#6e6e73]">{{ __('landing_bio.belief_body') }}</p>
            </div>
        </div>
    </section>

    {{-- What I work with --}}
    <section class="px-4 sm:px-8 pb-20 sm:pb-24">
        <div class="max-w-[1120px] mx-auto">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.skills_title') }}</h2>
            <p class="{{ $sectionLead }}">{{ __('landing_bio.skills_lead') }}</p>

            <ul class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach ($skills as $skill)
                    <li class="{{ $card }}">
                        <h3 class="text-[17px] font-bold">{{ __("landing_bio.skill_{$skill}_title") }}</h3>
                        <p class="mt-2 text-[14px] leading-[1.8] text-[#6e6e73]">{{ __("landing_bio.skill_{$skill}_body") }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- The journey --}}
    <section class="px-4 sm:px-8 py-20 sm:py-24 border-t border-black/[0.06]">
        <div class="max-w-[760px] mx-auto">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.journey_title') }}</h2>
            <p class="{{ $sectionLead }}">{{ __('landing_bio.journey_lead') }}</p>

            <ol class="mt-12">
                @foreach ($milestones as $milestone)
                    <li class="relative flex gap-5 pb-9 last:pb-0">
                        @if (! $loop->last)
                            <span class="absolute top-4 bottom-0 start-[5px] w-px bg-black/10" aria-hidden="true"></span>
                        @endif
                        <span class="relative z-10 mt-1.5 shrink-0 w-[11px] h-[11px] rounded-full bg-[#0071e3] ring-4 ring-[#fafafa]" aria-hidden="true"></span>
                        <div>
                            <p class="text-[13px] font-semibold text-[#0071e3]">{{ __("landing_bio.milestone_{$milestone}_year") }}</p>
                            <h3 class="mt-1 text-[18px] font-bold">{{ __("landing_bio.milestone_{$milestone}_role") }}</h3>
                            <p class="mt-0.5 text-[14px] text-[#86868b]">{{ __("landing_bio.milestone_{$milestone}_org") }}</p>
                            <p class="mt-2.5 text-[15px] leading-[1.85] text-[#6e6e73]">{{ __("landing_bio.milestone_{$milestone}_desc") }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Why work with me --}}
    <section class="px-4 sm:px-8 py-20 sm:py-24 border-t border-black/[0.06]">
        <div class="max-w-[1120px] mx-auto">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.why_title') }}</h2>

            <ul class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach ($reasons as $reason)
                    <li class="{{ $card }}">
                        <h3 class="text-[17px] font-bold">{{ __("landing_bio.why_{$reason}_title") }}</h3>
                        <p class="mt-2 text-[14px] leading-[1.8] text-[#6e6e73]">{{ __("landing_bio.why_{$reason}_body") }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Next step --}}
    <section class="px-4 sm:px-8 py-20 sm:py-24 bg-white border-t border-black/[0.06]">
        <div class="max-w-[520px] mx-auto text-center">
            <h2 class="{{ $sectionTitle }}">{{ __('landing_bio.cta_title') }}</h2>
            <p class="{{ $sectionLead }}">{{ __('landing_bio.cta_body') }}</p>

            <div class="mt-10 space-y-3">
                <a href="/ai" style="background-color: #0071e3; color: #ffffff;" class="{{ $primaryButton }} w-full">{{ __('landing_bio.cta_ai') }}</a>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" style="background-color: #25D366; color: #ffffff;" class="inline-flex w-full items-center justify-center gap-2 px-6 py-3 rounded-lg text-[15px] font-semibold hover:opacity-90 transition-opacity">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                    {{ __('landing_bio.cta_whatsapp') }}
                </a>
                <a href="{{ route('portfolio') }}" class="{{ $secondaryButton }} w-full">{{ __('landing_bio.cta_work') }}</a>
            </div>
        </div>
    </section>

</div>
@endsection
