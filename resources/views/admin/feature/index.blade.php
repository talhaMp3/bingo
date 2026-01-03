@extends('admin.layouts.app')
@section('page_title', 'Manage CycleCity Section')

@section('content')
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <h5 class="mb-0 text-dark">Manage CycleCity Section</h5>
        </div>
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.feature-section.create') }}" class="btn btn-dark btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Item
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

        <!-- Left Column Items -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-layout-text-sidebar me-2"></i>Left Column Features (Drag to Reorder)
                    </h5>
                    <span class="badge bg-primary">{{ $leftItems->count() }} Items</span>
                </div>
            </div>
            <div class="card-body">
                @if($leftItems->count() > 0)
                    <ul id="sortable-left" class="list-group">
                        @foreach($leftItems as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center section-item"
                                data-id="{{ $item->id }}">

                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-grip-vertical drag-handle" style="cursor: move;"></i>
                                    
                                    @if($item->icon_path)
                                        <img src="{{ $item->icon_path }}" 
                                             alt="{{ $item->title }}"
                                             class="item-icon"
                                             style="height:50px; width:50px; object-fit: contain; border-radius: 4px;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                             style="height:50px; width:50px; border-radius: 4px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <strong class="d-block">{{ $item->title }}</strong>
                                        @if($item->description)
                                            <div class="text-muted small">
                                                {{ Str::limit($item->description, 80) }}
                                            </div>
                                        @endif
                                        <div class="text-muted small mt-1">
                                            <i class="bi bi-sort-numeric-down"></i> Order: {{ $item->sort_order }}
                                            <span class="ms-2">
                                                <i class="bi bi-tag"></i> Type: <span class="badge bg-info">{{ ucfirst($item->type) }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- Status Badge -->
                                    <span class="badge bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </span>

                                    <!-- Status Toggle -->
                                    <button class="btn btn-sm btn-outline-{{ $item->is_active ? 'secondary' : 'success' }} toggle-status"
                                            data-id="{{ $item->id }}"
                                            data-status="{{ $item->is_active }}"
                                            title="Toggle Status">
                                        <i class="bi bi-toggle-{{ $item->is_active ? 'on' : 'off' }}"></i>
                                    </button>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.feature-section.edit', $item->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <button class="btn btn-sm btn-danger delete-item" 
                                            data-id="{{ $item->id }}"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-card-list display-4 text-muted"></i>
                        <h6 class="mt-3 text-muted">No Left Column Items</h6>
                        <p class="text-muted small">Add feature cards for the left column.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Center Image Block -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-image me-2"></i>Center Image Block
                    </h5>
                    <span class="badge bg-primary">{{ $centerItems->count() }} Item(s)</span>
                </div>
            </div>
            <div class="card-body">
                @if($centerItems->count() > 0)
                    <ul class="list-group">
                        @foreach($centerItems as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">

                                <div class="d-flex align-items-center gap-3">
                                    @if($item->main_image_path)
                                        <img src="{{ $item->main_image_path }}" 
                                             alt="Center Image"
                                             class="item-thumbnail"
                                             style="height:80px; width:auto; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                             style="height:80px; width:120px; border-radius: 4px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <strong class="d-block">Center Image</strong>
                                        <div class="text-muted small">
                                            Main feature image for the center column
                                        </div>
                                        <div class="text-muted small mt-1">
                                            <i class="bi bi-tag"></i> Type: <span class="badge bg-success">{{ ucfirst($item->type) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- Status Badge -->
                                    <span class="badge bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </span>

                                    <!-- Status Toggle -->
                                    <button class="btn btn-sm btn-outline-{{ $item->is_active ? 'secondary' : 'success' }} toggle-status"
                                            data-id="{{ $item->id }}"
                                            data-status="{{ $item->is_active }}"
                                            title="Toggle Status">
                                        <i class="bi bi-toggle-{{ $item->is_active ? 'on' : 'off' }}"></i>
                                    </button>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.feature-section.edit', $item->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <button class="btn btn-sm btn-danger delete-item" 
                                            data-id="{{ $item->id }}"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-image display-4 text-muted"></i>
                        <h6 class="mt-3 text-muted">No Center Image Block</h6>
                        <p class="text-muted small">Add the main feature image for the center.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column Items -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-layout-text-sidebar-reverse me-2"></i>Right Column Features (Drag to Reorder)
                    </h5>
                    <span class="badge bg-primary">{{ $rightItems->count() }} Items</span>
                </div>
            </div>
            <div class="card-body">
                @if($rightItems->count() > 0)
                    <ul id="sortable-right" class="list-group">
                        @foreach($rightItems as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center section-item"
                                data-id="{{ $item->id }}">

                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-grip-vertical drag-handle" style="cursor: move;"></i>
                                    
                                    @if($item->icon_path)
                                        <img src="{{ $item->icon_path }}" 
                                             alt="{{ $item->title }}"
                                             class="item-icon"
                                             style="height:50px; width:50px; object-fit: contain; border-radius: 4px;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                             style="height:50px; width:50px; border-radius: 4px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <strong class="d-block">{{ $item->title }}</strong>
                                        @if($item->description)
                                            <div class="text-muted small">
                                                {{ Str::limit($item->description, 80) }}
                                            </div>
                                        @endif
                                        <div class="text-muted small mt-1">
                                            <i class="bi bi-sort-numeric-down"></i> Order: {{ $item->sort_order }}
                                            <span class="ms-2">
                                                <i class="bi bi-tag"></i> Type: <span class="badge bg-info">{{ ucfirst($item->type) }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- Status Badge -->
                                    <span class="badge bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </span>

                                    <!-- Status Toggle -->
                                    <button class="btn btn-sm btn-outline-{{ $item->is_active ? 'secondary' : 'success' }} toggle-status"
                                            data-id="{{ $item->id }}"
                                            data-status="{{ $item->is_active }}"
                                            title="Toggle Status">
                                        <i class="bi bi-toggle-{{ $item->is_active ? 'on' : 'off' }}"></i>
                                    </button>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.feature-section.edit', $item->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <button class="btn btn-sm btn-danger delete-item" 
                                            data-id="{{ $item->id }}"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-card-list display-4 text-muted"></i>
                        <h6 class="mt-3 text-muted">No Right Column Items</h6>
                        <p class="text-muted small">Add feature cards for the right column.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Help Section -->
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0 text-dark">
                    <i class="bi bi-info-circle me-2"></i>Quick Tips
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="mb-0">
                            <li>Drag and drop items within their columns to reorder</li>
                            <li>Left and Right columns support feature cards with icons</li>
                            <li>Center column displays the main feature image</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="mb-0">
                            <li>Active items will be visible on the website</li>
                            <li>Use descriptive titles and concise descriptions</li>
                            <li>Toggle status to show/hide items instantly</li>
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

    .section-item {
        cursor: default;
        transition: all 0.3s ease;
    }

    .section-item:hover {
        background-color: #f8f9fa;
    }

    .section-item.ui-sortable-helper {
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

    .item-icon, .item-thumbnail {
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

        // Drag & Drop Sort for Left Column
        $("#sortable-left").sortable({
            handle: ".drag-handle",
            placeholder: "ui-sortable-placeholder",
            cursor: "move",
            tolerance: "pointer",
            update: function(event, ui) {
                updateSortOrder('left');
            }
        });

        // Drag & Drop Sort for Right Column
        $("#sortable-right").sortable({
            handle: ".drag-handle",
            placeholder: "ui-sortable-placeholder",
            cursor: "move",
            tolerance: "pointer",
            update: function(event, ui) {
                updateSortOrder('right');
            }
        });

        // Update Sort Order Function
        function updateSortOrder(position) {
            let order = [];
            $(`#sortable-${position} li`).each(function(index) {
                order.push({
                    id: $(this).data("id"),
                    position: index + 1
                });
            });

            $.ajax({
                url: "{{ route('admin.feature-section.update-sort') }}",
                method: "POST",
                data: {
                    order: order,
                    column: position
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
                        $(`#sortable-${position} li`).each(function(index) {
                            $(this).find('.text-muted.small.mt-1').first().html(
                                '<i class="bi bi-sort-numeric-down"></i> Order: ' + (index + 1) +
                                '<span class="ms-2"><i class="bi bi-tag"></i> Type: <span class="badge bg-info">' + 
                                $(this).find('.badge.bg-info').text() + '</span></span>'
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

        // Toggle Status
        $(".toggle-status").click(function() {
            let id = $(this).data("id");
            let currentStatus = $(this).data("status");
            let newStatus = currentStatus ? 0 : 1;
            let $btn = $(this);
            let $badge = $btn.siblings('.badge');

            Swal.fire({
                title: 'Update Status?',
                text: `Change item status to ${newStatus ? 'active' : 'inactive'}?`,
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

                let url = "{{ route('admin.feature-section.update-status', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    url: url,
                    method: "PUT",
                    data: {
                        is_active: newStatus
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update button state
                            $btn.data('status', newStatus);

                            if (newStatus) {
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

        // Delete Item
        $(".delete-item").click(function() {
            let id = $(this).data("id");
            let $row = $(this).closest('li');

            Swal.fire({
                title: 'Delete Item?',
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

                let url = "{{ route('admin.feature-section.destroy', ':id') }}";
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
                                title: response.message || 'Item deleted',
                                showConfirmButton: false,
                                timer: 2000
                            });

                            // Reload page if no items left in section
                            setTimeout(function() {
                                location.reload();
                            }, 2000);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'Failed to delete item'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete item'
                        });
                    }
                });
            });
        });
    });
</script>
@endsection