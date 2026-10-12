@extends('frontend.layouts.app')
{{-- Meta overrides for About Us --}}
@section('meta_title', 'About Bingo Cycles | Bicycle & Adventure Vehicle Manufacturer Since 2015 | Bardoli, Gujarat')
@section('meta_description', "Learn about Bingo Cycles - Bardoli's trusted bicycle, dirt bike, and ATV retailer since 2015. A brand of Memronics specializing in quality adventure vehicles with PAN India shipping and expert support.")
@section('meta_keywords', 'about bingo cycles, bingo cycles bardoli, memronics, bicycle manufacturer, ATV motorcycles, gear bicycles manufacturer, mountain bike wholesaler, dirt bikes india, kids motorcycles, foldable bicycles, aquib memon, cycling company gujarat')
@section('meta_url', 'https://bingocycles.com/about-us.php')
@section('meta_image', 'https://bingocycles.com/assets/images/team-behind-banner-1.png')
@section('meta_author', 'Bingo Cycles')

@php
    // About Us Page Schema Variables
    $siteName = "Bingo Cycles";
    $alternateName = "Memronics";
    $foundingDate = "2015";
    $founderName = "Aquib Memon";
    $founderJobTitle = "Founder & Director";

    $geoLatitude = "21.1245";
    $geoLongitude = "73.1121";

    $storeAddress = [
        "street" => "1, Farhin Complex, Beside Farhat Complex, M.G Road",
        "locality" => "Bardoli",
        "region" => "Gujarat",
        "postal" => "394601",
        "country" => "IN",
    ];

    $storePhone = "+918866286842";

    $storeHours = [
        "days" => ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
        "opens" => "09:00",
        "closes" => "20:00",
    ];

    $socialLinks = [
        "https://facebook.com/bingocycles",
        "https://instagram.com/bingocycles",
        "https://twitter.com/bingocycles",
    ];

    $companyDescription = "Bingo Cycles (A Brand of Memronics) is a manufacturer and wholesaler specializing in ATV Motorcycles, Gear Bicycles, Mountain Bicycles, Dirt Bikes, Foldable Bicycles, and Kids Motorcycles since 2015.";

    $aboutPageDescription = "Learn about Bingo Cycles journey from 2015 to becoming a leading manufacturer of bicycles, dirt bikes, ATVs and adventure vehicles in India.";

    $breadcrumbs = [
        [
            "position" => 1,
            "name" => "Home",
            "url" => "https://bingocycles.com",
        ],
        [
            "position" => 2,
            "name" => "About Us",
            "url" => "https://bingocycles.com/about-us.php",
        ],
    ];

    // Optional extra data (not used in schema below but kept for reference/extension)
    $coreValues = [
        [
            "title" => "Quality You Can Trust",
            "description" => "We partner with trusted brands and ensure every product meets high standards for performance and reliability.",
        ],
        [
            "title" => "Commitment to Fun & Safety",
            "description" => "Whether it's for kids or adults, we prioritize safety features and quality construction in every product we offer.",
        ],
        [
            "title" => "Competitive Pricing",
            "description" => "As manufacturers and wholesalers, we offer unbeatable prices without compromising on quality or service.",
        ],
        [
            "title" => "For Every Budget",
            "description" => "From beginner to pro-level products, we have options for every rider and every budget.",
        ],
        [
            "title" => "Transparency & Trust",
            "description" => "We conduct business with complete honesty and transparency, building lasting relationships with our customers.",
        ],
        [
            "title" => "Exceptional Service",
            "description" => "Our dedicated team ensures unbeatable customer service to help you gear up and get out there.",
        ],
    ];

    $productCategories = [
        [
            "name" => "Bicycles",
            "description" => "From beginner to pro-level bikes for all ages including road bikes, mountain bikes, hybrid bikes, and kids bikes",
        ],
        [
            "name" => "Dirt Bikes",
            "description" => "Power-packed machines built for thrill-seekers and off-road adventures",
        ],
        [
            "name" => "ATVs & UTVs",
            "description" => "Tough, tested, and trail-ready all-terrain and utility vehicles",
        ],
        [
            "name" => "Ride-On Toys",
            "description" => "Safe, exciting options for kids and teens with battery-powered vehicles",
        ],
        [
            "name" => "Foldable Bicycles",
            "description" => "Compact, portable bicycles perfect for commuters and travelers",
        ],
        [
            "name" => "Cycling Accessories",
            "description" => "Complete range of helmets, gear, tools, and accessories for every rider",
        ],
    ];

    $serviceAreas = [
        "primary" => ["Bardoli", "Surat", "Navsari", "Valsad", "Vyara", "Mandvi", "Mahuva"],
        "extended" => ["Ahmedabad", "Vadodara", "Rajkot", "Bhavnagar", "Jamnagar", "Gandhinagar"],
        "national" => "PAN India",
    ];

    $pageUrl = "https://bingocycles.com/about-us.php";
    $pageImage = "https://bingocycles.com/assets/images/team-behind-banner-1.png";

    $schema = [
        "@context" => "https://schema.org",
        "@graph" => [
            // Organization Schema
            [
                "@type" => "Organization",
                "name" => $siteName,
                "alternateName" => $alternateName,
                "url" => "https://bingocycles.com",
                "logo" => "https://bingocycles.com/assets/images/logo.png",
                "foundingDate" => $foundingDate,
                "founder" => [
                    "@type" => "Person",
                    "name" => $founderName,
                    "jobTitle" => $founderJobTitle,
                ],
                "description" => $companyDescription,
                "address" => [
                    "@type" => "PostalAddress",
                    "streetAddress" => $storeAddress['street'],
                    "addressLocality" => $storeAddress['locality'],
                    "addressRegion" => $storeAddress['region'],
                    "postalCode" => $storeAddress['postal'],
                    "addressCountry" => $storeAddress['country'],
                ],
                "geo" => [
                    "@type" => "GeoCoordinates",
                    "latitude" => $geoLatitude,
                    "longitude" => $geoLongitude,
                ],
                "contactPoint" => [
                    "@type" => "ContactPoint",
                    "telephone" => $storePhone,
                    "contactType" => "Customer Service",
                    "areaServed" => "IN",
                    "availableLanguage" => ["English", "Hindi", "Gujarati"],
                ],
                "sameAs" => $socialLinks,
            ],

            // AboutPage Schema
            [
                "@type" => "AboutPage",
                "name" => "About Bingo Cycles",
                "description" => $aboutPageDescription,
                "url" => $pageUrl,
                "mainEntity" => [
                    "@type" => "Organization",
                    "name" => $siteName,
                    "description" => $companyDescription,
                    "foundingDate" => $foundingDate,
                    "foundingLocation" => [
                        "@type" => "Place",
                        "address" => [
                            "@type" => "PostalAddress",
                            "addressLocality" => $storeAddress['locality'],
                            "addressRegion" => $storeAddress['region'],
                            "addressCountry" => $storeAddress['country'],
                        ],
                    ],
                ],
            ],

            // Breadcrumb Schema
            [
                "@type" => "BreadcrumbList",
                "itemListElement" => array_map(function ($crumb) {
                    return [
                        "@type" => "ListItem",
                        "position" => $crumb['position'],
                        "name" => $crumb['name'],
                        "item" => $crumb['url'],
                    ];
                }, $breadcrumbs),
            ],

            // Store Schema
            [
                "@type" => "Store",
                "name" => $siteName,
                "image" => $pageImage,
                "description" => $aboutPageDescription,
                "address" => [
                    "@type" => "PostalAddress",
                    "streetAddress" => $storeAddress['street'],
                    "addressLocality" => $storeAddress['locality'],
                    "addressRegion" => $storeAddress['region'],
                    "postalCode" => $storeAddress['postal'],
                    "addressCountry" => $storeAddress['country'],
                ],
                "telephone" => $storePhone,
                "priceRange" => "$$",
                "openingHoursSpecification" => [
                    "@type" => "OpeningHoursSpecification",
                    "dayOfWeek" => $storeHours['days'],
                    "opens" => $storeHours['opens'],
                    "closes" => $storeHours['closes'],
                ],
                "url" => "https://bingocycles.com",
            ],
        ],
    ];
@endphp

{{-- Override default structured data --}}
@section('structured_data')
    <script type="application/ld+json">
    {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

{{-- Pass breadcrumbs so the head partial can still use them if needed --}}
@php
    // make $breadcrumbs available to the layout/head
    $breadcrumbs = $breadcrumbs;
@endphp

@section('content')

    <!-- main start -->
    <main class="pt-12">
        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{asset('assets/images/inner-page-banner.png')}});">
            <div class="container-fluid">
                <span class="text-animation-word text-h1 text-n100 mb-3">About Us</span>
            </div>
        </section>
        <!-- hero section end -->

        <!-- team behind your ride section start -->
        <section class="team-behind-ride-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row g-6 mb-100">
                    <div class="col-xl-8">
                        <div class="team-hehind-banner-1 reveal-scale">
                            <img class="w-100" src="assets/images/team-behind-banner-1.png" alt="banner">
                        </div>
                        <div class="mt-lg-14 mt-md-10 mt-8">
                            <div class="mb-xl-20 mb-lg-15 mb-md-10 mb-8 position-relative">
                                <h2 class="text-animation-word text-h1 text-n100 ch-20">
                                    Built for Fun. Ready for Adventure.
                                </h2>

                                <!-- circle text start -->
                                <div
                                    class="circle-text-area d-sm-block d-none position-absolute top-n65 right-10 translate-middle-y z-2">
                                    <div
                                        class="circle-text-body rounded-circle border-5 border-n0 d-center position-relative">
                                        <div class="text-style rounded-circle p-lg-2 p-1">
                                            <img class="w-100" src="assets/images/curve-text-1.png" alt="curve text">
                                        </div>
                                        <a href="#" class="circle-text-shape z-2">
                                            <img class="w-100" src="assets/images/favicon.png" alt="logo">
                                        </a>
                                    </div>
                                </div>
                                <!-- circle text end -->
                            </div>
                            <div class="d-between gap-4 flex-wrap">
                                <div class="d-flex align-items-center gap-lg-5 gap-3">
                                    <a href="{{route('shop.index')}}" class="btn-secondary">Shop Bikes
                                        <span class="icon">
                                            <i class="ph ph-arrow-up-right"></i>
                                            <i class="ph ph-arrow-up-right"></i>
                                        </span>
                                    </a>
                                </div>
                                <p class="text-n50 text-base font-noto-sans fw-normal ch-45">At Bingo Cycles, we're all
                                    about delivering high-quality, high-thrill rides for every kind of explorer. Whether
                                    you're looking for a reliable bicycle, a rugged dirt bike, an all-terrain ATV or UTV, or
                                    fun toys for the little ones, you'll find it all here under one roof.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 d-none d-xl-block">
                        <div class="team-hehind-banner-2 reveal-scale">
                            <img class="w-100" src="assets/images/team-behind-banner-2.png" alt="banner">
                        </div>
                    </div>
                </div>
                <div class="row g-6">
                    <div class="col-lg-4 col-md-6">
                        <div class="d-xs-flex d-grid gap-lg-6 gap-xs-4 gap-2">
                            <span class="icon d-flex display-three text-n100">
                                <i class="ph ph-package"></i>
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    Wide Selection for Every Rider
                                </h4>
                                <p class="text-animation-line text-n50 fw-normal ch-50">
                                    From bicycles and dirt bikes to ATVs, UTVs, and ride-on toys,
                                    we offer quality products for every age and adventure level.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="d-xs-flex d-grid gap-lg-6 gap-xs-4 gap-2">
                            <span class="icon d-flex display-three text-n100">
                                <i class="ph ph-truck"></i>
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    Fast Shipping Across India
                                </h4>
                                <p class="text-animation-line text-n50 fw-normal ch-50">
                                    Experience quick and reliable delivery across PAN India,
                                    bringing your adventure right to your doorstep.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="d-xs-flex d-grid gap-lg-6 gap-xs-4 gap-2">
                            <span class="icon d-flex display-three text-n100">
                                <i class="ph ph-users-three"></i>
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    Expert Support from Real Riders
                                </h4>
                                <p class="text-animation-line text-n50 fw-normal ch-50">
                                    Get guidance from experienced riders who understand gear
                                    inside and out, ensuring you make the right choice.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- team behind your ride section end -->
        <section class="our-story-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7 bg-n20">
            <div class="container-fluid">
                <div class="row g-6 align-items-center">
                    <div class="col-lg-6">
                        <div class="reveal-scale"
                            style="opacity: 1; visibility: inherit; translate: none; rotate: none; scale: none; transform: translate(0px, 0px);">
                            <img class="w-100" src="{{asset('assets/images/team-behind-banner-1.png')}}" alt="Our Story"
                                style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px);">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="ps-lg-10">
                            <h2 class="text-animation-word display-four text-n100 mb-lg-6 mb-4">
                                <div class="word"
                                    style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    Our</div>
                                <div class="word"
                                    style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    Journey</div>
                                <div class="word"
                                    style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    Since</div>
                                <div class="word"
                                    style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    2015</div>
                            </h2>
                            <p class="text-n50 fw-normal mb-lg-5 mb-4">
                                Established in 2015, Bingo Cycles (A Brand of Memronics) has grown from a passion project
                                into a trusted name in the world of bicycles, dirt bikes, ATVs, and ride-on toys. We started
                                with a simple goal: make outdoor fun more accessible.
                            </p>
                            <p class="text-n50 fw-normal mb-lg-5 mb-4">
                                As a manufacturer and wholesaler, we specialize in ATV Motorcycles, Gear Bicycles, Mountain
                                Bicycles, Dirt Bikes, Foldable Bicycles, Kids Motorcycles, and more. Our commitment is to
                                provide excellent quality products that meet and exceed customer expectations.
                            </p>
                            <p class="text-n50 fw-normal mb-lg-5 mb-4">
                                We follow moral business policies and maintain complete transparency in all our transactions
                                to build healthy, long-lasting relationships with our customers. Our success story is guided
                                by our founder, Mr. Aquib Memon, whose continuous support and direction have helped us
                                achieve exponential growth in the market.
                            </p>
                            <div class="d-flex gap-3 mt-lg-8 mt-6">
                                <a href="{{route('shop.index')}}" class="btn-secondary">Explore Products
                                    <span class="icon">
                                        <i class="ph ph-arrow-up-right"></i>
                                        <i class="ph ph-arrow-up-right"></i>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- core values section start -->
        <section class="core-values pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row justify-content-center mb-lg-15 mb-md-10 mb-8">
                    <div class="col-lg-6 text-center">
                        <h2 class="text-animation-word text-n100 display-four">
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                Why</div>
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                Choose</div>
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                Bingo</div>
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                Cycles</div>
                        </h2>
                    </div>
                </div>
                <div class="row g-6">
                    <div class="col-lg-4 col-sm-6">
                        <div
                            class="feature-card d-grid gap-lg-7 gap-md-5 gap-3 p-xl-10 p-lg-8 p-sm-6 p-4 bg-n20 box-style box-primary">
                            <span class="icon-60px">
                                <img class="w-100" src="assets/images/award.png" alt="icon">
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Quality</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        You</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Can</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Trust</div>
                                </h4>

                                <p class="text-animation-line text-n50 fw-normal">
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    We partner with trusted brands and ensure every product</div>
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    meets high standards for performance and reliability.</div>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feature-card d-grid gap-lg-7 gap-md-5 gap-3 p-xl-10 p-lg-8 p-sm-6 p-4 bg-n20 box-style box-primary"
                            style="--x: 355px; --y: 251px;">
                            <span class="icon-60px">
                                <img class="w-100" src="assets/images/satisfaction.png" alt="icon">
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Commitment</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        to</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Fun</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        &amp;</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Safety</div>
                                </h4>

                                <p class="text-animation-line text-n50 fw-normal">
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    Whether it's for kids or adults, we prioritize safety features and</div>
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    quality construction in every product we offer.</div>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div
                            class="feature-card d-grid gap-lg-7 gap-md-5 gap-3 p-xl-10 p-lg-8 p-sm-6 p-4 bg-n20 box-style box-primary">
                            <span class="icon-60px">
                                <img class="w-100" src="assets/images/light-bulb.png" alt="icon">
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Competitive</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Pricing</div>
                                </h4>

                                <p class="text-animation-line text-n50 fw-normal">
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    As manufacturers and wholesalers, we offer unbeatable prices</div>
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    without compromising on quality or service.</div>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feature-card d-grid gap-lg-7 gap-md-5 gap-3 p-xl-10 p-lg-8 p-sm-6 p-4 bg-n20 box-style box-primary"
                            style="--x: 82px; --y: 13px;">
                            <span class="icon-60px">
                                <img class="w-100" src="assets/images/user-group.png" alt="icon">
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        For</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Every</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Budget</div>
                                </h4>

                                <p class="text-animation-line text-n50 fw-normal">
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    From beginner to pro-level products, we have options for every</div>
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 0; visibility: hidden; transform: translate(70px, 0px);">
                                    rider and every budget.</div>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feature-card d-grid gap-lg-7 gap-md-5 gap-3 p-xl-10 p-lg-8 p-sm-6 p-4 bg-n20 box-style box-primary"
                            style="--x: 34px; --y: 60px;">
                            <span class="icon-60px">
                                <img class="w-100" src="assets/images/hand-shake.png" alt="icon">
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Transparency</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        &amp;</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Trust</div>
                                </h4>

                                <p class="text-animation-line text-n50 fw-normal">
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    We conduct business with complete honesty and transparency,</div>
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 0; visibility: hidden; transform: translate(70px, 0px);">
                                    building lasting relationships with our customers.</div>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feature-card d-grid gap-lg-7 gap-md-5 gap-3 p-xl-10 p-lg-8 p-sm-6 p-4 bg-n20 box-style box-primary"
                            style="--x: 18px; --y: 118px;">
                            <span class="icon-60px">
                                <img class="w-100" src="assets/images/save-world.png" alt="icon">
                            </span>
                            <div>
                                <h4 class="text-animation-word text-n100 mb-lg-3 mb-2">
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Exceptional</div>
                                    <div class="word"
                                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                        Service</div>
                                </h4>

                                <p class="text-animation-line text-n50 fw-normal">
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                    Our dedicated team ensures unbeatable customer service to</div>
                                <div class="line"
                                    style="display: block; text-align: start; width: 100%; translate: none; rotate: none; scale: none; opacity: 0; visibility: hidden; transform: translate(70px, 0px);">
                                    help you gear up and get out there.</div>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- core values section end -->

        <!-- category section -->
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
                                <a href="{{ route('shop.category', ['categorySlug' => $item->slug]) }}"
                                    class="d-block category-card shake-animation">
                                    <div class="shake-thumb">
                                        <img class="w-100" src="{{ asset('storage/categories/' . $item->image) }}" alt="category">
                                    </div>
                                    <div class="shake-thumb">
                                        <img class="w-100" src="{{ asset('storage/categories/' . $item->image) }}" alt="category">
                                    </div>
                                    <div class="position-absolute bottom-0 left-0 z-3 mb-lg-8 mb-6 ms-lg-8 ms-6">
                                        <span class="outline-btn bg-n0 radius-pill box-style box-secondary2">BIKES</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
        <!-- category section end -->

        <section class="cta-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h2 class="text-animation-word display-three text-n100 mb-lg-6 mb-4">
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                Ready</div>
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                to</div>
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                Ride?</div>
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                Let's</div>
                            <div class="word"
                                style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                                Go.</div>
                        </h2>
                        <p class="text-n50 fw-normal mb-lg-8 mb-6 ch-70 mx-auto">
                            Whether you're tearing up trails, cruising the neighborhood, or gifting a child their first
                            ride, Bingo Cycles has your back. We're your go-to source for all things rideable.
                        </p>
                        <a href="shop.php" class="btn-secondary">Start Your Adventure
                            <span class="icon">
                                <i class="ph ph-arrow-up-right"></i>
                                <i class="ph ph-arrow-up-right"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- features cyclecity -->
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
                            <img class="w-100" src="{{ $center->main_image_path }}" alt="feature">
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

        <!-- gallery slider -->
        <!-- gallery slider start -->
        <div class="overflow-hidden position-relative z-0">
            <div class="swiper gallery-slider">
                <div class="swiper-wrapper align-items-center z-1">
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-1.png" alt="gallery logo">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                                <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                    <i class="ph ph-instagram-logo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-2.png" alt="gallery logo">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                                <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                    <i class="ph ph-instagram-logo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-3.png" alt="gallery logo">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                                <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                    <i class="ph ph-instagram-logo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-4.png" alt="gallery logo">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                                <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                    <i class="ph ph-instagram-logo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-5.png" alt="gallery logo">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                                <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                    <i class="ph ph-instagram-logo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-6.png" alt="gallery logo">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                                <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                    <i class="ph ph-instagram-logo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-7.png" alt="gallery logo">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                                <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                    <i class="ph ph-instagram-logo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-8.png" alt="gallery logo">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                                <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                    <i class="ph ph-instagram-logo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide w-fit z-1">
                        <div class="gallery-item position-relative">
                            <img src="assets/images/gallery-9.png" alt="gallery logo">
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



    </main>
    <!-- main end -->

@endsection