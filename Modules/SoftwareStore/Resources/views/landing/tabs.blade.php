{{-- The three tabs of /services: ready systems, PRO systems, and the extra services from the marketplace. $current is simple, pro or extras. --}}
@php
    $tabs = [
        'simple' => ['route' => 'services.index', 'title' => __('software.choose.simple_title'), 'tag' => __('software.choose.simple_tag'), 'on' => 'bg-white text-[#1d1d1f] shadow-sm'],
        'pro' => ['route' => 'services.pro', 'title' => __('software.choose.pro_title'), 'tag' => __('software.choose.pro_price'), 'on' => 'bg-[#1d1d1f] text-white shadow-sm'],
        'extras' => ['route' => 'services.extras', 'title' => __('software.extras.tab_title'), 'tag' => __('software.extras.tab_tag'), 'on' => 'bg-white text-[#1d1d1f] shadow-sm'],
    ];
@endphp
<nav class="px-4 sm:px-6 mb-10 flex justify-center" aria-label="{{ __('software.choose.tabs_label') }}">
    <div class="grid grid-cols-3 w-full max-w-3xl rounded-[28px] bg-black/5 p-1.5 gap-1">
        @foreach ($tabs as $key => $tab)
            <a href="{{ route($tab['route']) }}" @if ($current === $key) aria-current="page" @endif
               class="flex min-h-12 py-2 flex-col items-center justify-center rounded-[22px] px-2 text-center {{ $current === $key ? $tab['on'] : 'text-[#1d1d1f]/70 hover:text-[#1d1d1f]' }}">
                <span class="text-sm sm:text-lg font-bold leading-tight">{{ $tab['title'] }}</span>
                <span class="mt-0.5 text-xs sm:text-sm leading-tight">{{ $tab['tag'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
