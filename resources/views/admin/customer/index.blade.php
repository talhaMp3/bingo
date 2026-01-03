@extends('admin.layouts.app')

@section('page_title', 'Manage Customers')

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
            <h4 class="text-dark mb-1">Customers Management</h4>
            <p class="text-muted mb-0">Manage your customer accounts and their activities</p>
        </div>
        <div class="d-flex gap-2">
            <a href="#" class="btn btn-outline-dark">
                <i class="bi bi-download me-2"></i>Export Customers
            </a>
        </div>
    </div>

    <!-- Customers Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $total_customers }}</h4>
                            <p class="mb-0">Total Customers</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people fs-1 opacity-50"></i>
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
                            <h4 class="mb-0">{{ $active_customers }}</h4>
                            <p class="mb-0">Active Customers</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-person-check fs-1 opacity-50"></i>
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
                            <h4 class="mb-0">{{ $google_customers }}</h4>
                            <p class="mb-0">Google Login</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-google fs-1 opacity-50"></i>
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
                            <h4 class="mb-0">{{ $verified_customers }}</h4>
                            <p class="mb-0">Email Verified</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-envelope-check fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="card">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0 text-dark">All Customers</h5>
                </div>
                <div class="col-auto">
                    <form method="GET" class="d-flex gap-2">
                        <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                            <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>Banned</option>
                        </select>
                        <select class="form-select form-select-sm" name="login_type" onchange="this.form.submit()">
                            <option value="all" {{ request('login_type') === 'all' ? 'selected' : '' }}>All Login Types</option>
                            <option value="email" {{ request('login_type') === 'email' ? 'selected' : '' }}>Email</option>
                            <option value="google" {{ request('login_type') === 'google' ? 'selected' : '' }}>Google</option>
                        </select>
                        <div class="input-group">
                            <input type="text" class="form-control" name="search"
                                placeholder="Search by name, email or phone"
                                value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                        @if(request()->hasAny(['search', 'status', 'login_type']))
                            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">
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
                            <th>Customer</th>
                            <th>Contact Info</th>
                            <th>Orders</th>
                            <th>Total Spent</th>
                            <th>Last Activity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if($customer->profile_image)
                                                <img src="{{ $customer->profile_image_url }}"
                                                    alt="Customer" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person text-secondary"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ $customer->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                Joined: {{ $customer->created_at->format('M j, Y') }}
                                            </small>
                                            <br>
                                            <span class="badge {{ $customer->login_type === 'email' ? 'bg-primary' : 'bg-warning text-dark' }} small">
                                                {{ ucfirst($customer->login_type) }}
                                            </span>
                                            @if($customer->email_verified)
                                                <span class="badge bg-success small">Verified</span>
                                            @else
                                                <span class="badge bg-warning text-dark small">Unverified</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <small class="text-muted">Email:</small>
                                        <br>{{ $customer->email }}
                                        @if($customer->phone)
                                            <br>
                                            <small class="text-muted">Phone:</small>
                                            <br>{{ $customer->phone }}
                                        @endif
                                        @if($customer->gender && $customer->gender !== 'other')
                                            <br>
                                            <small class="text-muted">Gender:</small>
                                            <br>{{ ucfirst($customer->gender) }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <strong class="h5">{{ $customer->total_orders ?? 0 }}</strong>
                                        <br>
                                        <small class="text-muted">Orders</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <strong class="h5 text-success">₹{{ number_format($customer->total_spent ?? 0, 2) }}</strong>
                                        <br>
                                        <small class="text-muted">Total Spent</small>
                                    </div>
                                </td>
                                <td>
                                    <small>
                                        <strong>Last Login:</strong>
                                        {{ $customer->last_login ? $customer->last_login->format('M j, Y g:i A') : 'Never' }}
                                        @if($customer->orders_max_created_at)
                                            <br>
                                            <strong>Last Order:</strong>
                                            {{ $customer->orders_max_created_at }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <span class="badge {{ $customer->status === 'active' ? 'bg-success' : ($customer->status === 'inactive' ? 'bg-secondary' : 'bg-danger') }}">
                                        {{ ucfirst($customer->status) }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        <button type="button" class="btn btn-link p-0 text-muted"
                                            data-bs-toggle="modal" data-bs-target="#statusModal{{ $customer->id }}">
                                            <i class="bi bi-pencil-square"></i> Change
                                        </button>
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.customers.show', $customer->id) }}"
                                            class="btn btn-sm btn-outline-primary btn-action" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.orders.index', ['customer' => $customer->id]) }}"
                                            class="btn btn-sm btn-outline-info btn-action" title="View Orders">
                                            <i class="bi bi-cart"></i>
                                        </a>
                                        @if($customer->status !== 'banned')
                                            <button class="btn btn-sm btn-outline-danger btn-action"
                                                title="Ban Customer"
                                                onclick="confirmBan({{ $customer->id }}, '{{ addslashes($customer->full_name) }}')">
                                                <i class="bi bi-person-x"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Status Update Modal -->
                            <div class="modal fade" id="statusModal{{ $customer->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Customer Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('admin.customers.updateStatus', $customer->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <p>Update status for {{ $customer->full_name }}</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select class="form-select" name="status" required>
                                                        <option value="active" {{ $customer->status === 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ $customer->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        <option value="banned" {{ $customer->status === 'banned' ? 'selected' : '' }}>Banned</option>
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
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                                        No customers found
                                        @if(request()->hasAny(['search', 'status', 'login_type']))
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
        @if($customers->total() > 0)
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">
                        Showing {{ $customers->firstItem() }} to {{ $customers->lastItem() }}
                        of {{ $customers->total() }} entries
                    </span>
                    {{ $customers->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Ban Confirmation Modal -->
<div class="modal fade" id="banModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Ban</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to ban the customer "<span id="customerName"></span>"?</p>
                <p class="text-danger small">This action will prevent the customer from logging in and making purchases.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" id="banForm" style="display: inline;">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-danger">Ban Customer</button>
                </form>
            </div>
        </div>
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

    .table td {
        vertical-align: middle;
    }
</style>

<script>
    function confirmBan(customerId, customerName) {
        document.getElementById('customerName').textContent = customerName;
        document.getElementById('banForm').action = `/admin/customers/${customerId}/ban`;
        
        new bootstrap.Modal(document.getElementById('banModal')).show();
    }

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
@endsection