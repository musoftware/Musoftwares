{{-- How many people opened the product page and how many paid for it. Sales show once there is one. $tone 'dark' is for a dark background. --}}
<span class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm {{ ($tone ?? 'light') === 'dark' ? 'text-white/60' : 'text-[#1d1d1f]/50' }}">
    <span class="inline-flex items-center gap-1.5">
        <i class="ri-eye-line" aria-hidden="true"></i>{{ __('software.stats.views', ['count' => number_format((int) ($product->views_count ?? 0))]) }}
    </span>
    @if ((int) ($product->sales_count ?? 0) > 0)
        <span class="inline-flex items-center gap-1.5">
            <i class="ri-shopping-cart-2-line" aria-hidden="true"></i>{{ __('software.stats.sales', ['count' => number_format((int) $product->sales_count)]) }}
        </span>
    @endif
</span>
