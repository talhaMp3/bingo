@extends('admin.layouts.app')
@section('page_title', 'Manage Hero Banners')

@section('content')
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <h5 class="mb-0 text-dark">Manage Hero Banners</h5>
        </div>
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.hero-banners.create') }}" class="btn btn-dark btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Banner
            </a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid p-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-list-ul me-2"></i>Hero Banners List (Drag to Reorder)
                    </h5>
                    <span class="badge bg-primary">{{ $banners->count() }} Banners</span>
                </div>
            </div>
            <div class="card-body">
                @if($banners->count() > 0)
                    <ul id="sortable" class="list-group">
                        @foreach($banners as $banner)
                            <li class="list-group-item d-flex justify-content-between align-items-center banner-item"
                                data-id="{{ $banner->id }}">

                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-grip-vertical drag-handle" style="cursor: move;"></i>
                                    @if($banner->image)
                                        <img src="{{ asset('assets/uploads/banners/' . $banner->image) }}" 
                                             alt="{{ $banner->alt_text }}"
                                             class="banner-thumbnail"
                                             style="height:60px; width:auto; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                             style="height:60px; width:90px; border-radius: 4px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>
                                            <a href="{{ $banner->link }}" target="_blank" class="text-decoration-none">
                                                {{ Str::limit($banner->link, 50) }}
                                                <i class="bi bi-box-arrow-up-right small"></i>
                                            </a>
                                        </strong>
                                        @if($banner->alt_text)
                                            <div class="text-muted small">
                                                {{ Str::limit($banner->alt_text, 60) }}
                                            </div>
                                        @endif
                                        <div class="text-muted small mt-1">
                                            <i class="bi bi-sort-numeric-down"></i> Order: {{ $banner->sort_order }}
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- Status Badge -->
                                    <span class="badge bg-{{ $banner->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ $banner->status == 'active' ? 'Active' : 'Inactive' }}
                                    </span>

                                    <!-- Status Toggle -->
                                    <button class="btn btn-sm btn-outline-{{ $banner->status == 'active' ? 'secondary' : 'success' }} toggle-status"
                                            data-id="{{ $banner->id }}"
                                            data-status="{{ $banner->status }}"
                                            title="Toggle Status">
                                        <i class="bi bi-toggle-{{ $banner->status == 'active' ? 'on' : 'off' }}"></i>
                                    </button>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.hero-banners.edit', $banner->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <button class="btn btn-sm btn-danger delete-banner" 
                                            data-id="{{ $banner->id }}"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-images display-1 text-muted"></i>
                        <h5 class="mt-3 text-muted">No Hero Banners Found</h5>
                        <p class="text-muted">Create your first hero banner to get started.</p>
                        <a href="{{ route('admin.hero-banners.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i>Add New Banner
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Help Section -->
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h6 class="mb-0 text-dark">
                    <i class="bi bi-info-circle me-2"></i>Quick Tips
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="mb-0">
                            <li>Drag and drop banners to reorder them</li>
                            <li>Active banners will be visible on the homepage</li>
                            <li>Click the link to preview banner destination</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="mb-0">
                            <li>Use high-quality images for better appearance</li>
                            <li>Add alt text for better SEO and accessibility</li>
                            <li>Toggle status to show/hide banners instantly</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<style>
    .top-navbar {
        box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        z-index: 1020;
    }

    .main-content {
        margin-top: 20px;
    }

    .banner-item {
        cursor: default;
        transition: all 0.3s ease;
    }

    .banner-item:hover {
        background-color: #f8f9fa;
    }

    .banner-item.ui-sortable-helper {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        transform: scale(1.02);
        background-color: white;
        cursor: move !important;
    }

    .drag-handle {
        color: #6c757d;
        font-size: 1.2rem;
    }

    .drag-handle:hover {
        color: #495057;
    }

    .banner-thumbnail {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .list-group-item {
        border-left: 3px solid transparent;
    }

    .list-group-item:hover {
        border-left-color: #0d6efd;
    }

    .ui-sortable-placeholder {
        border: 2px dashed #0d6efd !important;
        background-color: #e7f1ff !important;
        visibility: visible !important;
        height: 80px !important;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(function() {
        // CSRF Token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Drag & Drop Sort
        $("#sortable").sortable({
            handle: ".drag-handle",
            placeholder: "ui-sortable-placeholder",
            cursor: "move",
            tolerance: "pointer",
            update: function(event, ui) {
                let order = [];
                $("#sortable li").each(function(index) {
                    order.push({
                        id: $(this).data("id"),
                        position: index + 1
                    });
                });

                $.ajax({
                    url: "{{ route('admin.hero-banners.update-sort') }}",
                    method: "POST",
                    data: {
                        order: order
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'Order updated successfully',
                                showConfirmButton: false,
                                timer: 2000
                            });

                            // Update sort order display
                            $("#sortable li").each(function(index) {
                                $(this).find('.text-muted.small.mt-1').html(
                                    '<i class="bi bi-sort-numeric-down"></i> Order: ' + (index + 1)
                                );
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update sort order'
                        });
                    }
                });
            }
        });

        // Toggle Status
        $(".toggle-status").click(function() {
            let id = $(this).data("id");
            let currentStatus = $(this).data("status");
            let newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            let $btn = $(this);
            let $badge = $btn.siblings('.badge');

            Swal.fire({
                title: 'Update Status?',
                text: `Change banner status to ${newStatus}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, update it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                let url = "{{ route('admin.hero-banners.update-status', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    url: url,
                    method: "PUT",
                    data: {
                        status: newStatus
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update button state
                            $btn.data('status', newStatus);

                            if (newStatus === 'active') {
                                $btn
                                    .removeClass('btn-outline-success')
                                    .addClass('btn-outline-secondary');
                                $btn.find('i')
                                    .removeClass('bi-toggle-off')
                                    .addClass('bi-toggle-on');
                                $badge
                                    .removeClass('bg-secondary')
                                    .addClass('bg-success')
                                    .text('Active');
                            } else {
                                $btn
                                    .removeClass('btn-outline-secondary')
                                    .addClass('btn-outline-success');
                                $btn.find('i')
                                    .removeClass('bi-toggle-on')
                                    .addClass('bi-toggle-off');
                                $badge
                                    .removeClass('bg-success')
                                    .addClass('bg-secondary')
                                    .text('Inactive');
                            }

                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: response.message || 'Status updated',
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update status'
                        });
                    }
                });
            });
        });

        // Delete Banner
        $(".delete-banner").click(function() {
            let id = $(this).data("id");
            let $row = $(this).closest('li.banner-item');

            Swal.fire({
                title: 'Delete Banner?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                let url = "{{ route('admin.hero-banners.destroy', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    url: url,
                    method: "DELETE",
                    success: function(response) {
                        if (response.success) {
                            $row.remove();

                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: response.message || 'Banner deleted',
                                showConfirmButton: false,
                                timer: 2000
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'Failed to delete banner'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete banner'
                        });
                    }
                });
            });
        });
    });
</script>
@endsection
