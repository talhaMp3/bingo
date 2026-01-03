@extends('frontend.layouts.app')

@section('content')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<style>
    /* basic modal backdrop */
    .c-modal {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1050;
    }

    .c-modal.is-open {
        display: flex;
    }

    .c-modal__backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
    }

    .c-modal__dialog {
        position: relative;
        z-index: 1;
        max-width: 700px;
        width: 100%;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.35);
        overflow: hidden;
    }

    .c-modal__header,
    .c-modal__footer {
        padding: 16px 24px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.3);
    }

    .c-modal__footer {
        border-top: 1px solid rgba(148, 163, 184, 0.3);
        border-bottom: none;
    }

    .c-modal__body {
        padding: 16px 24px;
        max-height: 70vh;
        overflow-y: auto;
    }

    .c-modal__title {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .c-modal__close {
        border: none;
        background: transparent;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
    }
</style>

<main class="pt-12">
    <!-- Hero Section -->
    <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
             style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
        <div class="container-fluid text-center">
            <span class="text-animation-word text-h1 text-n100 mb-3">
                <div class="word" style="display: inline-block;">My</div>
                <div class="word" style="display: inline-block;">Account</div>
            </span>
            <ul class="breadcrumb d-inline-flex align-items-center gap-lg-2 gap-1">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active"><a href="#">Addresses</a></li>
            </ul>
        </div>
    </section>

    <!-- Account Dashboard -->
    <section class="account-dashboard-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
        <div class="container-fluid">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="ph ph-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="ph ph-x-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="ph ph-warning me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-6">
                <!-- Sidebar Navigation -->
                <div class="col-xl-3 col-lg-4">
                    <div class="dashboard-sidebar p-6 radius-16 border border-n100-1 bg-n0">
                        <h5 class="mb-4">MY ACCOUNT</h5>
                        <nav class="dashboard-nav">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <a href="{{ route('customer.dashboard') }}"
                                       class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                        <i class="ph ph-squares-four"></i>
                                        Dashboard
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="#"
                                       class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                        <i class="ph ph-shopping-cart-simple"></i>
                                        Orders
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="{{ route('customer.addresses.index') }}"
                                       class="d-flex align-items-center gap-3 p-3 radius-8 bg-primary-50 text-primary-600 fw-medium active">
                                        <i class="ph ph-map-pin"></i>
                                        Addresses
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="#"
                                       class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                        <i class="ph ph-user-circle"></i>
                                        Account details
                                    </a>
                                </li>
                                <li>
                                    <a href="#"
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
                        <!-- Addresses Section -->
                        <div class="addresses-section">
                            <!-- Section Header -->
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div>
                                    <h4 class="mb-1">Saved Addresses</h4>
                                    <p class="text-n600 mb-0">Manage your billing and shipping addresses</p>
                                </div>
                                <button type="button" class="btn btn-primary px-4 py-2 radius-8"
                                        data-modal-target="addAddressModal">
                                    <i class="ph ph-plus me-2"></i>Add New Address
                                </button>
                            </div>

                            <!-- Address Cards -->
                            <div class="row g-4">
                                @forelse($addresses as $address)
                                    <div class="col-lg-6">
                                        <div class="address-card p-4 radius-16 border border-n100-1 bg-n0 position-relative h-100">
                                            <!-- Default Badge -->
                                            @if($address->is_default)
                                                <div class="position-absolute top-0 end-0 mt-3 me-3">
                                                    <span class="badge bg-success">DEFAULT</span>
                                                </div>
                                            @endif

                                            <!-- Address Details -->
                                            <div class="address-details mb-4">
                                                <h6 class="text-n800 mb-2 fw-semibold">
                                                    <i class="ph ph-user me-2 text-primary-600"></i>
                                                    {{ $address->full_name }}
                                                </h6>

                                                <p class="text-n600 mb-1 d-flex align-items-start">
                                                    <i class="ph ph-map-pin me-2 text-n500 mt-1 flex-shrink-0"></i>
                                                    <span>
                                                        {{ $address->address_line1 }}<br>
                                                        @if($address->address_line2)
                                                            {{ $address->address_line2 }}<br>
                                                        @endif
                                                        {{ $address->city }}, {{ $address->state }} - {{ $address->postal_code }}<br>
                                                        {{ $address->country }}
                                                    </span>
                                                </p>

                                                <p class="text-n600 mb-0 d-flex align-items-center">
                                                    <i class="ph ph-phone me-2 text-n500"></i>
                                                    {{ $address->phone }}
                                                </p>
                                            </div>

                                            <!-- Address Actions -->
                                            <div class="address-actions d-flex flex-wrap gap-2 mt-auto">
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                        data-modal-target="editAddressModal{{ $address->id }}">
                                                    <i class="ph ph-pencil me-1"></i>Edit
                                                </button>

                                                @if(!$address->is_default)
                                                    <form method="POST" action="{{ route('customer.addresses.setDefault', $address->id) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                                            <i class="ph ph-check me-1"></i>Set Default
                                                        </button>
                                                    </form>
                                                @endif

                                                <form method="POST" action="{{ route('customer.addresses.destroy', $address->id) }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('Are you sure you want to delete this address?')">
                                                        <i class="ph ph-trash me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Edit Address Modal -->
                                    <div class="c-modal" id="editAddressModal{{ $address->id }}" aria-hidden="true">
                                        <div class="c-modal__backdrop" data-modal-close></div>
                                        <div class="c-modal__dialog">
                                            <form method="POST" action="{{ route('customer.addresses.update', $address->id) }}">
                                                @csrf
                                                @method('PUT')

                                                <div class="c-modal__header d-flex justify-content-between align-items-center">
                                                    <h5 class="c-modal__title">Edit Address</h5>
                                                    <button type="button" class="c-modal__close" data-modal-close>&times;</button>
                                                </div>

                                                <div class="c-modal__body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Full Name *</label>
                                                            <input type="text"
                                                                   name="full_name"
                                                                   class="form-control"
                                                                   value="{{ old('full_name', $address->full_name) }}"
                                                                   required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Phone *</label>
                                                            <input type="text"
                                                                   name="phone"
                                                                   class="form-control"
                                                                   value="{{ old('phone', $address->phone) }}"
                                                                   required>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Address Line 1 *</label>
                                                        <input type="text"
                                                               name="address_line1"
                                                               class="form-control"
                                                               value="{{ old('address_line1', $address->address_line1) }}"
                                                               required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Address Line 2</label>
                                                        <input type="text"
                                                               name="address_line2"
                                                               class="form-control"
                                                               value="{{ old('address_line2', $address->address_line2) }}">
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">City *</label>
                                                            <input type="text"
                                                                   name="city"
                                                                   class="form-control"
                                                                   value="{{ old('city', $address->city) }}"
                                                                   required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">State *</label>
                                                            <input type="text"
                                                                   name="state"
                                                                   class="form-control"
                                                                   value="{{ old('state', $address->state) }}"
                                                                   required>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Country *</label>
                                                            <input type="text"
                                                                   name="country"
                                                                   class="form-control"
                                                                   value="{{ old('country', $address->country) }}"
                                                                   required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Postal Code *</label>
                                                            <input type="text"
                                                                   name="postal_code"
                                                                   class="form-control"
                                                                   value="{{ old('postal_code', $address->postal_code) }}"
                                                                   required>
                                                        </div>
                                                    </div>

                                                    <div class="form-check">
                                                        <input type="checkbox"
                                                               name="is_default"
                                                               class="form-check-input"
                                                               value="1"
                                                               id="editDefault{{ $address->id }}"
                                                               {{ old('is_default', $address->is_default) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="editDefault{{ $address->id }}">
                                                            Set as Default Address
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="c-modal__footer d-flex justify-content-end gap-2">
                                                    <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Update Address</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <i class="ph ph-map-pin-line" style="font-size: 64px; color: #ddd;"></i>
                                            <h5 class="mt-3">No addresses found</h5>
                                            <p class="text-n600">Add your first address to get started</p>
                                            <button type="button" class="btn btn-primary mt-3"
                                                    data-modal-target="addAddressModal">
                                                <i class="ph ph-plus me-2"></i>Add Address
                                            </button>
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Address Summary -->
                            @if($addresses->isNotEmpty())
                                <div class="address-summary mt-6 p-4 radius-16 ">
                                    <h6 class="mb-3 text-n800">Address Summary</h6>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="summary-item">
                                                <h6 class="text-n700 mb-2 d-flex align-items-center">
                                                    <i class="ph ph-check-circle text-success me-2"></i>Default Address
                                                </h6>
                                                @if($defaultAddress)
                                                    <p class="text-n600 mb-1 fw-semibold">{{ $defaultAddress->full_name }}</p>
                                                    <p class="text-n600 mb-0 small">{{ $defaultAddress->address_line1 }}</p>
                                                    <p class="text-n600 mb-0 small">
                                                        {{ $defaultAddress->city }}, {{ $defaultAddress->state }} - {{ $defaultAddress->postal_code }}
                                                    </p>
                                                @else
                                                    <p class="text-n600 mb-0">No default address set</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="summary-item">
                                                <h6 class="text-n700 mb-2 d-flex align-items-center">
                                                    <i class="ph ph-buildings text-info me-2"></i>Total Addresses
                                                </h6>
                                                <p class="text-n600 mb-0">
                                                    <span class="fs-4 fw-bold text-dark">{{ $addresses->count() }}</span>
                                                    <span class="text-n500 ms-1">saved {{ Str::plural('address', $addresses->count()) }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Add Address Modal -->
    <div class="c-modal" id="addAddressModal" aria-hidden="true">
        <div class="c-modal__backdrop" data-modal-close></div>
        <div class="c-modal__dialog">
            <form method="POST" action="{{ route('customer.addresses.store') }}">
                @csrf

                <div class="c-modal__header d-flex justify-content-between align-items-center">
                    <h5 class="c-modal__title">Add New Address</h5>
                    <button type="button" class="c-modal__close" data-modal-close>&times;</button>
                </div>

                <div class="c-modal__body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control"
                                   value="{{ old('full_name') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address Line 1 *</label>
                        <input type="text" name="address_line1" class="form-control"
                               value="{{ old('address_line1') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address Line 2</label>
                        <input type="text" name="address_line2" class="form-control"
                               value="{{ old('address_line2') }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-control"
                                   value="{{ old('city') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State *</label>
                            <input type="text" name="state" class="form-control"
                                   value="{{ old('state') }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Country *</label>
                            <input type="text" name="country" class="form-control"
                                   value="{{ old('country', 'India') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Postal Code *</label>
                            <input type="text" name="postal_code" class="form-control"
                                   value="{{ old('postal_code') }}" required>
                        </div>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" name="is_default" class="form-check-input"
                               value="1" id="addDefault" {{ old('is_default') ? 'checked' : '' }}>
                        <label class="form-check-label" for="addDefault">
                            Set as Default Address
                        </label>
                    </div>
                </div>

                <div class="c-modal__footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Address</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('click', function (e) {
    // open modal
    const openBtn = e.target.closest('[data-modal-target]');
    if (openBtn) {
        const id = openBtn.getAttribute('data-modal-target');
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('is-open');
        }
        return;
    }

    // close modal
    if (e.target.closest('[data-modal-close]')) {
        const modal = e.target.closest('.c-modal');
        if (modal) {
            modal.classList.remove('is-open');
        }
        return;
    }

    // click on backdrop
    if (e.target.classList.contains('c-modal__backdrop')) {
        const modal = e.target.closest('.c-modal');
        if (modal) {
            modal.classList.remove('is-open');
        }
    }
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.c-modal.is-open').forEach(function (modal) {
            modal.classList.remove('is-open');
        });
    }
});
</script>

@endsection
