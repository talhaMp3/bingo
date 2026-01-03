@extends('frontend.layouts.app')

@section('content')

   <main>
        <section class="error-page">
            <div class="container">
                <div class="d-center vh-100">
                    <div>
                        <div class="error-banner position-relative mb-lg-3">
                            <span class="bg-text style-3 text-uppercase font-archivo top-50 left-50">404</span>
                            <img class="w-100" src="{{ asset('assets/images/error-banner.png') }}" alt="banner">
                        </div>
                        <div class="error-content text-center">
                            <h3 class="text-animation-word text-n100 mb-lg-6 mb-4">Page Not Found</h3>
                            <p class="text-base fw-normal text-n50 mb-lg-10 mb-8 ch-50 mx-auto">
                                404 Error: Oops! The page you're
                                looking for doesn't
                                exist. Please check the
                                URL or return to the homepage.
                            </p>
                            <a href="{{route('home')}}" class="btn-secondary radius-unset">Back To Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection