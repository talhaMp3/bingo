@extends('admin.layouts.app')

@section('page_title', 'Manage Orders')

@section('content')
<div class="container-fluid p-4">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="text-dark mb-1">Orders Management</h4>
            <p class="text-muted mb-0">Manage customer orders and track their status</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.orders.export') }}" class="btn btn-outline-dark">
                <i class="bi bi-download me-2"></i>Export Orders
            </a>
        </div>
    </div>

    <!-- Orders Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $total_orders }}</h4>
                            <p class="mb-0">Total Orders</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-cart fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $pending_orders }}</h4>
                            <p class="mb-0">Pending Orders</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-clock fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $paid_orders }}</h4>
                            <p class="mb-0">Paid Orders</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-credit-card fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $delivered_orders }}</h4>
                            <p class="mb-0">Delivered Orders</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-truck fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0 text-dark">All Orders</h5>
                </div>
                <div class="col-auto">
                    <form method="GET" class="d-flex gap-2">
                        <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                            <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <select class="form-select form-select-sm" name="payment_status" onchange="this.form.submit()">
                            <option value="all" {{ request('payment_status') === 'all' ? 'selected' : '' }}>All Payment Status</option>
                            <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Payment Pending</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                        <div class="input-group">
                            <input type="text" class="form-control" name="search"
                                placeholder="Search by order ID, customer name or email"
                                value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                        @if(request()->hasAny(['search', 'status', 'payment_status']))
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Shipping Address</th>
                            <th>Order Status</th>
                            <th>Payment Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>
                                    <strong>#{{ $order->id }}</strong>
                                    <br><small class="text-muted">{{ ucfirst($order->payment_method ?? 'N/A') }}</small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $order->customer->full_name }}</strong>
                                        <br><small class="text-muted">{{ $order->customer->email }}</small>
                                        @if($order->customer->phone)
                                            <br><small class="text-muted">{{ $order->customer->phone }}</small>
                                            @endif
                                            <br><small class="text-muted"><a href="tel:+91 {!! parsePhone($order->shipping_address) !!}">{!! parsePhone($order->shipping_address) !!}</a></small>
                                    </div>
                                </td>
                                <td>
                                    <strong>₹{{ number_format($order->total_amount, 2) }}</strong>
                                </td>
                                <td>
                                    <small>{!! parseShippingAddress($order->shipping_address) !!}</small>
                                </td>
                                <td>
                                    <span class="badge {{ getStatusBadgeClass($order->status) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        <button type="button" class="btn btn-link p-0 text-muted"
                                            data-bs-toggle="modal" data-bs-target="#statusModal{{ $order->id }}">
                                            <i class="bi bi-pencil-square"></i> Change
                                        </button>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge {{ getPaymentStatusBadgeClass($order->payment_status) }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        <button type="button" class="btn btn-link p-0 text-muted"
                                            data-bs-toggle="modal" data-bs-target="#paymentModal{{ $order->id }}">
                                            <i class="bi bi-pencil-square"></i> Change
                                        </button>
                                    </small>
                                </td>
                                <td>
                                    <small>
                                        {{ $order->created_at->format('M j, Y') }}
                                        <br>{{ $order->created_at->format('g:i A') }}
                                    </small>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="btn btn-sm btn-outline-primary btn-action" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" target="_blank"
                                        class="btn btn-sm btn-outline-info btn-action" title="Invoice">
                                        <i class="bi bi-receipt"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Status Update Modal -->
                            <div class="modal fade" id="statusModal{{ $order->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Order Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('admin.orders.update-status', $order->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <p>Update status for Order #{{ $order->id }}</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Order Status</label>
                                                    <select class="form-select" name="order_status" required>
                                                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid</option>
                                                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update Status</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Status Update Modal -->
                            <div class="modal fade" id="paymentModal{{ $order->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Payment Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('admin.orders.update-payment-status', $order->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <p>Update payment status for Order #{{ $order->id }}</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Payment Status</label>
                                                    <select class="form-select" name="payment_status" required>
                                                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                                        <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update Status</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                                        No orders found
                                        @if(request()->hasAny(['search', 'status', 'payment_status']))
                                            matching your criteria
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
     @if ($orders->total() > 0)
    <div class="card-footer bg-white">
        <div class="row align-items-center">
            <div class="col-md-6 text-muted">
                Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }}
                of {{ $orders->total() }} entries
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
@endif

    </div>
</div>

<style>
    .btn-action {
        margin-right: 2px;
    }

    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
</style>

<script>
    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
</script>

@php
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'pending': return 'bg-secondary';
        case 'paid': return 'bg-info';
        case 'shipped': return 'bg-warning text-dark';
        case 'delivered': return 'bg-success';
        case 'cancelled': return 'bg-danger';
        default: return 'bg-secondary';
    }
}

function getPaymentStatusBadgeClass($status) {
    switch ($status) {
        case 'pending': return 'bg-warning text-dark';
        case 'paid': return 'bg-success';
        case 'failed': return 'bg-danger';
        default: return 'bg-secondary';
    }
}

function parseShippingAddress($addressJson) {
    $address = json_decode($addressJson, true);
    if (is_array($address)) {
        $formatted = '';
        if (!empty($address['full_name'])) $formatted .= $address['full_name'] . '<br>';
        if (!empty($address['address_line1'])) $formatted .= $address['address_line1'] . '<br>';
        if (!empty($address['address_line2'])) $formatted .= $address['address_line2'] . '<br>';
        if (!empty($address['city'])) $formatted .= $address['city'] . ', ';
        if (!empty($address['state'])) $formatted .= $address['state'] . ' ';
        if (!empty($address['postal_code'])) $formatted .= $address['postal_code'] . '<br>';
        if (!empty($address['country'])) $formatted .= $address['country'];
        return $formatted;
    }
    return 'Address not available';
}
function parsePhone($addressJson) {
    $address = json_decode($addressJson, true);
    if (is_array($address)) {
        $formatted = '';
        if (!empty($address['phone'])) $formatted .= $address['phone'] ;
        return $formatted;
    }
    return 'Phone not available';
}
@endphp
@endsection