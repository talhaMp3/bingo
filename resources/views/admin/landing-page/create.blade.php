@extends('admin.layouts.app')
@section('page_title', isset($landingPage) ? 'Edit Landing Page' : 'Add New Landing Page')

@section('content')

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
              action="{{ isset($landingPage) ? route('admin.landing-page.update', $landingPage->id) : route('admin.landing-page.store') }}" 
              enctype="multipart/form-data">
            @csrf
            @if(isset($landingPage))
                @method('PUT')
            @endif

            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0 text-dark"><i class="bi bi-info-circle me-2"></i>Landing Page Content</h5>
                        </div>
                        <div class="card-body">

                            <!-- Banner Image -->
                            <div class="mb-3">
                                <label class="form-label">Banner Image {{ !isset($landingPage) ? '*' : '' }}</label>
                                <input type="file" 
                                       class="form-control @error('banner_image') is-invalid @enderror" 
                                       name="banner_image" 
                                       accept="image/*"
                                       {{ !isset($landingPage) ? 'required' : '' }}>
                                @error('banner_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if(isset($landingPage) && $landingPage->banner_image)
                                    <img src="{{  asset('storage/landing/' .$landingPage->banner_image) }}" 
                                         class="mt-2" style="max-height:120px;">
                                @endif
                            </div>

                            <!-- Circle Image -->
                            <div class="mb-3">
                                <label class="form-label">Circle Image</label>
                                <input type="file" 
                                       class="form-control @error('circle_image') is-invalid @enderror" 
                                       name="circle_image" 
                                       accept="image/*">
                                @error('circle_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if(isset($landingPage) && $landingPage->circle_image)
                                    <img src="{{ asset('storage/landing/' . $landingPage->circle_image) }}" 
                                         class="mt-2" style="max-height:120px;">
                                @endif
                            </div>

                            <!-- Heading -->
                            <div class="mb-3">
                                <label class="form-label">Heading *</label>
                                <textarea name="heading" 
                                          class="form-control @error('heading') is-invalid @enderror" 
                                          rows="3" 
                                          required>{{ old('heading', $landingPage->heading ?? '') }}</textarea>
                                @error('heading')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          rows="4">{{ old('description', $landingPage->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Button Fields -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Primary Button Text</label>
                                    <input type="text" 
                                           class="form-control @error('primary_btn_text') is-invalid @enderror" 
                                           name="primary_btn_text" 
                                           value="{{ old('primary_btn_text', $landingPage->primary_btn_text ?? '') }}">
                                    @error('primary_btn_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Primary Button Link</label>
                                    <input type="text" 
                                           class="form-control @error('primary_btn_link') is-invalid @enderror" 
                                           name="primary_btn_link" 
                                           value="{{ old('primary_btn_link', $landingPage->primary_btn_link ?? '') }}">
                                    @error('primary_btn_link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Secondary Button Text</label>
                                    <input type="text" 
                                           class="form-control @error('secondary_btn_text') is-invalid @enderror" 
                                           name="secondary_btn_text" 
                                           value="{{ old('secondary_btn_text', $landingPage->secondary_btn_text ?? '') }}">
                                    @error('secondary_btn_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Secondary Button Link</label>
                                    <input type="text" 
                                           class="form-control @error('secondary_btn_link') is-invalid @enderror" 
                                           name="secondary_btn_link" 
                                           value="{{ old('secondary_btn_link', $landingPage->secondary_btn_link ?? '') }}">
                                    @error('secondary_btn_link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Features Repeater -->
                            <div class="mb-3">
                                <label class="form-label">Features</label>
                                <div id="features-repeater">
                                    @php
                                        $featuresArr = isset($landingPage) ? $landingPage->features_array : [];
                                    @endphp

                                    @if(!empty($featuresArr))
                                        @foreach($featuresArr as $index => $feat)
                                            <div class="feature-item border rounded p-3 mb-3">
                                                <div class="row g-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label small">Feature Image</label>
                                                        <input type="file" 
                                                               name="feature_images[{{ $index }}]"
                                                               class="form-control" 
                                                               accept="image/*">
                                                        @if(!empty($feat['icon']))
                                                            <img src="{{ asset('storage/landing/' . $feat['icon']) }}"
                                                                class="mt-2" style="max-height:60px;">
                                                            <input type="hidden" 
                                                                   name="features[{{ $index }}][icon]"
                                                                   value="{{ $feat['icon'] }}">
                                                        @else
                                                            <input type="hidden" 
                                                                   name="features[{{ $index }}][icon]" 
                                                                   value="">
                                                        @endif
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label small">Feature Text</label>
                                                        <input type="text" 
                                                               name="features[{{ $index }}][text]"
                                                               class="form-control"
                                                               placeholder="Feature description"
                                                               value="{{ $feat['text'] ?? '' }}">
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-danger btn-sm mt-2 remove-feature">
                                                    <i class="bi bi-trash"></i> Remove Feature
                                                </button>
                                            </div>
                                        @endforeach
                                    @else
                                        <!-- Default empty row -->
                                        <div class="feature-item border rounded p-3 mb-3">
                                            <div class="row g-2">
                                                <div class="col-md-6">
                                                    <label class="form-label small">Feature Image</label>
                                                    <input type="file" 
                                                           name="feature_images[0]" 
                                                           class="form-control" 
                                                           accept="image/*">
                                                    <input type="hidden" 
                                                           name="features[0][icon]" 
                                                           value="">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small">Feature Text</label>
                                                    <input type="text" 
                                                           name="features[0][text]" 
                                                           class="form-control" 
                                                           placeholder="Feature description">
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-feature">
                                                <i class="bi bi-trash"></i> Remove Feature
                                            </button>
                                        </div>
                                    @endif
                                </div>

                                <button type="button" class="btn btn-outline-primary mt-2" id="add-feature">
                                    <i class="bi bi-plus-circle"></i> Add Feature
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Status Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0 text-dark"><i class="bi bi-toggle-on me-2"></i>Status</h5>
                        </div>
                        <div class="card-body">
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" {{ old('status', $landingPage->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $landingPage->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Action Buttons Card -->
                    <div class="card">
                        <div class="card-body d-grid gap-2">
                            <button type="submit" class="btn btn-dark btn-lg">
                                <i class="bi bi-check-circle me-2"></i>{{ isset($landingPage) ? 'Update' : 'Create' }}
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise me-2"></i>Reset Form
                            </button>
                            <a href="{{ route('admin.landing-page.index') }}" class="btn btn-outline-danger">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let featureRepeater = document.getElementById("features-repeater");
        let addBtn = document.getElementById("add-feature");

        // Add new feature row
        addBtn.addEventListener("click", function() {
            let index = featureRepeater.querySelectorAll(".feature-item").length;
            let newItem = document.createElement("div");
            newItem.classList.add("feature-item", "border", "rounded", "p-3", "mb-3");
            newItem.innerHTML = `
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label small">Feature Image</label>
                    <input type="file" name="feature_images[${index}]" class="form-control" accept="image/*">
                    <input type="hidden" name="features[${index}][icon]" value="">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Feature Text</label>
                    <input type="text" name="features[${index}][text]" class="form-control" placeholder="Feature description">
                </div>
            </div>
            <button type="button" class="btn btn-danger btn-sm mt-2 remove-feature">
                <i class="bi bi-trash"></i> Remove Feature
            </button>
        `;
            featureRepeater.appendChild(newItem);
        });

        // Remove feature row
        featureRepeater.addEventListener("click", function(e) {
            if (e.target.closest(".remove-feature")) {
                e.target.closest(".feature-item").remove();
                // Re-index remaining features
                reindexFeatures();
            }
        });

        // Re-index feature items after removal
        function reindexFeatures() {
            let features = featureRepeater.querySelectorAll(".feature-item");
            features.forEach((item, index) => {
                // Update file input name
                let fileInput = item.querySelector('input[type="file"]');
                if (fileInput) {
                    fileInput.setAttribute('name', `feature_images[${index}]`);
                }

                // Update hidden input name
                let hiddenInput = item.querySelector('input[type="hidden"]');
                if (hiddenInput) {
                    hiddenInput.setAttribute('name', `features[${index}][icon]`);
                }

                // Update text input name
                let textInput = item.querySelector('input[type="text"]');
                if (textInput) {
                    textInput.setAttribute('name', `features[${index}][text]`);
                }
            });
        }

        // Image preview functionality
        featureRepeater.addEventListener("change", function(e) {
            if (e.target.type === "file" && e.target.files && e.target.files[0]) {
                let reader = new FileReader();
                reader.onload = function(event) {
                    // Remove existing preview
                    let existingPreview = e.target.parentElement.querySelector('.image-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }

                    // Add new preview
                    let preview = document.createElement('img');
                    preview.src = event.target.result;
                    preview.className = 'mt-2 image-preview';
                    preview.style.maxHeight = '60px';
                    preview.style.maxWidth = '100px';
                    preview.style.objectFit = 'cover';
                    preview.style.border = '1px solid #ddd';
                    preview.style.borderRadius = '4px';
                    e.target.parentElement.appendChild(preview);
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Banner image preview
        document.querySelector('input[name="banner_image"]')?.addEventListener('change', function(e) {
            previewMainImage(e, this);
        });

        // Circle image preview
        document.querySelector('input[name="circle_image"]')?.addEventListener('change', function(e) {
            previewMainImage(e, this);
        });

        function previewMainImage(e, input) {
            if (e.target.files && e.target.files[0]) {
                let reader = new FileReader();
                reader.onload = function(event) {
                    // Remove existing image
                    let existingImg = input.parentElement.querySelector('img');
                    if (existingImg) {
                        existingImg.src = event.target.result;
                    } else {
                        // Create new preview
                        let preview = document.createElement('img');
                        preview.src = event.target.result;
                        preview.className = 'mt-2';
                        preview.style.maxHeight = '120px';
                        input.parentElement.appendChild(preview);
                    }
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        }
    });
</script>
@endpush

@push('styles')
<style>
    .top-navbar {
        box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        z-index: 1020;
    }

    .main-content {
        margin-top: 20px;
    }

    .feature-item {
        background-color: #f8f9fa;
        transition: all 0.3s ease;
    }

    .feature-item:hover {
        background-color: #e9ecef;
        border-color: #adb5bd !important;
    }

    .image-preview {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .card {
        border: none;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        border-bottom: 1px solid #e9ecef;
    }
</style>
@endpush
@endsection