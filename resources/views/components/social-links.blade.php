@props([
    'links' => [],
])

<ul class="space-y-2" aria-label="Official channels">
    @foreach($links as $link)
        <li>
            @if(! empty($link['url']))
                <a
                    href="{{ $link['url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 font-mono text-[11px] uppercase tracking-[0.04em] text-white transition-opacity hover:opacity-60"
                >
                    <span>{{ $link['label'] }}</span>
                    <i data-lucide="arrow-up-right" class="h-3 w-3" aria-hidden="true"></i>
                </a>
            @else
                <span class="inline-flex items-center gap-2 font-mono text-[11px] uppercase tracking-[0.04em] text-[#737373]">
                    <span>{{ $link['label'] }}</span>
                    <span class="text-[10px]">(Pending)</span>
                </span>
            @endif
        </li>
    @endforeach
</ul>
