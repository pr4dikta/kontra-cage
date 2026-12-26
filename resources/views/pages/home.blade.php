@extends('layouts.app')

@section('content')
    <x-navbar
        :brand-name="$brand['name'] ?? 'KONTRA CAGE'"
        :shopee-url="$links['shopee_store_url'] ?? null"
    />

    <main class="bg-white">
        <x-hero-section
            :brand="$brand"
            :shopee-url="$links['shopee_store_url'] ?? null"
        />

        <x-collection-section
            :collection="$collection"
            :shopee-url="$links['shopee_store_url'] ?? null"
        />

        <x-product-grid
            :products="$products"
            :shopee-url="$links['shopee_store_url'] ?? null"
        />

        <x-brand-introduction
            :brand="$brand"
        />

        <x-shop-cta
            :shopee-url="$links['shopee_store_url'] ?? null"
            :brand-name="$brand['name'] ?? 'KONTRA CAGE'"
        />
    </main>

    <x-footer
        :brand-name="$brand['name'] ?? 'KONTRA CAGE'"
        :social-links="$links['social'] ?? []"
        :shopee-url="$links['shopee_store_url'] ?? null"
    />
@endsection
