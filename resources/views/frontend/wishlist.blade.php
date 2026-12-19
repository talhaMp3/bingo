@extends('frontend.layouts.app')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<main class="pt-12">

    <!-- hero section start -->
    <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
             style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
        <div class="container-fluid">
            <span class="text-animation-word text-h1 text-n100 mb-3">
                <div class="word">Wishlist</div>
            </span>
            <ul class="breadcrumb d-inline-flex align-items-center gap-lg-2 gap-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="breadcrumb-item active">
                    <a href="#">Wishlist</a>
                </li>
            </ul>
        </div>
    </section>
    <!-- hero section end -->

    <!-- Wishlist section start -->
    <section class="wishlist-section py-5">
        <div class="container-fluid px-3 px-lg-4">

            <!-- Header Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                        <div>
                            <h2 class="h3 text-dark fw-bold mb-2">My Wishlist</h2>
                            <p class="text-muted mb-0">
                                @if($wishlistItems->isEmpty())
                                    You don't have any items in your wishlist yet
                                @else
                                    Save your favorite items for later
                                @endif
                            </p>
                        </div>

                        @if(!$wishlistItems->isEmpty())
                            <div class="mt-3 mt-md-0">
                                <button class="btn btn-outline-danger" id="clearWishlist"
                                        data-url="{{ route('customer.wishlist.clear') }}">
                                    <i class="ph ph-trash me-2"></i>Remove All Items
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($wishlistItems->isEmpty())
                <div class="row justify-content-center">
                    <div class="col-md-6 text-center">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body py-5">
                                <i class="ph ph-heart text-muted" style="font-size: 4rem;"></i>
                                <h5 class="mt-3 mb-2">Your wishlist is empty</h5>
                                <p class="text-muted mb-4">
                                    Browse products and add them to your wishlist to see them here.
                                </p>
                                <a href="{{ route('shop.index') }}" class="btn btn-primary">
                                    Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="row justify-content-center">
                    <div class="col-12">

                        <!-- Desktop Table View -->
                        <div class="d-none d-lg-block">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="bg-light">
                                            <tr>
                                                <th class="border-0 py-3 px-4" width="5%">Action</th>
                                                <th class="border-0 py-3" width="5%">#</th>
                                                <th class="border-0 py-3" width="15%">Image</th>
                                                <th class="border-0 py-3" width="35%">Product Name</th>
                                                <th class="border-0 py-3" width="15%">Price</th>
                                                <th class="border-0 py-3 px-4" width="10%">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($wishlistItems as $index => $item)

                                            @php
                                                $imagePath= null;
                                                $productName = null;
                                                $price = 0;
                                                if (!empty($item->variant)) {
                                                    $productImages = json_decode($item->variant->image) ?? [];
                                                    $firstProductImage = $productImages[0] ?? 'placeholder.jpg';
                                                    $imagePath =  $firstProductImage;
                                                    $productName= $item->product->name . '-'. $item->variant->variant_name;
                                                    $price = $item->variant->discount_price;
                                                }else {
                                                    $productImages = $item->product->image ?? [];
                                                    $firstProductImage = $productImages[0] ?? 'placeholder.jpg';
                                                    $imagePath =  $firstProductImage;
                                                    $productName= $item->product->name ;
                                                    $price = $item->product->discount_price;
                                                }

                                            @endphp
                                           

                                                <tr class="wishlist-item"
                                                    data-wishlist-id="{{ $item->id }}">
                                                    <!-- Remove button -->
                                                    <td class="px-4 py-3">
                                                        <button
                                                            class="btn btn-sm btn-outline-danger removeFromWishlist fs-5"
                                                            title="Remove from wishlist"
                                                            data-url="{{ route('customer.wishlist.destroy', $item->id) }}"
                                                        >
                                                            <i class="ph ph-x"></i>
                                                        </button>
                                                    </td>

                                                    <!-- Serial -->
                                                    <td class="py-3">
                                                        <span class="text-muted fw-medium">{{ $index + 1 }}</span>
                                                    </td>

                                                    <!-- Image -->
                                                    <td class="py-3">
                                                        <div class="position-relative">
                                                           
                                                                <img src="{{ asset('storage/products/'.$imagePath) }}"
                                                                     class="rounded border img-fluid"
                                                                     style="width: 100px; height: 80px; object-fit: cover;"
                                                                     alt="{{ $productName }}">
                                                           
                                                            
                                                        </div>
                                                    </td>

                                                    <!-- Name -->
                                                    <td class="py-3">
                                                        <h6 class="mb-1 fw-semibold text-dark">
                                                            {{ $productName }}
                                                        </h6>
                                                    </td>

                                                    <!-- Price -->
                                                    <td class="py-3">
                                                        <span class="h6 text-success fw-bold mb-0">
                                                            ₹{{ number_format($price, 2) }}
                                                        </span>
                                                    </td>

                                                    <!-- Add to cart -->
                                                    <td class="px-4 py-3">
                                                       
                                                           
                                                                <button type="submit"
                                                                        class="btn-secondary radius-unset px-3">
                                                                    ADD TO CART
                                                                </button>
                                                            
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile Card View -->
                        <div class="d-lg-none">
                            @foreach($wishlistItems as $item)
                             @php
                                $imagePath= null;
                                $productName = null;
                                $price = 0;
                                if (!empty($item->variant)) {
                                    $productImages = $item->variant->image ?? [];
                                    $firstProductImage = $productImages[0] ?? 'placeholder.jpg';
                                    $imagePath =  $firstProductImage;
                                    $productName= $item->product->name . '-'. $item->variant->variant_name;
                                    $price = $item->variant->discount_price;
                                }else {
                                    $productImages = $item->product->image ?? [];
                                    $firstProductImage = $productImages[0] ?? 'placeholder.jpg';
                                    $imagePath =  $firstProductImage;
                                    $productName= $item->product->name ;
                                    $price = $item->product->discount_price;
                                }

                            @endphp

                                <div class="card border-0 shadow-sm mb-3 wishlist-item"
                                     data-wishlist-id="{{ $item->id }}">
                                    <div class="card-body p-3">
                                        <div class="row align-items-center">
                                            <div class="col-4 col-sm-3">
                                               
                                                    <img src="{{ asset('storage/products/'.$imagePath) }}"
                                                         class="img-fluid rounded border"
                                                         style="height: 80px; object-fit: cover; width: 100%;"
                                                         alt="{{ $productName }}">
                                               
                                            </div>
                                            <div class="col-8 col-sm-9">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="mb-1 fw-semibold text-dark flex-grow-1 me-2">
                                                        {{ $productName }}
                                                    </h6>
                                                    <button
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-1 removeFromWishlist"
                                                        title="Remove from wishlist"
                                                        data-url="{{ route('customer.wishlist.destroy', $item->id) }}"
                                                    >
                                                        <i class="ph ph-x"></i>
                                                    </button>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="h6 text-success fw-bold mb-0">
                                                        ₹{{ number_format($price, 2) }}
                                                    </span>
                                                </div>
                                               
                                                    <div class="d-grid">
                                                        
                                                            <button type="submit"
                                                                    class="btn btn-primary btn-sm">
                                                                <i class="ph ph-shopping-cart me-1"></i>
                                                                Add to Cart
                                                            </button>
                                                        
                                                    </div>
                                             
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- JS: wishlist actions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = '{{ csrf_token() }}';

            // Remove All Items
            const clearBtn = document.getElementById('clearWishlist');
            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    const url = this.dataset.url;
                    if (!url) return;

                    if (!confirm('Are you sure you want to remove all items from your wishlist?')) {
                        return;
                    }

                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                document.querySelectorAll('.wishlist-item').forEach(el => el.remove());
                                this.remove();
                            } else {
                                alert(data.message || 'Failed to clear wishlist');
                            }
                        })
                        .catch(() => {
                            alert('Failed to clear wishlist');
                        });
                });
            }

            // Remove single item
            document.querySelectorAll('.removeFromWishlist').forEach(btn => {
                btn.addEventListener('click', function () {
                    const url = this.dataset.url;
                    if (!url) return;

                    if (!confirm('Remove this item from your wishlist?')) {
                        return;
                    }

                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                const id = new URL(url, window.location.origin).pathname.split('/').pop();
                                document.querySelectorAll('.wishlist-item[data-wishlist-id="' + id + '"]')
                                    .forEach(el => el.remove());

                                // If now empty, optionally reload or show empty state
                            } else {
                                alert(data.message || 'Failed to remove item');
                            }
                        })
                        .catch(() => {
                            alert('Failed to remove item');
                        });
                });
            });
        });
    </script>
    <!-- Wishlist section end -->

    <!-- gallery slider (unchanged) -->
    <div class="overflow-hidden position-relative z-0">
        <div class="swiper gallery-slider swiper-horizontal swiper-backface-hidden">
            <div class="swiper-wrapper align-items-center z-1">
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-6.png') }}" alt="gallery logo">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-7.png') }}" alt="gallery logo">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-8.png') }}" alt="gallery logo">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-9.png') }}" alt="gallery logo">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-1.png') }}" alt="gallery logo">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-2.png') }}" alt="gallery logo">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-3.png') }}" alt="gallery logo">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-4.png') }}" alt="gallery logo">
                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-center">
                            <a href="#" class="icon-52px bg-n0 text-secondary2 text-xl hover-bg-primary2 hover-text-n0">
                                <i class="ph ph-instagram-logo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide w-fit z-1">
                    <div class="gallery-item position-relative">
                        <img src="{{ asset('assets/images/gallery-5.png') }}" alt="gallery logo">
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



</main>
@endsection
