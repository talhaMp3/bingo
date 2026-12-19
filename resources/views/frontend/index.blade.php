@extends('frontend.layouts.app')
@section('meta_title', 'Bingo Cycles Bardoli | Bicycles, Dirt Bikes, ATVs & Kids Ride-On Toys')
@section('meta_description', 'Shop bicycles, gear cycles, dirt bikes, ATVs and kids ride-on toys at Bingo Cycles, Bardoli, Gujarat. PAN India delivery in 5-11 days, secure Razorpay payments and expert support.')
@section('meta_keywords', 'bingo cycles, bicycle shop bardoli, buy cycle online india, gear cycle, mountain bike, dirt bike, atv, kids ride on toy, cycle shop gujarat')
@section('meta_url', 'https://www.bingocycles.com/')

@section('content')
<!-- newsletter modal -->
<!-- main start -->
<main class="pt-lg-6">
    <h1 class="visually-hidden">Bingo Cycles - Bicycles, Dirt Bikes, ATVs and Kids Ride-On Toys in Bardoli, Gujarat</h1>

    <!-- hero section start -->
    <section class="hero-section px-xl-20 px-lg-10 px-sm-7 pt-120">
        <div class="container-fluid">
            <div class="row g-6">
                <div class="col-lg-7">
                    <div class="swiper hero-swiper">

                        <div class="swiper-wrapper">

                            @if($heroSlides->count() > 0)
                            @foreach($heroSlides as $row)
                            <div class="swiper-slide">
                                <div
                                    class="hero-swiper-wrapper py-3xl-12 py-lg-8 py-6 px-4xl-20 px-3xl-10 px-lg-8 px-sm-6 p-4 bg-secondary">

                                    {{-- Title --}}
                                    @if(!empty($row->title))
                                    <span class="text-animation-word display-two text-n100 mb-1 text-center d-block">
                                        {{ $row->title }}
                                    </span>
                                    @endif

                                    {{-- Subtitle --}}
                                    @if(!empty($row->subtitle))
                                    <span class="text-animation-word d-block text-n100 mb-lg-5 mb-3 text-center">
                                        {{ $row->subtitle }}

                                        @if(!empty($row->price_text))
                                        <span class="text-secondary2">{{ $row->price_text }}</span>
                                        @endif
                                    </span>
                                    @endif

                                    {{-- Buttons --}}
                                    <div class="d-center gap-lg-5 gap-3">
                                        @if(!empty($row->btn1_text) && !empty($row->btn1_link))
                                        <a href="{{ $row->btn1_link }}" class="btn-secondary">
                                            {{ $row->btn1_text }}
                                            <span class="icon">
                                                <i class="ph ph-arrow-up-right"></i>
                                                <i class="ph ph-arrow-up-right"></i>
                                            </span>
                                        </a>
                                        @endif

                                        @if(!empty($row->btn2_text) && !empty($row->btn2_link))
                                        <a href="{{ $row->btn2_link }}"
                                            class="text-decoration-underline fw-medium hover-text-secondary2">
                                            {{ $row->btn2_text }}
                                        </a>
                                        @endif
                                    </div>

                                    {{-- Image Section --}}
                                    @if(!empty($row->image))
                                    <div class="pt-4xl-18 pt-10">
                                        <div class="hero-swiper-item position-relative z-1 px-3xl-8">

                                            @if(!empty($row->badge_text))
                                            <span class="bg-text text-uppercase font-archivo top-30 left-50">
                                                {{ $row->badge_text }}
                                            </span>
                                            @endif

                                            <img class="w-100" src="{{ asset('storage/hero_slide/' . $row->image) }}"
                                                alt="{{ $row->alt_text ?? 'hero swiper' }}">
                                        </div>
                                    </div>
                                    @endif
                                    <div
                                        class="d-flex align-items-center justify-content-center gap-3 mt-n15 position-relative z-3">
                                        <button
                                            class="hero-swiper-prev icon-48px hover-text-n0 border border-n100-2 box-style box-secondary2">
                                            <i class="ph ph-caret-left"></i>
                                        </button>
                                        <button
                                            class="hero-swiper-next icon-48px hover-text-n0 border border-n100-2 box-style box-secondary2">
                                            <i class="ph ph-caret-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            @else
                            {{-- Fallback if no slides --}}
                            <div class="swiper-slide">
                                <div
                                    class="hero-swiper-wrapper py-3xl-12 py-lg-8 py-6 px-4xl-20 px-3xl-10 px-lg-8 px-sm-6 p-4 bg-secondary">
                                    <p class="text-center text-n100">No hero slides available</p>
                                </div>
                            </div>
                            @endif

                        </div>

                    </div>
                </div>

                <div class="col-lg-5">
                    <!-- hero banner -->
                    <div class="d-lg-grid d-sm-flex d-grid  gap-6">
                        <!-- hero banner item -->
                        @foreach ($heroBanner as $item)
                        <div class="animate-box">
                            <a href="{{$item->link ?? '#'}}"
                                class="hero-banner-item d-block hover-border-secondary2 position-relative z-1 overflow-hidden">
                                <div class="hero-banner-wrapper">
                                    <img class="w-100 transition"
                                        src="{{  asset('assets/uploads/banners/' . $item->image) }}"
                                        alt="{{ $item->alt_text ?? 'hero banner' }}">
                                </div>
                            </a>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- hero section end -->


    <!-- text slider start -->
    <div class="my-6 p-lg-6 p-4 bg-primary overflow-hidden">
        <div class="swiper text-slider">
            <div class="swiper-wrapper">

                @foreach ($textSliders as $slider)
                <div class="swiper-slide w-fit">
                    <div class="d-flex align-items-center gap-lg-6 gap-4">
                        <span class="text-sm font-noto-sans fw-medium text-uppercase text-n100">
                            {{ $slider->message }}
                        </span>
                        <span class="d-block w-1px h-24px bg-n100"></span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- text slider end -->

    <!-- product section start -->
    <section class="product-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120 bg-n20">
        <div class="container-fluid">
            <div class="row g-6 justify-content-between align-items-end mb-lg-15 mb-md-10 mb-8">
                <div class="col-lg-6 col-md-9">
                    <h2 class="text-animation-word display-four text-n100 text-uppercase">OUR FEATURED PRODUCTS</h2>
                </div>
                <div class="col-auto">
                    <a href="#" class="outline-btn radius-pill text-n100 fw-medium box-style box-secondary2">More
                        Shop</a>
                </div>
            </div>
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

                        <div class="col-lg-4 col-xs-6 @if ($item->stock_quantity <= 0) opacity-25  @endif ">
                            <div class="product-card2 position-relative p-xl-10 p-lg-8 p-6 bg-n0 border border-n100-5 box-style box-n20 card-tilt">

                                {{-- BADGE SECTION --}}
                                @if($isNew)
                                <div
                                    class="product-type py-lg-3 py-2 ps-lg-4 ps-2 pe-lg-6 pe-4 bg-secondary2 position-absolute top-0 start-0 parallelogram-path z-2">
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
                                        @if ($inCart)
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
    </section>
    <!-- product section end -->
  <!-- features CycleCity section start -->
        <section class="features-cyclecity pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row justify-content-center mb-lg-15 mb-md-10 mb-8">
                    <div class="col-lg-6 text-center">
                        <h2 class="text-animation-word display-four text-n100 text-uppercase">
                            FEATURES CYCLE
                        </h2>
                    </div>
                </div>
                <div class="row gx-xl-14 gx-lg-10 g-6 align-items-center justify-content-center">
                    <div class="col-xl-3 col-md-6 mb-xl-0 mb-10">
                        <div class="d-grid gap-lg-10 gap-8">
                            @foreach ($left as $item)
                                
                            <div class="feature-item">
                                <span class="icon-70px radius-unset mb-lg-6 mb-4">
                                    <img class="w-100" src="{{ $item->icon_path }}" alt="icon">
                                </span>
                                <h4 class="text-animation-word text-n100 mb-lg-4 mb-2">
                                    {{$item->title}}
                                </h4>
                                <p class="text-animation-line text-n50 fw-normal">
                                {{$item->description}}    
                                </p>
                                <span class="d-block h-1px w-100 bg-n100-1 mt-lg-8 mt-6"></span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-8">
                        <div class="feature-cyclecity position-relative z-1">
                            <div class="round-wave-animation">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <img class="w-100" src="{{ $center->main_image_path }}" alt="Bingo Cycles store feature">
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="d-grid gap-lg-10 gap-8">

                           @foreach ($right as $item)
                               <div class="feature-item">
                                <span class="icon-70px radius-unset mb-lg-6 mb-4">
                                    <img class="w-100" src="{{ $item->icon_path }}" alt="icon">
                                </span>
                                <h4 class="text-animation-word text-n100 mb-lg-4 mb-2">
                                    {{$item->title}}
                                </h4>
                                <p class="text-animation-line text-n50 fw-normal">
                                {{$item->description}}    
                                </p>
                                <span class="d-block h-1px w-100 bg-n100-1 mt-lg-8 mt-6"></span>
                            </div>
                           @endforeach
                           
                        </div>
                    </div>
                </div>
            </div>
        </section>
<!-- features CycleCity section end -->
    <!-- landing section start -->
    @if($landingPage)
<section class="landing-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-lg-20 pb-10 custom-cursor-none">
    <div class="container-fluid">
        <div class="row g-6 align-items-center justify-content-between">

            {{-- Banner --}}
            <div class="col-lg-6 col-md-8 col-xs-10 mx-lg-0 mx-auto">
                <div class="landing-banner reveal-left position-relative">
                    @if($landingPage->circle_image)
                        <div class="circle-spin position-absolute top-0 start-100 translate-middle z-3">
                            <img class="w-100"
                                 src="{{ asset('storage/landing/'.$landingPage->circle_image) }}"
                                 alt="circle">
                        </div>
                    @endif

                    <img class="w-100"
                         src="{{ asset('storage/landing/'.$landingPage->banner_image) }}"
                         alt="Bingo Cycles bicycles and adventure vehicles">
                </div>
            </div>

            {{-- Content --}}
            <div class="col-4xl-5 col-lg-6">
                <div class="mb-xxl-15 mb-xl-10 mb-8">

                    <div class="mb-xl-10 mb-lg-8 mb-6">
                        <span class="text-animation-line text-h1 text-n100 mb-lg-4 mb-3">
                            {{ $landingPage->heading }}
                        </span>

                        @if($landingPage->description)
                            <p class="text-sm fw-normal text-n50">
                                {{ $landingPage->description }}
                            </p>
                        @endif
                    </div>

                    <div class="d-flex align-items-center gap-lg-5 gap-3">
                        @if($landingPage->primary_btn_text && $landingPage->primary_btn_link)
                            <a href="{{ $landingPage->primary_btn_link }}" class="btn-secondary">
                                {{ $landingPage->primary_btn_text }}
                                <span class="icon">
                                    <i class="ph ph-arrow-up-right"></i>
                                    <i class="ph ph-arrow-up-right"></i>
                                </span>
                            </a>
                        @endif

                        @if($landingPage->secondary_btn_text && $landingPage->secondary_btn_link)
                            <a href="{{ $landingPage->secondary_btn_link }}"
                               class="text-decoration-underline fw-medium hover-text-secondary2">
                                {{ $landingPage->secondary_btn_text }}
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Features --}}
                @php
                    $features = json_decode($landingPage->features, true);
                @endphp

                @if(!empty($features))
                    <div class="landing-feature-wrapper border-8 border-n0 py-xxl-16 py-xl-10 py-8 pe-4xl-12 pe-lg-10 pe-md-8 pe-xs-6 bg-primary position-relative z-1 animate-box">
                        <ul class="d-flex flex-xs-row flex-column align-items-center justify-content-between gap-4">
                            @foreach($features as $feature)
                                <li>
                                    <div class="feature-item d-grid gap-2 text-center">
                                        @if(!empty($feature['icon']))
                                            <img src="{{ asset('storage/landing/'.$feature['icon']) }}" alt="icon">
                                        @endif
                                        <span class="text-sm ch-20 d-block">
                                            {{ $feature['text'] }}
                                        </span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>
@endif

    <!-- landing section end -->

    <!-- brand slider start -->
    <div class="pb-120">
        <div class="swiper brand-slider">
            <div class="swiper-wrapper align-items-center">
                @foreach ($brands as $item)
                <div class="swiper-slide w-fit">
               <a href="{{ $item->link ?? '#' }}"><img src="{{ asset('storage/brands/'.$item->logo) }}" alt="{{ $item->brand_name }} - LOGO" ></a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- brand slider end -->

    <!-- category section start -->
    <section class="category-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120 bg-n20">
        <div class="container-fluid">
            <div class="row g-6 justify-content-center align-items-end mb-lg-15 mb-md-10 mb-8">
                <div class="col-lg-6 text-center">
                    <h2 class="text-animation-word display-four text-n100 text-uppercase mb-lg-6 mb-4">
                        SHOP THE LOOK
                    </h2>
                    <p class="text-sm text-n50 fw-normal ch-85 mx-auto">Our latest endeavour features designs from
                        around the
                        world with materials so comfortable
                        you won't want to wear anything else every again.</p>
                </div>
            </div>
            <div class="row g-6">
                @foreach ($categorys as $item)
                <div class="col-lg-4 col-xs-6">
                    <div class="animate-box">
                        <a href="{{ route('shop.category',['categorySlug' => $item->slug]) }}"
                            class="d-block category-card shake-animation">
                            <div class="shake-thumb">
                                <img class="w-100" src="{{ asset('storage/categories/'.$item->image) }}" alt="{{ $item->name }} at Bingo Cycles">
                            </div>
                            <div class="shake-thumb">
                                <img class="w-100" src="{{ asset('storage/categories/'.$item->image) }}" alt="{{ $item->name }} at Bingo Cycles">
                            </div>
                            <div class="position-absolute bottom-0 left-0 z-3 mb-lg-8 mb-6 ms-lg-8 ms-6">
                                <span class="outline-btn bg-n0 radius-pill box-style box-secondary2">{{$item->name}}</span>
                            </div>
                        </a>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </section>
    <!-- category section end -->

    <!-- best product in year section start -->
    <section class="best-product-section pt-120 pb-120">
        <div class="px-xl-20 px-lg-10 px-sm-7 mb-lg-15 mb-md-10 mb-8">
            <div class="container-fluid">
                <div class="row g-6 justify-content-between align-items-end">
                    <div class="col-lg-6 col-md-9">
                        <h2 class="text-animation-word display-four text-n100 text-uppercase mb-lg-6 mb-4">BEST
                            PRODUCTS
                        </h2>
                        <p class="text-sm text-n50 fw-normal ch-85">Welcome to Bingo Cycles, where your cycling journey
                            begins! As
                            avid
                            cyclists ourselves,
                            we understand the joy and freedom that comes from pedaling on two wheels</p>
                    </div>
                    <div class="col-auto">
                        <a href="#" class="outline-btn radius-pill text-n100 fw-medium box-style box-secondary2">
                            More Shop
                            <span class="icon">
                                <i class="ph ph-arrow-up-right"></i>
                                <i class="ph ph-arrow-up-right"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- best product in year swiper -->
        <div class="swiper best-product-slider mb-lg-15 mb-md-10 mb-8">
           <div class="swiper-wrapper">

                @foreach ($featuredProducts as $item)
                  <!-- Product 1 -->
                <div class="swiper-slide">
                    <div class="product-card3 has-color-option">
                        <div class="product-thumb-wrapper d-grid gap-xl-10 gap-md-8 gap-md-6 gap-4 
                            p-xl-10 p-lg-8 p-md-6 p-4 mb-lg-7 mb-5 bg-n20">

                            <!-- main product image -->
                            <div class="product-thumb scale-animation">
                                <img class="product-image w-100"
                                    src="{{ asset('storage/products/' . ($item->image[0] ?? 'placeholder.jpg')) }}"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.png') }}';"
                                    alt="{{ $item->name }}">
                            </div>

                            <!-- shop btn -->
                            <a href="{{ route('shop.product', ['productSlug' => $item->slug]) }}"
                            class="outline-btn box-style box-secondary2 fw-bold w-100 radius-8">
                                Shop Now
                            </a>
                        </div>

                        <div class="d-grid gap-lg-5 gap-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-sm fw-normal text-n50 text-nowrap">
                                        <span class="text-n100 fw-bold">{{ $item->category->name ?? '' }}</span>
                                    </span>
                                </div>

                                <!-- Variant mini-images -->
                                <div class="d-flex align-items-center gap-2 custom-cursor-none">
                                    <!-- Base product image as first swatch -->
                                    <button class="color-option icon-32px tooltip-btn tooltip-top position-relative"
                                            data-tooltip="{{ $item->name }}"
                                            data-image="{{ asset('storage/products/' . ($item->image[0] ?? 'placeholder.jpg')) }}"
                                            style=" background-image: url('{{ asset('storage/products/' . ($item->image[0] ?? 'placeholder.jpg')) }}');
                                                background-size: cover;
                                                background-position: center;
                                                border: 1px solid #ddd;
                                            ">
                                    </button>
 
                                    <!-- Variant 1 -->
                                        @foreach ($item->variants->take(3) as $variant)
                                       
                                         @php
                                            $variantImages = json_decode($variant->image ?? '[]', true);
                                            $variantImg = $variantImages[0] ?? 'placeholder.jpg';
                                        @endphp
                                        <button class="color-option icon-32px tooltip-btn tooltip-top position-relative"
                                            data-tooltip="{{$variant->variant_name}}"
                                            data-image="{{  asset('storage/products/' . ($variantImg ?? 'placeholder.jpg')) }}"
                                            style="
                                                background-image: url('{{  asset('storage/products/' . ($variantImg ?? 'placeholder.jpg')) }}');
                                                background-size: cover;
                                                background-position: center;
                                                border: 1px solid #ddd;
                                            ">
                                    </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between">
                                <a href="{{ route('shop.product', ['productSlug' => $item->slug]) }}">
                                    <h4 class="text-animation-word text-n100 hover-text-secondary2">
                                        {{$item->name}}
                                    </h4>
                                </a>
                                <span class="text-h4 text-n100">₹{{ $item->discount_price }} INR</span>
                            </div>
                        </div>
                    </div>
                </div>

           
                @endforeach

   
</div>

        </div>
        <div class="px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="bg-n100-1 best-product-pagination h-1px position-relative d-between"></div>
            </div>
        </div>
    </section>
    <!-- best product in year section end -->
 
    <!-- news and articles section start -->
    <section class="news-and-articles-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120 bg-n20">
        <div class="container-fluid">
            <div class="row g-6 justify-content-center align-items-end mb-lg-15 mb-md-10 mb-8">
                <div class="col-lg-6 text-center">
                    <h2 class="text-animation-word display-four text-n100 text-uppercase mb-lg-6 mb-4">
                        OUR NEWS & ARTICLES
                    </h2>
                    <p class="text-sm text-n50 fw-normal ch-85 mx-auto">
                        Our latest endeavour features designs from around the world with materials so comfortable
                        you
                        won't want to wear anything else every again.
                    </p>
                </div>
            </div>

         <div class="row g-6 news-and-articles-wrapper mb-lg-15 mb-md-10 mb-8">
    @forelse($latestBlogs as $blog)
        <div class="col-lg-4 col-xs-6">
            <div class="news-and-articles-card position-relative">
                <div class="card-thumb mb-lg-6 mb-4">
                    <img class="w-100"
                         src="{{ $blog->banner_image ? asset('storage/blog/' . $blog->banner_image) : asset('assets/images/news-1.png') }}"
                         alt="{{ $blog->title }}">
                    <div class="overlay"></div>
                </div>
                <div class="card-body">
                    <div class="post-info d-flex align-items-center mb-lg-4 mb-2 gap-1">
                        <a href="#"
                           class="text-n100 text-sm fw-normal hover-text-secondary2">
                            {{ $blog->category ?? 'News' }}
                        </a>
                        <span class="text-secondary2 text-sm fw-normal">
                            <i class="ph-fill ph-dot"></i>
                        </span>
                        <span class="text-n100 text-sm fw-normal">
                            {{ $blog->published_at
                                ? \Carbon\Carbon::parse($blog->published_at)->format('M d, Y')
                                : optional($blog->created_at)->format('M d, Y') }}
                        </span>
                    </div>

                    <a href="{{ url('blog/'.$blog->slug) }}">
                        <h4 class="post-title text-n100 mb-lg-6 mb-4 ch-35 hover-text-primary2">
                            {{ $blog->title }}
                        </h4>
                    </a>

                    <p class="text-sm text-n50 mb-lg-4 mb-3">
                        {{ $blog->excerpt
                            ? Str::limit(strip_tags($blog->excerpt), 120)
                            : Str::limit(strip_tags($blog->content_top), 120) }}
                    </p>

                    <a href="{{ url('blog/'.$blog->slug) }}"
                       class="read-more-btn text-n100 fw-medium text-decoration-underline hover-text-secondary2">
                        Read Article
                    </a>
                </div>
                <div class="hit"></div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-center text-muted mb-0">No blogs found.</p>
        </div>
    @endforelse
</div>

            <div class="text-center">
                <a href="{{route('blog.index')}}" class="outline-btn radius-pill text-n100 fw-medium box-style box-secondary2">
                    More Blogs
                    <span class="icon">
                        <i class="ph ph-arrow-up-right"></i>
                        <i class="ph ph-arrow-up-right"></i>
                    </span>
                </a>
            </div>
        </div>
    </section>
    <!-- news and articles section end -->

    <!-- gallery slider -->
    <!-- gallery slider start -->
    <div class="overflow-hidden position-relative z-0">
        <div class="swiper gallery-slider">
            <div class="swiper-wrapper align-items-center z-1">
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-1.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-2.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-3.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-4.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-5.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-6.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-7.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-8.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="assets/images/gallery-9.png" alt="Bingo Cycles customer gallery">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- gallery slider end -->

    <!-- call to action -->
    <!-- call to action section start -->
    <section class="call-to-action-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120 bg-n100">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-lg-8 mb-6">
                        <h2 class="text-animation-word display-four text-n0 text-uppercase mb-lg-5 mb-3">
                            JOIN THE
                            <span class="text-secondary2 text-decoration-underline">Bingo Cycles</span>
                            COMMUNITY
                        </h2>
                        <p class="text-sm text-n30 fw-normal ch-100 mx-auto">
                            Stay updated with the latest in cycling. Sign up for our newsletter to receive exclusive
                            offers, product updates, and tips straight to your inbox. Join our biking community
                            today!
                        </p>
                    </div>
                    <form action="#" class="d-center flex-wrap flex-sm-nowrap cta-form mx-auto">
                        <input type="email" placeholder="Enter your email address"
                            class="bg-transparent text-n0  py-lg-4 py-3 px-lg-6 px-4 border border-n20-1 focus-primary">
                        <button type="submit"
                            class="text-n100 fw-medium text-capitalize bg-n0 font-instrument py-lg-4 py-3 px-lg-6 px-4 hover-text-n0 box-style box-primary2">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- call to action section end -->

</main>

@endsection