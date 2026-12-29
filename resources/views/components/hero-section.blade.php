@props(['brand', 'shopeeUrl' => null])

<section id="home" aria-label="{{ $brand['name'] ?? 'KONTRA CAGE' }} hero showcase" x-data="{
    slides: @js($brand['hero_slides'] ?? []),
    activeSlide: 0,
    timer: null,
    autoplay: @js($brand['hero_autoplay'] ?? true),
    interval: @js($brand['hero_interval'] ?? 5000),

    init() {
        if (this.autoplay && this.slides.length > 1) {
            this.timer = window.setInterval(() => {
                this.nextSlide();
            }, this.interval);
        }
    },

    destroy() {
        window.clearInterval(this.timer);
    },

    nextSlide() {
        this.activeSlide =
            (this.activeSlide + 1) % this.slides.length;
    },

    prevSlide() {
        this.activeSlide =
            (this.activeSlide - 1 + this.slides.length) %
            this.slides.length;
    },

    goToSlide(index) {
        this.activeSlide = index;
    }
}"
    class="flex min-h-[100svh] w-full flex-col bg-white">
    {{-- FULL-BLEED HERO SLIDER --}}
    <div
        class="relative flex min-h-[calc(100svh-88px)] flex-1 w-full items-center justify-center overflow-hidden bg-[#e5e4df]">

        {{-- SLIDE IMAGES --}}
        <template x-for="(slide, index) in slides" :key="slide.id">
            <div x-show="activeSlide === index" x-transition:enter="transition ease-in-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in-out duration-300" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="absolute inset-0 h-full w-full">
                <picture>
                    <source media="(max-width: 640px)" :srcset="slide.image.phone">

                    <source media="(max-width: 1024px)" :srcset="slide.image.tablet">

                    <img :src="slide.image.desktop" :alt="slide.image_alt" :width="slide.width || 1920"
                        :height="slide.height || 1000" loading="eager" decoding="async"
                        class="absolute inset-0 block h-full w-full object-cover object-center">
                </picture>
            </div>
        </template>


        {{-- SLIDER NAVIGATION --}}
        {{-- <div x-show="slides.length > 1"
            class="absolute bottom-6 right-5 z-20 flex items-center gap-3 md:bottom-8 md:right-10"> --}}
        {{-- PREVIOUS --}}
        {{-- <button type="button" @click="prevSlide()" aria-label="Previous slide"
                class="flex h-9 w-9 items-center justify-center border border-black/40 bg-white/80 text-black hover:bg-black hover:text-white">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </button> --}}

        {{-- SLIDE INDICATORS --}}
        {{-- <div class= "flex items-center gap-2">
                <template x-for="(slide, index) in slides" :key="slide.id">
                    <button type="button" @click="goToSlide(index)" :aria-label="`Go to slide ${index + 1}`"
                        :aria-current="activeSlide === index ? 'true' : 'false'" class="h-1 transition-all duration-300"
                        :class="activeSlide === index ?
                            'w-8 bg-black' :
                            'w-3 bg-black/30 hover:bg-black/70'"></button>
                </template>
            </div> --}}

        {{-- NEXT --}}
        <button type="button" @click="nextSlide()" aria-label="Next slide"
            class="flex h-9 w-9 items-center justify-center border border-black/40 bg-white/80 text-black hover:bg-black hover:text-white">
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </button>
    </div>

    {{-- SLIDE COUNTER --}}
    {{-- <div x-show="slides.length > 1"
        class="absolute bottom-8 left-5 z-20 font-mono text-[10px] uppercase tracking-widest text-black md:left-10">
        <span x-text="String(activeSlide + 1).padStart(2, '0')"></span>

        <span class="mx-1">/</span>

        <span x-text="String(slides.length).padStart(2, '0')"></span>
    </div>
    </div> --}}

    {{-- CAPTION STRIP BELOW HERO --}}
    <div class="flex h-[88px] w-full shrink-0 items-center justify-center bg-white px-5">
        <h1 class="font-mono text-[11px] font-normal uppercase tracking-[0.06em] text-black">

            @if ($shopeeUrl)
                <a href="{{ $shopeeUrl }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 transition-opacity hover:opacity-50">
                    <span x-text="slides[activeSlide]?.caption ?? 'NEW COLLECTION'"></span>

                    <i data-lucide="arrow-up-right" class="h-3 w-3" aria-hidden="true"></i>
                </a>
            @else
                <a href="#collection" class="transition-opacity hover:opacity-50"
                    x-text="slides[activeSlide]?.caption ?? 'NEW COLLECTION'">
                </a>
            @endif

        </h1>
    </div>
</section>
