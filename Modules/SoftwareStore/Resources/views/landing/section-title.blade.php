{{-- A section title that is its own link (#id): a tap puts it in the address and copies the link to share. --}}
<div class="flex flex-wrap items-center gap-x-3 gap-y-1">
    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">
        <a href="#{{ $id }}" data-section-link="{{ $id }}" class="hover:text-[#0071e3] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0071e3] rounded">{{ $title }}</a>
    </h2>
    <a href="#{{ $id }}" data-section-link="{{ $id }}" aria-label="{{ __('software.section_link') }}" title="{{ __('software.section_link') }}"
       class="inline-flex h-11 w-11 items-center justify-center rounded-full text-[#1d1d1f]/50 hover:bg-black/5 hover:text-[#0071e3]">
        <i class="ri-link text-xl" aria-hidden="true"></i>
    </a>
    <span id="copied-{{ $id }}" role="status" class="text-sm font-semibold text-emerald-700" hidden>{{ __('software.section_link_copied') }}</span>
</div>
