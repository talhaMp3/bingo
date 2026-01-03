@extends('admin.layouts.app')
@section('page_title', ($tracking?->id ? 'Edit Tracking' : 'Add Tracking'))

@section('content')
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar border-bottom">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <h5 class="mb-0">
                {{ $tracking?->id ? 'Edit' : 'Add New' }} Tracking
            </h5>
        </div>
        <div class="d-flex align-items-center">
            <span class="text-muted me-3">
                Welcome, {{ auth()->user()->name ?? 'Admin' }}
            </span>
            <div class="dropdown">
                <button class="btn btn-link text-secondary" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-4"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container py-4">

        {{-- Errors --}}
        @if ($errors->any())
            <div class="alert-custom alert-error">
                <div class="d-flex align-items-start">
                    <i class="bi bi-exclamation-triangle-fill me-2 mt-1"></i>
                    <div>
                        <strong>Please fix the following errors:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Flash success (optional if redirect back here with success) --}}
        @if (session('success'))
            <div class="alert-custom alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>{{ session('success') }}</strong>
            </div>
        @endif

        @php
            $isEdit = isset($tracking) && $tracking?->id;
            $remaining = null;

            if (old('total_amount') !== null || old('advance_amount') !== null) {
                $remaining = (float) old('total_amount', 0) - (float) old('advance_amount', 0);
            } else {
                $remaining = $tracking->remaining_amount ?? 0;
            }
        @endphp

        <form method="POST"
              id="trackingForm"
              novalidate
              action="{{ $isEdit
                    ? route('admin.order-tracking.update', $tracking->id)
                    : route('admin.order-tracking.store') }}">

            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="card main-card">
                <div class="card-header">
                    <h6><i class="bi bi-box-seam me-2"></i>Order Tracking Information</h6>
                </div>

                <div class="card-body p-4">

                    {{-- Order Information --}}
                    <div class="section-title">
                        <i class="bi bi-info-circle me-2"></i>Order Information
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label required-field">Order ID</label>
                            <input type="text"
                                   name="order_id"
                                   class="form-control @error('order_id') is-invalid @enderror"
                                   value="{{ old('order_id', $tracking->order_id ?? '') }}"
                                   placeholder="e.g., ORD001"
                                   required>
                            @error('order_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label required-field">Tracking ID</label>
                            <input type="text"
                                   name="tracking_id"
                                   class="form-control @error('tracking_id') is-invalid @enderror"
                                   value="{{ old('tracking_id', $tracking->tracking_id ?? '') }}"
                                   placeholder="e.g., TRK001"
                                   required>
                            @error('tracking_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            @php
                                $statuses = [
                                    'Order Placed' => 'Order Placed',
                                    'Shipping'     => 'Shipping',
                                    'OnTheWay'     => 'On The Way',
                                    'Near By City' => 'Near By City',
                                    'Deliver'      => 'Deliver',
                                ];
                                $selectedStatus = old('status', $tracking->status ?? 'Shipping');
                            @endphp
                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                @foreach($statuses as $value => $label)
                                    <option value="{{ $value }}" {{ $selectedStatus == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Shipping Included</label>
                            @php
                                $shippingOptions = ['Yes' => 'Yes', 'No' => 'No'];
                                $selectedShipping = old('shipping_included', $tracking->shipping_included ?? 'Yes');
                            @endphp
                            <select name="shipping_included"
                                    class="form-select @error('shipping_included') is-invalid @enderror">
                                @foreach($shippingOptions as $value => $label)
                                    <option value="{{ $value }}" {{ $selectedShipping == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('shipping_included')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Customer Information --}}
                    <div class="section-title">
                        <i class="bi bi-person me-2"></i>Customer Information
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label required-field">Customer Name</label>
                            <input type="text"
                                   name="customer_name"
                                   class="form-control @error('customer_name') is-invalid @enderror"
                                   value="{{ old('customer_name', $tracking->customer_name ?? '') }}"
                                   placeholder="Enter customer name"
                                   required>
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input type="tel"
                                   name="contact"
                                   class="form-control @error('contact') is-invalid @enderror"
                                   value="{{ old('contact', $tracking->contact ?? '') }}"
                                   placeholder="e.g., +91 98765 43210">
                            @error('contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Product Information --}}
                    <div class="section-title">
                        <i class="bi bi-bicycle me-2"></i>Product Information
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label">Product Name</label>
                            <input type="text"
                                   name="product_name"
                                   class="form-control @error('product_name') is-invalid @enderror"
                                   value="{{ old('product_name', $tracking->product_name ?? '') }}"
                                   placeholder="Enter product details">
                            @error('product_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Payment Information --}}
                    <div class="section-title">
                        <i class="bi bi-currency-rupee me-2"></i>Payment Information
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Total Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number"
                                       step="0.01"
                                       name="total_amount"
                                       id="total_amount"
                                       class="form-control @error('total_amount') is-invalid @enderror"
                                       value="{{ old('total_amount', $tracking->total_amount ?? '') }}"
                                       placeholder="0.00">
                                @error('total_amount')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Advance Paid</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number"
                                       step="0.01"
                                       name="advance_amount"
                                       id="advance_amount"
                                       class="form-control @error('advance_amount') is-invalid @enderror"
                                       value="{{ old('advance_amount', $tracking->advance_amount ?? '') }}"
                                       placeholder="0.00">
                                @error('advance_amount')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Remaining Amount</label>
                            <div class="amount-display" id="remaining_amount">
                                ₹{{ number_format($remaining, 2) }}
                            </div>
                        </div>
                    </div>

                    {{-- Shipping Information --}}
                    <div class="section-title">
                        <i class="bi bi-truck me-2"></i>Shipping Information
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Transport Company</label>
                            <textarea name="transport_detail"
                                      class="form-control @error('transport_detail') is-invalid @enderror"
                                      rows="2"
                                      placeholder="Enter transport company details">{{ old('transport_detail', $tracking->transport_detail ?? '') }}</textarea>
                            @error('transport_detail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">From Location</label>
                            <input type="text"
                                   name="from_location"
                                   class="form-control @error('from_location') is-invalid @enderror"
                                   value="{{ old('from_location', $tracking->from_location ?? '') }}"
                                   placeholder="e.g., Surat">
                            @error('from_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">To Location</label>
                            <input type="text"
                                   name="to_location"
                                   class="form-control @error('to_location') is-invalid @enderror"
                                   value="{{ old('to_location', $tracking->to_location ?? '') }}"
                                   placeholder="e.g., Mumbai">
                            @error('to_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Dispatch Date</label>
                            <input type="date"
                                   name="dispatch_date"
                                   id="dispatch_date"
                                   class="form-control @error('dispatch_date') is-invalid @enderror"
                                   value="{{ old('dispatch_date', optional($tracking->dispatch_date ?? null)->format('Y-m-d')) }}">
                            @error('dispatch_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Expected Delivery</label>
                            <input type="date"
                                   name="expected_delivery"
                                   id="expected_delivery"
                                   class="form-control @error('expected_delivery') is-invalid @enderror"
                                   value="{{ old('expected_delivery', optional($tracking->expected_delivery ?? null)->format('Y-m-d')) }}">
                            @error('expected_delivery')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Fields marked with * are required</small>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.order-tracking.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i>Cancel
                        </a>
                        <button type="submit" name="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>{{ $isEdit ? 'Update Tracking' : 'Save Tracking' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Styles copied/adapted from your core page --}}
<style>
    :root {
        --primary-color: #eb453b;
        --secondary-color: #6c757d;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --light-bg: #f8f9fa;
        --border-color: #e5e7eb;
    }
    body {
        background-color: var(--light-bg);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .navbar {
        background: white !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        padding: 1rem 0;
    }
    .navbar h5 {
        font-weight: 600;
        color: #111827;
    }
    .main-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    .card-header {
        background: white;
        border-bottom: 2px solid var(--primary-color);
        padding: 1.5rem;
    }
    .card-header h6 {
        color: #111827;
        font-weight: 600;
        font-size: 1.1rem;
        margin: 0;
    }
    .section-title {
        color: var(--primary-color);
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 1.25rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--border-color);
    }
    .form-label {
        font-size: 0.813rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.5rem;
    }
    .form-control,
    .form-select {
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 0.625rem 0.875rem;
        font-size: 0.938rem;
        transition: all 0.2s;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(235, 69, 59, 0.1);
    }
    .form-control:read-only {
        background-color: #f9fafb;
        color: #6b7280;
    }
    .required-field::after {
        content: '*';
        color: var(--danger-color);
        margin-left: 3px;
    }
    .alert-custom {
        border: none;
        border-radius: 8px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }
    .alert-error {
        background: #fef2f2;
        border-left: 4px solid var(--danger-color);
        color: #991b1b;
    }
    .alert-success {
        background: #f0fdf4;
        border-left: 4px solid var(--success-color);
        color: #166534;
    }
    .alert-custom strong {
        font-weight: 600;
    }
    .alert-custom ul {
        margin: 0.75rem 0 0 0;
        padding-left: 1.25rem;
    }
    .btn {
        padding: 0.625rem 1.5rem;
        font-weight: 500;
        border-radius: 6px;
        transition: all 0.2s;
        font-size: 0.938rem;
    }
    .btn-primary {
        background: var(--primary-color);
        border: none;
    }
    .btn-primary:hover {
        background: #d63d33;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(235, 69, 59, 0.3);
    }
    .btn-outline-secondary {
        border: 1px solid var(--border-color);
        color: var(--secondary-color);
    }
    .btn-outline-secondary:hover {
        background: var(--secondary-color);
        border-color: var(--secondary-color);
        color: white;
    }
    .card-footer {
        background: #f9fafb;
        border-top: 1px solid var(--border-color);
        padding: 1.25rem 1.5rem;
    }
    .input-group-text {
        background: white;
        border: 1px solid var(--border-color);
        color: #6b7280;
    }
    .amount-display {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 0.625rem 0.875rem;
        font-weight: 600;
        color: var(--primary-color);
        font-size: 0.938rem;
    }
    @media (max-width: 768px) {
        .card-body {
            padding: 1.25rem;
        }
        .section-title {
            font-size: 0.813rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const totalInput    = document.getElementById('total_amount');
        const advanceInput  = document.getElementById('advance_amount');
        const remainingDiv  = document.getElementById('remaining_amount');
        const dispatchInput = document.getElementById('dispatch_date');
        const expectedInput = document.getElementById('expected_delivery');
        const form          = document.getElementById('trackingForm');

        function calculateRemaining() {
            const total   = parseFloat(totalInput?.value || 0) || 0;
            const advance = parseFloat(advanceInput?.value || 0) || 0;
            const remaining = total - advance;

            if (remainingDiv) {
                remainingDiv.textContent = '₹' + remaining.toFixed(2);
            }

            if (advance > total && total > 0) {
                advanceInput?.classList.add('is-invalid');
            } else {
                advanceInput?.classList.remove('is-invalid');
            }
        }

        totalInput?.addEventListener('input', calculateRemaining);
        advanceInput?.addEventListener('input', calculateRemaining);

        dispatchInput?.addEventListener('change', function () {
            const dispatchDate = new Date(this.value);
            if (expectedInput && expectedInput.value) {
                const expectedDate = new Date(expectedInput.value);
                if (expectedDate < dispatchDate) {
                    expectedInput.setCustomValidity('Expected delivery must be after dispatch date');
                } else {
                    expectedInput.setCustomValidity('');
                }
            }
        });

        expectedInput?.addEventListener('change', function () {
            if (!dispatchInput || !dispatchInput.value) return;
            const dispatchDate = new Date(dispatchInput.value);
            const expectedDate = new Date(this.value);
            if (expectedDate < dispatchDate) {
                this.setCustomValidity('Expected delivery must be after dispatch date');
            } else {
                this.setCustomValidity('');
            }
        });

        form?.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });

        calculateRemaining();
    });
</script>
@endsection
