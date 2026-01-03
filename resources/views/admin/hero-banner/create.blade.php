@extends('admin.layouts.app')
@section('page_title', isset($banner) ? 'Edit Hero Banner' : 'Add Hero Banner')

@section('content')
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.hero-banners.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i> Back to Banners
            </a>
            <h5 class="mb-0 text-dark">{{ isset($banner) ? 'Edit Hero Banner' : 'Add New Hero Banner' }}</h5>
        </div>
        <div class="d-flex align-items-center">
            <span class="text-muted me-3">Welcome, Admin</span>
            <i class="bi bi-person-circle fs-4 text-secondary"></i>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid p-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" 
              action="{{ isset($banner) ? route('admin.hero-banners.update', $banner->id) : route('admin.hero-banners.store') }}" 
              enctype="multipart/form-data">
            @csrf
            @if(isset($banner))
                @method('PUT')
            @endif

            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0 text-dark">
                                <i class="bi bi-image me-2"></i>Banner Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Banner Image -->
                            <div class="mb-3">
                                <label for="image" class="form-label">
                                    Banner Image {{ !isset($banner) ? '*' : '' }}
                                </label>
                                <input type="file" 
                                       class="form-control @error('image') is-invalid @enderror" 
                                       id="image" 
                                       name="image"
                                       accept="image/*"
                                       {{ !isset($banner) ? 'required' : '' }}>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload an image (JPEG, PNG, GIF, WebP - max 5MB)</div>
                                
                                @if(isset($banner) && $banner->image)
                                    <div class="mt-3">
                                        <label class="form-label small text-muted">Current Image:</label>
                                        <div>
                                            <img src="{{ asset('assets/uploads/banners/' . $banner->image) }}" 
                                                 alt="Current Banner" 
                                                 class="preview-image"
                                                 id="currentImage"
                                                 style="max-height: 120px; border-radius: 4px;">
                                        </div>
                                    </div>
                                @endif

                                <!-- New Image Preview -->
                                <div id="imagePreview" class="mt-3" style="display: none;">
                                    <label class="form-label small text-success">New Image Preview:</label>
                                    <div>
                                        <img id="previewImg" src="" alt="Image preview" class="preview-image" style="max-height: 120px; border-radius: 4px;">
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearImagePreview()">
                                        <i class="bi bi-x-circle"></i> Remove
                                    </button>
                                </div>
                            </div>

                            <!-- Link -->
                            <div class="mb-3">
                                <label for="link" class="form-label">Link *</label>
                                <input type="text" 
                                       class="form-control @error('link') is-invalid @enderror" 
                                       id="link" 
                                       name="link"
                                       value="{{ old('link', $banner->link ?? '') }}"
                                       placeholder="e.g., /shop or https://example.com"
                                       required>
                                @error('link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Enter the URL where users will be redirected when clicking the banner</div>
                            </div>

                            <!-- Alt Text -->
                            <div class="mb-3">
                                <label for="alt_text" class="form-label">Alt Text</label>
                                <input type="text" 
                                       class="form-control @error('alt_text') is-invalid @enderror" 
                                       id="alt_text" 
                                       name="alt_text"
                                       value="{{ old('alt_text', $banner->alt_text ?? '') }}"
                                       placeholder="Descriptive text for the banner"
                                       maxlength="150">
                                @error('alt_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Alternative text for accessibility and SEO (max 150 characters)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Status -->
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0 text-dark">
                                <i class="bi bi-toggle-on me-2"></i>Publication Status *
                            </h5>
                        </div>
                        <div class="card-body">
                            <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                <option value="active" {{ old('status', $banner->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $banner->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text mt-2">Active banners will be visible on the homepage</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-dark btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>{{ isset($banner) ? 'Update' : 'Create' }}
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Form
                                </button>
                                <a href="{{ route('admin.hero-banners.index') }}" class="btn btn-outline-danger">
                                    <i class="bi bi-x-circle me-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Help Section -->
                    <div class="card mt-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 text-dark">
                                <i class="bi bi-info-circle me-2"></i>Tips
                            </h6>
                        </div>
                        <div class="card-body">
                            <ul class="mb-0 small text-muted">
                                <li>Recommended size: 1920x600 pixels</li>
                                <li>Use high-quality images</li>
                                <li>Optimize images before uploading</li>
                                <li>Add descriptive alt text for SEO</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<style>
    .top-navbar {
        box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        z-index: 1020;
    }

    .main-content {
        margin-top: 20px;
    }

    .preview-image {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Image preview
        const imageInput = document.getElementById('image');
        const previewDiv = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const currentImage = document.getElementById('currentImage');

        if (imageInput && previewDiv && previewImg) {
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Image size must be less than 5MB');
                        imageInput.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewDiv.style.display = 'block';

                        // Hide current image if exists
                        if (currentImage) {
                            currentImage.style.opacity = '0.5';
                        }
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewDiv.style.display = 'none';
                    if (currentImage) {
                        currentImage.style.opacity = '1';
                    }
                }
            });
        }
    });

    // Clear image preview function
    function clearImagePreview() {
        const imageInput = document.getElementById('image');
        const previewDiv = document.getElementById('imagePreview');
        const currentImage = document.getElementById('currentImage');

        if (imageInput) {
            imageInput.value = '';
        }
        if (previewDiv) {
            previewDiv.style.display = 'none';
        }
        if (currentImage) {
            currentImage.style.opacity = '1';
        }
    }

    // Auto-hide messages after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>

@endsection