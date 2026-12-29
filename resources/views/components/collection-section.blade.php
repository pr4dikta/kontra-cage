@props(['collection', 'shopeeUrl' => null])

@php
    $slides = $collection['slides'] ?? [];
    $primaryUrl = $collection['primary']['resolved_shopee_url'] ?? $shopeeUrl;
@endphp

<section id="collection" aria-labelledby="collection-heading" x-data="{
    slides: @js($slides),
    activeSlide: 0,

    nextSlide() {
        if (this.slides.length < 2) return;

        this.activeSlide =
            (this.activeSlide + 1) % this.slides.length;
    },

    prevSlide() {
        if (this.slides.length < 2) return;

        this.activeSlide =
            (this.activeSlide - 1 + this.slides.length) %
            this.slides.length;
    },

    goToSlide(index) {
        this.activeSlide = index;
    }
}" class="w-full bg-white">

    {{-- FULL-BLEED COLLECTION SLIDER --}}
    <div class="relative aspect-[1920/760] w-full overflow-hidden bg-[#111111]">

        {{-- SLIDE IMAGES --}}
        <template x-for="(slide, index) in slides" :key="slide.id">
            <div x-show="activeSlide === index" x-transition:enter="transition ease-in-out duration-700"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in-out duration-700" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="absolute inset-0 z-0">
                <img :src="slide.image" :alt="slide.image_alt" :width="slide.width || 1920"
                    :height="slide.height || 760" loading="eager" decoding="async"
                    class="block h-full w-full object-cover object-center">
            </div>
        </template>

        {{-- PREVIOUS BUTTON --}}
        <button type="button" @click="prevSlide()" :disabled="slides.length < 2" aria-label="Previous collection slide"
            class="absolute left-2 top-1/2 z-50 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center border border-white/80 bg-black/60 text-white transition-colors hover:bg-white hover:text-black disabled:cursor-not-allowed disabled:opacity-40 sm:left-4 sm:h-10 sm:w-10 md:left-6 md:h-11 md:w-11">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter" class="h-4 w-4 shrink-0 sm:h-5 sm:w-5"
                aria-hidden="true">
                <path d="M15 18L9 12L15 6" />
            </svg>
        </button>

        {{-- NEXT BUTTON --}}
        <button type="button" @click="nextSlide()" :disabled="slides.length < 2" aria-label="Next collection slide"
            class="absolute right-2 top-1/2 z-50 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center border border-white/80 bg-black/60 text-white transition-colors hover:bg-white hover:text-black disabled:cursor-not-allowed disabled:opacity-40 sm:right-4 sm:h-10 sm:w-10 md:right-6 md:h-11 md:w-11">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter" class="h-4 w-4 shrink-0 sm:h-5 sm:w-5"
                aria-hidden="true">
                <path d="M9 18L15 12L9 6" />
            </svg>
        </button>

        {{-- SLIDE INDICATORS --}}
        <div x-show="slides.length > 1"
            class="absolute bottom-2.5 left-1/2 z-50 flex -translate-x-1/2 items-center gap-1.5 sm:bottom-4 sm:gap-2">
            <template x-for="(slide, index) in slides" :key="slide.id">
                <button type="button" @click="goToSlide(index)" :aria-label="`Go to collection slide ${index + 1}`"
                    :aria-current="activeSlide === index ? 'true' : 'false'" class="h-1 cursor-pointer transition-all duration-300"
                    :class="activeSlide === index ?
                        'w-6 bg-white sm:w-8' :
                        'w-2.5 bg-white/40 hover:bg-white sm:w-3'"></button>
            </template>
        </div>

        {{-- SLIDE COUNTER --}}
        {{-- <div
            class="absolute bottom-5 left-5 z-50 font-mono text-[10px] uppercase tracking-widest text-white md:left-10">
            <span x-text="String(activeSlide + 1).padStart(2, '0')"></span>
            <span class="mx-1">/</span>
            <span x-text="String(slides.length).padStart(2, '0')"></span>
        </div> --}}

    </div>

    {{-- COLLECTION CAPTION --}}
    <div class="flex h-[56px] w-full items-center justify-center bg-white px-5">
        <h2 id="collection-heading" class="font-mono text-[11px] font-normal uppercase tracking-[0.06em] text-black">
            @if ($primaryUrl)
                <a href="{{ $primaryUrl }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 hover:opacity-50">
                    <span
                        x-text="slides[activeSlide]?.caption ?? '{{ $collection['title'] ?? 'LATEST COLLECTION' }}'"></span>

                    <i data-lucide="arrow-up-right" class="h-3 w-3" aria-hidden="true"></i>
                </a>
            @else
                <a href="#catalog" class="hover:opacity-50"
                    x-text="slides[activeSlide]?.caption ?? '{{ $collection['title'] ?? 'LATEST COLLECTION' }}'"></a>
            @endif
        </h2>
    </div>

</section>
