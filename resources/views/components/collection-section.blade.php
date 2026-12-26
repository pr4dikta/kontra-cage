@props([
    'collection',
    'shopeeUrl' => null,
])

@php
    $primary = $collection['primary'] ?? [];
    $primaryUrl = $primary['resolved_shopee_url'] ?? $shopeeUrl;
@endphp

<section
    id="collection"
    aria-labelledby="collection-heading"
    class="w-full bg-white"
>
    {{-- Full-bleed edge-to-edge mid editorial banner (0px top gap) --}}
    <div class="relative w-full overflow-hidden bg-[#111111]">
        <img
            src="{{ asset(ltrim($primary['image'] ?? '/images/products/collection-lead.svg', '/')) }}"
            alt="{{ $primary['image_alt'] ?? 'KONTRA CAGE collection banner placeholder' }}"
            width="{{ $primary['width'] ?? 1920 }}"
            height="{{ $primary['height'] ?? 760 }}"
            loading="lazy"
            decoding="async"
            class="h-[340px] w-full object-cover object-center sm:h-[420px] lg:h-[480px]"
        >
    </div>

    {{-- Plain centered uppercase mono caption below banner --}}
    <div class="flex h-[56px] w-full items-center justify-center bg-white px-5">
        <h2 id="collection-heading" class="font-mono text-[11px] font-normal uppercase tracking-[0.06em] text-black">
            @if($primaryUrl)
                <a
                    href="{{ $primaryUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="transition-opacity hover:opacity-50"
                >
                    {{ $collection['title'] ?? 'LATEST COLLECTION' }}
                </a>
            @else
                <a href="#catalog" class="transition-opacity hover:opacity-50">
                    {{ $collection['title'] ?? 'LATEST COLLECTION' }}
                </a>
            @endif
        </h2>
    </div>
</section>
