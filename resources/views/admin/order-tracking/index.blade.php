{{-- resources/views/admin/order-tracking/index.blade.php --}}
@extends('admin.layouts.app')
@section('page_title', 'Order Tracking List')

@section('content')
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar border-bottom">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <h5 class="mb-0">Order Tracking List</h5>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.order-tracking.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Add New Tracking
            </a>
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container py-4">

        @if (session('success'))
            <div class="alert-custom alert-success mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>{{ session('success') }}</strong>
            </div>
        @endif

        <div class="card main-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-box-seam me-2"></i>Order Tracking Records
                </h6>
                <span class="badge bg-primary">
                    {{ $trackings->total() }} Records
                </span>
            </div>

            <div class="card-body p-0">
                @if ($trackings->count())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">#</th>
                                    <th>Order / Tracking</th>
                                    <th>Customer</th>
                                    <th>Amounts</th>
                                    <th>Route</th>
                                    <th>Dates</th>
                                    <th>Status</th>
                                    <th style="width: 110px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($trackings as $index => $tracking)
                                    <tr>
                                        <td>
                                            {{ $trackings->firstItem() + $index }}
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $tracking->order_id }}
                                            </div>
                                            <div class="text-muted small">
                                                <i class="bi bi-truck me-1"></i>
                                                {{ $tracking->tracking_id }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $tracking->customer_name }}
                                            </div>
                                            @if ($tracking->contact)
                                                <div class="text-muted small">
                                                    <i class="bi bi-telephone me-1"></i>
                                                    {{ $tracking->contact }}
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="small">
                                                <span class="text-muted">Total:</span>
                                                ₹{{ number_format($tracking->total_amount ?? 0, 2) }}
                                            </div>
                                            <div class="small">
                                                <span class="text-muted">Advance:</span>
                                                ₹{{ number_format($tracking->advance_amount ?? 0, 2) }}
                                            </div>
                                            <div class="small fw-semibold text-primary">
                                                <span class="text-muted">Remaining:</span>
                                                ₹{{ number_format($tracking->remaining_amount ?? 0, 2) }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="small">
                                                @if ($tracking->from_location || $tracking->to_location)
                                                    <i class="bi bi-geo-alt me-1"></i>
                                                    {{ $tracking->from_location ?: '—' }}
                                                    <i class="bi bi-arrow-right mx-1"></i>
                                                    {{ $tracking->to_location ?: '—' }}
                                                @else
                                                    <span class="text-muted">Not set</span>
                                                @endif
                                            </div>
                                            @if ($tracking->transport_detail)
                                                <div class="text-muted small">
                                                    {{ \Illuminate\Support\Str::limit($tracking->transport_detail, 40) }}
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="small">
                                                <span class="text-muted">Dispatch:</span>
                                                {{ $tracking->dispatch_date ? $tracking->dispatch_date->format('d M Y') : '—' }}
                                            </div>
                                            <div class="small">
                                                <span class="text-muted">Expected:</span>
                                                {{ $tracking->expected_delivery ? $tracking->expected_delivery->format('d M Y') : '—' }}
                                            </div>
                                            <div class="text-muted small">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $tracking->updated_at?->format('d M Y') }}
                                            </div>
                                        </td>

                                        <td>
                                            @php
                                                $status = $tracking->status ?? 'Shipping';
                                                $badgeClass = match ($status) {
                                                    'Order Placed' => 'bg-secondary',
                                                    'Shipping'     => 'bg-info',
                                                    'OnTheWay'     => 'bg-warning text-dark',
                                                    'Near By City' => 'bg-primary',
                                                    'Deliver'      => 'bg-success',
                                                    default        => 'bg-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">
                                                {{ $status }}
                                            </span>
                                            <div class="small text-muted mt-1">
                                                Ship inc:
                                                <span class="fw-semibold">
                                                    {{ $tracking->shipping_included ?? 'Yes' }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.order-tracking.edit', $tracking->id) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                {{-- If you add delete later, convert to AJAX / confirm --}}
                                                
                                                <form method="POST"
                                                      action="{{ route('admin.order-tracking.destroy', $tracking->id) }}"
                                                      onsubmit="return confirm('Delete this record?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                                
                                                      @php
    $phone = preg_replace('/[^0-9]/', '', $tracking->contact); // keep digits only

    $message = "Hello {$tracking->customer_name},\n\n"
        . "Your order (Tracking ID: {$tracking->tracking_id}) is currently *{$tracking->status}*.\n\n"
        . "Track here:\n"
        . "https://www.bingocycles.com/order-tracking/{$tracking->tracking_id}\n\n"
        . "Thank you for shopping with us.";

    $whatsappUrl = "https://wa.me/{$phone}?text=" . urlencode($message);
@endphp

@if($tracking->contact)
<a href="{{ $whatsappUrl }}"
   class="btn btn-sm btn-outline-success"
   target="_blank"
   title="Send WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
@endif

                                               
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-4 text-center">
                        <i class="bi bi-box-seam display-6 text-muted"></i>
                        <h6 class="mt-3 text-muted">No tracking records found</h6>
                        <p class="text-muted mb-2">Create your first tracking record to get started.</p>
                        <a href="{{ route('admin.order-tracking.create') }}" class="btn btn-primary btn-sm mt-1">
                            <i class="bi bi-plus-circle me-1"></i>Add New Tracking
                        </a>
                    </div>
                @endif
            </div>

            @if ($trackings->hasPages())
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ $trackings->firstItem() }} to {{ $trackings->lastItem() }}
                        of {{ $trackings->total() }} records
                    </small>
                    <div>
                        {{ $trackings->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    :root {
        --primary-color: #eb453b;
        --secondary-color: #6c757d;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --light-bg: #f8f9fa;
        --border-color: #e5e7eb;
    }

    .top-navbar {
        background: white !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        padding: 1rem 0;
    }

    .top-navbar h5 {
        font-weight: 600;
        color: #111827;
    }

    .main-content {
        background-color: var(--light-bg);
        min-height: calc(100vh - 56px);
    }

    .main-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .card-header {
        background: white;
        border-bottom: 1px solid var(--border-color);
        padding: 1rem 1.5rem;
    }

    .card-header h6 {
        color: #111827;
        font-weight: 600;
        font-size: 1rem;
        margin: 0;
    }

    .alert-custom {
        border: none;
        border-radius: 8px;
        padding: 0.9rem 1.1rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .alert-success {
        background: #f0fdf4;
        border-left: 4px solid var(--success-color);
        color: #166534;
    }

    .table > :not(caption) > * > * {
        padding: 0.75rem 1rem;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.35rem 0.55rem;
        border-radius: 999px;
    }
</style>
@endsection
