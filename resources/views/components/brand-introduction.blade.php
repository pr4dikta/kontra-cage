@props(['brand'])

<section id="about" aria-labelledby="about-heading"
    class="w-full border-t border-[#e4e4e7] bg-white px-5 py-12 lg:py-16">
    <div class="kc-grid gap-8 lg:gap-12">
        <div class="space-y-3">
            <h2 id="about-heading" class="font-mono text-[11px] font-normal uppercase tracking-[0.06em] text-[#737373]">
                {{ $brand['intro_heading'] ?? 'ABOUT' }} — {{ $brand['name'] ?? 'KONTRA CAGE' }}
            </h2>
            <div class="space-y-4 text-[11px] leading-relaxed text-[#525252]">
                {!! nl2br(e($brand['intro_statement'])) !!}
            </div>
        </div>

        <div class="space-y-2 lg:pt-[22px]">
            <p class="font-mono text-[11px] uppercase tracking-[0.04em] text-[#737373]">
                Everything Will Sold. No Restock.
            </p>
            <p class="max-w-md font-mono text-[11px] leading-relaxed text-[#525252]">
                {{ $brand['intro_placeholder_note'] }}
            </p>
        </div>
    </div>
</section>
