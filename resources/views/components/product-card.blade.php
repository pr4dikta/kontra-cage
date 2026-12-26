@props([
    'product',
])

@php
    $shopUrl = $product['resolved_shopee_url'] ?? null;
@endphp

<article class="group flex h-full w-full flex-col bg-white">
    {{-- Frameless gallery cutout image (0px radius, no borders/shadows) --}}
    @if($shopUrl)
        <a
            href="{{ $shopUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="block overflow-hidden bg-[#f6f6f4]"
            aria-label="{{ $product['name'] }} — Shop on Shopee"
        >
            <img
                src="{{ asset(ltrim($product['image'] ?? '/images/products/product-01.svg', '/')) }}"
                alt="{{ $product['image_alt'] ?? $product['name'] }}"
                width="{{ $product['width'] ?? 600 }}"
                height="{{ $product['height'] ?? 900 }}"
                loading="lazy"
                decoding="async"
                class="aspect-[2/3] w-full object-cover transition-opacity duration-200 group-hover:opacity-85"
            >
        </a>
    @else
        <div class="block overflow-hidden bg-[#f6f6f4]">
            <img
                src="{{ asset(ltrim($product['image'] ?? '/images/products/product-01.svg', '/')) }}"
                alt="{{ $product['image_alt'] ?? $product['name'] }}"
                width="{{ $product['width'] ?? 600 }}"
                height="{{ $product['height'] ?? 900 }}"
                loading="lazy"
                decoding="async"
                class="aspect-[2/3] w-full object-cover"
            >
        </div>
    @endif

    {{-- Minimal left-aligned 2-line caption 10px below image --}}
    <div class="mt-[10px] space-y-0.5 text-left font-mono text-[11px] font-normal uppercase leading-[1.35] tracking-[0.02em]">
        <h3 class="text-black">
            @if($shopUrl)
                <a
                    href="{{ $shopUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="transition-opacity hover:opacity-50"
                >
                    {{ $product['name'] }}
                </a>
            @else
                <span>{{ $product['name'] }}</span>
            @endif
        </h3>

        <p class="text-[#737373]">
            @if(! empty($product['price']))
                {{ $product['price'] }}
            @elseif($shopUrl)
                Shop on Shopee
            @else
                Placeholder / Link Pending
            @endif
        </p>
    </div>
</article>
