@extends('frontend.layouts.app')
@section('meta_robots', 'noindex, nofollow')

@section('content')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #eb453b 0%, #fb7871ff 100%);
        }

        .text-white-80 {
            color: rgba(255, 255, 255, 0.8);
        }

        .hover-shadow {
            transition: all 0.3s ease;
        }

        .hover-shadow:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .hover-bg-n50:hover {
            background-color: #f8fafc;
        }

        .dashboard-nav a.active,
        .dashboard-nav a:hover {
            background-color: #f1f5f9;
            color: #eb453b;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        .text-4xl {
            font-size: 2.25rem;
        }

        .primary-600 {
            color: #eb453b;
        }

        .danger-600 {
            color: #dc2626;
        }

        .dashboard-item:hover {
            text-decoration: none;
        }

        .dashboard-item:hover .dashboard-item-icon i {
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }
    </style>

    <main class="pt-12">
        <!-- Hero Section -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{asset('assets/images/inner-page-banner.png')}});">
            <div class="container-fluid text-center">
                <span class="text-animation-word text-h1 text-n100 mb-3">
                    <div class="word"
                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                        My</div>
                    <div class="word"
                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                        Account</div>
                </span>
            </div>
        </section>

        <!-- Account Dashboard -->
        <section class="account-dashboard-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row g-6">
                    <!-- Sidebar Navigation -->
                    <div class="col-xl-3 col-lg-4">
                        <div class="dashboard-sidebar p-6 radius-16 border border-n100-1 bg-n0">
                            <h5 class="mb-4">MY ACCOUNT</h5>
                            <nav class="dashboard-nav">
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <a href="{{route('customer.dashboard')}}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50 active">
                                            <i class="ph ph-squares-four"></i>
                                            Dashboard
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{route('customer.order')}}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 bg-primary-50 text-primary-600 fw-medium ">
                                            <i class="ph ph-shopping-cart-simple"></i>
                                            Orders
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{route('customer.addresses.index')}}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-map-pin"></i>
                                            Addresses
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{route('customer.profile.edit')}}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-user-circle"></i>
                                            Account details
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('customer.logout') }}" method="POST" class="d-inline ">
                                            @csrf
                                            <button type="submit"
                                                class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                                <i class="ph ph-sign-out"></i>
                                                Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="col-xl-9 col-lg-8">
                        <div class="dashboard-content">
                            <!-- Welcome Message -->
                            <div
                                class="welcome-card p-6 radius-16 border border-n100-1 bg-gradient-primary text-white mb-6">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="text-white mb-2">Hello {{Auth::guard('customer')->user()->full_name}} 👋
                                        </h4>
                                        <p class="text-white-80 mb-0 d-inline">
                                            (not {{ Auth::guard('customer')->user()->full_name }}?
                                        <form action="{{ route('customer.logout') }}" method="POST" class="d-inline ">
                                            @csrf <button type="submit"
                                                class="btn btn-link p-0 text-white text-decoration-underline">
                                                Log out
                                                )
                                            </button>
                                        </form>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Dashboard Description -->
                            <div class="dashboard-description p-6 radius-16 border border-n100-1 bg-n0 mb-6">
                                <p class="text-n700 mb-0">
                                    From your account dashboard you can view your <strong>recent orders</strong>,
                                    manage your <strong>shipping and billing addresses</strong>, and
                                    <strong>edit your password and account details</strong>.
                                </p>
                            </div>

                            <!-- Dashboard Grid -->
                            <div class="row g-4">

                                <!-- Orders -->
                                <div class="col-lg-6 col-md-6">
                                    <a href="{{route('customer.order')}}"
                                        class="dashboard-item d-block p-6 radius-16 border border-n100-1 bg-n0 text-center hover-shadow transition-all">
                                        <div class="dashboard-item-icon mb-4">
                                            <i class="ph ph-shopping-cart-simple text-4xl text-primary-600"></i>
                                        </div>
                                        <h6 class="text-n800 mb-0">Orders</h6>
                                    </a>
                                </div>

                                <!-- Addresses -->
                                <div class="col-lg-6 col-md-6">
                                    <a href="{{route('customer.addresses.index')}}"
                                        class="dashboard-item d-block p-6 radius-16 border border-n100-1 bg-n0 text-center hover-shadow transition-all">
                                        <div class="dashboard-item-icon mb-4">
                                            <i class="ph ph-map-pin text-4xl text-primary-600"></i>
                                        </div>
                                        <h6 class="text-n800 mb-0">Addresses</h6>
                                    </a>
                                </div>

                                <!-- Account Details -->
                                <div class="col-lg-6 col-md-6">
                                    <a href="{{route('customer.profile.edit')}}"
                                        class="dashboard-item d-block p-6 radius-16 border border-n100-1 bg-n0 text-center hover-shadow transition-all">
                                        <div class="dashboard-item-icon mb-4">
                                            <i class="ph ph-user-circle text-4xl text-primary-600"></i>
                                        </div>
                                        <h6 class="text-n800 mb-0">Account Details</h6>
                                    </a>
                                </div>

                                <!-- Logout -->
                                <div class="col-lg-6 col-md-6">
                                    <form action="{{ route('customer.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="dashboard-item w-100 d-block p-6 radius-16 border border-n100-1 bg-n0 text-center hover-shadow transition-all">
                                            <div class="dashboard-item-icon mb-4">
                                                <i class="ph ph-sign-out text-4xl text-danger-600"></i>
                                            </div>
                                            <h6 class="text-n800 mb-0">Logout</h6>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection