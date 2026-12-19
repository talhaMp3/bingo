@extends('frontend.layouts.app')
{{-- @dd($product) --}}
@php
    use Illuminate\Support\Str;

    // Canonical URL (includes variant if present)
    $canonicalUrl = route('shop.product', [
        'productSlug' => $product->slug,
        'productVariant' => $selectedVariant->sku ?? null,
    ]);
    $bannerImage = $product->category->banner_image ? asset('storage/categories/' . $product->category->banner_image) : asset('assets/images/inner-page-banner.png');


    // Images (from JSON column)
    $rawImages = $product->image ?? [];
    if (is_string($rawImages)) {
        $rawImages = json_decode($rawImages, true) ?? [];
    }
    $rawImages = is_array($rawImages) ? $rawImages : [];
    $primaryImage = $rawImages[0] ?? 'placeholder.jpg';
    $primaryImageUrl = asset('storage/products/' . $primaryImage);

    // Meta title / description
    $baseTitle = $product->meta_title
        ?? ($product->name . ' | Buy Online at Bingo Cycles');

    $baseDescription = $product->meta_description
        ?? ($product->short_description
            ?: Str::limit(strip_tags($product->long_description ?? ''), 160));

    // Keywords
    $tags = $product->tags ?? '';
    $extraKeywords = implode(', ', [
        $product->name,
        optional($product->brand)->name,
        'bicycle',
        'bike',
        'cycle',
        'Bingo Cycles',
        'mountain bike',
        'road bike',
        'Bardoli',
        'Gujarat',
        'India',
    ]);
    $keywords = trim($tags . ($tags ? ', ' : '') . $extraKeywords, ', ');

    // Price / availability
    $displayPrice = $selectedVariant->price ?? $product->price;
    $displayDiscount = $selectedVariant->discount_price ?? $product->discount_price;
    $finalPrice = $displayDiscount && $displayDiscount < $displayPrice
        ? $displayDiscount
        : $displayPrice;

    $stockQty = $selectedVariant->stock_quantity ?? $product->stock_quantity;
    $availability = ($stockQty > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock';

    // Product JSON-LD
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'image' => array_map(function ($img) {
            return asset('storage/products/' . $img);
        }, $rawImages),
        'description' => $baseDescription,
        'sku' => $selectedVariant->sku ?? $product->sku,
        'brand' => [
            '@type' => 'Brand',
            'name' => optional($product->brand)->name ?? 'Bingo Cycles',
        ],
        'category' => optional($product->category)->name,
        'offers' => [
            '@type' => 'Offer',
            'itemCondition' => 'https://schema.org/NewCondition',
            'priceValidUntil' => now()->addYear()->format('Y-m-d'),
            'seller' => ['@type' => 'Organization', 'name' => 'Bingo Cycles'],
            'priceCurrency' => 'INR',
            'price' => $finalPrice,
            'availability' => $availability,
            'url' => $canonicalUrl,
        ],
    ];


@endphp

{{-- Primary meta --}}
@section('meta_title', $baseTitle)
@section('meta_description', $baseDescription)
@section('meta_image', $primaryImageUrl)
@section('meta_keywords', $keywords)
@section('meta_author', 'Bingo Cycles Team')
@section('meta_robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')
@section('canonical_url', $canonicalUrl)

{{-- Open Graph --}}
@section('og_type', 'product')
@section('og_url', $canonicalUrl)
@section('og_title', $baseTitle)
@section('og_description', $baseDescription)
@section('og_image', $primaryImageUrl)
@section('og_image_alt', $product->name . ' – Bingo Cycles')
@section('og_site_name', 'Bingo Cycles')

{{-- Twitter --}}
@section('twitter_card', 'summary_large_image')
@section('twitter_title', $baseTitle)
@section('twitter_description', $baseDescription)
@section('twitter_image', $primaryImageUrl)

{{-- Main structured data (Product) --}}
@section('structured_data')
    <script type="application/ld+json">
    {!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

{{-- Breadcrumbs for breadcrumb JSON-LD in layout --}}
@php
    $breadcrumbs = [
        [
            'name' => 'Home',
            'url' => route('home'),
        ],
        [
            'name' => 'Shop',
            'url' => route('shop.index'),
        ],
        [
            'name' => $product->name,
            'url' => $canonicalUrl,
        ],
    ];
@endphp
@section('content')
    {{-- @dd($product) --}}
    {{-- @dump($selectedVariant) --}}
    <main class="pt-12">
        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7" style="background-image: url({{ $bannerImage }});">
            <div class="container-fluid">
                <span class="text-animation-word text-h1 text-n100 mb-3">Shop Details</span>
            </div>
        </section>
        <!-- hero section end -->
        <!-- product details section start -->
        <section
            class="product-details-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120 border-bottom border-n100-1 overflow-lg-visible">
            <div class="container-fluid">
                <!-- product info -->
                <div class="row g-6 justify-content-between">
                    @php
                        // Show variant images if variant is selected, otherwise show product images
                        if ($selectedVariant) {
                            $variantImages = json_decode($selectedVariant->image ?? '[]', true) ?? [];
                            $images = !empty($variantImages) ? $variantImages : ($product->image ?? []);
                        } else {
                            $images = $product->image ?? [];
                        }
                    @endphp
                    <div class="col-lg-7">
                        <div class="position-sticky top-15">
                            {{-- MAIN SLIDER --}}
                            <div class="swiper product-swiper mb-6">
                                <div class="swiper-wrapper">
                                    @foreach($images as $img)
                                        <div class="swiper-slide">
                                            <div class="product-item zoomable-image-container position-relative bg-n20"
                                                data-lenis-prevent>
                                                <a href="{{ asset('storage/products/' . $img) }}"
                                                    class="product-popup-box d-block position-absolute bottom-0 start-0 mb-6 ms-6 z-2">
                                                    <span class="icon-40px border border-n100-1 radius-unset text-2xl bg-n0">
                                                        <i class="ph-fill ph-arrows-in-simple"></i>
                                                    </span>
                                                </a>
                                                <img class="w-100 radius-16" src="{{ asset('storage/products/' . $img) }}"
                                                    alt="{{ $product->name }}" loading="lazy"
                                                    onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            {{-- THUMBS + ARROWS --}}
                            <div class="position-relative z-1">
                                <div class="position-absolute top-50 start-0 z-3 translate-middle">
                                    <button
                                        class="thumb-prev icon-40px hover-text-n0 bg-n0 box-style box-secondary2 shadow-2">
                                        <i class="ph ph-caret-left"></i>
                                    </button>
                                </div>
                                <div class="position-absolute top-50 start-100 z-3 translate-middle">
                                    <button
                                        class="thumb-next icon-40px hover-text-n0 bg-n0 box-style box-secondary2 shadow-2">
                                        <i class="ph ph-caret-right"></i>
                                    </button>
                                </div>
                                <div class="swiper swiper-thumb">
                                    <div class="swiper-wrapper">
                                        @foreach($images as $img)
                                            <div class="swiper-slide bg-n20">
                                                <img class="w-100" src="{{ asset('storage/products/' . $img) }}"
                                                    alt="{{ $product->name }}" loading="lazy"
                                                    onerror="this.src='{{ asset('images/placeholder-thumb.jpg') }}'">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="position-sticky top-15">
                            @php
                                // UseSelectedVariantDataIfvailable, otherwise use product data
                                $displayName = $selectedVariant ? $product->name . ' - ' . $selectedVariant->variant_name :
                                    $product->name;
                                $displayPrice = $selectedVariant ? $selectedVariant->price : $product->price;
                                $displayDiscountPrice = $selectedVariant ? $selectedVariant->discount_price :
                                    $product->discount_price;
                                $displayStock = $selectedVariant ? $selectedVariant->stock_quantity : $product->stock_quantity;
                                $inStock = $displayStock > 0;
                            @endphp

                            <div class="d-flex align-items-center justify-content-between mb-lg-4 mb-md-3 mb-2">
                                <h1 class="text-h3 mb-lg-4 mb-2">{{ $displayName }}</h1>
                                <div>
                                    {{-- Wishlist button --}}
                                    @if (isset($selectedVariant->id))
                                        {{-- VARIANT-LEVEL WISHLIST --}}
                                        <button
                                            class="single-wishlist-btn text-secondary2 text-xl icon-52px bg-n0 position-absolute top-0 right-0 z-3 tooltip-btn tooltip-left btn-add-to-wishlist"
                                            data-product-id="{{ $product->id }}" data-variant-id="{{ $selectedVariant->id }}"
                                            data-product-name="{{ $product->name }}"
                                            data-in-wishlist="{{ $product->is_in_wishlist ? '1' : '0' }}"
                                            data-tooltip="{{ $product->is_in_wishlist ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                            @if ($product->is_in_wishlist)
                                                <i class="ph-heart ph-fill "></i>
                                            @else
                                                <i class="ph ph-heart"></i>
                                            @endif
                                        </button>
                                    @else
                                        {{-- PRODUCT-LEVEL WISHLIST --}}
                                        <button
                                            class="single-wishlist-btn text-secondary2 text-xl icon-52px bg-n0 position-absolute top-0 right-0 z-3 tooltip-btn tooltip-left btn-add-to-wishlist"
                                            data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}"
                                            data-in-wishlist="{{ $product->is_in_wishlist ? '1' : '0' }}"
                                            data-tooltip="{{ $product->is_in_wishlist ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                            @if ($product->is_in_wishlist)
                                                <i class="ph-heart ph-fill "></i>
                                            @else
                                                <i class="ph ph-heart"></i>
                                            @endif
                                        </button>
                                    @endif


                                </div>
                            </div>
                            <!-- Price Display -->
                            <div class="mb-lg-4 mb-2">
                                @if($displayDiscountPrice && $displayDiscountPrice < $displayPrice)
                                                        <h3 class="text-secondary2 mb-2">₹{{ number_format($displayDiscountPrice, 2) }} INR</h3>
                                                        <span class="text-n50 text-decoration-line-through">₹{{ number_format($displayPrice, 2)
                                                                }} INR</span>
                                                        <span class="badge bg-success ms-2">
                                                            Save {{ number_format((($displayPrice - $displayDiscountPrice) / $displayPrice) *
                                    100, 0) }}%
                                                        </span>
                                @else
                                    <h3 class="text-n100 mb-2">₹{{ number_format($displayPrice, 2) }} INR</h3>
                                @endif
                            </div>
                            <!-- Stock Status -->
                            <div class="mb-lg-4 mb-2">
                                @if($inStock)
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        <i class="ph ph-check-circle me-1"></i>In Stock
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger px-3 py-2">
                                        <i class="ph ph-x-circle me-1"></i>Out of Stock
                                    </span>
                                @endif
                            </div>
                            <p class="text-n50 text-base">{!! $product->short_description ?? '' !!}</p>
                            @if($selectedVariant)
                                                <div class="alert alert-info mt-3">
                                                    <i class="ph ph-info me-2"></i>
                                                    <strong>Selected Variant:</strong> {{ $selectedVariant->variant_name }} (SKU: {{
                                $selectedVariant->sku }})
                                                </div>
                            @endif
                            <span class="d-block my-lg-8 my-md-6 my-4 border-bottom border-n100-1"></span>
                            <!-- Available Variants -->
                            <!-- Available Variants -->
                            <div
                                class="d-flex align-items-center justify-content-between flex-wrap gap-4 mb-lg-8 mb-md-6 mb-4">
                                <div class="d-grid gap-lg-4 gap-2 w-100">
                                    <span class="text-h6">Available Options:</span>
                                    <div class="row g-3">
                                        {{-- Always Show Original Product Card --}}
                                        @php
                                            $productImages = $product->image ?? [];
                                            $firstProductImage = $productImages[0] ?? 'placeholder.jpg';
                                            $productInStock = $product->stock_quantity > 0;
                                            $isOriginalSelected = !$selectedVariant;
                                            // Original is selected when no variant is selected
                                        @endphp
                                        <div class="col-6 col-md-4">
                                            <div class="variant-card border rounded overflow-hidden bg-white {{ $isOriginalSelected ? 'border-primary border-3' : '' }}"
                                                role="button" tabindex="0"
                                                onclick="window.location.href='{{ route('shop.product', ['productSlug' => $product->slug]) }}';"
                                                aria-label="View {{ $product->name }}"
                                                style="cursor: pointer; transition: transform 0.2s;"
                                                onmouseover="this.style.transform='translateY(-2px)'"
                                                onmouseout="this.style.transform='translateY(0)'">
                                                <div class="position-relative"
                                                    style="padding-top: 100%; background: #f8f9fa;">
                                                    <img src="{{ asset('storage/products/' . $firstProductImage) }}"
                                                        class="position-absolute top-0 start-0 w-100 h-100"
                                                        style="object-fit: cover;" alt="{{ $product->name }}" loading="lazy"
                                                        onerror="this.src='{{asset('storage/products/placeholder.jpg') }}'">
                                                    <span
                                                        class="position-absolute top-0 end-0 m-2 badge rounded-pill {{ $productInStock ? 'bg-success' : 'bg-secondary' }}"
                                                        style="font-size: 0.7rem;">
                                                        {{ $productInStock ? 'Available' : 'Sold Out' }}
                                                    </span>
                                                </div>
                                                <div class="p-3">
                                                    <p class="mb-2 text-truncate small fw-semibold" style="color: #333;">
                                                        {{ $product->name }}
                                                    </p>
                                                    <div class="d-flex align-items-baseline gap-2">
                                                        @if(
                                                                $product->discount_price && $product->discount_price <
                                                                $product->price
                                                            )
                                                            <span class="fw-bold" style="color: #000; font-size: 1rem;">
                                                                ₹{{ number_format($product->discount_price) }}
                                                            </span>
                                                            <span class="text-muted text-decoration-line-through"
                                                                style="font-size: 0.85rem;">
                                                                ₹{{ number_format($product->price) }}
                                                            </span>
                                                        @else
                                                            <span class="fw-bold" style="color: #000; font-size: 1rem;">
                                                                ₹{{ number_format($product->price) }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Show All Variants --}}
                                        @foreach($product->variants as $variant)
                                            @php
                                                $variantImages = json_decode($variant->image ?? '[]', true) ?? [];
                                                $firstImage = $variantImages[0] ?? 'placeholder.jpg';
                                                $variantInStock = $variant->stock_quantity > 0;
                                                $isSelected = $selectedVariant && $selectedVariant->id === $variant->id;
                                            @endphp
                                            <div class="col-6 col-md-4">
                                                <div class="variant-card border rounded overflow-hidden bg-white {{ $isSelected ? 'border-primary border-3' : '' }}"
                                                    role="button" tabindex="0" data-variant-id="{{ $variant->id }}"
                                                    onclick="window.location.href='{{ route('shop.product', ['productSlug' => $product->slug, 'productVariant' => \Illuminate\Support\Str::slug($variant->variant_name)]) }}';"
                                                    aria-label="Select {{ $variant->variant_name }}"
                                                    style="cursor: pointer; transition: transform 0.2s; {{ !$variantInStock ? 'opacity: 0.6;' : '' }}"
                                                    onmouseover="this.style.transform='translateY(-2px)'"
                                                    onmouseout="this.style.transform='translateY(0)'">
                                                    <div class="position-relative"
                                                        style="padding-top: 100%; background: #f8f9fa;">
                                                        <img src="{{ asset('storage/products/' . $firstImage) }}"
                                                            class="position-absolute top-0 start-0 w-100 h-100"
                                                            style="object-fit: cover;" alt="{{ $variant->variant_name }}"
                                                            loading="lazy"
                                                            onerror="this.src='{{asset('storage/products/placeholder.jpg') }}'">
                                                        <span
                                                            class="position-absolute top-0 end-0 m-2 badge rounded-pill {{ $variantInStock ? 'bg-success' : 'bg-secondary' }}"
                                                            style="font-size: 0.7rem;">
                                                            {{ $variantInStock ? 'Available' : 'Sold Out' }}
                                                        </span>
                                                    </div>
                                                    <div class="p-3">
                                                        <p class="mb-2 text-truncate small" style="color: #333;">
                                                            {{ $variant->variant_name }}
                                                        </p>

                                                        <div class="d-flex align-items-baseline gap-2">
                                                            @if(
                                                                    $variant->discount_price && $variant->discount_price <
                                                                    $variant->price
                                                                )
                                                                <span class="fw-bold" style="color: #000; font-size: 1rem;">
                                                                    ₹{{ number_format($variant->discount_price) }}
                                                                </span>
                                                                <span class="text-muted text-decoration-line-through"
                                                                    style="font-size: 0.85rem;">
                                                                    ₹{{ number_format($variant->price) }}
                                                                </span>
                                                            @else
                                                                <span class="fw-bold" style="color: #000; font-size: 1rem;">
                                                                    ₹{{ number_format($variant->price) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <style>
                                .variant-card {
                                    transition: all 0.2s ease;
                                }

                                .variant-card:hover {
                                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                                }

                                .variant-card:active {
                                    transform: scale(0.98);
                                }

                                .variant-card.border-primary {
                                    box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);
                                }
                            </style>

                            <!-- Quantity and Cart Section -->
                            <div>
                                <div class="d-grid gap-lg-4 gap-2 mb-3 product-detail-card">
                                    {{-- <span class="text-h6">QUANTITY:</span> --}}
                                    <div class="d-flex align-items-center gap-2">
                                        <div
                                            class="quantity d-flex align-items-center py-3 px-lg-5 px-3 border border-n100-1 d-none">
                                            <button class="quantityDecrement text-n100">
                                                <i class="ph ph-minus"></i>
                                            </button>

                                            <input type="text" value="1" name="qty"
                                                class="quantityValue border-0 p-0 outline-0">

                                            <button class="quantityIncrement text-n100">
                                                <i class="ph ph-plus"></i>
                                            </button>
                                        </div>
                                        @if (isset($selectedVariant->id))
                                                                        <button
                                                                            class="text-sm fw-bold text-n100 bg-n20 hover-text-n0 hover-bg-n100 py-3 px-lg-5 px-3 border border-n100 w-100 btn-add-to-cart"
                                                                            data-product-id="{{ $product->id }}"
                                                                            data-variant-id="{{ $selectedVariant->id }}"
                                                                            data-product-name="{{ $selectedVariant->variant_name }}" {{ !$inStock
                                            ? 'disabled' : '' }}>
                                                                            {{ $inStock ? 'ADD TO CART' : 'OUT OF STOCK' }}
                                                                        </button>

                                        @else
                                                                        <button
                                                                            class="text-sm fw-bold text-n100 bg-n20 hover-text-n0 hover-bg-n100 py-3 px-lg-5 px-3 border border-n100 w-100 btn-add-to-cart"
                                                                            data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}" {{
                                            !$inStock ? 'disabled' : '' }}>
                                                                            {{ $inStock ? 'ADD TO CART' : 'OUT OF STOCK' }}
                                                                        </button>
                                        @endif

                                    </div>
                                </div>
                                <div class="d-flex gap-lg-5 gap-3">
                                    <button class="share-btn d-flex align-items-center gap-1 text-base">
                                        <span class="d-flex text-xl"><i class="ph ph-share-network"></i></span>
                                        Share
                                    </button>
                                    <button class="aks-question-btn d-flex align-items-center gap-1 text-base">
                                        <span class="d-flex text-xl"><i class="ph ph-chat-circle"></i></span>
                                        Ask a Questions
                                    </button>
                                </div>
                            </div>
                            <span class="d-block border-bottom border-n100-1 my-lg-8 my-md-6 my-4"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- share option -->
        <div class="share-option popup-wrapper">
            <div class="popup-overlay"></div>
            <div class="popup-content-wrapper d-grid gap-lg-6 gap-4 p-xl-10 p-md-8 p-6 bg-n0">
                <button class="popup-close-btn text-xl text-n100 position-absolute top-0 end-0 mt-lg-5 mt-3 me-lg-5 me-3">
                    <i class="ph ph-x"></i>
                </button>
                <!-- link copied -->
                <div class="d-grid gap-2">
                    <h6>Copy Link</h6>
                    <div class="copy-section d-flex align-items-center gap-2">
                        <input type="text" id="share-link" class="w-100 py-2 px-3 radius-2"
                            value="https://your-product-link.com/product/xyz" readonly>
                        <button class="copy-btn py-2 px-3 bg-n100 text-n0 radius-2" type="button">
                            <span class="copy-text">Copy</span>
                            <span class="copied-text d-none">Copied!</span>
                        </button>
                    </div>
                    <!-- Copy notification -->
                    <div class="copy-notification alert alert-success d-none" role="alert">
                        ✓ Link copied to clipboard!
                    </div>
                </div>
                <!-- share options -->
                <!-- share options -->
                <div class="d-grid gap-2">
                    <h6>Share On Social Media</h6>
                    <div class="share-buttons d-flex align-items-center gap-2 flex-wrap">
                        <!-- Facebook -->
                        <a href="#"
                            class="icon-32px text-lg share-item border border-n100-1 hover-bg-n100 hover-text-n0 d-inline-flex align-items-center justify-content-center radius-2"
                            data-platform="facebook" title="Share on Facebook" target="_blank" rel="noopener noreferrer">
                            <i class="ph ph-facebook-logo"></i>
                        </a>

                        <!-- Twitter/X -->
                        <a href="#"
                            class="icon-32px text-lg share-item border border-n100-1 hover-bg-n100 hover-text-n0 d-inline-flex align-items-center justify-content-center radius-2"
                            data-platform="twitter" title="Share on Twitter" target="_blank" rel="noopener noreferrer">
                            <i class="ph ph-twitter-logo"></i>
                        </a>

                        <!-- Pinterest -->
                        <a href="#"
                            class="icon-32px text-lg share-item border border-n100-1 hover-bg-n100 hover-text-n0 d-inline-flex align-items-center justify-content-center radius-2"
                            data-platform="pinterest" title="Share on Pinterest" target="_blank" rel="noopener noreferrer">
                            <i class="ph ph-pinterest-logo"></i>
                        </a>

                        <!-- LinkedIn -->
                        <a href="#"
                            class="icon-32px text-lg share-item border border-n100-1 hover-bg-n100 hover-text-n0 d-inline-flex align-items-center justify-content-center radius-2"
                            data-platform="linkedin" title="Share on LinkedIn" target="_blank" rel="noopener noreferrer">
                            <i class="ph ph-linkedin-logo"></i>
                        </a>

                        <!-- WhatsApp -->
                        <a href="#"
                            class="icon-32px text-lg share-item border border-n100-1 hover-bg-n100 hover-text-n0 d-inline-flex align-items-center justify-content-center radius-2"
                            data-platform="whatsapp" title="Share on WhatsApp" target="_blank" rel="noopener noreferrer">
                            <i class="ph ph-whatsapp-logo"></i>
                        </a>

                        <!-- Telegram -->
                        <a href="#"
                            class="icon-32px text-lg share-item border border-n100-1 hover-bg-n100 hover-text-n0 d-inline-flex align-items-center justify-content-center radius-2"
                            data-platform="telegram" title="Share on Telegram" target="_blank" rel="noopener noreferrer">
                            <i class="ph ph-telegram-logo"></i>
                        </a>

                        <!-- Reddit -->
                        <a href="#"
                            class="icon-32px text-lg share-item border border-n100-1 hover-bg-n100 hover-text-n0 d-inline-flex align-items-center justify-content-center radius-2"
                            data-platform="reddit" title="Share on Reddit" target="_blank" rel="noopener noreferrer">
                            <i class="ph ph-reddit-logo"></i>
                        </a>

                        <!-- Email -->
                        <a href="#"
                            class="icon-32px text-lg share-item border border-n100-1 hover-bg-n100 hover-text-n0 d-inline-flex align-items-center justify-content-center radius-2"
                            data-platform="email" title="Share via Email">
                            <i class="ph ph-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- aks a questions -->
        <div class="aks-question popup-wrapper">
            <div class="popup-overlay"></div>
            <div class="popup-content-wrapper d-grid gap-lg-6 gap-4 p-xl-10 p-md-8 p-6 bg-n0">
                <button class="popup-close-btn text-xl text-n100 position-absolute top-0 end-0 mt-lg-5 mt-3 me-lg-5 me-3">
                    <i class="ph ph-x"></i>
                </button>
                <div id="contactAlert" style="display: none;" class="mb-4"></div>

                <form id="contactForm">
                    @csrf
                    <h6 class="mb-3">Ask a Question</h6>
                    <div class="d-grid gap-2 mb-4">
                        <input type="text" id="name" name="name"
                            class="w-100 py-2 px-3 radius-2 border border-n100-1 focus-secondary2" placeholder="Your Name">
                        <input type="email" required id="email" name="email"
                            class="w-100 py-2 px-3 radius-2 border border-n100-1 focus-secondary2" placeholder="Your Email">
                        <input type="phone" required id="phone" name="phone"
                            class="w-100 py-2 px-3 radius-2 border border-n100-1 focus-secondary2" placeholder="Your Phone">
                        <textarea id="message" name="message" rows="4"
                            class="w-100 py-2 px-3 radius-2 border border-n100-1 focus-secondary2"
                            placeholder="Your Message"></textarea>
                    </div>
                    <button type="submit" id="submitBtn"
                        class="submit-btn py-2 px-3 bg-n100 text-n0 radius-2">Submit</button>
                </form>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const sharePopup = document.querySelector('.share-option');
                const closeBtn = document.querySelector('.popup-close-btn');
                const copyBtn = document.querySelector('.copy-btn');
                const shareLinkInput = document.getElementById('share-link');
                const popupOverlay = document.querySelector('.popup-overlay');
                const shareButtons = document.querySelectorAll('.share-item');
                const copyNotification = document.querySelector('.copy-notification');
                const copyText = document.querySelector('.copy-text');
                const copiedText = document.querySelector('.copied-text');

                // Get share link from data attribute or meta tag
                function getShareLink() {
                    // Try to get from data attribute on trigger button
                    const triggerBtn = document.querySelector('[data-share-url]');
                    if (triggerBtn) {
                        return triggerBtn.getAttribute('data-share-url');
                    }
                    // Fallback to current page URL
                    return window.location.href;
                }

                // Get share title
                function getShareTitle() {
                    return document.title || 'Check this out!';
                }

                // Get share description
                function getShareDescription() {
                    const metaDesc = document.querySelector('meta[name="description"]');
                    return metaDesc ? metaDesc.getAttribute('content') : getShareTitle();
                }

                // Initialize share link
                function initializeShareLink() {
                    const shareUrl = getShareLink();
                    shareLinkInput.value = shareUrl;
                }

                // Copy to clipboard
                copyBtn.addEventListener('click', function () {
                    shareLinkInput.select();
                    shareLinkInput.setSelectionRange(0, 99999); // For mobile

                    try {
                        document.execCommand('copy');

                        // Show notification
                        copyNotification.classList.remove('d-none');
                        copyText.classList.add('d-none');
                        copiedText.classList.remove('d-none');

                        // Reset after 2 seconds
                        setTimeout(() => {
                            copyNotification.classList.add('d-none');
                            copyText.classList.remove('d-none');
                            copiedText.classList.add('d-none');
                        }, 2000);

                    } catch (err) {
                        // Fallback for older browsers
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(shareLinkInput.value).then(() => {
                                copyNotification.classList.remove('d-none');
                                copyText.classList.add('d-none');
                                copiedText.classList.remove('d-none');

                                setTimeout(() => {
                                    copyNotification.classList.add('d-none');
                                    copyText.classList.remove('d-none');
                                    copiedText.classList.add('d-none');
                                }, 2000);
                            });
                        }
                    }
                });

                // Share handlers
                shareButtons.forEach(button => {
                    button.addEventListener('click', function (e) {
                        e.preventDefault();

                        const platform = this.getAttribute('data-platform');
                        const shareUrl = getShareLink();
                        const shareTitle = getShareTitle();
                        const shareDescription = getShareDescription();

                        let url = '';

                        switch (platform) {
                            case 'facebook':
                                url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrl)}`;
                                break;
                            case 'twitter':
                                url = `https://twitter.com/intent/tweet?url=${encodeURIComponent(shareUrl)}&text=${encodeURIComponent(shareTitle)}`;
                                break;
                            case 'pinterest':
                                url = `https://pinterest.com/pin/create/button/?url=${encodeURIComponent(shareUrl)}&description=${encodeURIComponent(shareDescription)}`;
                                break;
                            case 'linkedin':
                                url = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(shareUrl)}`;
                                break;
                            case 'whatsapp':
                                url = `https://wa.me/?text=${encodeURIComponent(shareTitle + ' ' + shareUrl)}`;
                                break;
                            case 'telegram':
                                url = `https://t.me/share/url?url=${encodeURIComponent(shareUrl)}&text=${encodeURIComponent(shareTitle)}`;
                                break;
                            case 'reddit':
                                url = `https://reddit.com/submit?url=${encodeURIComponent(shareUrl)}&title=${encodeURIComponent(shareTitle)}`;
                                break;
                            case 'email':
                                url = `mailto:?subject=${encodeURIComponent(shareTitle)}&body=${encodeURIComponent(shareDescription + '\n\n' + shareUrl)}`;
                                break;
                        }

                        if (url) {
                            if (platform === 'email') {
                                window.location.href = url;
                            } else {
                                window.open(url, 'share-' + platform, 'width=600,height=400');
                            }
                        }
                    });
                });

                // Close popup
                function closePopup() {
                    sharePopup.classList.remove('show');
                }

                closeBtn.addEventListener('click', closePopup);
                popupOverlay.addEventListener('click', closePopup);

                // Close on Escape key
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && sharePopup.classList.contains('show')) {
                        closePopup();
                    }
                });

                // Open popup function (call this from your trigger button)
                window.openSharePopup = function (customUrl = null) {
                    if (customUrl) {
                        shareLinkInput.value = customUrl;
                    } else {
                        initializeShareLink();
                    }
                    sharePopup.classList.add('show');
                };

                // Initialize
                initializeShareLink();
            });
        </script>
        <!-- product review section start -->
        <section class="product-review-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-3xl-7 col-xxl-8 col-xl-10">
                        <!-- product tabs -->
                        <div class="tab-btn-area mb-lg-10 mb-md-8 mb-6">
                            <ul class="d-flex gap-4 flex-wrap">
                                <li>
                                    <button class="tab-btn py-lg-3 py-sm-2 py-1 px-lg-6 px-4 radius-pill active"
                                        data-tab="1">
                                        Description
                                    </button>
                                </li>
                                {{-- @if(!empty($specs)) --}}
                                <li>
                                    <button class="tab-btn py-lg-3 py-sm-2 py-1 px-lg-6 px-4 radius-pill" data-tab="2">
                                        Specifications
                                    </button>
                                </li>
                                {{-- @endif --}}


                                <li>
                                    <button class="tab-btn py-lg-3 py-sm-2 py-1 px-lg-6 px-4 radius-pill" data-tab="3">
                                        Video
                                    </button>
                                </li>


                            </ul>
                        </div>

                        <div class="mb-lg-15 mb-md-10 mb-8">
                            <!-- Tab Content 1: Description -->
                            <div class="tab-content active" data-tab="1">
                                <div class="d-grid gap-lg-6 gap-4">
                                    @if($product->long_description)
                                        <div class="product-description">
                                            {!! $product->long_description !!}
                                        </div>
                                    @else
                                        <p class="text-n50 text-base">
                                            {!! $product->short_description ?? 'No description available for this product.' !!}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            @php
                                $videos = [];

                                if (!empty($product->video)) {
                                    if (is_string($product->video)) {
                                        $videos = json_decode($product->video, true) ?? [];
                                    } elseif (is_array($product->video)) {
                                        $videos = $product->video;
                                    }
                                }
                            @endphp

                            @php
                                $specs = [];

                                if (!empty($product->specifications)) {
                                    if (is_string($product->specifications)) {
                                        // DB JSON string → array
                                        $specs = json_decode($product->specifications, true) ?? [];
                                    } elseif (is_array($product->specifications)) {
                                        // Already cast to array
                                        $specs = $product->specifications;
                                    }
                                }
                            @endphp

                            <!-- Tab Content 2: Specifications -->
                            @if(!empty($specs))

                                <div class="tab-content" data-tab="2">
                                    <ul class="d-grid gap-lg-6 gap-4">
                                        @foreach($specs as $spec)
                                            <li class="row gx-lg-6 gy-lg-0 gx-0 gy-2 pb-lg-6 pb-4 border-bottom border-n100-1">
                                                <div class="col-lg-4">
                                                    <span class="text-n100 text-base fw-semibold max-w-300px w-100">
                                                        {{ $spec['name'] ?? '' }}
                                                    </span>
                                                </div>
                                                <div class="col-lg-8">
                                                    <span class="text-n50 text-base">
                                                        {{ $spec['value'] ?? '' }}
                                                    </span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(!empty($videos))
                                <div class="tab-content" data-tab="3">
                                    <div class="d-grid gap-4">
                                        @foreach($videos as $videoUrl)
                                            <div class="video-area w-100 ratio ratio-16x9">
                                                <iframe src="{{ $videoUrl }}" title="Product Video"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                                                </iframe>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>

                        <!-- Size Chart -->
                        @if(file_exists(public_path('assets/file/size-chart.pdf')))
                            <a href="{{ asset('assets/file/size-chart.pdf') }}"
                                class="w-100 d-between p-lg-6 p-4 bg-n20 mb-lg-6 mb-4" target="_blank">
                                <span class="text-base fw-semibold font-noto-sans">Size Chart</span>
                                <span class="d-flex text-xl"><i class="ph ph-file-pdf"></i></span>
                            </a>
                        @endif

                        <!-- FAQ -->
                        <div class="accordion-area d-grid gap-lg-6 gap-4">
                            <div class="accordion-item p-lg-6 p-4 bg-n20 show d-none">
                                <div class="accordion-header d-between gap-2 text-n100 text-base fw-semibold">
                                    <button class="accordion-button text-n100">
                                        6 Year Guarantee
                                    </button>
                                    <span class="accordion-icon d-center"></span>
                                </div>
                                <div class="accordion-content">
                                    <div class="pt-lg-4 pt-2">
                                        <p class="text-n50 text-base">
                                            That's our quality promise - if you're not 100% happy with your bike, we're not
                                            happy either.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item p-lg-6 p-4 bg-n20">
                                <div class="accordion-header d-between gap-2 text-n100 text-base fw-semibold">
                                    <button class="accordion-button text-n100">
                                        Simple Assembly
                                    </button>
                                    <span class="accordion-icon d-center"></span>
                                </div>
                                <div class="accordion-content">
                                    <div class="pt-lg-4 pt-2">
                                        <p class="text-n50 text-base">
                                            Easy to assemble with minimal tools required. Full assembly instructions
                                            included with every purchase.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            /* Tab Styles */
            .tab-btn {
                background: transparent;
                border: 1px solid #e5e5e5;
                color: #666;
                transition: all 0.3s ease;
            }

            .tab-btn:hover {
                background: #f5f5f5;
                color: #000;
            }

            .tab-btn.active {
                background: #000;
                color: #fff;
                border-color: #000;
            }

            .tab-content {
                display: none;
                animation: fadeIn 0.3s ease;
            }

            .tab-content.active {
                display: block;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Product Description Styles */
            .product-description h3 {
                margin-top: 1.5rem;
                margin-bottom: 0.75rem;
                font-weight: 600;
            }

            .product-description p {
                margin-bottom: 1rem;
                color: #666;
                line-height: 1.6;
            }

            /* Accordion Styles */
            .accordion-item {
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .accordion-item:hover {
                background: #f0f0f0 !important;
            }

            .accordion-header {
                cursor: pointer;
            }

            .accordion-icon::after {
                content: '+';
                font-size: 1.5rem;
                font-weight: 300;
                transition: transform 0.3s ease;
            }

            .accordion-item.show .accordion-icon::after {
                content: '−';
            }

            .accordion-content {
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }

            .accordion-item.show .accordion-content {
                max-height: 500px;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Tab functionality
                const tabButtons = document.querySelectorAll('.tab-btn');
                const tabContents = document.querySelectorAll('.tab-content');

                tabButtons.forEach(button => {
                    button.addEventListener('click', function () {
                        const tabId = this.getAttribute('data-tab');

                        // Remove active class from all buttons and contents
                        tabButtons.forEach(btn => btn.classList.remove('active'));
                        tabContents.forEach(content => content.classList.remove('active'));

                        // Add active class to clicked button and corresponding content
                        this.classList.add('active');
                        const activeContent = document.querySelector(`.tab-content[data-tab="${tabId}"]`);
                        if (activeContent) {
                            activeContent.classList.add('active');
                        }
                    });
                });

                // Accordion functionality
                const accordionItems = document.querySelectorAll('.accordion-item');

                accordionItems.forEach(item => {
                    const header = item.querySelector('.accordion-header');

                    header.addEventListener('click', function () {
                        // Toggle current item
                        item.classList.toggle('show');

                        // Optional: Close other accordion items (uncomment if you want only one open at a time)
                        /*
                        accordionItems.forEach(otherItem => {
                            if (otherItem !== item) {
                                otherItem.classList.remove('show');
                            }
                        });
                        */
                    });
                });
            });
        </script>
    </main>

@endsection