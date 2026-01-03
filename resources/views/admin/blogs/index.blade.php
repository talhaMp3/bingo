@extends('admin.layouts.app')
@section('page_title', 'Manage Blogs')

@section('content')

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="text-dark mb-1">Manage Blogs</h4>
                <p class="text-muted mb-0">Create and manage your blog posts</p>
            </div>
            <div>
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add New Blog
                </a>
            </div>
        </div>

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

        <!-- Filters Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.blogs.index') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="Search blogs..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="author" class="form-select">
                                <option value="">All Authors</option>
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" {{ request('author') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-funnel me-1"></i>Filter
                                </button>
                                <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Clear
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Blogs Table Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-newspaper me-2"></i>Blog Posts
                    <span class="badge bg-primary ms-2">{{ $blogs->total() }}</span>
                </h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="bulkAction" style="width: auto;">
                        <option value="">Bulk Actions</option>
                        <option value="publish">Publish</option>
                        <option value="unpublish">Unpublish</option>
                        <option value="delete">Delete</option>
                    </select>
                    <button type="button" class="btn btn-sm btn-primary" onclick="applyBulkAction()">Apply</button>
                </div>
            </div>
            <div class="card-body p-0">
                @if($blogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                    </th>
                                    <th style="width: 80px;">Image</th>
                                    <th>Title</th>
                                    <th style="width: 150px;">Category</th>
                                    <th style="width: 120px;">Author</th>
                                    <th style="width: 120px;">Published</th>
                                    <th style="width: 100px;">Status</th>
                                    <th style="width: 150px;" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($blogs as $blog)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input blog-checkbox" value="{{ $blog->id }}">
                                        </td>
                                        <td>
                                            @if($blog->banner_image)
                                                <img src="{{ asset('storage/blog/' . $blog->banner_image) }}" 
                                                     alt="{{ $blog->title }}" 
                                                     class="img-thumbnail"
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="text-dark fw-semibold text-decoration-none">
                                                    {{ Str::limit($blog->title, 50) }}
                                                </a>
                                                <div class="small text-muted">{{ $blog->slug }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($blog->category)
                                                <span class="badge bg-info">{{ $blog->category }}</span>
                                            @endif
                                            @if($blog->sub_category)
                                                <span class="badge bg-light text-dark">{{ $blog->sub_category }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($blog->author)
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-person-circle me-1"></i>
                                                    <small>{{ $blog->author->name }}</small>
                                                </div>
                                            @else
                                                <span class="text-muted small">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($blog->published_at)
                                                <small>{{ \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') }}</small>
                                            @else
                                                <span class="text-muted small">Not published</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($blog->is_published)
                                                <span class="badge bg-success">Published</span>
                                            @else
                                                <span class="badge bg-secondary">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" 
                                                   class="btn btn-outline-primary" 
                                                   title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-danger" 
                                                        onclick="deleteBlog({{ $blog->id }})"
                                                        title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-outline-info" 
                                                        onclick="togglePublish({{ $blog->id }}, {{ $blog->is_published }})"
                                                        title="{{ $blog->is_published ? 'Unpublish' : 'Publish' }}">
                                                    <i class="bi bi-{{ $blog->is_published ? 'eye-slash' : 'eye' }}"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                Showing {{ $blogs->firstItem() }} to {{ $blogs->lastItem() }} of {{ $blogs->total() }} entries
                            </div>
                            <div>
                                {{ $blogs->links() }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h5 class="mt-3 text-muted">No blogs found</h5>
                        <p class="text-muted">Create your first blog post to get started</p>
                        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i>Add New Blog
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
    .table > :not(caption) > * > * {
        padding: 0.75rem 0.5rem;
    }
    
    .img-thumbnail {
        border-radius: 0.375rem;
    }
    
    .badge {
        font-weight: 500;
    }
    
    .btn-group-sm > .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>

<script>
// Select all checkboxes
document.getElementById('selectAll')?.addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.blog-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
});

// Apply bulk actions
function applyBulkAction() {
    const action = document.getElementById('bulkAction').value;
    const selected = Array.from(document.querySelectorAll('.blog-checkbox:checked')).map(cb => cb.value);
    
    if (!action) {
        alert('Please select an action');
        return;
    }
    
    if (selected.length === 0) {
        alert('Please select at least one blog');
        return;
    }
    
    if (action === 'delete') {
        if (!confirm(`Are you sure you want to delete ${selected.length} blog(s)?`)) {
            return;
        }
    }
    
    // Send bulk action request
    fetch('{{ route("admin.blogs.bulk-action") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ action, ids: selected })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Action failed');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

// Delete single blog
function deleteBlog(id) {
    if (confirm('Are you sure you want to delete this blog? This action cannot be undone.')) {
        const form = document.getElementById('deleteForm');
        form.action = `/admin/blogs/${id}`;
        form.submit();
    }
}

// Toggle publish status
function togglePublish(id, currentStatus) {
    const action = currentStatus ? 'unpublish' : 'publish';
    const message = currentStatus ? 'unpublish' : 'publish';
    
    if (confirm(`Are you sure you want to ${message} this blog?`)) {
        fetch(`/admin/blogs/${id}/toggle-publish`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Action failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }
}

// Auto-hide alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>

@endsection