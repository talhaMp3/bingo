@extends('admin.layouts.app')
@section('page_title', 'Manage Hero Slides')

@section('content')
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <h5 class="mb-0 text-dark">Manage Hero Slides</h5>
        </div>
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.hero-section.create') }}" class="btn btn-dark btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Slide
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
                        <i class="bi bi-list-ul me-2"></i>Hero Slides List (Drag to Reorder)
                    </h5>
                    <span class="badge bg-primary">{{ $slides->count() }} Slides</span>
                </div>
            </div>
            <div class="card-body">
                @if($slides->count() > 0)
                    <ul id="sortable" class="list-group">
                        @foreach($slides as $slide)
                            <li class="list-group-item d-flex justify-content-between align-items-center slide-item"
                                data-id="{{ $slide->id }}">

                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-grip-vertical drag-handle" style="cursor: move;"></i>
                                    @if($slide->image)
                                        <img src="{{ asset('assets/uploads/hero_slide/' . $slide->image) }}" 
                                             alt="slide image"
                                             class="slide-thumbnail"
                                             style="height:50px; width:auto; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                             style="height:50px; width:70px; border-radius: 4px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $slide->title }}</strong>
                                        @if($slide->subtitle)
                                            <div class="text-muted small">
                                                {{ Str::limit($slide->subtitle, 60) }}
                                            </div>
                                        @endif
                                        <div class="text-muted small mt-1">
                                            <i class="bi bi-sort-numeric-down"></i> Order: {{ $slide->sort_order }}
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- Status Badge -->
                                    <span class="badge bg-{{ $slide->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ $slide->status == 'active' ? 'Active' : 'Inactive' }}
                                    </span>

                                    <!-- Status Toggle -->
                                    <button class="btn btn-sm btn-outline-{{ $slide->status == 'active' ? 'secondary' : 'success' }} toggle-status"
                                            data-id="{{ $slide->id }}"
                                            data-status="{{ $slide->status }}"
                                            title="Toggle Status">
                                        <i class="bi bi-toggle-{{ $slide->status == 'active' ? 'on' : 'off' }}"></i>
                                    </button>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.hero-section.edit', $slide->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <button class="btn btn-sm btn-danger delete-slide" 
                                            data-id="{{ $slide->id }}"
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
                        <h5 class="mt-3 text-muted">No Hero Slides Found</h5>
                        <p class="text-muted">Create your first hero slide to get started.</p>
                        <a href="{{ route('admin.hero-section.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i>Add New Slide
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
                            <li>Drag and drop slides to reorder them</li>
                            <li>Active slides will be visible on the homepage</li>
                            <li>Lower sort order numbers appear first</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="mb-0">
                            <li>Click the toggle icon to change slide status</li>
                            <li>Edit slides to update content and images</li>
                            <li>Delete slides you no longer need</li>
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

    .slide-item {
        cursor: default;
        transition: all 0.3s ease;
    }

    .slide-item:hover {
        background-color: #f8f9fa;
    }

    .slide-item.ui-sortable-helper {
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

    .slide-thumbnail {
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
        height: 70px !important;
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

        // ✅ Drag & Drop Sort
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
                    url: "{{ route('admin.hero-section.update-sort') }}",
                    method: "POST",
                    data: {
                        order: order
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success toast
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
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update sort order'
                        });
                    }
                });
            }
        });

        // ✅ Toggle Status
        $(".toggle-status").click(function() {
            let id = $(this).data("id");
            let currentStatus = $(this).data("status");
            let newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            let $btn = $(this);
            let $badge = $btn.siblings('.badge');

            Swal.fire({
                title: 'Update Status?',
                text: `Change slide status to ${newStatus}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, update it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/admin/hero-section/${id}/status`,
                        method: "PUT",
                        data: {
                            status: newStatus
                        },
                        success: function(response) {
                            if (response.success) {
                                // Update button
                                $btn.data('status', newStatus);
                                $btn.removeClass('btn-outline-success btn-outline-secondary');
                                $btn.addClass(newStatus === 'active' ? 'btn-outline-secondary' : 'btn-outline-success');
                                $btn.find('i').removeClass('bi-toggle-on bi-toggle-off');
                                $btn.find('i').addClass(newStatus === 'active' ? 'bi-toggle-on' : 'bi-toggle-off');

                                // Update badge
                                $badge.removeClass('bg-success bg-secondary');
                                $badge.addClass(newStatus === 'active' ? 'bg-success' : 'bg-secondary');
                                $badge.text(newStatus === 'active' ? 'Active' : 'Inactive');

                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 2000
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to update status'
                            });
                        }
                    });
                }
            });
        });

        // ✅ Delete with SweetAlert
        $(".delete-slide").click(function() {
            let id = $(this).data("id");
            let $item = $(this).closest("li");

            Swal.fire({
                title: "Are you sure?",
                text: "This hero slide will be deleted permanently!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/admin/hero-section/${id}`,
                        method: "DELETE",
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: response.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });

                                $item.fadeOut(300, function() {
                                    $(this).remove();

                                    // Check if no slides left
                                    if ($("#sortable li").length === 0) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message || 'Failed to delete slide'
                            });
                        }
                    });
                }
            });
        });

        // Auto-hide success/error messages after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    });
</script>

@endsection