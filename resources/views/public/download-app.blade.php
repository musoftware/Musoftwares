@extends('layouts.public')

@section('content')
<div class="w-full overflow-x-clip bg-[#fbfbfd] text-[#1d1d1f] pt-14 sm:pt-20 pb-20 sm:pb-28">
    <div class="max-w-[960px] mx-auto px-5 sm:px-8">
        <header class="text-center max-w-2xl mx-auto">
            <img src="{{ asset('images/mobile-app-icon.png') }}" alt="" width="88" height="88" class="mx-auto rounded-[20px]">
            <h1 class="mt-6 text-3xl sm:text-5xl font-bold tracking-tight">{{ __('mobile_app.title') }}</h1>
            <p class="mt-4 text-base sm:text-lg leading-relaxed text-[#1d1d1f]/70">{{ __('mobile_app.intro') }}</p>
        </header>

        <div class="mt-12 sm:mt-16 grid grid-cols-1 md:grid-cols-2 gap-5">
            <section id="ios" class="scroll-mt-24 flex flex-col bg-white border border-black/5 rounded-[20px] shadow-sm p-6 sm:p-8">
                <i class="ri-apple-fill text-4xl" aria-hidden="true"></i>
                <h2 class="mt-3 text-xl font-bold">{{ __('mobile_app.ios.title') }}</h2>
                @if ($webAppUrl && ! $testflightUrl)
                    <p class="mt-2 text-sm leading-relaxed text-[#1d1d1f]/70">{{ __('mobile_app.web.about') }}</p>
                    <ol class="mt-5 space-y-3 text-sm leading-relaxed list-decimal ps-5 grow">
                        <li>{{ __('mobile_app.web.step_open') }}</li>
                        <li>{{ __('mobile_app.web.step_share') }}</li>
                        <li>{{ __('mobile_app.web.step_add') }}</li>
                    </ol>
                    <a href="{{ $webAppUrl }}" class="mt-7 inline-flex min-h-12 items-center justify-center rounded-xl bg-[#0071e3] hover:bg-[#0077ed] px-6 text-sm font-semibold text-white">{{ __('mobile_app.web.button') }}</a>
                @else
                    <p class="mt-2 text-sm leading-relaxed text-[#1d1d1f]/70">{{ __('mobile_app.ios.about') }}</p>
                    <ol class="mt-5 space-y-3 text-sm leading-relaxed list-decimal ps-5 grow">
                        <li>
                            <a href="https://apps.apple.com/app/testflight/id899247664" rel="noopener" target="_blank" class="text-[#0066cc] underline underline-offset-2">{{ __('mobile_app.ios.step_testflight') }}</a>
                        </li>
                        <li>{{ __('mobile_app.ios.step_invite') }}</li>
                        <li>{{ __('mobile_app.ios.step_install') }}</li>
                    </ol>
                    @if ($testflightUrl)
                        <a href="{{ $testflightUrl }}" rel="noopener" class="mt-7 inline-flex min-h-12 items-center justify-center rounded-xl bg-[#0071e3] hover:bg-[#0077ed] px-6 text-sm font-semibold text-white">{{ __('mobile_app.ios.button') }}</a>
                    @else
                        <p class="mt-7 min-h-12 rounded-xl bg-[#f5f5f7] px-4 py-3 text-center text-sm text-[#1d1d1f]/70">{{ __('mobile_app.soon') }}</p>
                    @endif
                @endif
            </section>

            <section id="android" class="scroll-mt-24 flex flex-col bg-white border border-black/5 rounded-[20px] shadow-sm p-6 sm:p-8">
                <i class="ri-android-fill text-4xl" aria-hidden="true"></i>
                <h2 class="mt-3 text-xl font-bold">{{ __('mobile_app.android.title') }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#1d1d1f]/70">{{ __('mobile_app.android.about') }}</p>
                <ol class="mt-5 space-y-3 text-sm leading-relaxed list-decimal ps-5 grow">
                    <li>{{ __('mobile_app.android.step_download') }}</li>
                    <li>{{ __('mobile_app.android.step_allow') }}</li>
                    <li>{{ __('mobile_app.android.step_install') }}</li>
                </ol>
                <details class="mt-5 rounded-xl bg-[#f5f5f7] px-4 py-3 text-sm leading-relaxed">
                    <summary class="cursor-pointer font-semibold min-h-6">{{ __('mobile_app.android.protect.title') }}</summary>
                    <p class="mt-3 text-[#1d1d1f]/80">{{ __('mobile_app.android.protect.first') }}</p>
                    <ol class="mt-3 space-y-2 list-decimal ps-5">
                        @foreach (__('mobile_app.android.protect.steps') as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                    <p class="mt-3 text-xs text-[#1d1d1f]/60">{{ __('mobile_app.android.protect.note') }}</p>
                </details>
                @if ($apkUrl)
                    <a href="{{ $apkUrl }}" download class="mt-7 inline-flex min-h-12 items-center justify-center rounded-xl bg-[#0071e3] hover:bg-[#0077ed] px-6 text-sm font-semibold text-white">{{ __('mobile_app.android.button') }}</a>
                    <p class="mt-3 text-center text-xs text-[#1d1d1f]/60">{{ __('mobile_app.android.file', ['version' => $apkVersion, 'size' => $apkSize, 'date' => $apkDate]) }}</p>
                @else
                    <p class="mt-7 min-h-12 rounded-xl bg-[#f5f5f7] px-4 py-3 text-center text-sm text-[#1d1d1f]/70">{{ __('mobile_app.soon') }}</p>
                @endif
            </section>
        </div>

        <section class="mt-14 sm:mt-20">
            <h2 class="text-xl sm:text-2xl font-bold">{{ __('mobile_app.inside.title') }}</h2>
            <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-6">
                @foreach (['apps', 'invoices', 'payment', 'ai'] as $part)
                    <div class="border-t border-black/10 pt-4">
                        <dt class="font-semibold">{{ __("mobile_app.inside.{$part}.title") }}</dt>
                        <dd class="mt-2 text-sm leading-relaxed text-[#1d1d1f]/70">
                            {{ __("mobile_app.inside.{$part}.body") }}
                            @if ($part === 'apps')
                                <a href="{{ route('services.index') }}#apps" class="mt-2 inline-block font-semibold text-[#0071e3] hover:underline">{{ __('mobile_app.inside.apps_browse') }}</a>
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>
</div>
@endsection
