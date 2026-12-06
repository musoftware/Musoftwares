{{-- Frame of the documentation pages: breadcrumb, the chapter list (side on wide screens, folded on phones) and the page body. --}}
<div class="w-full overflow-x-clip bg-[#fbfbfd] text-[#1d1d1f] pt-10 sm:pt-16 pb-24">
    <div class="max-w-[1100px] mx-auto px-4 sm:px-6">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm print:hidden" aria-label="{{ __('software.home') }}">
            <a href="{{ route('services.pro') }}" class="text-[#0071e3] hover:underline">{{ __('software.groups.pro') }}</a>
            <span class="text-[#1d1d1f]/40" aria-hidden="true">/</span>
            <a href="{{ route('services.pro.show', $system) }}" class="text-[#0071e3] hover:underline">{{ __($lang.'.name') }}</a>
            <span class="text-[#1d1d1f]/40" aria-hidden="true">/</span>
            @isset($slug)
                <a href="{{ route('services.pro.docs', $system) }}" class="text-[#0071e3] hover:underline">{{ __('software.docs.title') }}</a>
            @else
                <span class="text-[#1d1d1f]/60" aria-current="page">{{ __('software.docs.title') }}</span>
            @endisset
        </nav>

        <details class="md:hidden mb-6 rounded-2xl bg-white border border-black/5 p-4 print:hidden">
            <summary class="cursor-pointer font-semibold">{{ __('software.docs.contents') }}</summary>
            @include('softwarestore::pro-docs.toc')
        </details>

        <div class="md:flex gap-10">
            <aside class="hidden md:block md:w-64 shrink-0 sticky top-24 self-start print:hidden">
                <p class="text-sm font-semibold text-[#1d1d1f]/60">{{ __('software.docs.contents') }}</p>
                @include('softwarestore::pro-docs.toc')
            </aside>
            <div class="flex-1 min-w-0">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
