@props([
    'shopeeUrl' => null,
    'brandName' => 'KONTRA CAGE',
])

<section
    id="shop"
    aria-labelledby="shop-cta-heading"
    class="w-full bg-white px-5 pb-20 pt-8"
>
    <div class="flex flex-col items-center justify-center gap-4 text-center">
        <h2 id="shop-cta-heading" class="font-mono text-[11px] font-normal uppercase tracking-[0.06em] text-[#737373]">
            Available on Shopee — Official {{ $brandName }} Store
        </h2>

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
                aria-disabled="true"
                title="Set SHOPEE_STORE_URL in .env to activate"
            >
                Shop on Shopee — Link Pending
            </span>
        @endif
    </div>
</section>
