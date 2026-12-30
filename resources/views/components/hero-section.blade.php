@props(['brand', 'shopeeUrl' => null])

@php
    $heroSlides = $brand['hero_slides'] ?? [];
@endphp

<section id="home" aria-label="{{ $brand['name'] ?? 'KONTRA CAGE' }} hero showcase" x-data="{
    slides: @js($heroSlides),
    activeSlide: 0,
    timer: null,
    autoplay: @js($brand['hero_autoplay'] ?? true),
    interval: @js($brand['hero_interval'] ?? 2500),
    touchStartX: 0,

    init() {
        this.startAutoplay();
    },

    destroy() {
        this.stopAutoplay();
    },

    startAutoplay() {
        this.stopAutoplay();

        if (this.autoplay && this.slides.length > 1) {
            this.timer = window.setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            }, this.interval);
        }
    },

    stopAutoplay() {
        if (this.timer !== null) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    nextSlide() {
        if (this.slides.length < 2) return;

        this.activeSlide = (this.activeSlide + 1) % this.slides.length;
        this.startAutoplay();
    },

    prevSlide() {
        if (this.slides.length < 2) return;

        this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
        this.startAutoplay();
    },

    goToSlide(index) {
        this.activeSlide = index;
        this.startAutoplay();
    },

    onTouchStart(event) {
        this.touchStartX = event.changedTouches[0]?.clientX ?? 0;
    },

    onTouchEnd(event) {
        if (this.slides.length < 2) return;

        const endX = event.changedTouches[0]?.clientX ?? 0;
        const diff = endX - this.touchStartX;

        if (Math.abs(diff) > 40) {
            diff < 0 ? this.nextSlide() : this.prevSlide();
        }
    }
}"
    class="w-full bg-white pt-[46px] lg:pt-0">
    {{-- RESPONSIVE HERO SLIDER --}}
    <div @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()" @touchstart.passive="onTouchStart($event)"
        @touchend.passive="onTouchEnd($event)"
        class="
            relative
            aspect-[4/5]
            w-full
            overflow-hidden
            bg-[#111111]
            sm:aspect-[4/3]
            md:aspect-[16/9]
            lg:aspect-[1920/1000]
        ">
        {{-- SLIDE IMAGES --}}
        @foreach ($heroSlides as $index => $slide)
            <div x-show="activeSlide === {{ $index }}" @if ($index > 0) x-cloak @endif
                x-transition:enter="transition ease-in-out duration-500" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in-out duration-500"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="absolute inset-0 h-full w-full">
                <img src="{{ asset(ltrim($slide['image'], '/')) }}"
                    alt="{{ $slide['image_alt'] ?? ($brand['hero_image_alt'] ?? 'KONTRA CAGE hero slide') }}"
                    width="{{ $slide['width'] ?? 1920 }}" height="{{ $slide['height'] ?? 1000 }}" loading="eager"
                    @if ($index === 0) fetchpriority="high"
                        decoding="sync"
                    @else
                        decoding="async" @endif
                    class="
                        block
                        h-full
                        w-full
                        object-cover
                        object-center
                    ">
            </div>
        @endforeach

        {{-- PREVIOUS BUTTON --}}
        {{-- <button type="button" @click="prevSlide()" aria-label="Previous slide" x-show="slides.length > 1"
            class="absolute left-2 top-1/2 z-20 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center border border-black/30 bg-white/80 text-black transition-colors hover:border-black hover:bg-black hover:text-white sm:left-4 sm:h-10 sm:w-10 md:left-6 md:h-11 md:w-11">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter"
                class="h-4 w-4 shrink-0 sm:h-5 sm:w-5" aria-hidden="true">
                <path d="M15 18L9 12L15 6" />
            </svg>
        </button> --}}

        {{-- NEXT BUTTON --}}
        {{-- <button type="button" @click="nextSlide()" aria-label="Next slide" x-show="slides.length > 1"
            class="absolute right-2 top-1/2 z-20 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center border border-black/30 bg-white/80 text-black transition-colors hover:border-black hover:bg-black hover:text-white sm:right-4 sm:h-10 sm:w-10 md:right-6 md:h-11 md:w-11">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter"
                class="h-4 w-4 shrink-0 sm:h-5 sm:w-5" aria-hidden="true">
                <path d="M9 18L15 12L9 6" />
            </svg>
        </button> --}}

        {{-- SLIDE INDICATORS --}}
        {{-- <div x-show="slides.length > 1"
            class="absolute bottom-2.5 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1.5 sm:bottom-4 sm:gap-2">
            <template x-for="(slide, index) in slides" :key="slide.id">
                <button type="button" @click="goToSlide(index)" :aria-label="`Go to hero slide ${index + 1}`"
                    :aria-current="activeSlide === index ? 'true' : 'false'"
                    class="h-1 cursor-pointer transition-all duration-300"
                    :class="activeSlide === index ? 'w-6 bg-white sm:w-8' : 'w-2.5 bg-white/45 hover:bg-white sm:w-3'"></button>
            </template>
        </div> --}}
    </div>

    {{-- CAPTION --}}
    <div
        class="flex min-h-[52px] w-full shrink-0 items-center justify-center bg-white px-4 py-3 text-center sm:min-h-[68px] md:h-[80px] md:px-5 md:py-0">
        <h1 class="font-mono text-[10px] font-normal uppercase tracking-[0.06em] text-black sm:text-[11px]">
            @if ($shopeeUrl)
                <a href="{{ $shopeeUrl }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-1 transition-opacity hover:opacity-50">
                    <span x-text="slides[activeSlide]?.caption ?? '{{ $brand['hero_caption'] ?? 'NEW COLLECTION' }}'">
                        {{ $heroSlides[0]['caption'] ?? ($brand['hero_caption'] ?? 'NEW COLLECTION') }}
                    </span>
                    <i data-lucide="arrow-up-right" class="h-3 w-3 shrink-0" aria-hidden="true"></i>
                </a>
            @else
                <a href="#collection" class="transition-opacity hover:opacity-50"
                    x-text="slides[activeSlide]?.caption ?? '{{ $brand['hero_caption'] ?? 'NEW COLLECTION' }}'">
                    {{ $heroSlides[0]['caption'] ?? ($brand['hero_caption'] ?? 'NEW COLLECTION') }}
                </a>
            @endif
        </h1>
    </div>
</section>
