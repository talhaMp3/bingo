@extends('frontend.layouts.app')
@section('meta_robots', 'noindex, nofollow')
@section('content')
    <style>
        .tracking-horizontal {
            position: relative;
            margin: 2rem 0;
        }

        .tracking-line {
            height: 4px;
            background-color: #dee2e6;
            top: 16px;
            /* aligns with center of dot */
            border-radius: 2px;
            z-index: 0;
        }

        .tracking-progress {
            height: 4px;
            background-color: #eb453b;
            top: 16px;
            border-radius: 2px;
            z-index: 1;
        }

        .tracking-step {
            position: relative;
            z-index: 2;
        }

        .tracking-dot {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid #dee2e6;
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            position: relative;
        }

        .tracking-dot.completed {
            background-color: #eb453b;
            border-color: #eb453b;
            color: #fff;
        }

        .tracking-dot.pending {
            background-color: #fff;
            border-color: #dee2e6;
            color: #adb5bd;
        }

        .tracking-dot i {
            font-size: 16px;
        }

        .tracking-step h6 {
            margin-top: 0.25rem;
        }
    </style>
    <main class="pt-12">
        <!-- Hero Section -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url(assets/images/inner-page-banner.png);">
            <div class="container-fluid text-center">
                <span class="text-animation-word text-h1 text-n100 mb-3">
                    <div class="word"
                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                        Order</div>
                    <div class="word"
                        style="display: inline-block; translate: none; rotate: none; scale: none; opacity: 1; visibility: inherit; transform: translate(0px, 0px);">
                        Details</div>
                </span>
                <ul class="breadcrumb d-inline-flex align-items-center gap-lg-2 gap-1">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="account.php">My Account</a></li>
                    <li class="breadcrumb-item"><a href="orders.php">Orders</a></li>
                    <li class="breadcrumb-item active"><a href="#">#4</a></li>
                </ul>
            </div>
        </section>

        <!-- Order Details Section -->
        <section class="order-details-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row g-6">
                    <!-- Sidebar Navigation -->
                    <div class="col-xl-3 col-lg-4">
                        <div class="dashboard-sidebar p-6 radius-16 border border-n100-1 bg-n0">
                            <h5 class="mb-4">MY ACCOUNT</h5>
                            <nav class="dashboard-nav">
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <a href="account.php"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-squares-four"></i>
                                            Dashboard
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="orders.php"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 bg-primary-50 text-primary-600 fw-medium">
                                            <i class="ph ph-shopping-cart-simple"></i>
                                            Orders
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="downloads.php"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-download-simple"></i>
                                            Downloads
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="addresses.php"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-map-pin"></i>
                                            Addresses
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="account-details.php"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-user-circle"></i>
                                            Account details
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="wishlist.php"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-heart"></i>
                                            Wishlist
                                        </a>
                                    </li>
                                    <li>
                                        <a href="logout.php"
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
                        <!-- Back Button -->
                        <div class="mb-4">
                            <a href="orders.php" class="btn btn-outline-secondary">
                                <i class="ph ph-arrow-left me-2"></i>Back to Orders
                            </a>
                        </div>

                        <!-- Order Header -->
                        <div class="order-header p-6 radius-16 border border-n100-1 bg-n0 mb-6">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4 class="mb-2">Order #INV-{{$order->id}}</h4>
                                    <p class="text-n600 mb-0">
                                        Placed on {{ $order->created_at->format('F d, Y') }} •
                                        <span class="badge bg-warning text-dark">
                                            {{$order->status}} </span>
                                    </p>
                                    <p class="text-n500 mb-0 mt-1">Transaction ID: pay_RNlgcOledgoVa2</p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <h5 class="text-success mb-0"> ₹{{ number_format($order->total_amount, 2) }}</h5>
                                    <p class="text-n500 mb-0">Total Amount</p>
                                </div>
                            </div>
                        </div>


                        <!-- Order Items -->
                        <div class="order-items mb-6">
                            <div class="section-card p-6 radius-16 border border-n100-1 bg-n0">
                                <h5 class="mb-4">Order Items</h5>
                                <div class="items-list">

                                    @foreach ($order->orderItems as $item)
                                        @if (isset($item->variant_id))
                                            @php
                                                $images = json_decode($item->variant->image, true) ?: [];
                                                $imageUrl = asset('storage/products/' . $images[0]);
                                               @endphp
                                            <div class="item-row d-flex align-items-center p-4 radius-12 border border-n100-1 mb-3">
                                                <div class="item-image me-4" style="width: 80px; height: 80px;object-fit: cover;">
                                                    <img src="{{$imageUrl}}"
                                                        alt="{{$item->product->name . '-' . $item->variant->variant_name}}"
                                                        class="img-fluid rounded"
                                                        style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <div class="item-details flex-grow-1">
                                                    <h6 class="mb-1">{{$item->product->name . '-' . $item->variant->variant_name }}
                                                    </h6>
                                                    <p class="text-n600 mb-1">SKU: {{$item->variant->sku}}</p>
                                                    <p class="text-n600 mb-0">Quantity: {{$item->qty}}</p>
                                                </div>
                                                <div class="item-price text-end">
                                                    <p class="fw-semibold text-n800 mb-0">
                                                        ₹{{$item->variant->discount_price * $item->qty}} INR</p>
                                                    <p class="text-n500 mb-0">₹{{$item->variant->discount_price}} INR each</p>
                                                </div>
                                            </div>
                                        @else
                                            @php
                                                // $images = json_decode($item->product->image, true) ?: [];
                                                $images = $item->product->image ?? [];
                                                // $imageUrl = asset('storage/products/' . $images[0]) ?? null;
                                                $imageUrl = asset('storage/products/' . $images[0]);
                                               @endphp
                                            <div class="item-row d-flex align-items-center p-4 radius-12 border border-n100-1 mb-3">
                                                <div class="item-image me-4" style="width: 80px; height: 80px;object-fit: cover;">
                                                    <img src="{{$imageUrl}}" alt="{{$item->product->name }}"
                                                        class="img-fluid rounded"
                                                        style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <div class="item-details flex-grow-1">
                                                    <h6 class="mb-1">{{$item->product->name}}</h6>
                                                    <p class="text-n600 mb-1">SKU: {{$item->product->sku}}</p>
                                                    <p class="text-n600 mb-0">Quantity: {{$item->qty}}</p>
                                                </div>
                                                <div class="item-price text-end">
                                                    <p class="fw-semibold text-n800 mb-0">
                                                        ₹{{$item->product->discount_price * $item->qty}} INR</p>
                                                    <p class="text-n500 mb-0">₹{{$item->product->discount_price}} INR each</p>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach


                                </div>
                            </div>
                        </div>

                        <!-- Order Summary & Addresses -->
                        <div class="row g-6">
                            <!-- Order Summary -->
                            @php
                                // Calculate subtotal from order items
                                $subtotal = $order->orderItems->sum(function ($item) {
                                    return $item->price * $item->qty;
                                });

                                // Get coupon usage and coupon details
                                $couponUsage = $order->couponUsages->first();
                                $coupon = $couponUsage?->coupon;

                                $discountAmount = 0;
                                $discountLabel = null;

                                // Calculate discount based on coupon type
                                if ($coupon) {
                                    if ($coupon->discount_type === 'fixed') {
                                        // Fixed amount discount (e.g., ₹500 off)
                                        $discountAmount = (float) $coupon->amount;
                                        $discountLabel = '₹' . number_format($discountAmount, 2);
                                    } elseif ($coupon->discount_type === 'percentage') {
                                        // Percentage discount (e.g., 10% off)
                                        $discountAmount = round($subtotal * ((float) $coupon->amount / 100), 2);
                                        $discountLabel = number_format($coupon->amount, 0) . '%';
                                    }
                                }

                                // Calculate final total (never go below 0)
                                $total = max($subtotal - $discountAmount, 0);
                            @endphp

                            <div class="col-lg-6">
                                <div class="section-card p-6 radius-16 border border-n100-1 bg-n0 h-100">
                                    <h5 class="mb-4 text-n800"><i class="ph ph-receipt me-2"></i>Order Summary</h5>

                                    <div class="summary-details">
                                        {{-- Subtotal --}}
                                        <div
                                            class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-n100-1">
                                            <span class="text-n600">Subtotal ({{ $order->orderItems->count() }}
                                                items):</span>
                                            <span class="text-n800 fw-semibold">₹{{ number_format($subtotal, 2) }}</span>
                                        </div>

                                        {{-- Coupon discount (if any) --}}
                                        @if ($coupon && $discountAmount > 0)
                                            <div
                                                class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-n100-1">
                                                <span class="text-danger">
                                                    <i class="ph ph-tag me-2"></i>
                                                    Promo Discount ({{ $coupon->code }})
                                                    @if($discountLabel)
                                                        <small
                                                            class="badge bg-danger-subtle text-danger ms-1">{{ $discountLabel }}</small>
                                                    @endif
                                                </span>
                                                <span class="text-danger fw-semibold">-
                                                    ₹{{ number_format($discountAmount, 2) }}</span>
                                            </div>
                                        @endif

                                        {{-- Shipping note --}}
                                        <div
                                            class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-n100-1">
                                            <span class="text-n600">
                                                <i class="ph ph-truck me-2"></i>Shipping:
                                            </span>
                                            <span class="text-n600 text-sm">Not included</span>
                                        </div>

                                        {{-- Total --}}
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <span class="fw-bold text-n800 h6 mb-0">Total Amount:</span>
                                            <span class="fw-bold text-secondary2 h4 mb-0">
                                                ₹{{ number_format($total, 2) }}
                                            </span>
                                        </div>

                                        {{-- Payment Method --}}
                                        <div class="payment-method p-4 radius-8 bg-n20">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-n600 fw-medium">
                                                    <i class="ph ph-credit-card me-2"></i>Payment Method:
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-semibold text-n800 text-capitalize">
                                                    {{ $order->payment_method }}
                                                </span>
                                                <span
                                                    class="badge {{ $order->payment->status === 'success' ? 'bg-success' : ($order->payment->status === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                                    {{ ucfirst($order->payment->status) }}
                                                </span>
                                            </div>

                                            @if($order->payment->transaction_id)
                                                <div class="mt-2 pt-2 border-top">
                                                    <small class="text-n600">
                                                        Transaction ID: <span
                                                            class="text-n800 fw-medium">{{ $order->payment->transaction_id }}</span>
                                                    </small>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Order Status --}}
                                        <div class="order-status mt-4 p-4 radius-8 border border-n100-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-n600 fw-medium">
                                                    <i class="ph ph-package me-2"></i>Order Status:
                                                </span>
                                                <span class="badge 
                            {{ $order->status === 'delivered' ? 'bg-success' : '' }}
                            {{ $order->status === 'shipped' ? 'bg-info' : '' }}
                            {{ $order->status === 'paid' ? 'bg-primary' : '' }}
                            {{ $order->status === 'pending' ? 'bg-warning' : '' }}
                            {{ $order->status === 'cancelled' ? 'bg-danger' : '' }}
                            text-capitalize">
                                                    {{ $order->status }}
                                                </span>
                                            </div>
                                            <small class="text-n600 d-block mt-2">
                                                Ordered on: {{ $order->created_at->format('d M, Y h:i A') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Addresses -->
                            <div class="col-lg-6">
                                <div class="section-card p-6 radius-16 border border-n100-1 bg-n0 h-100">
                                    <h5 class="mb-4">Shipping Address</h5>
                                    @php
                                        $address = json_decode($order->shipping_address);
                                    @endphp
                                    <div class="address-section mb-4">
                                        <div class="address-details p-3 radius-8 ">
                                            <p class="text-n800 fw-semibold mb-1">{{$address->full_name}}</p>
                                            <p class="text-n600 mb-1">Phone: {{$address->phone}}</p>
                                            <p class="text-n600 mb-1">{{$address->address_line1}}
                                                {{$address->address_line2}} </p>
                                            <p class="text-n600 mb-1">
                                                {{$address->city}} , {{$address->state}} - {{$address->postal_code}}
                                            </p>
                                            <p class="text-n600 mb-0">{{$address->country}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection