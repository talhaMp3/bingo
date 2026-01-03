@extends('frontend.layouts.app')
{{-- SEO META --}}
@section('meta_title', 'Register | Create Your Bingo Cycles Account')
@section('meta_description', 'Create your customer account at Bingo Cycles to manage orders, wishlist, shipping details, and get updates on bicycles, dirt bikes, ATVs, and more.')
@section('meta_keywords', 'bingo cycles register, create account, customer signup, bike shop registration, bicycle store account, dirt bike account, atv account')
@section('meta_image', asset('assets/images/logo.png'))
@section('meta_url', url()->current())
@section('meta_author', 'Bingo Cycles')

{{-- STRUCTURED DATA FOR REGISTER PAGE --}}
@section('structured_data')
    @php
        $pageUrl   = url()->current();
        $pageTitle = 'Register | Create Your Bingo Cycles Account';

        $schema = [
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'       => 'WebPage',
                    'name'        => $pageTitle,
                    'url'         => $pageUrl,
                    'description' => 'Customer registration page for Bingo Cycles. Create an account to manage your orders, wishlist, and profile.',
                    'isPartOf'    => [
                        '@type' => 'WebSite',
                        'name'  => 'Bingo Cycles',
                        'url'   => config('app.url'),
                    ],
                ],
                [
                    '@type'           => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type'    => 'ListItem',
                            'position' => 1,
                            'name'     => 'Home',
                            'item'     => config('app.url'),
                        ],
                        [
                            '@type'    => 'ListItem',
                            'position' => 2,
                            'name'     => 'Register',
                            'item'     => $pageUrl,
                        ],
                    ],
                ],
            ],
        ];
    @endphp

    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@section('content')
 <main class="pt-12">

        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
            <div class="container-fluid">
                <span class="text-animation-word text-h1 text-n100 mb-3">Register</span>
            </div>
        </section>
        <!-- hero section end -->

        <!-- register section start -->
        <section class="register-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row g-6 justify-content-center">
                    <div class="col-xl-5 col-lg-7 col-md-9">
                        <div class="register-form p-xl-15 p-lg-10 p-md-8 p-6 radius-16 border border-n100-1 bg-n20">
                            <div class="register-logo mb-lg-15 mb-md-10 mb-8 mx-auto">
                                <img class="w-100" src="{{ asset('assets/images/logo.png') }}" alt="logo">
                            </div>
                            <form method="POST" action="{{ route('customer.register.submit') }}" class="d-grid gap-lg-6 gap-4 mb-lg-10 mb-md-8 mb-6">
                                @csrf
                                <div class="d-grid gap-lg-4 gap-2">
                                    <label class="text-n100 font-noto-sans text-base fw-normal">Name</label>
                                    <input type="text"
                                    value="{{ old('full_name') }}"
                                        name="full_name"
                                        class="py-lg-4 py-2 px-lg-6 px-4 w-100 bg-n0 text-n100 radius-8 border border-n100-1 focus-secondary2 @error('full_name') is-invalid @enderror"
                                        placeholder="Enter Your Name">
                                    @error('full_name')
                                        <span class="text-danger font-noto-sans text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="d-grid gap-lg-4 gap-2">
                                    <label class="text-n100 font-noto-sans text-base fw-normal">Email</label>
                                    <input type="email"
                                        value="{{ old('email') }}"
                                        name="email"
                                        class="py-lg-4 py-2 px-lg-6 px-4 w-100 bg-n0 text-n100 radius-8 border border-n100-1 focus-secondary2 @error('email') is-invalid @enderror"
                                        placeholder="Enter Your Email">
                                    @error('email')
                                        <span class="text-danger font-noto-sans text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="d-grid gap-lg-4 gap-2">
                                    <label class="text-n100 font-noto-sans text-base fw-normal">Enter Password</label>
                                    <div
                                        class="d-flex align-items-center py-lg-4 py-2 px-lg-6 px-4 w-100 bg-n0 text-n100 radius-8 border border-n100-1 focus-secondary2 @error('password') is-invalid @enderror">
                                        <input type="password" name="password" class="w-100 border-0" placeholder="Enter Password">
                                        <button type="button" class="text-xl password-toggle">
                                            <i class="ph ph-eye-slash"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <span class="text-danger font-noto-sans text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="d-grid gap-lg-4 gap-2">
                                    <label class="text-n100 font-noto-sans text-base fw-normal">Confirm Password</label>
                                    <div
                                        class="d-flex align-items-center py-lg-4 py-2 px-lg-6 px-4 w-100 bg-n0 text-n100 radius-8 border border-n100-1 focus-secondary2 @error('password_confirmation') is-invalid @enderror">
                                        <input type="password" name="password_confirmation" class="w-100 border-0" placeholder="Confirm Password">
                                        <button type="button" class="text-xl password-toggle">
                                            <i class="ph ph-eye-slash"></i>
                                        </button>
                                    </div>
                                    @error('password_confirmation')
                                        <span class="text-danger font-noto-sans text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit"
                                    class="btn-secondary py-lg-4 py-2 px-lg-6 px-4 radius-8 w-100">Register</button>
                            </form>

                            <div class="text-center mb-lg-4 mb-2">
                                <span class="text-n50">Already have an account?</span>
                                <a href="{{route('customer.login')}}" class="text-secondary2 fw-medium">Login</a>
                            </div>
                            <span class="d-block text-center text-n100">Or Sign in with</span>
                            <ul class="d-center gap-3 mt-lg-8 mt-6">
                                <li>  <div class="mt-lg-8 mt-6">
                             {{-- <div class="d-grid mb-3"> --}}
     <div id="g_id_signin" class="mt-3 w-100">
                                    <div id="g_id_onload"
                                        data-client_id="{{ env('GOOGLE_CLIENT_ID') }}"
                                        data-context="signin"
                                        data-ux_mode="popup"
                                        data-login_uri="{{ route('customer.google.login') }}"
                                        data-auto_prompt="false">
                                    </div>

                                    <div class="g_id_signin"
                                        data-type="standard"
                                        data-shape="rectangular"
                                        data-theme="outline"
                                        data-text="signin_with"
                                        data-size="large"
                                        data-logo_alignment="center"
                                        data-width="100%">
                                    </div>
                                </div>
{{-- </div> --}}
                            </div></li>
                              
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- register section end -->

    </main>
@endsection
