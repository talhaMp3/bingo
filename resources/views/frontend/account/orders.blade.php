@extends('frontend.layouts.app')
@section('meta_robots', 'noindex, nofollow')
@section('content')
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
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50 ">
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
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50 active">
                                            <i class="ph ph-user-circle"></i>
                                            Account details
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('customer.logout') }}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-sign-out"></i>
                                            Logout
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="col-xl-9 col-lg-8">
                        <div class="dashboard-content">
                            <!-- Orders Table -->
                            <div class="orders-table-container radius-16 border border-n100-1 bg-n0">
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <thead class="table-header">
                                            <tr>
                                                <th class="p-4 text-n700 fw-semibold">ORDER</th>
                                                <th class="p-4 text-n700 fw-semibold">DATE</th>
                                                <th class="p-4 text-n700 fw-semibold">STATUS</th>
                                                <th class="p-4 text-n700 fw-semibold">TOTAL</th>
                                                <th class="p-4 text-n700 fw-semibold">ACTIONS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($orders as $item)
                                                @php
                                                    $couponUsage = $item->couponUsages->first();
                                                    $coupon = $couponUsage?->coupon;
                                                @endphp

                                                <tr class="table-row">
                                                    <td class="p-4">
                                                        <span class="fw-semibold text-n800">#INV-{{ $item->id }}</span>
                                                    </td>

                                                    <td class="p-4">
                                                        <span class="text-n600">{{ $item->created_at->format('F d, Y') }}</span>
                                                    </td>

                                                    <td class="p-4">
                                                        <span class="status-badge status-pending">
                                                            Pending
                                                        </span>
                                                    </td>

                                                    <td class="p-4">
                                                        <span class="fw-semibold text-success">
                                                            ₹{{ number_format($item->total_amount, 2) }}
                                                        </span>

                                                        <small class="text-muted d-block">
                                                            {{  $item->orderItems->count() ?? 0 }} items
                                                        </small>

                                                        @if ($coupon)
                                                            <small class="text-danger d-block fw-semibold">
                                                                ({{ $coupon->code }} - ₹{{ number_format($coupon->amount, 2) }} off)
                                                            </small>
                                                        @endif
                                                    </td>

                                                    <td class="p-4">
                                                        <a href="{{ route('customer.orders.show', $item->id) }}"
                                                            class="btn btn-sm btn-success px-4 py-2 radius-8">
                                                            VIEW
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection