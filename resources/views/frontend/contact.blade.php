@extends('frontend.layouts.app')
{{-- Meta overrides for Contact Us --}}
@section('meta_title', 'Contact Bingo Cycles Bardoli | Get in Touch | Bicycle & Adventure Vehicle Store Gujarat')
@section('meta_description', "Contact Bingo Cycles in Bardoli for expert advice on bicycles, dirt bikes, ATVs, and ride-on toys. Visit our showroom at M.G Road or call +91 88662 86842. Fast response and expert support.")
@section('meta_keywords', 'contact bingo cycles, bingo cycles bardoli address, bicycle shop contact, dirt bike store gujarat, cycling store phone number, bike shop near me, bingo cycles location, memronics contact, bardoli bike shop')
@section('meta_url', 'https://bingocycles.com/contact-us.php')
@section('meta_image', 'https://bingocycles.com/assets/images/logo.png')
@section('meta_author', 'Bingo Cycles')

@php
    // Contact Us Page Schema Variables (for head + JSON-LD)
    $siteName      = "Bingo Cycles";
    $alternateName = "Memronics";

    $geoLatitude  = "21.1245";
    $geoLongitude = "73.1121";

    $storeAddress = [
        "street"   => "1, Farhin Complex, Beside Farhat Complex, M.G Road",
        "locality" => "Bardoli",
        "region"   => "Gujarat",
        "postal"   => "394601",
        "country"  => "IN",
    ];

    $storePhone    = "+918866286842";
    $storeEmail    = "info@bingocycles.com";
    $storeWhatsApp = "+918866286842";

    $storeHours = [
        "days"   => ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
        "opens"  => "09:00",
        "closes" => "20:00",
        "sunday" => "Contact for availability",
    ];

    $socialLinks = [
        "facebook"  => "https://facebook.com/bingocycles",
        "instagram" => "https://instagram.com/bingocycles",
        "twitter"   => "https://twitter.com/bingocycles",
    ];

    $contactPageDescription = "Get in touch with Bingo Cycles for product inquiries, expert consultation, after-sales support, or to schedule a showroom visit. We're here to help you find the perfect bicycle, dirt bike, or adventure vehicle.";

    $faqContact = [
        [
            "question" => "What are your store hours?",
            "answer"   => "We're open Monday to Saturday, 9:00 AM to 8:00 PM. Sunday availability - please contact us.",
        ],
        [
            "question" => "Do you deliver across India?",
            "answer"   => "Yes, we offer fast and secure PAN India shipping for all our products.",
        ],
        [
            "question" => "Can I test ride before purchase?",
            "answer"   => "Absolutely! Visit our Bardoli showroom for test rides and expert consultation.",
        ],
        [
            "question" => "Do you provide after-sales service?",
            "answer"   => "Yes, we offer comprehensive after-sales support including maintenance guidance and spare parts.",
        ],
    ];

    $breadcrumbs = [
        [
            "position" => 1,
            "name"     => "Home",
            "url"      => "https://bingocycles.com",
        ],
        [
            "position" => 2,
            "name"     => "Contact Us",
            "url"      => "https://bingocycles.com/contact-us.php",
        ],
    ];

    $pageUrl   = "https://bingocycles.com/contact-us.php";
    $pageImage = "https://bingocycles.com/assets/images/logo.png";

    // Combined Schema for Contact Us Page
    $schema = [
        "@context" => "https://schema.org",
        "@graph"   => [
            // ContactPage Schema
            [
                "@type"       => "ContactPage",
                "name"        => "Contact Bingo Cycles",
                "description" => $contactPageDescription,
                "url"         => $pageUrl,
            ],

            // Local Business / Store with Contact Info
            [
                "@type"         => "Store",
                "name"          => $siteName,
                "alternateName" => $alternateName,
                "image"         => $pageImage,
                "description"   => "Contact Bingo Cycles for bicycles, dirt bikes, ATVs, and adventure vehicles in Bardoli, Gujarat",
                "address"       => [
                    "@type"           => "PostalAddress",
                    "streetAddress"   => $storeAddress['street'],
                    "addressLocality" => $storeAddress['locality'],
                    "addressRegion"   => $storeAddress['region'],
                    "postalCode"      => $storeAddress['postal'],
                    "addressCountry"  => $storeAddress['country'],
                ],
                "geo"           => [
                    "@type"    => "GeoCoordinates",
                    "latitude" => $geoLatitude,
                    "longitude"=> $geoLongitude,
                ],
                "telephone"     => $storePhone,
                "email"         => $storeEmail,
                "priceRange"    => "$$",
                "openingHoursSpecification" => [
                    "@type"     => "OpeningHoursSpecification",
                    "dayOfWeek" => $storeHours['days'],
                    "opens"     => $storeHours['opens'],
                    "closes"    => $storeHours['closes'],
                ],
                "url"           => "https://bingocycles.com",
                "sameAs"        => array_values($socialLinks),
                "contactPoint"  => [
                    [
                        "@type"            => "ContactPoint",
                        "telephone"        => $storePhone,
                        "contactType"      => "Customer Service",
                        "areaServed"       => "IN",
                        "availableLanguage"=> ["English", "Hindi", "Gujarati"],
                        "hoursAvailable"   => [
                            "@type"     => "OpeningHoursSpecification",
                            "dayOfWeek" => $storeHours['days'],
                            "opens"     => $storeHours['opens'],
                            "closes"    => $storeHours['closes'],
                        ],
                    ],
                    [
                        "@type"            => "ContactPoint",
                        "telephone"        => $storePhone,
                        "contactType"      => "Sales",
                        "areaServed"       => "IN",
                        "availableLanguage"=> ["English", "Hindi", "Gujarati"],
                    ],
                    [
                        "@type"            => "ContactPoint",
                        "telephone"        => $storePhone,
                        "contactType"      => "Technical Support",
                        "areaServed"       => "IN",
                        "availableLanguage"=> ["English", "Hindi", "Gujarati"],
                    ],
                ],
            ],

            // Breadcrumb Schema
            [
                "@type"           => "BreadcrumbList",
                "itemListElement" => array_map(function ($crumb) {
                    return [
                        "@type"    => "ListItem",
                        "position" => $crumb['position'],
                        "name"     => $crumb['name'],
                        "item"     => $crumb['url'],
                    ];
                }, $breadcrumbs),
            ],

            // Organization Schema
            [
                "@type"         => "Organization",
                "name"          => $siteName,
                "alternateName" => $alternateName,
                "url"           => "https://bingocycles.com",
                "logo"          => "https://bingocycles.com/assets/images/logo.png",
                "contactPoint"  => [
                    "@type"            => "ContactPoint",
                    "telephone"        => $storePhone,
                    "contactType"      => "Customer Service",
                    "email"            => $storeEmail,
                    "areaServed"       => "IN",
                    "availableLanguage"=> ["English", "Hindi", "Gujarati"],
                ],
                "address"       => [
                    "@type"           => "PostalAddress",
                    "streetAddress"   => $storeAddress['street'],
                    "addressLocality" => $storeAddress['locality'],
                    "addressRegion"   => $storeAddress['region'],
                    "postalCode"      => $storeAddress['postal'],
                    "addressCountry"  => $storeAddress['country'],
                ],
                "sameAs"        => array_values($socialLinks),
            ],

            // FAQ Schema for Contact Page
            [
                "@type"       => "FAQPage",
                "mainEntity" => array_map(function ($faq) {
                    return [
                        "@type"          => "Question",
                        "name"           => $faq['question'],
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => $faq['answer'],
                        ],
                    ];
                }, $faqContact),
            ],
        ],
    ];
@endphp

{{-- Override default structured data with Contact page schema --}}
@section('structured_data')
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection

@php
    // expose breadcrumbs to layout/head breadcrumb JSON-LD if needed
    $breadcrumbs = $breadcrumbs;
@endphp

@section('content')


   

<main class="pt-12">

    <!-- hero section start -->
    <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
        style="background-image: url({{asset('assets/images/inner-page-banner.png')}});">
        <div class="container-fluid">
            <span class="text-animation-word text-h1 text-n100 mb-3">Contact Us</span>
        </div>
    </section>
    <!-- hero section end -->

    <!-- contact section start -->
    <section class="contact-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120">
        <div class="container-fluid">
            <div class="row g-6">
                <div class="col-md-4 col-xs-6">
                    <div
                        class="contact-card px-4 py-xl-20 py-lg-15 py-md-10 py-8 text-center border border-n100-1 box-style box-n20 h-100">
                        <span class="icon icon-80px text-h2 mx-auto mb-lg-6 mb-4">
                            <i class="ph-fill ph-map-pin"></i>
                        </span>
                        <div>
                            <span class="text-h3 text-n100 mb-lg-4 mb-2">Our Location</span>
                            <span class="d-block text-base text-n50 ch-35 mx-auto">
                                1, Farhin Complex, Gandhi Road, <br>Bardoli - 394601, Dist.Surat, Gujarat
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xs-6">
                    <div
                        class="contact-card px-4 py-xl-20 py-lg-15 py-md-10 py-8 text-center border border-n100-1 box-style box-n20 h-100">
                        <span class="icon icon-80px text-h2 mx-auto mb-lg-6 mb-4">
                            <i class="ph-fill ph-envelope-open"></i>
                        </span>
                        <div>
                            <span class="text-h3 text-n100 mb-lg-4 mb-2">Email Address</span>
                            <div class="d-grid gap-2">
                                <span class="text-base text-n50">
                                    info@bingocycles.com
                                </span>
                                <span class="text-base text-n50">
                                    support@bingocycles.com
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xs-6">
                    <div
                        class="contact-card px-4 py-xl-20 py-lg-15 py-md-10 py-8 text-center border border-n100-1 box-style box-n20 h-100">
                        <span class="icon icon-80px text-h2 mx-auto mb-lg-6 mb-4">
                            <i class="ph-fill ph-phone-call"></i>
                        </span>
                        <div>
                            <span class="text-h3 text-n100 mb-lg-4 mb-2">Contact Number</span>
                            <div class="d-grid gap-2">
                                <span class="text-base text-n50">
                                    Phone: (+91) 88662 86842
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- contact section end -->

</main>
<!-- main end -->
@endsection