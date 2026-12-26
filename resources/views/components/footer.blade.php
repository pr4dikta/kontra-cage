@props([
    'brandName' => 'KONTRA CAGE',
    'socialLinks' => [],
    'shopeeUrl' => null,
])

<footer class="w-full bg-black text-white">
    <div class="px-5 pb-8 pt-10 lg:min-h-[380px] lg:flex lg:flex-col lg:justify-between">
        {{-- Top Row: Asymmetric 58% / 42% matching stark black gallery footer --}}
        <div class="kc-grid gap-10">
            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3">
                <div class="space-y-3">
                    <h2 class="font-mono text-[11px] font-normal uppercase tracking-[0.04em] text-[#737373]">
                        Navigation
                    </h2>
                    <ul class="space-y-2 font-mono text-[11px] uppercase tracking-[0.04em]">
                        <li><a href="#home" class="text-white transition-opacity hover:opacity-60">Home</a></li>
                        <li><a href="#collection" class="text-white transition-opacity hover:opacity-60">Collection</a></li>
                        <li><a href="#catalog" class="text-white transition-opacity hover:opacity-60">Catalog</a></li>
                        <li><a href="#about" class="text-white transition-opacity hover:opacity-60">About</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h2 class="font-mono text-[11px] font-normal uppercase tracking-[0.04em] text-[#737373]">
                        Store
                    </h2>
                    <ul class="space-y-2 font-mono text-[11px] uppercase tracking-[0.04em]">
                        <li>
                            @if($shopeeUrl)
                                <a
                                    href="{{ $shopeeUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 text-white transition-opacity hover:opacity-60"
                                >
                                    <span>Shopee Store</span>
                                    <i data-lucide="arrow-up-right" class="h-3 w-3" aria-hidden="true"></i>
                                </a>
                            @else
                                <span class="text-[#737373]">Shopee (Pending)</span>
                            @endif
                        </li>
                        <li class="text-[#737373]">External Checkout</li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h2 class="font-mono text-[11px] font-normal uppercase tracking-[0.04em] text-[#737373]">
                        Info
                    </h2>
                    <ul class="space-y-2 font-mono text-[11px] uppercase tracking-[0.04em] text-white">
                        <li>Brand Showcase</li>
                        <li class="text-[#737373]">No Internal Cart</li>
                    </ul>
                </div>
            </div>

            <div class="space-y-3 lg:pl-2">
                <h2 class="font-mono text-[11px] font-normal uppercase tracking-[0.04em] text-[#737373]">
                    Official Channels
                </h2>
                <x-social-links :links="$socialLinks" />
            </div>
        </div>

        {{-- Bottom Row after open black breathing room --}}
        <div class="mt-20 flex flex-col items-start justify-between gap-6 border-t border-white/10 pt-6 sm:flex-row sm:items-end lg:mt-32 lg:border-t-0 lg:pt-0">
            <a href="#home" class="font-display text-3xl uppercase leading-none tracking-[0.02em] text-white sm:text-4xl">
                {{ $brandName }}
            </a>

            <div class="flex flex-col items-start gap-1 font-mono text-[11px] uppercase tracking-[0.04em] sm:flex-row sm:items-center sm:gap-6">
                <span class="text-[#737373]">&copy; {{ date('Y') }} {{ $brandName }}</span>
                <span class="text-[#737373]">
                    {{ $shopeeUrl ? 'Official Shopee Store' : 'Domain & Store Links Pending' }}
                </span>
            </div>
        </div>
    </div>
</footer>
