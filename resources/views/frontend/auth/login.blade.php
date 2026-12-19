@extends('frontend.layouts.app')
@section('meta_robots', 'noindex, nofollow')
{{-- SEO META --}}
@section('meta_title', 'Login | Bingo Cycles Customer Account')
@section('meta_description', 'Secure customer login for Bingo Cycles. Access your orders, wishlist, and account details for bicycles, dirt bikes, ATVs, and more.')
@section('meta_keywords', 'bingo cycles login, customer account, bike shop login, bicycle store login, dirt bike account, atv login')
@section('meta_image', asset('assets/images/logo.png'))
@section('meta_url', url()->current())
@section('meta_author', 'Bingo Cycles')

{{-- STRUCTURED DATA FOR LOGIN PAGE --}}
@section('structured_data')
    @php
        $pageUrl = url()->current();
        $pageTitle = 'Login | Bingo Cycles Customer Account';

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    'name' => $pageTitle,
                    'url' => $pageUrl,
                    'description' => 'Customer login page for Bingo Cycles. Access your account, orders, and wishlist.',
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => 'Bingo Cycles',
                        'url' => config('app.url'),
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Home',
                            'item' => config('app.url'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Login',
                            'item' => $pageUrl,
                        ],
                    ],
                ],
            ],
        ];
    @endphp

    <script type="application/ld+json">
            {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
@endsection
@section('content')
    <main class="pt-12">
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
            <div class="container-fluid">
                <span class="text-animation-word text-h1 text-n100 mb-3">Login</span>
            </div>
        </section>
        <!-- hero section end -->

        <!-- login section start -->
        <section class="login-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row g-6 justify-content-center">
                    <div class="col-xl-5 col-lg-7 col-md-9">
                        <div class="register-form p-xl-15 p-lg-10 p-md-8 p-6 radius-16 border border-n100-1 bg-n20">
                            <div class="register-logo mb-lg-15 mb-md-10 mb-8 mx-auto">
                                <img class="w-100" src="assets/images/logo.png" alt="logo">
                            </div>
                            <form method="POST" action="{{ route('customer.login.submit') }}"
                                class="d-grid gap-lg-6 gap-4 mb-lg-10 mb-md-8 mb-6">
                                @csrf

                                <div class="d-grid gap-lg-4 gap-2">
                                    <label class="text-n100 font-noto-sans text-base fw-normal">Email</label>
                                    <input type="email" value="{{ old('email') }}" name="email"
                                        class="py-lg-4 py-2 px-lg-6 px-4 w-100 bg-n0 text-n100 radius-8 border border-n100-1 focus-secondary2 @error('email') is-invalid @enderror"
                                        placeholder="Enter Your Email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="d-grid gap-lg-4 gap-2">
                                    <label class="text-n100 font-noto-sans text-base fw-normal">Enter Password</label>
                                    <div
                                        class="d-flex align-items-center py-lg-4 py-2 px-lg-6 px-4 w-100 bg-n0 text-n100 radius-8 border border-n100-1 focus-secondary2 @error('password') is-invalid @enderror">
                                        <input type="password" name="password" class="w-100 border-0"
                                            placeholder="Enter Password">
                                        <button type="button" class="text-xl password-toggle">
                                            <i class="ph ph-eye-slash"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <button type="submit"
                                    class="btn-secondary py-lg-4 py-2 px-lg-6 px-4 radius-8 w-100">Login</button>
                            </form>

                            <div class="text-center">
                                <span class="text-n50">Don't have an account?</span>
                                <a href="{{route('customer.register')}}" class="text-secondary2 fw-medium">Register</a>
                            </div>
                            <div class="mt-lg-8 mt-6">
                                {{-- <div class="d-grid mb-3"> --}}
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
                                    {{--
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- login section end -->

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