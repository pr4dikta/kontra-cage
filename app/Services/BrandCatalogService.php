<?php

namespace App\Services;

class BrandCatalogService
{
    /**
     * Return all normalized view data for the single-page brand showcase.
     *
     * @return array<string, mixed>
     */
    public function getShowcaseData(): array
    {
        $brand = config('kontra.brand', []);
        $seo = config('kontra.seo', []);
        $collection = config('kontra.collection', []);
        $rawProducts = config('kontra.products', []);

        $shopeeStoreUrl = $this->normalizeExternalUrl(config('kontra.links.shopee_store_url'));
        $instagramUrl = $this->normalizeExternalUrl(config('kontra.links.instagram_url'));

        $socialLinks = $this->buildSocialLinks($shopeeStoreUrl, $instagramUrl);

        $canonicalUrl = $this->normalizeExternalUrl($seo['canonical_url'] ?? '')
            ?? url('/');

        $ogImage = $this->resolveAssetUrl($seo['og_image'] ?? null)
            ?? asset('images/branding/og-placeholder.svg');

        if (isset($collection['primary']) && is_array($collection['primary'])) {
            $collection['primary']['resolved_shopee_url'] = $this->resolveProductUrl(
                $collection['primary']['shopee_url'] ?? null,
                $shopeeStoreUrl
            );
        }
        if (isset($collection['secondary']) && is_array($collection['secondary'])) {
            $collection['secondary']['resolved_shopee_url'] = $this->resolveProductUrl(
                $collection['secondary']['shopee_url'] ?? null,
                $shopeeStoreUrl
            );
        }

        $products = array_map(function (array $product) use ($shopeeStoreUrl): array {
            $product['resolved_shopee_url'] = $this->resolveProductUrl(
                $product['shopee_url'] ?? null,
                $shopeeStoreUrl
            );
            $product['is_product_link'] = $this->normalizeExternalUrl($product['shopee_url'] ?? null) !== null;

            return $product;
        }, $rawProducts);

        $organizationSchema = $this->buildOrganizationSchema(
            $brand['name'] ?? 'KONTRA CAGE',
            $this->normalizeExternalUrl($seo['canonical_url'] ?? ''),
            $socialLinks
        );

        return [
            'brand' => $brand,
            'seo' => [
                'title' => $seo['title'] ?? 'KONTRA CAGE — Official Brand Website',
                'description' => $seo['description'] ?? 'Discover KONTRA CAGE and explore our latest collection. Visit our official Shopee store to shop the collection.',
                'canonical_url' => $canonicalUrl,
                'og_image' => $ogImage,
                'twitter_card' => $seo['twitter_card'] ?? 'summary_large_image',
                'locale' => $seo['locale'] ?? 'en_US',
                'has_confirmed_domain' => $this->normalizeExternalUrl($seo['canonical_url'] ?? '') !== null,
                'organization_schema' => $organizationSchema,
            ],
            'links' => [
                'shopee_store_url' => $shopeeStoreUrl,
                'instagram_url' => $instagramUrl,
                'social' => $socialLinks,
            ],
            'collection' => $collection,
            'products' => $products,
        ];
    }

    /**
     * Resolve product-level Shopee URL, falling back to store-level URL or null.
     */
    public function resolveProductUrl(?string $productUrl, ?string $storeUrl): ?string
    {
        return $this->normalizeExternalUrl($productUrl) ?? $storeUrl;
    }

    /**
     * Validate and return an external HTTP/HTTPS URL, or null when unset/invalid.
     */
    private function normalizeExternalUrl(?string $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        $validated = filter_var($trimmed, FILTER_VALIDATE_URL);
        if ($validated === false) {
            return null;
        }

        $scheme = strtolower((string) parse_url($validated, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        return $validated;
    }

    /**
     * Resolve an absolute URL for OG metadata images.
     */
    private function resolveAssetUrl(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        $external = $this->normalizeExternalUrl($path);
        if ($external !== null) {
            return $external;
        }

        return asset(ltrim($path, '/'));
    }

    /**
     * Build the social link list without inventing unconfirmed accounts.
     *
     * @return array<int, array{label: string, url: string|null, status: string}>
     */
    private function buildSocialLinks(?string $shopeeUrl, ?string $instagramUrl): array
    {
        $links = [
            [
                'label' => 'Shopee Store',
                'url' => $shopeeUrl,
                'status' => $shopeeUrl ? 'active' : 'pending',
            ],
            [
                'label' => 'Instagram',
                'url' => $instagramUrl,
                'status' => $instagramUrl ? 'active' : 'pending',
            ],
        ];

        $extra = config('kontra.links.social', []);
        if (is_array($extra)) {
            foreach ($extra as $item) {
                $url = $this->normalizeExternalUrl($item['url'] ?? null);
                if (! empty($item['label']) && $url !== null) {
                    $links[] = [
                        'label' => (string) $item['label'],
                        'url' => $url,
                        'status' => 'active',
                    ];
                }
            }
        }

        return $links;
    }

    /**
     * Only emit Organization JSON-LD when an official domain URL is configured.
     * Avoids publishing placeholder or unconfirmed structured data.
     *
     * @param  array<int, array{label: string, url: string|null, status: string}>  $socialLinks
     * @return array<string, mixed>|null
     */
    private function buildOrganizationSchema(string $name, ?string $canonicalUrl, array $socialLinks): ?array
    {
        if ($canonicalUrl === null) {
            return null;
        }

        $sameAs = array_values(array_filter(array_map(
            fn (array $link): ?string => $link['url'],
            $socialLinks
        )));

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $name,
            'url' => $canonicalUrl,
        ];

        if ($sameAs !== []) {
            $schema['sameAs'] = $sameAs;
        }

        return $schema;
    }
}
