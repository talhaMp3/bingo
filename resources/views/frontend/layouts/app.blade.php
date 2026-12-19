<!DOCTYPE html>
<html lang="en">
<!-- head -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // Core defaults
        $siteName = config('app.name', 'Bingo Cycles');
        $defaultTitle = 'Bingo Cycles | Your Hub for Quality Bicycles, Gear, and Accessories';
        $defaultDescription = 'Bingo Cycles offers a wide range of bicycles, gear, and accessories for every type of cyclist.';
        $defaultKeywords = 'bicycles, bikes, cycling gear, bike accessories, mountain bikes, road bikes, Bingo Cycles';
        $defaultImage = asset('assets/images/logo.png');
        $defaultUrl = url()->current();

        // Geo / store defaults (adjust if needed)
        $geoLatitude = '21.1245';
        $geoLongitude = '73.1121';
        $storeAddress = [
            'street' => '1, Farhin Complex, Beside Farhat Complex, M.G Road',
            'locality' => 'Bardoli',
            'region' => 'Gujarat',
            'postal' => '394601',
            'country' => 'IN',
        ];
        $storePhone = '+918866286842';

        // Social links
        $socialLinks = [
            'https://www.facebook.com/share/1RNofEMz22/',
            'https://www.instagram.com/bingocycles',
            'https://youtube.com/@bingocycles',
        ];

        // Resolved values (overridable from views)
        // Inline @section values come back HTML-escaped from yieldContent, and
        // {{ }} below escapes them again — that double-encoding is what made
        // Google show "&amp;" literally in page titles. Decode once here so
        // the output escaping produces correct single-encoded HTML.
        $decodeMeta = fn ($value) => html_entity_decode(trim($value), ENT_QUOTES, 'UTF-8');
        $pageTitle = $decodeMeta($__env->yieldContent('meta_title', $defaultTitle));
        $pageDescription = $decodeMeta($__env->yieldContent('meta_description', $defaultDescription));
        $pageKeywords = $decodeMeta($__env->yieldContent('meta_keywords', $defaultKeywords));
        $pageImage = $decodeMeta($__env->yieldContent('meta_image', $defaultImage));
        $pageUrl = $decodeMeta($__env->yieldContent('meta_url')) ?: $decodeMeta($__env->yieldContent('canonical_url')) ?: $defaultUrl;
        $pageAuthor = $decodeMeta($__env->yieldContent('meta_author', $siteName));

        // Base Store + ItemList schema
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Store',
                    '@id' => url('/') . '#store',
                    'name' => $siteName,
                    'logo' => asset('assets/images/logo.png'),
                    'email' => 'bingocycles@gmail.com',
                    'image' => $pageImage,
                    'description' => $pageDescription,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => $storeAddress['street'],
                        'addressLocality' => $storeAddress['locality'],
                        'addressRegion' => $storeAddress['region'],
                        'postalCode' => $storeAddress['postal'],
                        'addressCountry' => $storeAddress['country'],
                    ],
                    'geo' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => $geoLatitude,
                        'longitude' => $geoLongitude,
                    ],
                    'telephone' => $storePhone,
                    'priceRange' => '$$',
                    'openingHoursSpecification' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                        'opens' => '09:00',
                        'closes' => '20:00',
                    ],
                    'url' => url('/'),
                    'sameAs' => $socialLinks,
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'name' => $siteName,
                    'url' => url('/'),
                    'publisher' => ['@id' => url('/') . '#store'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => url('/shop') . '?search={search_term_string}',
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    @endphp

    {{-- Primary Meta Tags --}}
    <title>{{ $pageTitle }}</title>
    <meta name="title" content="{{ $pageTitle }}">
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <meta name="author" content="{{ $pageAuthor }}">
    <meta name="robots"
        content="@yield('meta_robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">

    {{-- Canonical --}}
    <link rel="canonical" href="{{ $pageUrl }}">

    {{-- Geo Meta --}}
    <meta name="geo.region" content="@yield('meta_geo_region', 'IN-GJ')">
    <meta name="geo.placename" content="{{ $storeAddress['locality'] }}">
    <meta name="geo.position" content="{{ $geoLatitude }};{{ $geoLongitude }}">
    <meta name="ICBM" content="{{ $geoLatitude }}, {{ $geoLongitude }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:alt" content="@yield('og_image_alt', $siteName . ' Logo')">
    <meta property="og:image:width" content="@yield('og_image_width', '1200')">
    <meta property="og:image:height" content="@yield('og_image_height', '630')">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="@yield('og_locale', 'en_IN')">
    <meta property="og:phone_number" content="{{ $storePhone }}">
    <meta property="og:street-address" content="{{ $storeAddress['street'] }}">
    <meta property="og:locality" content="{{ $storeAddress['locality'] }}">
    <meta property="og:region" content="{{ $storeAddress['region'] }}">
    <meta property="og:postal-code" content="{{ $storeAddress['postal'] }}">
    <meta property="og:country-name" content="@yield('og_country', 'India')">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:url" content="{{ $pageUrl }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    <meta name="twitter:image:alt" content="{{ $siteName }} Logo">
    <meta name="twitter:site" content="@yield('twitter_site', '@BingoCycles')">

    {{-- Additional SEO Meta --}}
    <meta name="theme-color" content="@yield('theme_color', '#007bff')">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="@yield('apple_status_bar', 'default')">
    <meta name="apple-mobile-web-app-title" content="{{ $siteName }}">

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon.png') }}">

    {{-- Preconnect --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Default Store + Product JSON-LD (overridable) --}}
    @hasSection('structured_data')
        @yield('structured_data')
    @else
        <script type="application/ld+json">
                {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>
    @endif

    {{-- Breadcrumb JSON-LD (if controller passes $breadcrumbs) --}}
    @if(!empty($breadcrumbs) && is_iterable($breadcrumbs))
            <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                @foreach($breadcrumbs as $index => $breadcrumb)
                    {
                        "@type": "ListItem",
                        "position": {{ $index + 1 }},
                        "name": {!! json_encode($breadcrumb['name'] ?? '') !!},
                        "item": {!! json_encode($breadcrumb['url'] ?? url()->current()) !!}
                    }@if(!$loop->last),@endif
                @endforeach
            ]
        }
        </script>
    @endif


    {{-- Page can inject extra head stuff --}}
    @yield('meta_extra')
    @stack('head')
    <script defer src="{{ asset('assets/js/main.js') }}"></script>
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/responsive-nav-breadcrumb.css') }}?v={{ filemtime(public_path('assets/css/responsive-nav-breadcrumb.css')) }}" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
        .wh-btn {
            position: fixed;
            right: 18px;
            bottom: 75px;
            z-index: 9999;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 9999px;
            color: #fff;
            background: #25D366;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
            text-decoration: none;
            transition: transform .15s ease, box-shadow .15s ease, opacity .2s ease;
        }

        .wh-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, .2);
        }

        .wh-btn:active {
            transform: translateY(0);
        }

        /* Pulse ring */
        .wh-btn::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            box-shadow: 0 0 0 0 rgba(37, 211, 102, .45);
            animation: wh-pulse 1.8s infinite;
        }

        @keyframes wh-pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, .45);
            }

            70% {
                box-shadow: 0 0 0 18px rgba(37, 211, 102, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }

        /* Optional: hide on very small screens (uncomment if needed) */
        /* @media (max-width: 380px){ .wh-btn{ right: 12px; bottom: 12px; width: 52px; height: 52px; } } */

        /* Search Suggestions Styles */
        .search-suggestions {
            border: 1px solid #e0e0e0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .suggestion-item {
            transition: background-color 0.2s;
        }

        .suggestion-item:hover {
            background-color: #f5f5f5;
        }

        .suggestion-item:last-child {
            border-bottom: none !important;
        }

        .suggestion-image img {
            border: 1px solid #e0e0e0;
        }

        .search-suggestions::-webkit-scrollbar {
            width: 6px;
        }

        .search-suggestions::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .search-suggestions::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .search-suggestions::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Make search form relative positioned */
        .header-search-form {
            position: relative;
        }

        /* Product Card Styles for Search Results */
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            overflow: hidden;
            border-radius: 8px;
        }

        .product-name:hover {
            color: var(--secondary2, #ff6b6b);
        }
    </style>

    <style>
        .cart-box {
            position: fixed;
            top: 0;
            right: -450px;
            width: 450px;
            height: 100vh;
            background: #fff;
            z-index: 9999;
            transition: right 0.3s ease;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
        }

        .cart-box.active {
            right: 0;
        }

        .cart-box-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: -1;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .cart-box.active .cart-box-overlay {
            opacity: 1;
            visibility: visible;
        }

        .cart-content-wrapper {
            height: 100%;
            overflow-y: auto;
        }

        .cart-box-top {
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 10;
        }

        .cart-box-bottom {
            display: flex;
            flex-direction: column;
            height: calc(100% - 150px);
        }

        .cart-items-wrapper {
            flex: 1;
            overflow-y: auto;
            padding-bottom: 20px;
        }

        .cart-box-form {
            position: sticky;
            bottom: 0;
            background: #fff;
            padding-top: 1rem;
        }

        .cart-item-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            overflow: hidden;
        }

        .cart-item-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .quantity {
            gap: 8px;
        }

        .quantityValue {
            width: 40px;
            text-align: center;
        }

        .cart-close-btn,
        .cart-item-remove,
        .cart-item-edit {
            background: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .cart-close-btn:hover,
        .cart-item-remove:hover {
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .cart-box {
                width: 100%;
                right: -100%;
            }
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
    </style>
</head>

<body>
    <!-- preloader -->
    <!-- preloader  -->
    {{-- <div class="preloader">
        <svg class="loader" viewBox="0 0 48 30" width="48px" height="30px">
            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1">
                <g transform="translate(9.5,19)">
                    <circle class="loader_tire" r="9" stroke-dasharray="56.549 56.549"></circle>
                    <g class="loader_spokes-spin" stroke-dasharray="31.416 31.416" stroke-dashoffset="-23.562">
                        <circle class="loader_spokes" r="5"></circle>
                        <circle class="loader_spokes" r="5" transform="rotate(180,0,0)"></circle>
                    </g>
                </g>
                <g transform="translate(24,19)">
                    <g class="loader_pedals-spin" stroke-dasharray="25.133 25.133" stroke-dashoffset="-21.991"
                        transform="rotate(67.5,0,0)">
                        <circle class="loader_pedals" r="4"></circle>
                        <circle class="loader_pedals" r="4" transform="rotate(180,0,0)"></circle>
                    </g>
                </g>
                <g transform="translate(38.5,19)">
                    <circle class="loader_tire" r="9" stroke-dasharray="56.549 56.549"></circle>
                    <g class="loader_spokes-spin" stroke-dasharray="31.416 31.416" stroke-dashoffset="-23.562">
                        <circle class="loader_spokes" r="5"></circle>
                        <circle class="loader_spokes" r="5" transform="rotate(180,0,0)"></circle>
                    </g>
                </g>
                <polyline class="loader_seat" points="14 3,18 3" stroke-dasharray="5 5"></polyline>
                <polyline class="loader_body" points="16 3,24 19,9.5 19,18 8,34 7,24 19" stroke-dasharray="79 79">
                </polyline>
                <path class="loader_handlebars" d="m30,2h6s1,0,1,1-1,1-1,1" stroke-dasharray="10 10"></path>
                <polyline class="loader_front" points="32.5 2,38.5 19" stroke-dasharray="19 19"></polyline>
            </g>
        </svg>
    </div> --}}
    <!-- back to top -->
    <button class="back-to-top position-fixed end-0 bottom-0 d-center me-5">
        <span class="text-h4">
            <i class="ph ph-arrow-up"></i>
        </span>
    </button>
    <!-- include header -->
    <!-- header -->
    <!-- mouse -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>


    <!-- header section start -->
    <header class="header-section position-fixed top-0 start-50 translate-middle-x" data-lenis-prevent>
        <!-- top navbar -->
        <div class="top-navbar bg-n100 py-3 d-none d-lg-block">
            <div class="row g-0 justify-content-center">
                <div class="col-3xl-11 px-3xl-0 px-xxl-8 px-sm-6 px-0">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-xl-6 gap-4">
                            <a href="#" class="d-flex align-items-center gap-2 text-n0 hover-text-secondary2">
                                <span class="text-base"><i class="ph ph-map-pin"></i></span>
                                <span class="text-sm text-nowrap">
                                    1,Farhin Complex,Beside Farhat Complex,M.G Road ,
                                    Bardoli,Dist:Surat.(Gujarat)-394601.
                                </span>
                            </a>
                            <a href="tel:+91 8866286842"
                                class="d-flex align-items-center gap-2 text-n0 hover-text-secondary2">
                                <span class="text-base"><i class="ph ph-phone-call"></i></span>
                                <span class="text-sm text-nowrap">
                                    +91 8866286842
                                </span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-xl-6 gap-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-sm text-nowrap fw-medium text-n0">Follow Us:</span>
                                <ul class="d-flex align-items-center gap-4">
                                    <li><a href="https://www.facebook.com/share/1RNofEMz22/"
                                            class="text-n0 text-xl hover-text-secondary2"><i
                                                class="ph ph-facebook-logo"></i></a></li>
                                    <li><a href="https://youtube.com/@bingocycles?si=fyEAo3_g2PC526Wy"
                                            class="text-n0 text-xl hover-text-secondary2"><i
                                                class="ph ph-youtube-logo"></i></a></li>
                                    <li><a href="https://www.instagram.com/bingocycles?igsh=MTRmM3F6dDd3bTJwZg=="
                                            class="text-n0 text-xl hover-text-secondary2"><i
                                                class="ph ph-instagram-logo"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- header section start -->
        <div class="container-fluid">
            <div class="row g-0 justify-content-center">
                <div class="col-3xl-11 px-3xl-0 px-xxl-8 px-sm-6 px-0">
                    <!-- navbar area -->
                    <div
                        class="d-flex align-items-center justify-content-between gap-4xl-10 gap-3xl-8 gap-xxl-6 gap-4 px-lg-0 px-sm-4 py-lg-5 py-3">
                        <div class="logo">
                            <a href="{{route('home')}}" class="d-inline-flex align-items-center">
                                <img src="{{asset('assets/images/logo.png')}}"
                                    class="header-site-logo"
                                    style="width: 82px; height: auto;" alt="{{ $siteName }}">
                            </a>
                        </div>
                        <nav class="navbar-area">

                            <!-- navbar close btn -->
                            <button class="menu-close-btn d-block d-lg-none">
                                <span class="icon-32px text-2xl text-n0 bg-n100 mb-4">
                                    <i class="ph ph-x"></i>
                                </span>
                            </button>

                            <ul class="nav-menu-items d-lg-flex d-grid align-items-lg-center gap-lg-0 gap-lg-4 gap-1">

                                <li class="menu-link">
                                    <a href="{{route('home')}}"
                                        class="slide-vertical  {{ request()->routeIs('home') ? 'active' : '' }}"
                                        data-splitting>Home</a>
                                </li>

                                <li class="menu-link">
                                    <a href="{{route('about')}}"
                                        class="slide-vertical {{ request()->routeIs('about') ? 'active' : '' }}"
                                        data-splitting>About Us</a>
                                </li>

                                <!-- Dynamic Shop Menu -->
                                <li class="menu-item ">
                                    <button class="slide-vertical" data-splitting>Shop
                                        <span class="menu-icon"><i class="ph-fill ph-caret-down"></i></span>
                                    </button>
                                    <div class="mega-menu active">
                                        <div
                                            class="row gx-4xl-20 gx-3xl-10 gx-xxl-8 gx-lg-8 gy-lg-0 g-6 justify-content-between">
                                            <div class="col-12">
                                                <div class="row g-6 row-cols-lg-5 gy-lg-0 gy-2 justify-content-between">

                                                    @foreach($categories as $category)
                                                                                                    <div class="col-lg-auto col-12">
                                                                                                        <div class="mega-menu-item d-grid gap-lg-6">
                                                                                                            <div class="menu-title-wrapper d-between">
                                                                                                                <div>
                                                                                                                    @if($category->image)
                                                                                                                        {{-- <div
                                                                                                                            class="menu-item-thumb icon-48px radius-unset d-none d-lg-block mb-3 overflow-hidden">
                                                                                                                            <img class="w-100"
                                                                                                                                src="{{ asset('storage/categories/' . $category->image) }}"
                                                                                                                                alt="{{ $category->name }}">
                                                                                                                        </div> --}}
                                                                                                                    @endif
                                                                                                                    <span class="menu-title text-h5 text-uppercase">{{
                                                        $category->name ?? '' }}</span>
                                                                                                                    <span
                                                                                                                        class="hr-line-40px radius-4 bg-secondary2 d-lg-block d-none h-2"></span>
                                                                                                                </div>
                                                                                                                <span class="menu-icon d-lg-none"><i
                                                                                                                        class="ph-fill ph-caret-down"></i></span>
                                                                                                            </div>

                                                                                                            @if($category->children->count() > 0)
                                                                                                                <ul class="mega-sub-menu">
                                                                                                                    <!-- Parent Category Link -->
                                                                                                                    <li class="mega-menu-link">
                                                                                                                        <a
                                                                                                                            href="{{ route('shop.category', $category->slug) }}">All
                                                                                                                            {{ $category->name }}</a>
                                                                                                                    </li>

                                                                                                                    <!-- Child Categories -->
                                                                                                                    @foreach($category->children as $child)
                                                                                                                                                                        <li class="mega-menu-link">
                                                                                                                                                                            <a
                                                                                                                                                                                href="{{ route('shop.category', $child->slug) }}">{{
                                                                                                                        $child->name }}</a>
                                                                                                                                                                        </li>
                                                                                                                    @endforeach
                                                                                                                </ul>
                                                                                                            @else
                                                                                                                <ul class="mega-sub-menu">
                                                                                                                    <li class="mega-menu-link">
                                                                                                                        <a
                                                                                                                            href="{{ route('shop.category', $category->slug) }}">View
                                                                                                                            All</a>
                                                                                                                    </li>
                                                                                                                </ul>
                                                                                                            @endif
                                                                                                        </div>
                                                                                                    </div>
                                                    @endforeach

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li class="menu-link">
                                    <a href="{{route('contact')}}"
                                        class="slide-vertical {{ request()->routeIs('contact') ? 'active' : '' }}"
                                        data-splitting>Contact</a>
                                </li>
                                <li class="menu-link">
                                    <a href="{{route('blog.index')}}"
                                        class="slide-vertical {{ request()->routeIs('blog.*') ? 'active' : '' }}"
                                        data-splitting>Blogs</a>
                                </li>
                                <li class="menu-link">
                                    <a href="{{route('faq')}}"
                                        class="slide-vertical {{ request()->routeIs('faq') ? 'active' : '' }}"
                                        data-splitting>FAQs</a>
                                </li>
                            </ul>
                        </nav>
                        <!-- search bar area -->
                        <div class="search-bar search-form-wrapper">
                            <form action="#"
                                class="header-search-form d-flex align-items-center gap-3 py-lg-3 py-2 px-xxl-6 px-md-4 px-3 radius-pill border border-n100-6 bg-n20 w-100 focus-secondary2">
                                <input type="text" placeholder="Search Bikes, Gear & Accessories"
                                    class="w-100 border-0 outline-0 bg-transparent">
                                <button type="submit" class="text-xl">
                                    <i class="ph ph-magnifying-glass"></i>
                                </button>
                            </form>
                            <button type="button"
                                class="search-close-btn text-2xl position-absolute top-0 end-0 translate-middle me-5 mt-10 p-sm-2 p-1 bg-primary2 text-n0 d-xl-none">
                                <i class="ph ph-x"></i>
                            </button>
                        </div>

                        <div class="nav-btns d-flex align-items-center gap-xl-4 gap-lg-3 gap-4">
                            <!-- toggle search bar -->
                            <button type="submit" class="toggle-search-btn text-xl d-xl-none">
                                <i class="ph ph-magnifying-glass"></i>
                            </button>

                            @auth('customer')
                                <a href="{{ route('customer.dashboard') }}"
                                    class="user-btn icon-36px text-n100 hover-text-secondary2">
                                    <span class="text-2xl">
                                        <i class="ph ph-user"></i>
                                    </span>
                                </a>
                            @else
                                <a href="{{ route('customer.login') }}"
                                    class="user-btn icon-36px text-n100 hover-text-secondary2">
                                    <span class="text-2xl">
                                        <i class="ph ph-user"></i>
                                    </span>
                                </a>
                            @endauth

                            <!-- user profile -->

                            <!-- wishlist btn -->
                            <a href="{{route('customer.wishlist.index')}}"
                                class="wishlist-btn icon-36px position-relative text-n100 hover-text-secondary2">
                                <span
                                    class="badge radius-pill text-n0 text-sm fw-medium bg-secondary2 position-absolute top-50 start-100 translate-middle z-1 mt-n3 wishlist-count">0</span>
                                <span class="text-2xl">
                                    <i class="ph ph-heart"></i>
                                </span>
                            </a>

                            <!-- cart btn -->
                            <button class="cart-btn icon-36px position-relative text-n100 hover-text-secondary2">
                                <span
                                    class="badge radius-pill text-n0 text-sm fw-medium bg-secondary2 position-absolute top-50 start-100 translate-middle z-1 mt-n3 cart-count">0</span>
                                <span class="text-2xl">
                                    <i class="ph ph-shopping-cart"></i>
                                </span>
                            </button>

                            <a href="{{route('track-order.process')}}"
                                class="wishlist-btn icon-36px position-relative text-n100 hover-text-secondary2">
                                <span class="text-2xl">
                                    <i class="ph ph-map-pin-line"></i>
                                </span>
                            </a>
                            <button class="menu-toggle-btn text-2xl d-block d-lg-none">
                                <i class="ph ph-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header section end -->

    <!-- cart box -->
    <div class="cart-box">
        <div class="cart-box-overlay"></div>
        <div class="cart-content-wrapper">
            <div class="position-relative overflow-hidden h-100">
                <div class="cart-box-top">
                    <!-- title and close button -->
                    <div class="d-between gap-3 py-3xl-5 py-lg-3 py-2 px-xl-8 px-md-6 px-4">
                        <span class="text-n100 text-base fw-semibold shopping-cart-count">Shopping Cart (0)</span>
                        <button class="cart-close-btn text-xl">
                            <i class="ph ph-x"></i>
                        </button>
                    </div>
                    <!-- free shipping progress -->
                    <div
                        class="free-shipping-progress py-3xl-5 py-lg-3 py-2 px-xl-8 px-md-6 px-4 bg-n20 mb-4xl-10 mb-lg-8 mb-md-6 mb-4">
                        <span class="text-n100 text-sm fw-normal">
                            Shipping charges are not included
                        </span>
                    </div>

                </div>
                <div class="cart-box-bottom">
                    <!-- cart items -->
                    <div class="cart-items-wrapper">
                        <div class="cart-items  d-flex flex-column gap-lg-6 gap-4 px-xl-8 px-md-6 px-4">
                            <div class="text-center py-5">
                                <i class="ph ph-shopping-cart text-n50" style="font-size: 64px;"></i>
                                <p class="text-n50 mt-3">Your cart is empty</p>
                            </div>

                        </div>
                    </div>
                    <div class="cart-box-form">
                        <!-- cart actions -->
                        <span class="d-block border-bottom border-n100-1 my-4"></span>


                        <div class="checkout-wrapper p-xl-8 p-md-6 p-4 bg-n20">
                            <!-- cart total -->
                            <div class="cart-total-wrapper mb-xxl-6 mb-4">
                                <div class="cart-total d-flex justify-content-between">
                                    <span class="text-n100 text-base fw-medium">Subtotal</span>
                                    <span class="text-n100 text-base fw-medium">₹299.00</span>
                                </div>
                                {{-- <div class="cart-total d-flex justify-content-between">
                                    <span class="text-n100 text-base fw-medium">Shipping</span>
                                    <span class="text-n100 text-base fw-medium">₹0.00</span>
                                </div> --}}
                            </div>
                            <div>
                                <label class="input-checkbox mb-lg-6 mb-4">
                                    <input type="checkbox" hidden>
                                    <span class="checkbox"></span>
                                    <span class="text-base text-n50">I agree with <a href="!"
                                            class="text-decoration-underline">Terms &
                                            Conditions</a></span>
                                </label>
                                <div class="d-grid gap-4">
                                    <a href="{{url('checkout')}}"
                                        class="d-block text-center text-n0 fw-medium py-lg-3 py-2 px-lg-6 px-4 border-0 bg-secondary2 hover-text-n0 hover-bg-n100">Checkout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @yield('content')


    <section class="footer-section px-xl-20 px-lg-10 px-sm-7 bg-n100">
        <div class="container-fluid">
            <div class="row g-lg-0 g-6 justify-content-lg-between">
                <div class="col-xxl-8 col-12">
                    <div class="p-4xl-20 p-xl-10 p-lg-8 p-6 border border-n0-1 bg-n0-5">
                        <div class="row row-cols-lg-6 g-6 justify-content-between">
                            <div class="col-lg-4 col-auto">
                                <div class="mb-lg-6 mb-4">
                                    <div class="footer-logo mb-lg-4 mb-2">
                                        <img src="{{ asset('assets/images/logo-white.png')}}" alt="logo">
                                    </div>
                                    <p class="text-n0 text-base fw-normal ch-40">
                                        Bingo Cycles offers a wide range of bicycles, gear, and accessories for every
                                        type of cyclist.
                                    </p>
                                </div>

                                <ul class="d-flex align-items-center gap-2 mb-lg-10 mb-md-8 mb-6">
                                    <li><a href="https://www.facebook.com/share/1RNofEMz22/"
                                            class="icon-40px text-xl text-n0 bg-n2-8 box-style box-secondary2"><i
                                                class="ph-fill ph-facebook-logo"></i></a></li>
                                    <li><a href="https://www.instagram.com/bingocycles?igsh=MTRmM3F6dDd3bTJwZg=="
                                            class="icon-40px text-xl text-n0 bg-n2-8 box-style box-secondary2"><i
                                                class="ph-fill ph-instagram-logo"></i></a></li>
                                    <li><a href="https://youtube.com/@bingocycles?si=fyEAo3_g2PC526Wy"
                                            class="icon-40px text-xl text-n0 bg-n2-8 box-style box-secondary2"><i
                                                class="ph-fill ph-youtube-logo"></i></a></li>
                                </ul>

                                <ul class="d-flex align-items-center gap-2">
                                    <li><img src="{{asset('assets/images/visa.png')}}" alt="visa"></li>
                                    <li><img src="{{asset('assets/images/shopify.png')}}" alt="shopify"></li>
                                    <li><img src="{{asset('assets/images/mastercard.png')}}" alt="mastercard"></li>
                                    <li><img src="{{asset('assets/images/paypal.png')}}" alt="paypal"></li>
                                </ul>

                            </div>
                            <div class="col-auto">
                                <h4 class="text-animation-word text-n0 mb-lg-6 mb-4">Pages</h4>
                                <ul class="d-grid gap-lg-4 gap-2">
                                    <li><a href="{{route('home')}}"
                                            class="text-n0 text-base fw-normal hover-text-secondary2">Home</a>
                                    </li>
                                    <li><a href="{{route('about')}}"
                                            class="text-n0 text-base fw-normal hover-text-secondary2">About Us</a>
                                    </li>
                                    <li><a href="{{ route('shop.index') }}"
                                            class="text-n0 text-base fw-normal hover-text-secondary2">Shop</a>
                                    </li>
                                    <li><a href="{{route('blog.index')}}"
                                            class="text-n0 text-base fw-normal hover-text-secondary2">Blogs</a></li>
                                    <li><a href="{{route('faq')}}"
                                            class="text-n0 text-base fw-normal hover-text-secondary2">FAQs</a></li>
                                    <li><a href="{{route('contact')}}"
                                            class="text-n0 text-base fw-normal hover-text-secondary2">Contact</a></li>
                                    <li><a href="{{route('return-policy')}}"
                                            class="text-n0 text-base fw-normal hover-text-secondary2">Return Policy</a></li>
                                </ul>
                            </div>
                            <div class="col-lg-3 col-auto">
                                <h4 class="text-animation-word text-n0 mb-lg-6 mb-4">Categories</h4>
                                <ul class="d-grid gap-lg-4 gap-2">
                                    @foreach($categories as $category)
                                        <li><a href="{{ route('shop.category', $category->slug) }}"
                                                class="text-n0 text-base fw-normal hover-text-secondary2">{{ $category->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4">
                    <div class="footer-map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!4v1767675660227!6m8!1m7!1sUXUTbfhNksKz87h83izk-w!2m2!1d21.12110491388938!2d73.106355900404!3f79.82931247816765!4f-3.816192776992267!5f0.7820865974627469"
                            style="border: 0" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
            <div class="d-between flex-wrap-reverse py-lg-6 py-4">
                <p class="text-n0 text-base fw-normal">Copyright © <span class="currentYear"></span> <a
                        href="{{route('home')}}" class="text-secondary2">Bingo Cycles</a>. All
                    Rights Reserved</p>

            </div>
        </div>
    </section>


    <div class="modal fade show" id="customerLoginModal" tabindex="-1" aria-labelledby="loginModalLabel"
        data-bs-backdrop="static" data-bs-keyboard="false" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-2">
                    <div class="w-100 text-center">
                        <h1 class="modal-title fs-4 fw-bold text-dark mb-0" id="loginModalLabel">
                            <i class="fas fa-lock text-primary me-2"></i>
                            Welcome Back
                        </h1>
                        <p class="text-muted small mb-0 mt-1">Please sign in to your account</p>
                    </div>
                    <button type="button" class="btn-close position-absolute top-0 end-0 mt-3 me-3"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 pb-4 row">

                    <!-- Normal Login Form -->
                    <form method="POST" id="ajaxLoginForm" action="{{ route('customer.ajax.login') }}"
                        class="col-12 d-grid gap-lg-6 gap-4 mb-lg-3 mb-md-3 mb-6">
                        <input type="hidden" name="action" value="ajax_login">
                        <input type="hidden" name="redirect_to" value="{{url()->current()}}">

                        <!-- Email -->
                        <div class="d-grid gap-lg-4 gap-2">
                            <label class="text-n100 font-noto-sans text-base fw-normal">Email</label>
                            <input type="email" name="email"
                                class="py-lg-4 py-2 px-lg-6 px-4 w-100 bg-n0 text-n100 radius-8 border border-n100-1 focus-secondary2"
                                placeholder="Enter Your Email" required="">
                        </div>

                        <!-- Password -->
                        <div class="d-grid gap-lg-4 gap-2">
                            <label class="text-n100 font-noto-sans text-base fw-normal">Password</label>
                            <div
                                class="d-flex align-items-center py-lg-4 py-2 px-lg-6 px-4 w-100 bg-n0 text-n100 radius-8 border border-n100-1 focus-secondary2">
                                <input type="password" name="password" class="w-100 border-0"
                                    placeholder="Enter Password" required="">
                                <button type="button" class="text-xl password-toggle">
                                    <i class="ph ph-eye-slash"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <input type="checkbox" name="remember_me" id="remember_me" class="form-check-input">
                                <label for="remember_me" class="text-n100 font-noto-sans text-sm">Remember Me</label>
                            </div>
                            <!-- <a href="forgot-password.php" class="text-secondary2 text-sm">Forgot Password?</a> -->
                            <div class="text-center mb-lg-4 mb-2 mt-4">
                                <span class="text-n50">Don't have an account?</span>
                                <a href="register.php" class="text-secondary2 fw-medium">Register</a>
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="btn-secondary py-lg-4 py-2 px-lg-6 px-4 radius-8 w-100">Login</button>
                    </form>
                    <div class="col-12">
                        <ul class="d-center gap-3 ">
                            <li class="w-100">
                                <!-- Google Login -->
                                <div id="g_id_signin" class="mt-3 w-100">
                                    <div id="g_id_onload" data-client_id="{{ env('GOOGLE_CLIENT_ID') }}"
                                        data-context="signin" data-ux_mode="popup"
                                        data-login_uri="{{ route('customer.google.login') }}" data-auto_prompt="false">
                                    </div>

                                    <div class="g_id_signin" data-type="standard" data-shape="rectangular"
                                        data-theme="outline" data-text="signin_with" data-size="large"
                                        data-logo_alignment="center" data-width="100%">
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <!-- <div class="text-center mb-lg-4 mb-2 mt-4">
                        <span class="text-n50">Don't have an account?</span>
                        <a href="register.php" class="text-secondary2 fw-medium">Register</a>
                    </div> -->
                    </div>


                </div>
            </div>
        </div>
    </div>

    {{-- <a id="wh-btn" href="https://wa.me/918866286842?text=I%20need%20some%20help." class="wh-btn"
        aria-label="Chat on WhatsApp" target="_blank" rel="noopener">
        <img src="https://cdn-icons-png.freepik.com/512/15707/15707820.png?ga=GA1.1.552246419.1754268672" width="35">
    </a> --}}

    <a id="wh-btn" href="#" class="wh-btn" aria-label="Chat on WhatsApp" target="_blank" rel="noopener">
        <img src="https://cdn-icons-png.freepik.com/512/15707/15707820.png" width="35">
    </a>

    <script>
        (function () {
            const btn = document.getElementById('wh-btn');
            if (!btn) return;

            const phone = '+918866286842';
            const currentUrl = window.location.href;

            const message = `I need help with this product: ${currentUrl}`;

            btn.href = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
        })();
    </script>


    <!-- main end -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Toast notification CSS (add to your CSS file or in head) -->
    <style>
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            min-width: 300px;
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            display: none;
            animation: slideIn 0.3s ease-out;
        }

        .toast-notification.success {
            border-left: 4px solid #28a745;
        }

        .toast-notification.error {
            border-left: 4px solid #dc3545;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>

    <script>
        $(function () {
            const loggedIn = @json(auth('customer')->check());
            const addUrl = "{{ route('customer.cart.add') }}";
            const addUrlWishlist = "{{ route('customer.wishlist.add') }}";
            const loginUrl = "{{ route('customer.login') }}";
            const token = $('meta[name="csrf-token"]').attr('content');

            // Toast notification function
            function showToast(message, type = 'success') {
                const toast = $('<div class="toast-notification ' + type + '">' + message + '</div>');
                $('body').append(toast);
                toast.fadeIn();

                setTimeout(() => {
                    toast.fadeOut(() => toast.remove());
                }, 3000);
            }


            $(document).ready(function () {
                getWishlistCount();
                const token = $('meta[name="csrf-token"]').attr('content');
                const addUrl = '/cart/add'; // Update with your route
                const updateUrl = '/cart/update'; // Update with your route
                const removeUrl = '/cart/remove'; // Update with your route


                // Toast notification function
                function showToast(message, type = 'success') {
                    const bgColor = type === 'success' ? 'bg-success' : 'bg-danger';
                    const icon = type === 'success' ? 'ph-check-circle' : 'ph-warning-circle';

                    const toast = `
                                    <div class="toast align-items-center text-white ${bgColor} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                                        <div class="d-flex">
                                            <div class="toast-body">
                                                <i class="ph ${icon} me-2"></i>${message}
                                            </div>
                                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                                        </div>
                                    </div>
                                `;

                    let toastContainer = $('.toast-container');
                    if (!toastContainer.length) {
                        $('body').append('<div class="toast-container position-fixed top-0 end-0 p-3"></div>');
                        toastContainer = $('.toast-container');
                    }

                    toastContainer.append(toast);
                    const toastElement = toastContainer.find('.toast').last();
                    const bsToast = new bootstrap.Toast(toastElement[0], { delay: 3000 });
                    bsToast.show();

                    toastElement.on('hidden.bs.toast', function () {
                        $(this).remove();
                    });
                }

                // Update cart count in header
                function updateCartCount() {
                    $.ajax({
                        url: '{{route("customer.cart.count")}}',
                        type: 'GET',
                        success: function (response) {
                            if (response.success) {
                                $('.cart-count').text(response.count);
                                $('.shopping-cart-count').text(`Shopping Cart (${response.count})`);
                            }
                        }
                    });
                }
                function getWishlistCount() {
                    $.ajax({
                        url: '{{route("customer.wishlist.count")}}',
                        type: 'GET',
                        success: function (response) {
                            if (response.success) {
                                $('.wishlist-count').text(response.count);
                                // $('.shopping-cart-count').text(`Shopping Cart (${response.count})`);
                            }
                        }
                    });
                }

                // Load cart items
                function loadCartItems() {
                    $.ajax({
                        url: '{{route("customer.cart.items")}}',
                        type: 'GET',
                        success: function (response) {
                            if (response.success) {
                                renderCartItems(response.items, response.subtotal);
                            }
                        },
                        error: function () {
                            showToast('Failed to load cart items', 'error');
                        }
                    });
                }


                // Render cart items in sidebar
                function renderCartItems(items, subtotal) {

                    const cartItemsWrapper = $('.cart-items');
                    cartItemsWrapper.empty();

                    if (items.length === 0) {
                        cartItemsWrapper.html(`
                                                <div class="text-center py-5">
                                                    <i class="ph ph-shopping-cart text-n50" style="font-size: 64px;"></i>
                                                    <p class="text-n50 mt-3">Your cart is empty</p>
                                                </div>
                                            `);
                        $('.cart-total-wrapper').hide();
                        $('.checkout-wrapper .d-grid').hide();
                        return;
                    }

                    items.forEach(item => {
                        const itemHtml = `
                                            <div class="cart-item d-flex justify-content-between gap-4" data-cart-id="${item.id}">
                                                <div class="d-flex align-items-center gap-4">
                                                    <div class="cart-item-thumb">
                                                        <img class="w-100" src="${item.image}" alt="${item.name}">
                                                    </div>
                                                    <div class="cart-item-info">
                                                        <span class="d-block text-n100 text-base fw-medium">${item.name}</span>
                                                        ${item.variant ? `<span class="d-block text-n100 text-sm">${item.variant}</span>` : ''}
                                                        <span class="d-block text-secondary2 text-base my-lg-2 my-1">₹${item.price}</span>
                                                        <div class="quantity d-inline-flex align-items-center py-1 px-2 border border-n100-1 bg-n20 radius-4">
                                                            <button class="quantityDecrement text-n100" data-cart-id="${item.id}">
                                                                <i class="ph ph-minus"></i>
                                                            </button>
                                                            <input type="text" value="${item.qty}" class="quantityValue border-0 p-0 outline-0 bg-n20" readonly>
                                                            <button class="quantityIncrement text-n100" data-cart-id="${item.id}">
                                                                <i class="ph ph-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column gap-1 align-items-baseline justify-content-start">
                                                    <button class="cart-item-remove text-xl" data-cart-id="${item.id}">
                                                        <i class="ph ph-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        `;
                        cartItemsWrapper.append(itemHtml);
                    });

                    // Update subtotal
                    $('.cart-total-wrapper').show();
                    $('.cart-total:first-child .text-base.fw-medium:last-child').text(`₹${subtotal.toFixed(2)}`);
                    $('.checkout-wrapper .d-grid').show();
                }

                $(document).on('click', '.btn-add-to-cart', function (e) {
                    e.preventDefault();

                    if (!loggedIn) {
                        const modalEl = document.getElementById('customerLoginModal');
                        if (modalEl) {
                            const modal = new bootstrap.Modal(modalEl);
                            modal.show();
                        }
                        return;
                    }

                    const $btn = $(this);
                    const pid = $btn.data('product-id');
                    const vid = $btn.data('variant-id');
                    const originalText = $btn.html();
                    const qtyInput = $btn.closest('.product-detail-card, .product-card').find('.quantityValue');
                    const qty = qtyInput.length ? qtyInput.val() : 1;

                    $btn.prop('disabled', true).html('<i class="ph ph-spinner ph-spin"></i> Adding...');

                    $.ajax({
                        url: addUrl,
                        type: 'POST',
                        data: {
                            product_id: pid,
                            variant_id: vid || null,
                            quantity: qty,
                            _token: token
                        },
                        success: function (response) {
                            if (response.success) {
                                showToast(response.message, 'success');

                                if (response.cart_count) {
                                    $('.cart-count').text(response.cart_count);
                                    $('.shopping-cart-count').text(`Shopping Cart (${response.cart_count})`);
                                }

                                loadCartItems();

                                $btn.html('<i class="ph ph-check"></i> Added!');
                                setTimeout(() => {
                                    $btn.html(originalText).prop('disabled', false);
                                }, 2000);
                            } else {
                                showToast(response.message || 'Failed to add to cart', 'error');
                                $btn.html(originalText).prop('disabled', false);
                            }
                        },
                        error: function (xhr) {
                            const message = xhr.responseJSON?.message || 'Failed to add to cart';
                            showToast(message, 'error');
                            $btn.html(originalText).prop('disabled', false);
                        }
                    });
                });

                // Update cart quantity - Increment
                $(document).on('click', '.quantityIncrement', function () {
                    const cartId = $(this).data('cart-id');
                    const $input = $(this).siblings('.quantityValue');
                    const currentQty = parseInt($input.val());
                    const newQty = currentQty + 1;

                    updateCartQuantity(cartId, newQty);
                });

                // Update cart quantity - Decrement
                $(document).on('click', '.quantityDecrement', function () {
                    const cartId = $(this).data('cart-id');
                    const $input = $(this).siblings('.quantityValue');
                    const currentQty = parseInt($input.val());

                    if (currentQty > 1) {
                        const newQty = currentQty - 1;
                        updateCartQuantity(cartId, newQty);
                    } else {
                        showToast('Minimum quantity is 1', 'error');
                    }
                });


                // Update cart quantity function
                function updateCartQuantity(cartId, quantity) {
                    $.ajax({
                        url: `${updateUrl}/${cartId}`,
                        type: 'PUT',
                        data: {
                            quantity: quantity,
                            _token: token
                        },
                        success: function (response) {
                            if (response.success) {
                                loadCartItems();
                                updateCartCount();
                            } else {
                                showToast(response.message || 'Failed to update quantity', 'error');
                            }
                        },
                        error: function (xhr) {
                            const message = xhr.responseJSON?.message || 'Failed to update cart';
                            showToast(message, 'error');
                        }
                    });
                }

                // Remove from cart
                $(document).on('click', '.cart-item-remove', function () {
                    const cartId = $(this).data('cart-id');

                    if (confirm('Are you sure you want to remove this item?')) {
                        $.ajax({
                            url: `${removeUrl}/${cartId}`,
                            type: 'DELETE',
                            data: {
                                _token: token
                            },
                            success: function (response) {
                                if (response.success) {
                                    showToast(response.message, 'success');
                                    loadCartItems();
                                    updateCartCount();
                                } else {
                                    showToast(response.message || 'Failed to remove item', 'error');
                                }
                            },
                            error: function (xhr) {
                                const message = xhr.responseJSON?.message || 'Failed to remove item';
                                showToast(message, 'error');
                            }
                        });
                    }
                });

                // Open cart sidebar
                $(document).on('click', '.cart-open-btn, .cart-btn', function () {
                    $('.cart-box').addClass('active');
                    $('body').addClass('overflow-hidden');
                    loadCartItems();
                });

                // Close cart sidebar
                $(document).on('click', '.cart-close-btn, .cart-box-overlay', function () {
                    $('.cart-box').removeClass('active');
                    $('body').removeClass('overflow-hidden');
                });

                // Product quantity controls (on product pages)
                $(document).on('click', '.quantityIncrement:not([data-cart-id])', function () {
                    const $input = $(this).siblings('.quantityValue');
                    const currentVal = parseInt($input.val()) || 1;
                    $input.val(currentVal + 1);
                });

                $(document).on('click', '.quantityDecrement:not([data-cart-id])', function () {
                    const $input = $(this).siblings('.quantityValue');
                    const currentVal = parseInt($input.val()) || 1;
                    if (currentVal > 1) {
                        $input.val(currentVal - 1);
                    }
                });

                // Initialize cart count on page load
                if (loggedIn) {
                    updateCartCount();
                }
            });

            // Add to wishlist functionality
            $(document).on('click', '.btn-add-to-wishlist', function (e) {
                e.preventDefault();

                if (!loggedIn) {
                    const modalEl = document.getElementById('customerLoginModal');
                    if (modalEl) {
                        const modal = new bootstrap.Modal(modalEl);
                        modal.show();
                    }
                    return;
                }


                const $btn = $(this);
                const pid = $btn.data('product-id');
                const vid = $btn.data('variant-id');
                const productName = $btn.data('product-name');
                const originalText = $btn.html();

                // Disable button and show loading
                $btn.prop('disabled', true).html('<i class="ph ph-spinner ph-spin"></i>');

                $.ajax({
                    url: addUrlWishlist,
                    type: 'POST',
                    data: {
                        product_id: pid,
                        variant_id: vid,
                        _token: token
                    },
                    success: function (response) {
                        if (response.success) {
                            showToast(response.message, 'success');

                            // Update cart count in header if exists
                            if (response.cart_count) {
                                getWishlistCount();
                            }

                            // Change button text temporarily
                            $btn.html('<i class="ph ph-heart ph-fill"></i>');
                            setTimeout(() => {
                                $btn.html(originalText).prop('disabled', false);
                            }, 2000);
                        } else {
                            showToast(response.message || 'Failed to add to cart', 'error');
                            $btn.html(originalText).prop('disabled', false);
                        }
                    },
                    error: function (xhr) {
                        const message = xhr.responseJSON?.message || 'Failed to add to cart';
                        showToast(message, 'error');
                        $btn.html(originalText).prop('disabled', false);
                    }
                });
            });
        });

        $(document).ready(function () {
            const searchInput = $('.header-search-form input[type="text"]');
            const searchForm = $('.header-search-form');
            let searchTimeout;

            // Create suggestions dropdown
            const suggestionsHtml = `
                                    <div class="search-suggestions position-absolute w-100 bg-n0 shadow-lg radius-8 mt-2 d-none" 
                                        style="top: 100%; left: 0; max-height: 400px; overflow-y: auto; z-index: 1000;">
                                        <div class="suggestions-list"></div>
                                    </div>
                                `;

            searchForm.css('position', 'relative');
            searchForm.append(suggestionsHtml);

            const suggestionsBox = $('.search-suggestions');
            const suggestionsList = $('.suggestions-list');

            // Search on input
            searchInput.on('input', function () {
                const query = $(this).val().trim();

                clearTimeout(searchTimeout);

                if (query.length >= 2) {
                    searchTimeout = setTimeout(() => {
                        fetchSuggestions(query);
                    }, 300);
                } else {
                    hideSuggestions();
                }
            });

            // Fetch suggestions
            function fetchSuggestions(query) {
                $.ajax({
                    url: '/search/suggestions',
                    type: 'GET',
                    data: { q: query },
                    success: function (response) {
                        if (response.success && response.products.length > 0) {
                            displaySuggestions(response.products);
                        } else {
                            showNoResults();
                        }
                    },
                    error: function () {
                        hideSuggestions();
                    }
                });
            }

            // Display suggestions
            function displaySuggestions(products) {
                suggestionsList.empty();

                products.forEach(product => {
                    const item = `
                                    <a href="/product/${product.slug}" 
                                    class="suggestion-item d-flex align-items-center gap-3 p-3 border-bottom border-n100-1 text-decoration-none hover-bg-n20">
                                        <div class="suggestion-image" style="width: 50px; height: 50px; flex-shrink: 0;">
                                            <img src="${product.image}" 
                                                alt="${product.name}" 
                                                class="w-100 h-100 object-fit-cover radius-4">
                                        </div>
                                        <div class="suggestion-content flex-grow-1">
                                            <div class="product-name text-n100 text-sm fw-medium">${product.name}</div>
                                            <div class="product-price text-secondary2 text-sm">₹${product.price}</div>
                                        </div>
                                    </a>
                                `;
                    suggestionsList.append(item);
                });

                // Add "View All Results" link
                const viewAllLink = `
                                    <a href="/shop?search=${encodeURIComponent(searchInput.val())}" 
                                    class="d-block text-center p-3 text-secondary2 fw-medium text-decoration-none hover-bg-n20">
                                        View All Results
                                    </a>
                                `;
                suggestionsList.append(viewAllLink);

                suggestionsBox.removeClass('d-none');
            }

            // Show no results message
            function showNoResults() {
                suggestionsList.html(`
                                        <div class="p-4 text-center text-n50">
                                            <i class="ph ph-magnifying-glass text-4xl d-block mb-2"></i>
                                            <p class="mb-0">No products found</p>
                                        </div>
                                    `);
                suggestionsBox.removeClass('d-none');
            }

            // Hide suggestions
            function hideSuggestions() {
                suggestionsBox.addClass('d-none');
                suggestionsList.empty();
            }

            // Handle form submission
            searchForm.on('submit', function (e) {
                e.preventDefault();
                const query = searchInput.val().trim();

                if (query.length > 0) {
                    window.location.href = `/shop?search=${encodeURIComponent(query)}`;
                }
            });

            // Close suggestions when clicking outside
            $(document).on('click', function (e) {
                if (!searchForm.is(e.target) && searchForm.has(e.target).length === 0) {
                    hideSuggestions();
                }
            });

            // Prevent closing when clicking inside suggestions
            suggestionsBox.on('click', function (e) {
                e.stopPropagation();
            });

            // Clear search and close
            $('.search-close-btn').on('click', function () {
                searchInput.val('');
                hideSuggestions();
            });
        });
    </script>
    <script>
        $(document).ready(function () {

            // Open Share Popup
            $('.share-btn').on('click', function () {
                $('.share-option').addClass('active');
            });

            // Open Ask Question Popup
            $('.aks-question-btn').on('click', function () {
                $('.aks-question').addClass('active');
            });

            // Close Popup (X button)
            $('.popup-close-btn').on('click', function () {
                $(this).closest('.popup-wrapper').removeClass('active');
            });

            // Close when clicking overlay
            $('.popup-overlay').on('click', function () {
                $(this).closest('.popup-wrapper').removeClass('active');
            });

        });
    </script>
    <script>
        $(document).ready(function () {
            // CSRF Token Setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Form Submission
            $('#contactForm').on('submit', function (e) {
                e.preventDefault();

                // Clear previous errors
                $('.error').removeClass('error');
                $('.error-message').remove();
                $('#contactAlert').hide();

                // Validate terms checkbox
                // if (!$('#terms').is(':checked')) {
                //     showAlert('Please agree to the Terms & Conditions', 'danger');
                //     return;
                // }

                // Get form data
                let formData = {
                    name: $('#name').val().trim(),
                    email: $('#email').val().trim(),
                    phone: $('#phone').val().trim(),
                    message: $('#message').val().trim()
                };

                // Disable submit button and show loader
                $('#submitBtn').prop('disabled', true);
                $('#btnText').hide();
                $('#btnLoader').show();

                // Submit via AJAX
                $.ajax({
                    url: "{{ route('contact.store') }}",
                    method: "POST",
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            // Show success message
                            showAlert(response.message, 'success');

                            // Reset form
                            $('#contactForm')[0].reset();
                            $('#terms').prop('checked', false);

                            // Scroll to alert
                            $('html, body').animate({
                                scrollTop: $('#contactAlert').offset().top - 100
                            }, 500);
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            // Validation errors
                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function (field, messages) {
                                let $input = $('[name="' + field + '"]').closest('.border-n100-1');
                                $input.addClass('error');
                                $input.after('<span class="error-message">' + messages[0] + '</span>');
                            });

                            showAlert('Please fix the errors in the form', 'danger');
                        } else {
                            // Server error
                            showAlert('Something went wrong. Please try again later.', 'danger');
                        }
                    },
                    complete: function () {
                        // Re-enable submit button and hide loader
                        $('#submitBtn').prop('disabled', false);
                        $('#btnText').show();
                        $('#btnLoader').hide();
                    }
                });
            });

            // Show alert function
            function showAlert(message, type) {
                let alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                let icon = type === 'success' ? '<i class="ph ph-check-circle"></i>' : '<i class="ph ph-warning-circle"></i>';

                $('#contactAlert')
                    .removeClass('alert-success alert-danger')
                    .addClass('alert alert-dismissible ' + alertClass)
                    .html(
                        icon + ' <strong>' + message + '</strong>' +
                        '<button type="button" class="btn-close" onclick="$(\'#contactAlert\').fadeOut()">×</button>'
                    )
                    .fadeIn();

                // Auto hide success message after 5 seconds
                if (type === 'success') {
                    setTimeout(function () {
                        $('#contactAlert').fadeOut();
                    }, 5000);
                }
            }

            // Remove error styling on input
            $('input, textarea').on('input', function () {
                $(this).closest('.border-n100-1').removeClass('error');
                $(this).closest('.border-n100-1').next('.error-message').remove();
            });
        });
    </script>
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            })
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}',
                timer: 2000,
                showConfirmButton: false
            })
        </script>
    @endif

    <script>
        $(document).ready(function () {
            // Password toggle functionality
            $('.password-toggle').on('click', function () {
                const passwordInput = $(this).siblings('input[type="password"], input[type="text"]');
                const icon = $(this).find('i');

                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('ph-eye-slash').addClass('ph-eye');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('ph-eye').addClass('ph-eye-slash');
                }
            });

            // AJAX Login Form Submission
            $('#ajaxLoginForm').on('submit', function (e) {
                e.preventDefault();

                const form = $(this);
                const submitBtn = form.find('button[type="submit"]');
                const originalBtnText = submitBtn.html();

                // Clear previous errors
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                // Disable submit button and show loading
                submitBtn.prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm me-2"></span>Logging in...');

                $.ajax({
                    url: form.attr('action') || '/customer/ajax-login', // Update with your route
                    type: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            // Show success message
                            showNotification('success', response.message);

                            // Redirect after short delay
                            setTimeout(function () {
                                window.location.href = response.redirect_to;
                            }, 1000);
                        } else {
                            showNotification('error', response.message || 'Login failed. Please try again.');
                            submitBtn.prop('disabled', false).html(originalBtnText);
                        }
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalBtnText);

                        if (xhr.status === 422) {
                            // Validation errors
                            const errors = xhr.responseJSON.errors;

                            $.each(errors, function (field, messages) {
                                const input = form.find(`[name="${field}"]`);
                                const inputWrapper = input.closest('div');

                                input.addClass('is-invalid');
                                inputWrapper.append(
                                    `<div class="invalid-feedback d-block text-danger mt-2">${messages[0]}</div>`
                                );
                            });

                            showNotification('error', xhr.responseJSON.message || 'Please fix the errors below.');
                        } else if (xhr.status === 401) {
                            // Authentication failed
                            const errorMessage = xhr.responseJSON?.message || 'Invalid credentials.';
                            showNotification('error', errorMessage);

                            if (xhr.responseJSON?.errors) {
                                $.each(xhr.responseJSON.errors, function (field, messages) {
                                    const input = form.find(`[name="${field}"]`);
                                    const inputWrapper = input.closest('div');

                                    input.addClass('is-invalid');
                                    inputWrapper.append(
                                        `<div class="invalid-feedback d-block text-danger mt-2">${messages[0]}</div>`
                                    );
                                });
                            }
                        } else {
                            // Server error
                            showNotification('error', 'An error occurred. Please try again later.');
                        }
                    }
                });
            });

            // Notification function
            function showNotification(type, message) {
                // Remove existing notifications
                $('.alert-notification').remove();

                const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

                const notification = `
            <div class="alert ${alertClass} alert-dismissible fade show alert-notification" role="alert" 
                 style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <i class="fas ${icon} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

                $('body').append(notification);

                // Auto dismiss after 5 seconds
                setTimeout(function () {
                    $('.alert-notification').fadeOut(function () {
                        $(this).remove();
                    });
                }, 5000);
            }

            // Mobile menu drawer backdrop toggle & UX handling (bulletproof vanilla JS)
            function closeMobileMenu() {
                const navbar = document.querySelector('.navbar-area');
                const header = document.querySelector('.header-section');
                const backdrop = document.querySelector('.mobile-nav-backdrop');
                if (navbar) navbar.classList.remove('open');
                if (backdrop) backdrop.classList.remove('active');
                if (header) header.classList.remove('menu-open');
                document.body.classList.remove('overflow-hidden');
            }

            function openMobileMenu() {
                const navbar = document.querySelector('.navbar-area');
                const header = document.querySelector('.header-section');
                let backdrop = document.querySelector('.mobile-nav-backdrop');
                if (!backdrop) {
                    backdrop = document.createElement('div');
                    backdrop.className = 'mobile-nav-backdrop';
                    document.body.appendChild(backdrop);
                }
                if (navbar) navbar.classList.add('open');
                if (backdrop) backdrop.classList.add('active');
                if (header) header.classList.add('menu-open');
                document.body.classList.add('overflow-hidden');
            }

            function toggleMobileMenu() {
                const navbar = document.querySelector('.navbar-area');
                if (navbar && navbar.classList.contains('open')) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            }

            // Expose globally if needed
            window.openMobileMenu = openMobileMenu;
            window.closeMobileMenu = closeMobileMenu;
            window.toggleMobileMenu = toggleMobileMenu;

            // Ensure backdrop exists in DOM
            if (!document.querySelector('.mobile-nav-backdrop')) {
                const bd = document.createElement('div');
                bd.className = 'mobile-nav-backdrop';
                document.body.appendChild(bd);
            }

            // Direct binding to all toggle and close buttons
            function bindMenuButtons() {
                document.querySelectorAll('.menu-toggle-btn').forEach(btn => {
                    btn.onclick = function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        toggleMobileMenu();
                    };
                });
                document.querySelectorAll('.menu-close-btn').forEach(btn => {
                    btn.onclick = function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        closeMobileMenu();
                    };
                });
            }
            bindMenuButtons();

            // Delegated click handling (Capture phase to bypass any stopPropagation)
            document.addEventListener('click', function (e) {
                const toggleBtn = e.target.closest('.menu-toggle-btn');
                if (toggleBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleMobileMenu();
                    return;
                }

                const closeBtn = e.target.closest('.menu-close-btn');
                if (closeBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeMobileMenu();
                    return;
                }

                if (e.target.matches('.mobile-nav-backdrop')) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeMobileMenu();
                    return;
                }

                const navbar = document.querySelector('.navbar-area');
                if (navbar && navbar.classList.contains('open') && !e.target.closest('.navbar-area, .menu-toggle-btn')) {
                    closeMobileMenu();
                }
            }, true);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeMobileMenu();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) {
                    closeMobileMenu();
                }
            });
        });
    </script>
</body>

</html>