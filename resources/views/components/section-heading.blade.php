@props([
    'index' => null,
    'eyebrow' => null,
    'title',
    'subtitle' => null,
])

<div class="space-y-1 font-mono text-[11px] uppercase tracking-[0.04em]">
    @if($eyebrow)
        <p class="text-[#737373]">{{ $eyebrow }}</p>
    @endif
    <h2 class="font-normal text-black">{{ $title }}</h2>
    @if($subtitle)
        <p class="pt-1 text-[#737373] normal-case tracking-normal">{{ $subtitle }}</p>
    @endif
</div>
