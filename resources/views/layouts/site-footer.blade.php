{{-- One footer for every public page. Content lives in App\Support\SiteNav::footer();
     resources/js/Components/Public/SiteFooter.tsx renders the same markup for React pages. --}}
@php($footer = \App\Support\SiteNav::footer())
<footer class="w-full bg-[#f5f5f7] border-t border-black/[0.08] pt-12 pb-10 px-6 sm:px-12 text-[#515154] text-[14px]">
    <div class="site-shell">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4">
                <p class="text-[18px] font-bold text-[#1d1d1f]">{{ $footer['brand'] }}</p>
                <p class="mt-3 leading-[1.9]">{{ $footer['tagline'] }}</p>
                <p class="mt-6 text-[14px] font-semibold text-[#1d1d1f]">{{ $footer['app']['title'] }}</p>
                <div class="mt-3 flex flex-wrap gap-3">
                    @foreach ($footer['app']['links'] as $link)
                        <a href="{{ $link['url'] }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-[#1d1d1f] px-5 text-[14px] font-semibold text-white hover:bg-black transition-colors">
                            <x-icon name="smartphone" class="w-4 h-4" />{{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
                <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-[13px]">
                    @foreach ($footer['social'] as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#0071e3] transition-colors">{{ $social['label'] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-8 grid grid-cols-2 md:grid-cols-3 gap-8">
                @foreach ($footer['columns'] as $column)
                    <div>
                        <h3 class="text-[14px] font-semibold text-[#1d1d1f]">{{ $column['title'] }}</h3>
                        <ul class="mt-3 space-y-2.5">
                            @foreach ($column['links'] as $link)
                                <li><a href="{{ $link['url'] }}" @if ($link['external']) target="_blank" rel="noopener noreferrer" @endif class="hover:text-[#0071e3] transition-colors break-words">{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-black/10 flex flex-col md:flex-row items-center justify-between gap-3 text-[13px] text-[#86868b]">
            <p>{{ $footer['copyright'] }}</p>
            <div class="flex flex-wrap items-center gap-4">
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-privacy-consent-gate'))" class="hover:text-[#1d1d1f] transition-colors cursor-pointer">
                    {{ __('privacy_compliance.manage_cookie_preferences') }}
                </button>
                @if ($footer['language_switch'])
                    <a href="{{ $footer['language_switch']['url'] }}" lang="{{ $footer['language_switch']['lang'] }}" hreflang="{{ $footer['language_switch']['lang'] }}" class="hover:text-[#1d1d1f] transition-colors">{{ $footer['language_switch']['label'] }}</a>
                @endif
            </div>
        </div>
    </div>
</footer>
@include('layouts.site-mobile-actions')
