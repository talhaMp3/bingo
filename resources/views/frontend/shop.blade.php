@extends('frontend.layouts.app')
{{-- @dd($featuredProducts) --}}
@php
    $siteName = 'Bingo Cycles';
    $pageImage = 'https://bingocycles.com/assets/images/logo.png';
    $bannerImage = asset('assets/images/inner-page-banner.png');
    if (isset($category) && $category) {
        if (isset($category->meta_title) && !empty($category->meta_title)) {
            $pageTitle = $category->meta_title;
             $pageImage = $category->image ? asset('storage/categories/' . $category->image) : 'https://bingocycles.com/assets/images/logo.png';
    $bannerImage = $category->banner_image ? asset('storage/categories/' . $category->banner_image) : asset('assets/images/inner-page-banner.png');
        } else {
            $pageTitle = $category->name . ' | Shop Online | ' . $siteName;
        }
        if (isset($category->meta_description)) {
            $pageDescription = $category->meta_description;
        }else{
            $pageDescription = 'Browse ' . $category->name . ' at ' . $siteName . '. Discover bicycles, dirt bikes, riding gear, and accessories with secure shipping and expert support.';
        }
    } elseif (!empty($searchQuery)) {
        $pageTitle = 'Search: "' . $searchQuery . '" | Shop Results | ' . $siteName;
        $pageDescription = 'Search results for "' . $searchQuery . '" at ' . $siteName . '. Explore matching bicycles, dirt bikes, and cycling accessories.';
         $pageImage = 'https://bingocycles.com/assets/images/logo.png';
            $bannerImage =  asset('assets/images/inner-page-banner.png');
    } else {
        $pageTitle = 'Shop Bicycles, Dirt Bikes & Cycling Gear | ' . $siteName;
        $pageDescription = 'Explore our curated collection of bicycles, dirt bikes, kids bikes and cycling gear at ' . $siteName . '. Quality products, expert support, and reliable shipping.';
    }

    $pageKeywords = 'bicycles, bikes, mountain bike, road bike, kids cycles, dirt bikes, cycling gear, helmets, accessories, Bingo Cycles shop';
   
    $pageUrl     = url()->current();
@endphp

@section('meta_title', $pageTitle)
@section('meta_description', $pageDescription)
@section('meta_keywords', $pageKeywords)
@section('meta_image', $pageImage)
@section('meta_url', $pageUrl)
@section('meta_author', $siteName)



{{-- STRUCTURED DATA --}}
@section('structured_data')
    @php
        $breadcrumbs = [
            [
                '@type'    => 'ListItem',
                'position' => 1,
                'name'     => 'Home',
                'item'     => url('/'),
            ],
            [
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => isset($category) && $category ? $category->name : 'Shop',
                'item'     => $pageUrl,
            ],
        ];

        $itemsForSchema = [];
        foreach ($featuredProducts as $index => $p) {
            $itemsForSchema[] = [
                '@type'    => 'Product',
                'position' => $index + 1,
                'name'     => $p->name,
                'sku'      => $p->sku ?? null,
                'image'    => isset($p->image[0]) ? asset('storage/products/' . $p->image[0]) : $pageImage,
                'category' => optional($p->category)->name,
                'brand'    => optional($p->brand)->name,
                'offers'   => [
                    '@type'         => 'Offer',
                    'price'         => (string) ($p->discount_price ?: $p->price),
                    'priceCurrency' => 'INR',
                    'availability'  => ($p->stock_quantity ?? 0) > 0
                        ? 'https://schema.org/InStock'
                        : 'https://schema.org/OutOfStock',
                ],
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'       => 'WebPage',
                    'name'        => $pageTitle,
                    'url'         => $pageUrl,
                    'description' => $pageDescription,
                    'isPartOf'    => [
                        '@type' => 'WebSite',
                        'name'  => $siteName,
                        'url'   => config('app.url'),
                    ],
                ],
                [
                    '@type'           => 'BreadcrumbList',
                    'itemListElement' => $breadcrumbs,
                ],
                [
                    '@type'           => 'ItemList',
                    'name'            => 'Shop Products',
                    'itemListElement' => $itemsForSchema,
                ],
            ],
        ];

        if (!empty($searchQuery)) {
            $schema['@graph'][] = [
                '@type'       => 'SearchAction',
                'target'      => url()->current() . '?search={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ];
        }
    @endphp

    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection
@section('content')
<!-- main start -->
<main class="pt-12">
    <!-- hero section start -->
    @if (!empty($searchQuery))
    <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
        style="background-image: url({{$bannerImage}});">
        <div class="container-fluid">
            <span class="text-animation-word text-h2 text-n100 mb-3">
               Search Results for: "{{ $searchQuery }}"
            </span>
        </div>
    </section>
    @else
    <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
        style="background-image: url({{$bannerImage}});">
        <div class="container-fluid">
            <span class="text-animation-word text-h1 text-n100 mb-3">
                @if (isset($category))
                    {{ $category->name }}
                @else
                    Shop
                @endif
            </span>
        </div>
    </section>
    @endif
    
    <!-- hero section end -->

    <!-- product section start -->
    <section class="product-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120">
        <div class="container-fluid">

            <!-- tab content 1 -->
            <div class="tab-content active" data-tab="all">
                <div class="row g-0 mb-1">
                    @foreach ($featuredProducts as $item)
                    @php
                    $images = $item->image ?? [];
                    $firstImage = $images[0] ?? null;
                    $isNew = $item->created_at?->greaterThan(now()->subDays(7));
                    $discountPercent = null;
                    if ($item->price && $item->discount_price && $item->discount_price < $item->price) {
                        $discountPercent = round((($item->price - $item->discount_price) / $item->price) * 100);
                        }
                        $inWishlist = $item->is_in_wishlist ?? false;
                        $inCart = $item->is_in_cart ?? false;
                        @endphp

                        <div class="col-lg-3 col-xs-4  @if ($item->stock_quantity <= 0) opacity-25  @endif  ">
                            <div class="product-card2 position-relative p-xl-10 p-lg-8 p-6 bg-n0 border border-n100-5 box-style box-n20 card-tilt">

                                {{-- BADGE SECTION --}}
                                @if($isNew)
                                <div
                                    class="product-type py-lg-3 py-2 ps-lg-4 ps-2 pe-lg-6 pe-4 bg-secondary2 position-absolute top-0 start-0 parallelogram-path z-2 opacity-100">
                                    <span class="text-sm text-n0">New</span>
                                </div>
                                @elseif($discountPercent)
                                <div
                                    class="product-type py-lg-3 py-2 ps-lg-4 ps-2 pe-lg-6 pe-4 bg-secondary2 position-absolute top-0 start-0 parallelogram-path z-2">
                                    <span class="text-sm text-n0">-{{ $discountPercent }}%</span>
                                </div>
                                @endif

                                <div class="product-thumb-wrapper position-relative">
                                    <button
                                        class="single-wishlist-btn text-secondary2 text-xl icon-52px bg-n0 position-absolute top-0 right-0 z-3 tooltip-btn tooltip-left btn-add-to-wishlist "
                                        data-product-id="{{ $item->id }}" data-product-name="{{ $item->name }}"
                                        data-in-wishlist="{{ $inWishlist ? '1' : '0' }}"
                                        data-tooltip="{{ $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                        @if ($inWishlist)
                                        <i class="ph-heart ph-fill "></i>
                                        @else
                                        <i class="ph ph-heart"></i>
                                        @endif
                                    </button>

                                    <div class="product-thumb reveal-left hover-cursor">
                                        <a href="{{ route('shop.product', ['productSlug' => $item->slug]) }}" class="product-thumb-link d-block">
                                            <img class="w-100" src="{{ asset('storage/products/' . $firstImage) }}"
                                                alt="{{ $item->name }}">
                                        </a>
                                    </div>
                                </div>

                                <span class="d-block h-1px w-100 bg-n100-1 mb-lg-6 mb-4 mt-lg-10 mt-6"></span>

                                <div class="product-info-wrapper">
                                    <h4 class="text-animation-line text-n100 mb-2 hover-text-secondary2">
                                        <a href="{{ route('shop.product', ['productSlug' => $item->slug]) }}">{{ $item->name }}</a>
                                    </h4>
                                    <span class="text-sm fw-normal text-n50">{{ $item->category->name }}</span>

                                    <div class="d-between flex-wrap gap-4 mt-3">
                                        <div class="d-grid">
                                            @if($discountPercent)
                                            <span class="text-sm text-n50 text-decoration-line-through">₹{{
                                                number_format($item->price) }}</span>
                                            <span class="text-xl fw-semibold text-secondary2">₹{{
                                                number_format($item->discount_price) }}</span>
                                            @else
                                            <span class="text-xl fw-semibold text-secondary2">₹{{
                                                number_format($item->price) }}</span>
                                            @endif
                                        </div>
                                        @if ($item->stock_quantity <= 0)
                                                <button type="button" class="outline-btn text-n100 fw-medium box-style box-secondary2 " disabled>
                                                    <i class="ph ph-x-circle"></i>
                                                    OUT OF STOCK
                                            
                                        </button>
                                        
                                        @elseif ($inCart)
                                        <button type="button" onclick="return window.location='{{ route('home') }}' "
                                            class="outline-btn text-n100 fw-medium box-style box-secondary2 "
                                            data-product-id="{{ $item->id }}" data-product-name="{{ $item->name }}"
                                            data-in-cart="{{ $inCart ? '1' : '0' }}">
                                            <i class=" {{ $inCart ? 'ph ph-check' : 'ph ph-shopping-cart' }} "></i>
                                            {{ $inCart ? 'GO TO CART' : 'ADD TO CART' }}
                                        </button>
                                            
                                        @else
                                            
                                        <button type="button"
                                        class="outline-btn text-n100 fw-medium box-style box-secondary2 btn-add-to-cart"
                                        data-product-id="{{ $item->id }}" data-product-name="{{ $item->name }}"
                                        data-in-cart="{{ $inCart ? '1' : '0' }}">
                                        <i class=" {{ $inCart ? 'ph ph-check' : 'ph ph-shopping-cart' }} "></i>
                                        {{ $inCart ? 'GO TO CART' : 'ADD TO CART' }}
                                    </button>
                                    @endif
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                </div>
            </div>

            <!-- Pagination start -->
            @if ($featuredProducts->hasPages())
            <div class="row mt-60">
                <div class="col-12">
                    <div class="pagination-wrapper d-flex justify-content-center align-items-center gap-3 flex-wrap">
                        {{-- Previous Page Link --}}
                        @if ($featuredProducts->onFirstPage())
                            <button class="pagination-btn" disabled aria-label="Previous page">
                                <i class="ph ph-arrow-left"></i>
                            </button>
                        @else
                            <a href="{{ $featuredProducts->previousPageUrl() }}" class="pagination-btn" aria-label="Previous page">
                                <i class="ph ph-arrow-left"></i>
                            </a>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($featuredProducts->getUrlRange(1, $featuredProducts->lastPage()) as $page => $url)
                            @if ($page == $featuredProducts->currentPage())
                                <button class="pagination-btn active" disabled aria-current="page" aria-label="Current page, page {{ $page }}">
                                    {{ $page }}
                                </button>
                            @else
                                <a href="{{ $url }}" class="pagination-btn" aria-label="Go to page {{ $page }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($featuredProducts->hasMorePages())
                            <a href="{{ $featuredProducts->nextPageUrl() }}" class="pagination-btn" aria-label="Next page">
                                <i class="ph ph-arrow-right"></i>
                            </a>
                        @else
                            <button class="pagination-btn" disabled aria-label="Next page">
                                <i class="ph ph-arrow-right"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            <!-- Pagination end -->

        </div>
    </section>
    <!-- product section end -->


</main>
<!-- main end -->
<style>
    /* Pagination Styles */
.pagination-wrapper {
    margin-top: 60px;
    padding: 30px 0;
    border-top: 1px solid var(--n100-5, #f0f0f0);
}

.pagination-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 12px;
    border: 2px solid var(--n100-2, #e0e0e0);
    border-radius: 6px;
    background-color: var(--n0, #ffffff);
    color: var(--n100, #333333);
    font-weight: 500;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    gap: 6px;
}

.pagination-btn:hover:not(:disabled) {
    border-color: var(--secondary2, #FF6B6B);
    color: var(--secondary2, #FF6B6B);
    background-color: rgba(255, 107, 107, 0.05);
    transform: translateY(-2px);
}

.pagination-btn.active {
    background-color: var(--secondary2, #FF6B6B);
    color: var(--n0, #ffffff);
    border-color: var(--secondary2, #FF6B6B);
    cursor: default;
    pointer-events: none;
}

.pagination-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    color: var(--n50, #999999);
    border-color: var(--n100-1, #f5f5f5);
}

/* Responsive Pagination */
@media (max-width: 768px) {
    .pagination-wrapper {
        gap: 8px !important;
    }

    .pagination-btn {
        min-width: 36px;
        height: 36px;
        padding: 0 8px;
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .pagination-wrapper {
        gap: 4px !important;
    }

    .pagination-btn {
        min-width: 32px;
        height: 32px;
        padding: 0 6px;
        font-size: 12px;
    }

    /* Hide page numbers on very small screens, show only prev/next */
    .pagination-btn:not(.pagination-btn:first-child):not(.pagination-btn:last-child) {
        display: none;
    }
}
</style>
@endsection