<!-- resources/views/admin/customer/show.blade.php -->
@extends('admin.layouts.app')
@section('page_title', 'Customer Details')

@section('content')
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
    <div class="container-fluid">
        <h5 class="mb-0 text-dark">Customer Details</h5>
        <div class="d-flex align-items-center">
            <span class="text-muted me-3">Welcome, Admin</span>
            <i class="bi bi-person-circle fs-4 text-secondary"></i>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid p-4">

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Back Button -->
        <div class="mb-4">
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Customers
            </a>
        </div>

        <!-- Customer Header -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="me-4">
                        @if($customer->profile_image)
                            <img src="{{ asset($customer->profile_image) }}"
                                alt="Customer" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-person fs-1 text-secondary"></i>
                            </div>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-dark mb-1">{{ $customer->full_name }}</h2>
                        <p class="text-muted mb-1">
                            Customer since {{ $customer->created_at->format('M j, Y') }}
                        </p>
                        <div class="d-flex gap-2">
                            <span class="badge {{ $customer->status === 'active' ? 'bg-success' : ($customer->status === 'banned' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ ucfirst($customer->status) }}
                            </span>
                            <span class="badge bg-primary">
                                {{ ucfirst($customer->login_type) }} Login
                            </span>
                            @if($customer->email_verified)
                                <span class="badge bg-success">Email Verified</span>
                            @else
                                <span class="badge bg-warning text-dark">Email Not Verified</span>
                            @endif
                            @if($customer->gender && $customer->gender !== 'other')
                                <span class="badge bg-info">{{ ucfirst($customer->gender) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-end">
                    <a href="{{ route('admin.orders.index', ['customer' => $customer->id]) }}" class="btn btn-primary">
                        <i class="bi bi-cart me-2"></i>View All Orders
                    </a>
                    <button class="btn btn-outline-secondary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Print
                    </button>
                </div>
            </div>
        </div>

        <!-- Customer Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-cart fs-1 text-primary"></i>
                        </div>
                        <h3 class="mb-1">{{ $orders_summary->total_orders ?? 0 }}</h3>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                        </div>
                        <h3 class="mb-1">{{ $orders_summary->delivered_orders ?? 0 }}</h3>
                        <p class="text-muted mb-0">Delivered Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-currency-rupee fs-1 text-warning"></i>
                        </div>
                        <h3 class="mb-1">₹{{ number_format($orders_summary->total_spent ?? 0, 2) }}</h3>
                        <p class="text-muted mb-0">Total Spent</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-heart fs-1 text-danger"></i>
                        </div>
                        <h3 class="mb-1">{{ $wishlist_count }}</h3>
                        <p class="text-muted mb-0">Wishlist Items</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Customer Information -->
            <div class="col-lg-8">
                <!-- Personal Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Full Name:</strong></td>
                                        <td>{{ $customer->full_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $customer->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone:</strong></td>
                                        <td>{{ $customer->phone ?: 'Not provided' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Account Status:</strong></td>
                                        <td>
                                            <span class="badge {{ $customer->status === 'active' ? 'bg-success' : ($customer->status === 'banned' ? 'bg-danger' : 'bg-secondary') }}">
                                                {{ ucfirst($customer->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Login Type:</strong></td>
                                        <td>{{ ucfirst($customer->login_type) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email Verified:</strong></td>
                                        <td>
                                            @if($customer->email_verified)
                                                <span class="badge bg-success">Yes</span>
                                            @else
                                                <span class="badge bg-warning text-dark">No</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($customer->gender && $customer->gender !== 'other')
                                        <tr>
                                            <td><strong>Gender:</strong></td>
                                            <td>{{ ucfirst($customer->gender) }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity Timeline -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Activity Timeline</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Account Created</h6>
                                    <p class="text-muted mb-0">{{ $customer->created_at->format('M j, Y g:i A') }}</p>
                                </div>
                            </div>
                            @if($customer->last_login)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-info"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Last Login</h6>
                                        <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($customer->last_login)->format('M j, Y g:i A') }}</p>
                                    </div>
                                </div>
                            @endif
                            @if($orders_summary->last_order_date)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-warning"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Last Order Placed</h6>
                                        <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($orders_summary->last_order_date)->format('M j, Y g:i A') }}</p>
                                    </div>
                                </div>
                            @endif
                            <div class="timeline-item">
                                <div class="timeline-marker bg-secondary"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Profile Last Updated</h6>
                                    <p class="text-muted mb-0">{{ $customer->updated_at->format('M j, Y g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Recent Orders</h5>
                        <a href="{{ route('admin.orders.index', ['customer' => $customer->id]) }}" class="btn btn-sm btn-outline-primary">
                            View All
                        </a>
                    </div>
                    <div class="card-body">
                        @if($recent_orders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recent_orders as $order)
                                            <tr>
                                                <td>#{{ $order->id }}</td>
                                                <td>{{ $order->created_at->format('M j, Y') }}</td>
                                                <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                                <td>
                                                    <span class="badge {{ $order->status === 'delivered' ? 'bg-success' : ($order->status === 'cancelled' ? 'bg-danger' : 'bg-secondary') }}">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : ($order->payment_status === 'failed' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                        {{ ucfirst($order->payment_status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-cart-x fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-0">No orders found</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar - Addresses & Actions -->
            <div class="col-lg-4">
                <!-- Customer Addresses -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Saved Addresses</h5>
                        <span class="badge bg-primary">{{ $addresses->count() }}</span>
                    </div>
                    <div class="card-body">
                        @if($addresses->count() > 0)
                            @foreach($addresses as $address)
                                <div class="address-card mb-3 p-3 border rounded {{ $address->is_default ? 'border-primary' : '' }}">
                                    @if($address->is_default)
                                        <span class="badge bg-primary mb-2">Default Address</span>
                                    @endif
                                    <address class="mb-0">
                                        <strong>{{ $address->full_name }}</strong><br>
                                        {{ $address->address_line1 }}<br>
                                        @if($address->address_line2)
                                            {{ $address->address_line2 }}<br>
                                        @endif
                                        {{ $address->city }}, {{ $address->state }} {{ $address->postal_code }}<br>
                                        {{ $address->country }}<br>
                                        @if($address->phone)
                                            <i class="bi bi-telephone"></i> {{ $address->phone }}
                                        @endif
                                    </address>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-3">
                                <i class="bi bi-house-door fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-0">No addresses saved</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Customer Actions -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Customer Actions</h5>
                    </div>
                    <div class="card-body">
                        <!-- Update Status -->
                        <form method="POST" action="{{ route('admin.customers.updateStatus', $customer->id) }}" class="mb-3">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <label class="form-label">Update Account Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="active" {{ $customer->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $customer->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="banned" {{ $customer->status === 'banned' ? 'selected' : '' }}>Banned</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Update Status</button>
                        </form>

                        <!-- Quick Actions -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.orders.index', ['customer' => $customer->id]) }}" class="btn btn-outline-primary">
                                <i class="bi bi-cart me-2"></i>View Orders
                            </a>
                            <a href="mailto:{{ $customer->email }}" class="btn btn-outline-info">
                                <i class="bi bi-envelope me-2"></i>Send Email
                            </a>
                            @if($customer->phone)
                                <a href="tel:{{ $customer->phone }}" class="btn btn-outline-success">
                                    <i class="bi bi-telephone me-2"></i>Call Customer
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Account Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td><strong>Customer ID:</strong></td>
                                <td>#{{ $customer->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Registered:</strong></td>
                                <td>{{ $customer->created_at->format('M j, Y g:i A') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Login:</strong></td>
                                <td>{{ $customer->last_login ? \Carbon\Carbon::parse($customer->last_login)->format('M j, Y g:i A') : 'Never' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Updated:</strong></td>
                                <td>{{ $customer->updated_at->format('M j, Y g:i A') }}</td>
                            </tr>
                            @if($customer->google_id)
                                <tr>
                                    <td><strong>Google ID:</strong></td>
                                    <td class="text-truncate" style="max-width: 150px;" title="{{ $customer->google_id }}">
                                        {{ $customer->google_id }}
                                    </td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS -->
<style>
    .top-navbar {
        box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        z-index: 1020;
    }

    .main-content {
        margin-top: 20px;
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .timeline-content {
        padding-bottom: 10px;
    }

    .timeline-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: -25px;
        top: 17px;
        bottom: -10px;
        width: 2px;
        background-color: #e9ecef;
    }

    .address-card {
        background: #f8f9fa;
    }

    .table-borderless td {
        border: none;
        padding: 0.3rem 0;
    }

    @media print {
        .top-navbar,
        .btn,
        .card-header .btn {
            display: none !important;
        }

        .main-content {
            margin: 0 !important;
            padding: 0 !important;
        }

        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection