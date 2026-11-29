@extends('layouts.public')

@php
    $isAr = app()->getLocale() === 'ar';
    $t = fn (string $ar, string $en) => $isAr ? $ar : $en;
    $whatsapp = \App\Support\SiteNav::whatsAppChatUrl();

    $primaryButton = 'inline-flex items-center justify-center px-7 py-3.5 rounded-lg text-[15px] font-semibold hover:bg-[#0077ed] transition-colors';
    $secondaryButton = 'inline-flex items-center justify-center px-7 py-3.5 rounded-lg border border-black/15 text-[15px] font-semibold text-[#1d1d1f] hover:bg-[#f5f5f7] transition-colors';
@endphp

@section('content')
<div class="w-full overflow-x-clip bg-white text-[#1d1d1f] antialiased">

    {{-- 1. Hero: founder photo + name first, then the offer --}}
    <section class="px-4 sm:px-8 pt-20 sm:pt-28 pb-4 bg-white">
        <div class="max-w-[640px] mx-auto text-center">
            {{-- Founder photo and identity --}}
            <div class="mb-6 flex justify-center">
                <img src="{{ asset('images/mahmoud-photo.jpg') }}"
                     alt="{{ $t('محمود أمين', 'Mahmoud Amin') }}"
                     width="120" height="120"
                     fetchpriority="high"
                     class="w-[120px] h-[120px] rounded-full object-cover object-top border border-black/10 shadow-md">
            </div>
            <p class="text-[19px] font-semibold text-[#1d1d1f]">{{ $t('محمود أمين', 'Mahmoud Amin') }}</p>
            <p class="text-[15px] text-[#515154] mt-1 mb-10">{{ $t('مبرمج — السويس، مصر', 'Developer — Suez, Egypt') }}</p>

            {{-- Offer --}}
            <h1 class="text-[32px] sm:text-[46px] font-bold tracking-tight leading-[1.2]">
                {{ $t('بنعملك البرنامج أو الموقع أو التطبيق اللي شغلك محتاجه', 'We build the program, website or app your business needs') }}
            </h1>
            <p class="mt-6 text-[18px] leading-[1.75] text-[#515154]">
                {{ $t('قولنا شغلك بيعمل إيه، وإحنا نبنيه معاك خطوة بخطوة، بسعر تعرفه قبل ما نبدأ.', 'Tell us what your business does, and we build it with you step by step, at a price you know before we start.') }}
            </p>

            {{-- CTAs --}}
            <div class="mt-10 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/start-project" style="background-color: #0071e3; color: #ffffff;" class="{{ $primaryButton }}">{{ $t('ابدأ مشروعك', 'Start your project') }}</a>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="{{ $secondaryButton }}">{{ $t('كلمنا على واتساب', 'Message us on WhatsApp') }}</a>
            </div>

        </div>
    </section>

    {{-- 2. Work we did for real clients --}}
    @if (! empty($clientWork))
        <section id="our-work" class="px-4 sm:px-8 py-14 sm:py-20 bg-white border-t border-black/5">
            <div class="max-w-[1180px] mx-auto">
                <h2 class="text-[28px] sm:text-[38px] font-bold tracking-tight text-center">{{ $t('شغل عملناه لعملاء حقيقيين', 'Work we did for real clients') }}</h2>
                <p class="mt-3 text-[16px] text-[#515154] text-center">{{ $t('مواقع ومتاجر وأنظمة، كل واحد معمول على مقاس شغل صاحبه.', 'Websites, stores and systems, each one made to fit its owner\'s business.') }}</p>
                <ul class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($clientWork as $project)
                        <li>
                            <a href="/portfolio/{{ $project['slug'] }}" class="group flex h-full flex-col rounded-2xl bg-white border border-black/5 overflow-hidden hover:shadow-md transition-shadow">
                                <img src="{{ $project['img'] }}" alt="" loading="lazy" class="w-full aspect-[16/10] object-cover object-top bg-[#f5f5f7]">
                                <div class="flex flex-1 flex-col p-5">
                                    <h3 class="text-[17px] font-bold leading-snug">{{ $isAr ? $project['title_ar'] : $project['title_en'] }}</h3>
                                    <p class="mt-2 text-[14px] leading-[1.7] text-[#515154] line-clamp-2">{{ $isAr ? $project['desc_ar'] : $project['desc_en'] }}</p>
                                    <span class="mt-4 text-[14px] font-semibold text-[#0071e3] group-hover:underline">{{ $t('شوف التفاصيل', 'See the details') }}</span>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-8 text-center"><a href="{{ route('portfolio') }}" class="text-[15px] font-semibold text-[#0071e3] hover:underline">{{ $t('شوف كل أعمالنا', 'See all our work') }}</a></p>
            </div>
        </section>
    @endif

    {{-- 3. Next step --}}
    <section id="cta-hire" class="px-4 sm:px-8 py-16 sm:py-20 bg-[#1d1d1f] text-center text-white">
        <div class="max-w-[700px] mx-auto">
            <p class="text-[15px] text-white/55 mb-6">{{ $t('محمود أمين مبرمج من السويس، بيبني برامج ومواقع من أكتر من 10 سنين — هو اللي بيكلمك وهو اللي بيبرمج.', 'Mahmoud Amin, a developer from Suez, has been building software for over 10 years — he is the one who talks to you and builds it.') }} <a href="/about/mahmoud-amin" class="underline hover:text-white/80">{{ $t('اقرا عنه', 'Read about him') }}</a></p>
            <h2 class="text-[28px] sm:text-[38px] font-bold tracking-tight leading-tight">{{ $t('جاهز تبدأ؟', 'Ready to start?') }}</h2>
            <p class="mt-3 text-[16px] text-white/70">{{ $t('احكيلنا عن شغلك، ونقولك هنعمله إزاي وبكام.', 'Tell us about your business, and we tell you how we would build it and what it costs.') }}</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/start-project" style="background-color: #0071e3; color: #ffffff;" class="{{ $primaryButton }}">{{ $t('ابدأ مشروعك', 'Start your project') }}</a>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg border border-white/30 text-[15px] font-semibold text-white hover:bg-white/10 transition-colors">{{ $t('كلمنا على واتساب', 'Message us on WhatsApp') }}</a>
            </div>
        </div>
    </section>
</div>
@endsection
