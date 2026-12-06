<ol class="mt-3 space-y-1 text-sm">
    @foreach ($chapters as $chapter)
        <li>
            <a href="{{ route('services.pro.docs.show', [$system, $chapter['slug']]) }}" @if (($slug ?? null) === $chapter['slug']) aria-current="page" @endif
               class="block rounded-xl px-3 py-2 {{ ($slug ?? null) === $chapter['slug'] ? 'bg-[#0071e3]/10 font-semibold text-[#0071e3]' : 'hover:bg-black/5' }}">{{ $chapter['title'] }}</a>
        </li>
    @endforeach
</ol>
