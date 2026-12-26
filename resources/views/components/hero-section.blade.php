@props([
    'brand',
    'shopeeUrl' => null,
])

<section
    id="home"
    aria-label="{{ $brand['name'] ?? 'KONTRA CAGE' }} hero showcase"
    class="flex min-h-[100svh] w-full flex-col bg-white"
>
    {{-- Full-bleed edge-to-edge hero visual with zero HTML clutter overlaid --}}
    <div class="relative flex flex-1 w-full items-center justify-center overflow-hidden bg-[#e5e4df]">
        <img
            src="{{ asset(ltrim($brand['hero_image'] ?? '/images/hero/hero-wallpaper.svg', '/')) }}"
            alt="{{ $brand['hero_image_alt'] ?? 'KONTRA CAGE editorial hero wallpaper placeholder' }}"
            width="{{ $brand['hero_image_width'] ?? 1920 }}"
            height="{{ $brand['hero_image_height'] ?? 1000 }}"
            fetchpriority="high"
            loading="eager"
            decoding="sync"
            class="h-full min-h-[calc(100svh-88px)] w-full object-cover object-center"
        >
    </div>

    {{-- Minimal centered caption strip directly below hero image (matches reference rhythm) --}}
    <div class="flex h-[88px] w-full shrink-0 items-center justify-center bg-white px-5">
        <h1 class="font-mono text-[11px] font-normal uppercase tracking-[0.06em] text-black">
            @if($shopeeUrl)
                <a
                    href="{{ $shopeeUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 transition-opacity hover:opacity-50"
                >
                    <span>{{ $brand['hero_caption'] ?? 'NEW COLLECTION' }}</span>
                    <i data-lucide="arrow-up-right" class="h-3 w-3" aria-hidden="true"></i>
                </a>
            @else
                <a href="#collection" class="transition-opacity hover:opacity-50">
                    {{ $brand['hero_caption'] ?? 'NEW COLLECTION' }}
                </a>
            @endif
        </h1>
    </div>
</section>
