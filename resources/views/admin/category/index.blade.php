@extends('admin.layouts.app')

@section('page_title', 'Categories Management')

@section('content')
<div class="container-fluid p-4">
    <!-- Success/Error Messages -->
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="text-dark mb-1">Categories Management</h4>
            <p class="text-muted mb-0">Manage your product categories in tree structure</p>
        </div>
        <div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-dark">
                <i class="bi bi-plus-circle me-2"></i>Add Category
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Categories</h6>
                            <h3 class="mb-0">{{ $stats['total'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-tags fs-2"></i>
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
                            <h6 class="card-title">Active Categories</h6>
                            <h3 class="mb-0">{{ $stats['active'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Inactive Categories</h6>
                            <h3 class="mb-0">{{ $stats['inactive'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-x-circle fs-2"></i>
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
                            <h6 class="card-title">Parent Categories</h6>
                            <h3 class="mb-0">{{ $stats['parents'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-diagram-3 fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="bulk-actions mb-3" id="bulkActions" style="display: none;">
        <form method="POST" action="{{ route('admin.categories.index') }}" class="d-flex align-items-center" id="bulkActionsForm">
            @csrf
            <span class="me-3"><strong>With selected (<span id="selectedCount">0</span>):</strong></span>
            <select name="bulk_action" class="form-select me-3" style="width: auto;" required>
                <option value="">Choose action</option>
                <option value="activate">Activate</option>
                <option value="deactivate">Deactivate</option>
            </select>
            <button type="submit" class="btn btn-dark btn-sm">Apply</button>
            <input type="hidden" name="selected_categories" id="selectedCategories" value="">
        </form>
    </div>

    <!-- Filters and Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search categories..." value="{{ $search }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-dark">Filter</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-diagram-3 me-2"></i>Categories
                    </h5>
                </div>
                <div class="col-auto d-flex align-items-center gap-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="masterCheckbox">
                        <label class="form-check-label" for="masterCheckbox">
                            Select All
                        </label>
                    </div>
                    <div>
                        <label class="me-2">Per Page:</label>
                        <select name="view_perpage" id="view_perpage" class="form-select form-select-sm d-inline-block" style="width: auto;">
                            <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="40">
                                <input type="checkbox" class="form-check-input" id="masterCheckboxTable">
                            </th>
                            <th>Category Name</th>
                            <th width="100">Products</th>
                            <th width="120">Subcategories</th>
                            <th width="120">Created Date</th>
                            <th width="100">Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr data-category-id="{{ $category->id }}">
                                <td>
                                    <input type="checkbox" class="form-check-input category-checkbox" value="{{ $category->id }}">
                                </td>
                                <td>
                                    <div class="category-level-{{ $category->parent_id ? '1' : '0' }}">
                                        <div class="d-flex align-items-center">
                                            @if($category->parent_id)
                                                <i class="bi bi-arrow-return-right category-tree-icon me-2"></i>
                                                <i class="bi bi-tag category-tree-icon fs-4 me-2"></i>
                                            @else
                                                @if($category->image)
                                                    <img src="{{ asset('storage/categories/' . $category->image) }}" 
                                                         alt="{{ $category->name }}" 
                                                         class="category-image me-2"
                                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                                @else
                                                    <i class="bi bi-folder fs-4 me-2"></i>
                                                @endif
                                            @endif
                                            <div>
                                                <strong>{{ $category->name }}</strong>
                                                @if($category->subcategories_count > 0)
                                                    <span class="subcategory-count badge bg-light text-dark ms-2">
                                                        {{ $category->subcategories_count }} sub
                                                    </span>
                                                @endif
                                                @if($category->description)
                                                    <br><small class="text-muted">{{ Str::limit($category->description, 60) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $category->products_count }}</span>
                                </td>
                                <td>
                                    @if($category->subcategories_count > 0)
                                        <span class="badge bg-secondary">{{ $category->subcategories_count }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $category->created_at->format('M d, Y') }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $category->status === 'active' ? 'success' : 'warning' }}">
                                        {{ ucfirst($category->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.categories.edit', $category) }}" 
                                           class="btn btn-sm btn-outline-dark" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}" 
                                           class="btn btn-sm btn-outline-success" 
                                           title="Add Subcategory">
                                            <i class="bi bi-plus"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger delete-btn" 
                                                data-id="{{ $category->id }}"
                                                data-name="{{ $category->name }}"
                                                data-has-children="{{ $category->subcategories_count }}"
                                                data-has-products="{{ $category->products_count }}"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2">No categories found.</p>
                                    <a href="{{ route('admin.categories.create') }}" class="btn btn-dark btn-sm">
                                        <i class="bi bi-plus-circle me-2"></i>Add Your First Category
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} entries
                    </div>
                    <div>
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="deleteWarning" class="alert alert-warning d-none">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <span id="deleteWarningText"></span>
                </div>
                <p>Are you sure you want to delete <strong id="deleteCategoryName"></strong>?</p>
                <p class="text-muted mb-0">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .category-tree-icon {
        color: #6c757d;
    }
    
    .category-level-1 {
        padding-left: 10px;
    }
    
    .bulk-actions {
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    
    // ==================== CHECKBOX FUNCTIONALITY ====================
    
    // Master checkbox (in header)
    $('#masterCheckbox, #masterCheckboxTable').on('change', function() {
        const isChecked = $(this).prop('checked');
        $('.category-checkbox').prop('checked', isChecked);
        
        // Sync both master checkboxes
        $('#masterCheckbox, #masterCheckboxTable').prop('checked', isChecked);
        
        updateBulkActions();
    });
    
    // Individual checkboxes
    $(document).on('change', '.category-checkbox', function() {
        updateBulkActions();
        
        // Update master checkbox state
        const totalCheckboxes = $('.category-checkbox').length;
        const checkedCheckboxes = $('.category-checkbox:checked').length;
        
        $('#masterCheckbox, #masterCheckboxTable').prop('checked', totalCheckboxes === checkedCheckboxes);
    });
    
    // Update bulk actions visibility and selected categories
    function updateBulkActions() {
        const selectedIds = [];
        $('.category-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });
        
        $('#selectedCategories').val(selectedIds.join(','));
        $('#selectedCount').text(selectedIds.length);
        
        if (selectedIds.length > 0) {
            $('#bulkActions').slideDown(200);
        } else {
            $('#bulkActions').slideUp(200);
        }
    }
    
    // ==================== BULK ACTIONS FORM SUBMISSION ====================
    
    $('#bulkActionsForm').on('submit', function(e) {
        const selectedIds = $('#selectedCategories').val();
        const action = $('select[name="bulk_action"]').val();
        
        if (!selectedIds || !action) {
            e.preventDefault();
            alert('Please select categories and an action.');
            return false;
        }
        
        const count = selectedIds.split(',').length;
        const actionText = action === 'activate' ? 'activate' : 'deactivate';
        
        if (!confirm(`Are you sure you want to ${actionText} ${count} categor${count > 1 ? 'ies' : 'y'}?`)) {
            e.preventDefault();
            return false;
        }
    });
    
    // ==================== PER PAGE SELECTOR ====================
    
    $('#view_perpage').on('change', function() {
        const perPage = $(this).val();
        const url = new URL(window.location.href);
        url.searchParams.set('view_perpage', perPage);
        url.searchParams.set('page', '1'); // Reset to first page
        window.location.href = url.toString();
    });
    
    // ==================== DELETE FUNCTIONALITY ====================
    
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        
        const categoryId = $(this).data('id');
        const categoryName = $(this).data('name');
        const hasChildren = $(this).data('has-children');
        const hasProducts = $(this).data('has-products');
        
        // Set category name in modal
        $('#deleteCategoryName').text(categoryName);
        
        // Show warnings if applicable
        const warnings = [];
        if (hasChildren > 0) {
            warnings.push(`This category has ${hasChildren} subcategor${hasChildren > 1 ? 'ies' : 'y'}`);
        }
        if (hasProducts > 0) {
            warnings.push(`This category has ${hasProducts} product${hasProducts > 1 ? 's' : ''}`);
        }
        
        if (warnings.length > 0) {
            $('#deleteWarningText').html(warnings.join(' and ') + '. You need to delete/move them first.');
            $('#deleteWarning').removeClass('d-none');
            $('#deleteForm button[type="submit"]').prop('disabled', true);
        } else {
            $('#deleteWarning').addClass('d-none');
            $('#deleteForm button[type="submit"]').prop('disabled', false);
        }
        
        // Set form action
        const deleteUrl = '{{ route("admin.categories.destroy", ":id") }}'.replace(':id', categoryId);
        $('#deleteForm').attr('action', deleteUrl);
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    });
    
    // ==================== AUTO-HIDE ALERTS ====================
    
    setTimeout(function() {
        $('.alert').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 5000);
    
    // ==================== SEARCH ENHANCEMENT ====================
    
    // Clear search on Escape key
    $('input[name="search"]').on('keydown', function(e) {
        if (e.key === 'Escape') {
            $(this).val('');
        }
    });
    
    // Focus search on Ctrl+F or Cmd+F
    $(document).on('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            $('input[name="search"]').focus().select();
        }
    });
    
    // ==================== ROW HOVER EFFECT ====================
    
    $('table tbody tr').hover(
        function() {
            if (!$(this).find('td').attr('colspan')) { // Skip empty state row
                $(this).css('background-color', '#f8f9fa');
            }
        },
        function() {
            $(this).css('background-color', '');
        }
    );
    
});
/**
 * Categories Management - jQuery Script
 * Handles all interactive functionality for category management
 */

(function($) {
    'use strict';

    // Configuration
    const CONFIG = {
        selectors: {
            masterCheckbox: '#masterCheckbox, #masterCheckboxTable',
            categoryCheckbox: '.category-checkbox',
            bulkActions: '#bulkActions',
            bulkActionsForm: '#bulkActionsForm',
            selectedCategories: '#selectedCategories',
            selectedCount: '#selectedCount',
            deleteBtn: '.delete-btn',
            deleteModal: '#deleteModal',
            deleteForm: '#deleteForm',
            perPageSelect: '#view_perpage',
            searchInput: 'input[name="search"]',
            alerts: '.alert'
        },
        animation: {
            slideSpeed: 200,
            fadeSpeed: 'slow'
        },
        autoHideAlerts: 5000
    };

    // ==================== CATEGORY MANAGER CLASS ====================
    
    class CategoryManager {
        constructor() {
            this.init();
        }

        init() {
            this.bindEvents();
            this.setupKeyboardShortcuts();
            this.autoHideAlerts();
        }

        bindEvents() {
            this.handleMasterCheckbox();
            this.handleCategoryCheckboxes();
            this.handleBulkActions();
            this.handlePerPageChange();
            this.handleDelete();
            this.handleRowHover();
        }

        // ==================== CHECKBOX MANAGEMENT ====================

        handleMasterCheckbox() {
            $(document).on('change', CONFIG.selectors.masterCheckbox, (e) => {
                const isChecked = $(e.currentTarget).prop('checked');
                this.toggleAllCheckboxes(isChecked);
            });
        }

        handleCategoryCheckboxes() {
            $(document).on('change', CONFIG.selectors.categoryCheckbox, () => {
                this.updateBulkActionsState();
                this.updateMasterCheckboxState();
            });
        }

        toggleAllCheckboxes(checked) {
            $(CONFIG.selectors.categoryCheckbox).prop('checked', checked);
            $(CONFIG.selectors.masterCheckbox).prop('checked', checked);
            this.updateBulkActionsState();
        }

        updateMasterCheckboxState() {
            const total = $(CONFIG.selectors.categoryCheckbox).length;
            const checked = $(CONFIG.selectors.categoryCheckbox + ':checked').length;
            
            const allChecked = total > 0 && total === checked;
            $(CONFIG.selectors.masterCheckbox).prop('checked', allChecked);
        }

        updateBulkActionsState() {
            const selectedIds = this.getSelectedIds();
            
            $(CONFIG.selectors.selectedCategories).val(selectedIds.join(','));
            $(CONFIG.selectors.selectedCount).text(selectedIds.length);
            
            if (selectedIds.length > 0) {
                $(CONFIG.selectors.bulkActions).slideDown(CONFIG.animation.slideSpeed);
            } else {
                $(CONFIG.selectors.bulkActions).slideUp(CONFIG.animation.slideSpeed);
            }
        }

        getSelectedIds() {
            const ids = [];
            $(CONFIG.selectors.categoryCheckbox + ':checked').each(function() {
                ids.push($(this).val());
            });
            return ids;
        }

        // ==================== BULK ACTIONS ====================

        handleBulkActions() {
            $(CONFIG.selectors.bulkActionsForm).on('submit', (e) => {
                const selectedIds = $(CONFIG.selectors.selectedCategories).val();
                const action = $('select[name="bulk_action"]').val();
                
                if (!this.validateBulkAction(selectedIds, action)) {
                    e.preventDefault();
                    return false;
                }
                
                if (!this.confirmBulkAction(selectedIds, action)) {
                    e.preventDefault();
                    return false;
                }
            });
        }

        validateBulkAction(selectedIds, action) {
            if (!selectedIds || !action) {
                this.showAlert('Please select categories and an action.', 'warning');
                return false;
            }
            return true;
        }

        confirmBulkAction(selectedIds, action) {
            const count = selectedIds.split(',').length;
            const actionText = action === 'activate' ? 'activate' : 'deactivate';
            const message = `Are you sure you want to ${actionText} ${count} categor${count > 1 ? 'ies' : 'y'}?`;
            
            return confirm(message);
        }

        // ==================== DELETE FUNCTIONALITY ====================

        handleDelete() {
            $(document).on('click', CONFIG.selectors.deleteBtn, (e) => {
                e.preventDefault();
                
                const $btn = $(e.currentTarget);
                const categoryData = {
                    id: $btn.data('id'),
                    name: $btn.data('name'),
                    hasChildren: $btn.data('has-children'),
                    hasProducts: $btn.data('has-products')
                };
                
                this.showDeleteModal(categoryData);
            });
        }

        showDeleteModal(data) {
            // Set category name
            $('#deleteCategoryName').text(data.name);
            
            // Check for warnings
            const warnings = this.getDeleteWarnings(data);
            this.displayDeleteWarnings(warnings);
            
            // Set form action with category ID
            const deleteUrl = this.getDeleteUrl(data.id);
            $(CONFIG.selectors.deleteForm).attr('action', deleteUrl);
            
            // Show modal
            const modal = new bootstrap.Modal(document.querySelector(CONFIG.selectors.deleteModal));
            modal.show();
        }

        getDeleteWarnings(data) {
            const warnings = [];
            
            if (data.hasChildren > 0) {
                warnings.push(`This category has ${data.hasChildren} subcategor${data.hasChildren > 1 ? 'ies' : 'y'}`);
            }
            
            if (data.hasProducts > 0) {
                warnings.push(`This category has ${data.hasProducts} product${data.hasProducts > 1 ? 's' : ''}`);
            }
            
            return warnings;
        }

        displayDeleteWarnings(warnings) {
            const $warning = $('#deleteWarning');
            const $warningText = $('#deleteWarningText');
            const $submitBtn = $(CONFIG.selectors.deleteForm + ' button[type="submit"]');
            
            if (warnings.length > 0) {
                $warningText.html(warnings.join(' and ') + '. You need to delete/move them first.');
                $warning.removeClass('d-none');
                $submitBtn.prop('disabled', true);
            } else {
                $warning.addClass('d-none');
                $submitBtn.prop('disabled', false);
            }
        }

        getDeleteUrl(categoryId) {
            const baseUrl = window.location.origin;
            return `${baseUrl}/admin/categories/${categoryId}`;
        }

        // ==================== PAGINATION & FILTERING ====================

        handlePerPageChange() {
            $(CONFIG.selectors.perPageSelect).on('change', (e) => {
                const perPage = $(e.currentTarget).val();
                this.updateUrlParameter('view_perpage', perPage);
                this.updateUrlParameter('page', '1'); // Reset to first page
                window.location.href = window.location.href;
            });
        }

        updateUrlParameter(key, value) {
            const url = new URL(window.location.href);
            url.searchParams.set(key, value);
            window.history.replaceState({}, '', url);
        }

        // ==================== KEYBOARD SHORTCUTS ====================

        setupKeyboardShortcuts() {
            // Ctrl/Cmd + F: Focus search
            $(document).on('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                    e.preventDefault();
                    this.focusSearch();
                }
            });

            // Escape: Clear search
            $(CONFIG.selectors.searchInput).on('keydown', (e) => {
                if (e.key === 'Escape') {
                    $(e.currentTarget).val('').focus();
                }
            });

            // Ctrl/Cmd + A: Select all (in table context)
            $(document).on('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key === 'a' && e.target.tagName !== 'INPUT') {
                    const $checkboxes = $(CONFIG.selectors.categoryCheckbox);
                    if ($checkboxes.length > 0) {
                        e.preventDefault();
                        this.toggleAllCheckboxes(true);
                    }
                }
            });
        }

        focusSearch() {
            $(CONFIG.selectors.searchInput).focus().select();
        }

        // ==================== UI ENHANCEMENTS ====================

        handleRowHover() {
            $('table tbody tr').hover(
                function() {
                    if (!$(this).find('td').attr('colspan')) {
                        $(this).css('background-color', '#f8f9fa');
                    }
                },
                function() {
                    $(this).css('background-color', '');
                }
            );
        }

        autoHideAlerts() {
            setTimeout(() => {
                $(CONFIG.selectors.alerts).fadeOut(CONFIG.animation.fadeSpeed, function() {
                    $(this).remove();
                });
            }, CONFIG.autoHideAlerts);
        }

        showAlert(message, type = 'info') {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            $('.container-fluid').prepend(alertHtml);
            
            setTimeout(() => {
                $('.alert').first().fadeOut(CONFIG.animation.fadeSpeed, function() {
                    $(this).remove();
                });
            }, CONFIG.autoHideAlerts);
        }

        // ==================== UTILITY METHODS ====================

        debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
    }

    // ==================== INITIALIZE ====================

    $(document).ready(function() {
        new CategoryManager();
        
        // Log initialization (remove in production)
        console.log('Category Manager initialized successfully');
    });

    // ==================== ADDITIONAL UTILITIES ====================

    // Export for external use if needed
    window.CategoryManager = CategoryManager;

})(jQuery);

// ==================== STANDALONE FUNCTIONS ====================

/**
 * Refresh category table via AJAX (if needed)
 */
function refreshCategoryTable() {
    // Implement AJAX table refresh if needed
    window.location.reload();
}

/**
 * Quick category status toggle
 */
function toggleCategoryStatus(categoryId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    
    $.ajax({
        url: `/admin/categories/${categoryId}/toggle-status`,
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            status: newStatus
        },
        success: function(response) {
            if (response.success) {
                window.location.reload();
            }
        },
        error: function(xhr) {
            alert('Error updating category status');
        }
    });
}

/**
 * Export categories to CSV (optional feature)
 */
function exportCategories() {
    window.location.href = '/admin/categories/export';
}
</script>
@endpush