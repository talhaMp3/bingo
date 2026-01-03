@extends('admin.layouts.app')
@section('page_title', isset($slide) ? 'Edit Hero Slide' : 'Add Hero Slide')

@section('content')



<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid p-4">
         <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="text-dark mb-1">{{isset($slide) ? 'Edit Hero Slide' : 'Add Hero Slide'}}</h4>
            <p class="text-muted mb-0">Manage your hero slides</p>
        </div>
        <div>
            <a href="{{ route('admin.hero-section.index') }}" class="btn btn-dark">
                <i class="bi bi-arrow-left me-2"></i>Back to Hero Slides
            </a>
        </div>
    </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Error Messages -->
                @if($errors->any())
                    <div class="error-message">
                        <strong><i class="bi bi-exclamation-triangle me-2"></i>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Success Message -->
                @if(session('success'))
                    <div class="success-message">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                <!-- Page Header -->
                <div class="mb-4">
                    <h4 class="text-dark mb-1">
                        {{ isset($slide) ? 'Edit' : 'Add New' }} Hero Slide
                        @if(isset($slide))
                            <span class="badge bg-primary">ID: {{ $slide->id }}</span>
                        @endif
                    </h4>
                    <p class="text-muted mb-0">Fill in the details below to {{ isset($slide) ? 'update the' : 'create a new' }} hero slide</p>
                </div>

                <!-- Hero Slide Form -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-images me-2"></i>Slide Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" 
                              action="{{ isset($slide) ? route('admin.hero-section.update', $slide->id) : route('admin.hero-section.store') }}" 
                              enctype="multipart/form-data" 
                              id="slideForm" 
                              novalidate>
                            @csrf
                            @if(isset($slide))
                                @method('PUT')
                            @endif

                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-8">
                                    <!-- Slide Title -->
                                    <div class="mb-4">
                                        <label for="slideTitle" class="form-label fw-semibold">
                                            Title <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                            name="title"
                                            id="slideTitle"
                                            class="form-control @error('title') is-invalid @enderror"
                                            placeholder="Enter slide title"
                                            value="{{ old('title', $slide->title ?? '') }}"
                                            maxlength="255"
                                            required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Enter the main title for this slide (max 255 characters)</div>
                                        <div class="char-counter" id="titleCounter">0/255</div>
                                    </div>

                                    <!-- Slide Subtitle -->
                                    <div class="mb-4">
                                        <label for="slideSubtitle" class="form-label fw-semibold">Subtitle</label>
                                        <textarea name="subtitle"
                                            id="slideSubtitle"
                                            class="form-control @error('subtitle') is-invalid @enderror"
                                            rows="3"
                                            placeholder="Enter slide subtitle">{{ old('subtitle', $slide->subtitle ?? '') }}</textarea>
                                        @error('subtitle')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Provide a descriptive subtitle for this slide</div>
                                    </div>

                                    <!-- Button 1 Settings -->
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label for="btn1Text" class="form-label fw-semibold">Button 1 Text</label>
                                            <input type="text"
                                                name="btn1_text"
                                                id="btn1Text"
                                                class="form-control @error('btn1_text') is-invalid @enderror"
                                                placeholder="e.g., Shop Bikes"
                                                value="{{ old('btn1_text', $slide->btn1_text ?? '') }}"
                                                maxlength="100">
                                            @error('btn1_text')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Primary button text (max 100 characters)</div>
                                            <div class="char-counter" id="btn1Counter">0/100</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="btn1Link" class="form-label fw-semibold">Button 1 Link</label>
                                            <input type="text"
                                                name="btn1_link"
                                                id="btn1Link"
                                                class="form-control @error('btn1_link') is-invalid @enderror"
                                                placeholder="e.g., /shop"
                                                value="{{ old('btn1_link', $slide->btn1_link ?? '') }}"
                                                maxlength="255">
                                            @error('btn1_link')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">URL or page path</div>
                                        </div>
                                    </div>

                                    <!-- Button 2 Settings -->
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label for="btn2Text" class="form-label fw-semibold">Button 2 Text</label>
                                            <input type="text"
                                                name="btn2_text"
                                                id="btn2Text"
                                                class="form-control @error('btn2_text') is-invalid @enderror"
                                                placeholder="e.g., Learn More"
                                                value="{{ old('btn2_text', $slide->btn2_text ?? '') }}"
                                                maxlength="100">
                                            @error('btn2_text')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Secondary button text (max 100 characters)</div>
                                            <div class="char-counter" id="btn2Counter">0/100</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="btn2Link" class="form-label fw-semibold">Button 2 Link</label>
                                            <input type="text"
                                                name="btn2_link"
                                                id="btn2Link"
                                                class="form-control @error('btn2_link') is-invalid @enderror"
                                                placeholder="e.g., /about"
                                                value="{{ old('btn2_link', $slide->btn2_link ?? '') }}"
                                                maxlength="255">
                                            @error('btn2_link')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">URL or page path</div>
                                        </div>
                                    </div>

                                    <!-- Badge and Price -->
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label for="badgeText" class="form-label fw-semibold">Badge Text</label>
                                            <input type="text"
                                                name="badge_text"
                                                id="badgeText"
                                                class="form-control @error('badge_text') is-invalid @enderror"
                                                placeholder="e.g., NEW"
                                                value="{{ old('badge_text', $slide->badge_text ?? '') }}"
                                                maxlength="50">
                                            @error('badge_text')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Badge label (max 50 characters)</div>
                                            <div class="char-counter" id="badgeCounter">0/50</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="priceText" class="form-label fw-semibold">Price Text</label>
                                            <input type="text"
                                                name="price_text"
                                                id="priceText"
                                                class="form-control @error('price_text') is-invalid @enderror"
                                                placeholder="e.g., ₹15,999"
                                                value="{{ old('price_text', $slide->price_text ?? '') }}"
                                                maxlength="50">
                                            @error('price_text')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Price display text (max 50 characters)</div>
                                            <div class="char-counter" id="priceCounter">0/50</div>
                                        </div>
                                    </div>

                                    <!-- Sort Order and Status -->
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label for="sortOrder" class="form-label fw-semibold">Sort Order</label>
                                            <input type="number"
                                                name="sort_order"
                                                id="sortOrder"
                                                class="form-control @error('sort_order') is-invalid @enderror"
                                                placeholder="0"
                                                value="{{ old('sort_order', $slide->sort_order ?? 0) }}"
                                                min="0">
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Display order (lower numbers appear first)</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="slideStatus" class="form-label fw-semibold">
                                                Status <span class="text-danger">*</span>
                                            </label>
                                            <select name="status" 
                                                    id="slideStatus" 
                                                    class="form-select @error('status') is-invalid @enderror" 
                                                    required>
                                                <option value="">Select status</option>
                                                <option value="active" {{ old('status', $slide->status ?? 'active') == 'active' ? 'selected' : '' }}>
                                                    Active
                                                </option>
                                                <option value="inactive" {{ old('status', $slide->status ?? '') == 'inactive' ? 'selected' : '' }}>
                                                    Inactive
                                                </option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Active slides will be visible on the homepage</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-4">
                                    <!-- Slide Image -->
                                    <div class="mb-4">
                                        <label for="slideImage" class="form-label fw-semibold">
                                            Slide Image
                                            @if(!isset($slide))
                                                <span class="text-danger">*</span>
                                            @else
                                                <span class="text-muted small">(Optional - leave empty to keep current)</span>
                                            @endif
                                        </label>
                                        <input type="file"
                                            class="form-control @error('image') is-invalid @enderror"
                                            name="image"
                                            id="slideImage"
                                            accept="image/jpeg,image/png,image/gif,image/webp"
                                            {{ !isset($slide) ? 'required' : '' }}>
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Upload an image (JPEG, PNG, GIF, WebP - max 5MB)</div>

                                        <!-- Current Image Preview -->
                                        @if(isset($slide) && $slide->image)
                                            <div class="mt-3">
                                                <label class="form-label small text-muted">Current Image:</label>
                                                <div>
                                                    <img src="{{ asset('assets/uploads/hero_slide/' . $slide->image) }}"
                                                        alt="Current slide image"
                                                        class="preview-image"
                                                        id="currentImage">
                                                </div>
                                                <div class="form-text text-muted">
                                                    <i class="bi bi-info-circle"></i> Upload a new image to replace this one
                                                </div>
                                            </div>
                                        @endif

                                        <!-- New Image Preview -->
                                        <div id="imagePreview" class="mt-3" style="display: none;">
                                            <label class="form-label small text-success">New Image Preview:</label>
                                            <div>
                                                <img id="previewImg" src="" alt="Image preview" class="preview-image">
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearImagePreview()">
                                                <i class="bi bi-x-circle"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <div>
                                    <a href="{{ route('admin.hero-section.index') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-circle me-2"></i>Cancel
                                    </a>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-primary me-2" onclick="previewSlide()">
                                        <i class="bi bi-eye me-2"></i>Preview
                                    </button>
                                    <button type="submit" name="submit" class="btn btn-primary">
                                        <i class="bi bi-{{ isset($slide) ? 'arrow-repeat' : 'check-circle' }} me-2"></i>
                                        {{ isset($slide) ? 'Update' : 'Save' }} Slide
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="card mt-4">
                    <div class="card-header bg-white">
                        <h6 class="mb-0 text-dark">
                            <i class="bi bi-info-circle me-2"></i>Help & Tips
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-semibold">Slide Guidelines:</h6>
                                <ul class="text-muted mb-0">
                                    <li>Use high-quality images that represent your brand</li>
                                    <li>Keep titles short and impactful</li>
                                    <li>Use clear call-to-action button text</li>
                                    <li>Sort order determines the display sequence</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-semibold">Image Best Practices:</h6>
                                <ul class="text-muted mb-0">
                                    <li>Recommended size: 1920x800 pixels</li>
                                    <li>Use WebP format for better performance</li>
                                    <li>Ensure text is readable on the image</li>
                                    <li>Optimize images before uploading</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-eye me-2"></i>Slide Preview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <!-- Preview content will be inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<style>
    .error-message {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .success-message {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .preview-image {
        max-width: 200px;
        max-height: 200px;
        object-fit: cover;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-top: 10px;
    }

    .char-counter {
        font-size: 0.875rem;
        color: #6c757d;
        text-align: right;
    }

    .char-counter.warning {
        color: #fd7e14;
    }

    .char-counter.danger {
        color: #dc3545;
    }

    .top-navbar {
        box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        z-index: 1020;
    }

    .main-content {
        margin-top: 20px;
    }
</style>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Character counters
        const counters = [
            { input: 'slideTitle', counter: 'titleCounter', max: 255 },
            { input: 'btn1Text', counter: 'btn1Counter', max: 100 },
            { input: 'btn2Text', counter: 'btn2Counter', max: 100 },
            { input: 'badgeText', counter: 'badgeCounter', max: 50 },
            { input: 'priceText', counter: 'priceCounter', max: 50 }
        ];

        counters.forEach(item => {
            const input = document.getElementById(item.input);
            const counter = document.getElementById(item.counter);

            if (input && counter) {
                function updateCounter() {
                    const length = input.value.length;
                    counter.textContent = `${length}/${item.max}`;

                    // Color coding
                    counter.className = 'char-counter';
                    if (length > item.max * 0.8) {
                        counter.classList.add('warning');
                    }
                    if (length > item.max * 0.95) {
                        counter.classList.add('danger');
                    }
                }

                input.addEventListener('input', updateCounter);
                updateCounter(); // Initialize
            }
        });

        // Image preview
        const imageInput = document.getElementById('slideImage');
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
previewDiv.style.display = 'block';                    // Hide current image if exists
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
    }    // Form validation
    const form = document.getElementById('slideForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const slideTitle = document.getElementById('slideTitle');
            const slideStatus = document.getElementById('slideStatus');
            const slideImage = document.getElementById('slideImage');            // Remove previous validation classes
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });            // Validate required fields
            if (!slideTitle.value.trim()) {
                slideTitle.classList.add('is-invalid');
                isValid = false;
            }            if (!slideStatus.value) {
                slideStatus.classList.add('is-invalid');
                isValid = false;
            }            // Check image only for new slides
            @if(!isset($slide))
                if (!slideImage.files.length) {
                    slideImage.classList.add('is-invalid');
                    isValid = false;
                }
            @endif            if (!isValid) {
                e.preventDefault();
                alert('Please fix the highlighted fields before submitting.');
                // Scroll to first error
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
            }
        });
    }
});// Clear image preview function
function clearImagePreview() {
    const imageInput = document.getElementById('slideImage');
    const previewDiv = document.getElementById('imagePreview');
    const currentImage = document.getElementById('currentImage');    if (imageInput) {
        imageInput.value = '';
    }
    if (previewDiv) {
        previewDiv.style.display = 'none';
    }
    if (currentImage) {
        currentImage.style.opacity = '1';
    }
}// Preview function
function previewSlide() {
    const title = document.getElementById('slideTitle').value;
    const subtitle = document.getElementById('slideSubtitle').value;
    const btn1Text = document.getElementById('btn1Text').value;
    const btn2Text = document.getElementById('btn2Text').value;
    const badgeText = document.getElementById('badgeText').value;
    const priceText = document.getElementById('priceText').value;
    const status = document.getElementById('slideStatus').value;
    const sortOrder = document.getElementById('sortOrder').value;    if (!title.trim()) {
        alert('Please enter a slide title first.');
        document.getElementById('slideTitle').focus();
        return;
    }    const previewContent = `
        <div class="slide-preview">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h3 class="mb-2">${escapeHtml(title)}</h3>
                    ${subtitle ? `<p class="text-muted mb-0">${escapeHtml(subtitle)}</p>` : ''}
                </div>
                <div class="text-end">
                    <span class="badge ${status === 'active' ? 'bg-success' : 'bg-secondary'} mb-2">${status}</span>
                    ${badgeText ? `<br><span class="badge bg-primary">${escapeHtml(badgeText)}</span>` : ''}
                </div>
            </div>            ${priceText ? `
                <div class="alert alert-info mb-3">
                    <i class="bi bi-tag-fill me-2"></i>
                    <strong>Price:</strong> ${escapeHtml(priceText)}
                </div>
            ` : ''}            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong><i class="bi bi-sort-numeric-down me-2"></i>Sort Order:</strong> ${sortOrder || '0'}</p>
                    <p class="mb-0 text-muted small">Lower numbers appear first in the slideshow</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong><i class="bi bi-toggle-on me-2"></i>Status:</strong> 
                        <span class="${status === 'active' ? 'text-success' : 'text-secondary'}">${status === 'active' ? 'Will be visible' : 'Hidden from public'}</span>
                    </p>
                </div>
            </div>            ${btn1Text || btn2Text ? `
                <hr class="my-3">
                <h6 class="mb-2"><i class="bi bi-mouse-fill me-2"></i>Call-to-Action Buttons:</h6>
                <div class="d-flex gap-2 flex-wrap">
                    ${btn1Text ? `
                        <button class="btn btn-primary" disabled>
                            ${escapeHtml(btn1Text)}
                            ${document.getElementById('btn1Link').value ? `<i class="bi bi-arrow-right ms-1"></i>` : ''}
                        </button>
                        ${document.getElementById('btn1Link').value ? `
                            <div class="text-muted small">→ ${escapeHtml(document.getElementById('btn1Link').value)}</div>
                        ` : ''}
                    ` : ''}
                    ${btn2Text ? `
                        <button class="btn btn-outline-secondary" disabled>
                            ${escapeHtml(btn2Text)}
                            ${document.getElementById('btn2Link').value ? `<i class="bi bi-arrow-right ms-1"></i>` : ''}
                        </button>
                        ${document.getElementById('btn2Link').value ? `
                            <div class="text-muted small">→ ${escapeHtml(document.getElementById('btn2Link').value)}</div>
                        ` : ''}
                    ` : ''}
                </div>
            ` : ''}            <div class="mt-4 p-3 bg-light rounded border">
                <h6 class="mb-2"><i class="bi bi-info-circle me-2"></i>Preview Information</h6>
                <ul class="mb-0 small text-muted">
                    <li>This is a text-only preview showing slide content structure</li>
                    <li>The actual slide will include the uploaded image as background</li>
                    <li>Text positioning and styling may differ on the live website</li>
                    <li>Test the live preview after saving to see the final result</li>
                </ul>
            </div>
        </div>
    `;    document.getElementById('previewContent').innerHTML = previewContent;
    new bootstrap.Modal(document.getElementById('previewModal')).show();
}// Escape HTML to prevent XSS in preview
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}// Auto-hide success/error messages after 5 seconds
setTimeout(function() {
    const successMsg = document.querySelector('.success-message');
    const errorMsg = document.querySelector('.error-message');    if (successMsg) {
        successMsg.style.transition = 'opacity 0.5s';
        successMsg.style.opacity = '0';
        setTimeout(() => successMsg.remove(), 500);
    }    if (errorMsg) {
        errorMsg.style.transition = 'opacity 0.5s';
        errorMsg.style.opacity = '0.7';
    }
}, 5000);// Confirm before leaving page with unsaved changes
let formChanged = false;
const formInputs = document.querySelectorAll('#slideForm input, #slideForm textarea, #slideForm select');formInputs.forEach(input => {
    input.addEventListener('change', () => {
        formChanged = true;
    });
});window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});// Reset formChanged when form is submitted
document.getElementById('slideForm')?.addEventListener('submit', function() {
    formChanged = false;
});
</script>

@endsection