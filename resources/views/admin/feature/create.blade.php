@extends('admin.layouts.app')
@section('page_title', 'Add New CycleCity Item')

@section('content')
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.feature-section.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <h5 class="mb-0 text-dark">Add New CycleCity Item</h5>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid p-4">

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Validation Errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <form action="{{ route('admin.feature-section.store') }}" method="POST" enctype="multipart/form-data" id="itemForm">
                    @csrf

                    <!-- Basic Information Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 text-dark">
                                <i class="bi bi-info-circle me-2"></i>Basic Information
                            </h6>
                        </div>
                        <div class="card-body">
                            
                            <!-- Item Type -->
                            <div class="mb-3">
                                <label class="form-label">Item Type <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="feature" {{ old('type') == 'feature' ? 'selected' : '' }}>Feature Card (with icon)</option>
                                    <option value="center" {{ old('type') == 'center' ? 'selected' : '' }}>Center Image Block</option>
                                </select>
                                <div class="form-text">Feature cards display title, description, and icon. Center block displays a main image.</div>
                            </div>

                            <!-- Position -->
                            <div class="mb-3">
                                <label class="form-label">Column Position <span class="text-danger">*</span></label>
                                <select name="position" id="position" class="form-select" required>
                                    <option value="">Select Position</option>
                                    <option value="left" {{ old('position') == 'left' ? 'selected' : '' }}>Left Column</option>
                                    <option value="center" {{ old('position') == 'center' ? 'selected' : '' }}>Center Column</option>
                                    <option value="right" {{ old('position') == 'right' ? 'selected' : '' }}>Right Column</option>
                                </select>
                                <div class="form-text">Choose which column this item will appear in.</div>
                            </div>

                            <!-- Feature Card Fields (shown only for type=feature) -->
                            <div id="featureFields" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g., Wide Range of Bicycles">
                                    <div class="form-text">Enter the feature title.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="4" placeholder="Enter feature description...">{{ old('description') }}</textarea>
                                    <div class="form-text">Provide a brief description of this feature.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Feature Icon</label>
                                    <input type="file" name="icon" class="form-control" accept="image/*" id="iconInput">
                                    <div class="form-text">Upload an icon (PNG, JPG, SVG, WebP). Max size: 2MB.</div>
                                    <div class="mt-2" id="iconPreview"></div>
                                </div>
                            </div>

                            <!-- Center Image Fields (shown only for type=center) -->
                            <div id="centerFields" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label">Main Image</label>
                                    <input type="file" name="main_image" class="form-control" accept="image/*" id="mainImageInput">
                                    <div class="form-text">Upload the main feature image (PNG, JPG, WebP). Max size: 4MB.</div>
                                    <div class="mt-2" id="mainImagePreview"></div>
                                </div>
                            </div>

                            <!-- Active Status -->
                            <div class="mb-0">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Active (Display on website)
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Create Item
                                </button>
                                <a href="{{ route('admin.feature-section.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

            <!-- Help Sidebar -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-white">
                        <h6 class="mb-0 text-dark">
                            <i class="bi bi-lightbulb me-2"></i>Guidelines
                        </h6>
                    </div>
                    <div class="card-body">
                        <h6 class="text-primary">Feature Cards</h6>
                        <ul class="small mb-3">
                            <li>Display in left and right columns</li>
                            <li>Include title, description, and icon</li>
                            <li>Best for highlighting key features</li>
                            <li>Keep descriptions concise</li>
                        </ul>

                        <h6 class="text-success">Center Image Block</h6>
                        <ul class="small mb-3">
                            <li>Displays in the center column</li>
                            <li>Only one image block recommended</li>
                            <li>Use high-quality images</li>
                            <li>Ideal for product showcases</li>
                        </ul>

                        <h6 class="text-info">Image Recommendations</h6>
                        <ul class="small mb-0">
                            <li><strong>Icons:</strong> 100x100px, transparent background</li>
                            <li><strong>Center Image:</strong> 600x600px or larger</li>
                            <li>Use WebP format for better performance</li>
                            <li>Optimize images before uploading</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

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
        max-width: 200px;
        max-height: 200px;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        padding: 5px;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        
        // Show/hide fields based on type selection
        $('#type').on('change', function() {
            let type = $(this).val();
            
            if (type === 'feature') {
                $('#featureFields').show();
                $('#centerFields').hide();
                $('#position').val('left'); // Default to left for features
            } else if (type === 'center') {
                $('#featureFields').hide();
                $('#centerFields').show();
                $('#position').val('center'); // Force center position
                $('#position').prop('disabled', false);
            } else {
                $('#featureFields').hide();
                $('#centerFields').hide();
            }
        });

        // Restrict position based on type
        $('#type').on('change', function() {
            let type = $(this).val();
            let $position = $('#position');
            
            if (type === 'center') {
                $position.val('center');
                $position.find('option').prop('disabled', true);
                $position.find('option[value="center"]').prop('disabled', false);
            } else {
                $position.find('option').prop('disabled', false);
            }
        });

        // Icon preview
        $('#iconInput').on('change', function(e) {
            let file = e.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $('#iconPreview').html('<img src="' + e.target.result + '" class="preview-image" alt="Icon Preview">');
                };
                reader.readAsDataURL(file);
            }
        });

        // Main image preview
        $('#mainImageInput').on('change', function(e) {
            let file = e.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $('#mainImagePreview').html('<img src="' + e.target.result + '" class="preview-image" alt="Main Image Preview">');
                };
                reader.readAsDataURL(file);
            }
        });

        // Trigger type change on load if old value exists
        if ($('#type').val()) {
            $('#type').trigger('change');
        }

    });
</script>
@endsection