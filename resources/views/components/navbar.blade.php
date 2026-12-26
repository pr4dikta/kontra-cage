@props([
    'brandName' => 'KONTRA CAGE',
    'shopeeUrl' => null,
])

<header
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 40"
    @scroll.window="scrolled = window.scrollY > 40"
    @keydown.escape.window="open = false"
    class="fixed inset-x-0 top-0 z-50"
>
    {{-- Desktop Navigation (50px, transparent over hero, subtle white on scroll) --}}
    <div
        :class="scrolled ? 'bg-white/95 backdrop-blur-xs' : 'bg-transparent'"
        class="hidden h-[50px] w-full transition-colors duration-150 lg:block"
    >
        <div class="kc-grid h-full items-center px-5">
            {{-- Left 58%: Menu toggle + centered-left uppercase mono links --}}
            <div class="flex items-center">
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="site-menu-drawer"
                    class="inline-flex shrink-0 cursor-pointer items-center gap-2 font-mono text-[11px] font-normal uppercase tracking-[0.04em] text-black transition-opacity hover:opacity-50"
                >
                    <i x-show="!open" data-lucide="menu" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <i x-show="open" x-cloak data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Menu</span>
                </button>

                <nav aria-label="Primary navigation" class="mx-auto flex items-center gap-8">
                    <a href="#home" class="kc-nav-link">Home</a>
                    <a href="#collection" class="kc-nav-link">Collection</a>
                    <a href="#catalog" class="kc-nav-link">Catalog</a>
                    <a href="#about" class="kc-nav-link">About</a>
                </nav>
            </div>

            {{-- Right 42%: Minimal right-aligned Shopee link --}}
            <div class="flex items-center justify-end gap-6">
                @if($shopeeUrl)
                    <a
                        href="{{ $shopeeUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="kc-nav-link inline-flex items-center gap-1"
                    >
                        <span>Shop on Shopee</span>
                        <i data-lucide="arrow-up-right" class="h-3 w-3" aria-hidden="true"></i>
                    </a>
                @else
                    <a href="#shop" class="kc-nav-link" title="Shopee store URL pending configuration">
                        Shopee
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Mobile Navigation Bar (46px solid white with 1px light-gray dividers) --}}
    <div class="flex h-[46px] w-full items-stretch border-b border-[#e4e4e7] bg-white lg:hidden">
        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="site-menu-drawer"
            class="inline-flex w-[88px] shrink-0 cursor-pointer items-center justify-center gap-1.5 border-r border-[#e4e4e7] font-mono text-[11px] uppercase tracking-[0.04em] text-black"
        >
            <i x-show="!open" data-lucide="menu" class="h-3.5 w-3.5" aria-hidden="true"></i>
            <i x-show="open" x-cloak data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
            <span>Menu</span>
        </button>

        <a
            href="#home"
            class="flex flex-1 items-center justify-center px-2 font-mono text-[11px] uppercase tracking-[0.06em] text-black"
        >
            {{ $brandName }}
        </a>

        @if($shopeeUrl)
            <a
                href="{{ $shopeeUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex w-[76px] shrink-0 items-center justify-center border-l border-[#e4e4e7] font-mono text-[11px] uppercase tracking-[0.04em] text-black"
            >
                Shop
            </a>
        @else
            <a
                href="#shop"
                class="inline-flex w-[76px] shrink-0 items-center justify-center border-l border-[#e4e4e7] font-mono text-[11px] uppercase tracking-[0.04em] text-black"
            >
                Shop
            </a>
        @endif
    </div>

    {{-- Minimal Full-Width Slide-Down Menu Overlay --}}
    <div
        id="site-menu-drawer"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="border-b border-[#e4e4e7] bg-white px-5 py-8"
    >
        <div class="kc-grid gap-8">
            <nav aria-label="Menu drawer navigation" class="flex flex-col items-start gap-4">
                <a @click="open = false" href="#home" class="font-mono text-[12px] uppercase tracking-[0.06em] text-black hover:opacity-50">Home</a>
                <a @click="open = false" href="#collection" class="font-mono text-[12px] uppercase tracking-[0.06em] text-black hover:opacity-50">Latest Collection</a>
                <a @click="open = false" href="#catalog" class="font-mono text-[12px] uppercase tracking-[0.06em] text-black hover:opacity-50">Product Catalog</a>
                <a @click="open = false" href="#about" class="font-mono text-[12px] uppercase tracking-[0.06em] text-black hover:opacity-50">About</a>
            </nav>

            <div class="flex flex-col items-start justify-between gap-4 border-t border-[#e4e4e7] pt-6 lg:border-t-0 lg:pt-0">
                <p class="font-mono text-[11px] uppercase tracking-[0.04em] text-[#737373]">
                    Official Storefront
                </p>
                @if($shopeeUrl)
                    <a
                        href="{{ $shopeeUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="kc-pill gap-2"
                    >
                        <span>Shop on Shopee</span>
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                @else
                    <span class="kc-pill-disabled" aria-disabled="true">
                        Shopee URL Pending
                    </span>
                @endif
            </div>
        </div>
    </div>
</header>
