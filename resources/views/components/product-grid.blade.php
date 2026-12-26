@props([
    'products' => [],
    'shopeeUrl' => null,
])

<section
    id="catalog"
    aria-label="Product catalog showcase"
    x-data="{
        canLeft: false,
        canRight: true,
        update() {
            const el = this.$refs.track;
            if (!el) return;
            this.canLeft = el.scrollLeft > 4;
            this.canRight = el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
        },
        move(dir) {
            const el = this.$refs.track;
            if (!el) return;
            el.scrollBy({ left: dir * Math.max(260, el.clientWidth * 0.65), behavior: 'smooth' });
        }
    }"
    x-init="$nextTick(() => update())"
    @resize.window="update()"
    class="relative w-full bg-white pb-10 pt-0"
>
    {{-- Full-bleed horizontal product showcase strip (4px gap, peeking edges) --}}
    <div class="relative w-full">
        <div
            x-ref="track"
            @scroll.passive="update()"
            class="no-scrollbar flex snap-x snap-mandatory gap-[4px] overflow-x-auto px-0 scroll-smooth"
        >
            @foreach($products as $product)
                <div class="w-[78vw] max-w-[338px] shrink-0 snap-center sm:w-[230px] sm:snap-start lg:w-[224px] xl:w-[calc((100%-20px)/5.5)]">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>

        {{-- Minimal Left / Right Chevrons --}}
        <button
            type="button"
            x-show="canLeft"
            x-cloak
            @click="move(-1)"
            aria-label="Scroll catalog left"
            class="hidden h-10 w-10 cursor-pointer items-center justify-center bg-white/85 text-black transition-opacity hover:bg-white sm:flex sm:absolute sm:left-2 sm:top-[38%] sm:-translate-y-1/2"
        >
            <i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
        </button>

        <button
            type="button"
            x-show="canRight"
            @click="move(1)"
            aria-label="Scroll catalog right"
            class="hidden h-10 w-10 cursor-pointer items-center justify-center bg-white/85 text-black transition-opacity hover:bg-white sm:flex sm:absolute sm:right-2 sm:top-[38%] sm:-translate-y-1/2"
        >
            <i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
        </button>
    </div>

    {{-- Centered minimalist pill CTA below track (matches reference BOARDS button) --}}
    <div class="mt-8 flex justify-center px-5">
        @if($shopeeUrl)
            <a
                href="{{ $shopeeUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="kc-pill gap-1.5"
            >
                <span>Shop on Shopee</span>
                <i data-lucide="arrow-up-right" class="h-3 w-3" aria-hidden="true"></i>
            </a>
        @else
            <span
                class="kc-pill-disabled"
                title="Set SHOPEE_STORE_URL in .env to activate"
                aria-disabled="true"
            >
                Shop on Shopee — Pending
            </span>
        @endif
    </div>
</section>
