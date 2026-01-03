@extends('admin.layouts.app')
@section('page_title', 'Edit CycleCity Item')

@section('content')
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.feature-section.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <h5 class="mb-0 text-dark">Edit CycleCity Item</h5>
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
                <form action="{{ route('admin.feature-section.update', $item->id) }}" method="POST" enctype="multipart/form-data" id="itemForm">
                    @csrf
                    @method('PUT')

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
                                    <option value="feature" {{ old('type', $item->type) == 'feature' ? 'selected' : '' }}>Feature Card (with icon)</option>
                                    <option value="center" {{ old('type', $item->type) == 'center' ? 'selected' : '' }}>Center Image Block</option>
                                </select>
                                <div class="form-text">Feature cards display title, description, and icon. Center block displays a main image.</div>
                            </div>

                            <!-- Position -->
                            <div class="mb-3">
                                <label class="form-label">Column Position <span class="text-danger">*</span></label>
                                <select name="position" id="position" class="form-select" required>
                                    <option value="">Select Position</option>
                                    <option value="left" {{ old('position', $item->position) == 'left' ? 'selected' : '' }}>Left Column</option>
                                    <option value="center" {{ old('position', $item->position) == 'center' ? 'selected' : '' }}>Center Column</option>
                                    <option value="right" {{ old('position', $item->position) == 'right' ? 'selected' : '' }}>Right Column</option>
                                </select>
                                <div class="form-text">Choose which column this item will appear in.</div>
                            </div>

                            <!-- Feature Card Fields (shown only for type=feature) -->
                            <div id="featureFields" style="display: {{ old('type', $item->type) == 'feature' ? 'block' : 'none' }};">
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title', $item->title) }}" placeholder="e.g., Wide Range of Bicycles">
                                    <div class="form-text">Enter the feature title.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="4" placeholder="Enter feature description...">{{ old('description', $item->description) }}</textarea>
                                    <div class="form-text">Provide a brief description of this feature.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Feature Icon</label>
                                    
                                    @if($item->icon_path)
                                        <div class="mb-2">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset($item->icon_path) }}" alt="Current Icon" class="preview-image">
                                                <div>
                                                    <p class="mb-1 text-muted small">Current Icon</p>
                                                    <label class="form-check">
                                                        <input type="checkbox" name="remove_icon" value="1" class="form-check-input">
                                                        <span class="form-check-label text-danger small">Remove current icon</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <input type="file" name="icon" class="form-control" accept="image/*" id="iconInput">
                                    <div class="form-text">Upload a new icon to replace the current one (PNG, JPG, SVG, WebP). Max size: 2MB.</div>
                                    <div class="mt-2" id="iconPreview"></div>
                                </div>
                            </div>

                            <!-- Center Image Fields (shown only for type=center) -->
                            <div id="centerFields" style="display: {{ old('type', $item->type) == 'center' ? 'block' : 'none' }};">
                                <div class="mb-3">
                                    <label class="form-label">Main Image</label>
                                    
                                    
                                        <div class="mb-2">
                                            <div class="d-flex align-items-start gap-3">
                                                <img src="{{ asset('storage/feature/'.$item->main_image_path) }}" alt="Current Main Image" class="preview-image">
                                                <div>
                                                    <p class="mb-1 text-muted small">Current Main Image</p>
                                                    <label class="form-check">
                                                        <input type="checkbox" name="remove_main_image" value="1" class="form-check-input">
                                                        <span class="form-check-label text-danger small">Remove current image</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                   

                                    <input type="file" name="main_image" class="form-control" accept="image/*" id="mainImageInput">
                                    <div class="form-text">Upload a new image to replace the current one (PNG, JPG, WebP). Max size: 4MB.</div>
                                    <div class="mt-2" id="mainImagePreview"></div>
                                </div>
                            </div>

                            <!-- Active Status -->
                            <div class="mb-0">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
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
                                    <i class="bi bi-save me-2"></i>Update Item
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

                <!-- Item Details -->
                <div class="card mt-3">
                    <div class="card-header bg-white">
                        <h6 class="mb-0 text-dark">
                            <i class="bi bi-clock-history me-2"></i>Item Details
                        </h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted small">Created:</td>
                                <td class="small">{{ $item->created_at->format('M d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Last Updated:</td>
                                <td class="small">{{ $item->updated_at->format('M d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Sort Order:</td>
                                <td class="small">{{ $item->sort_order }}</td>
                            </tr>
                        </table>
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
            } else if (type === 'center') {
                $('#featureFields').hide();
                $('#centerFields').show();
                $('#position').val('center');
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
                    $('#iconPreview').html('<div class="alert alert-info small"><strong>New icon preview:</strong></div><img src="' + e.target.result + '" class="preview-image" alt="Icon Preview">');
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
                    $('#mainImagePreview').html('<div class="alert alert-info small"><strong>New image preview:</strong></div><img src="' + e.target.result + '" class="preview-image" alt="Main Image Preview">');
                };
                reader.readAsDataURL(file);
            }
        });

        // Trigger type change on load
        $('#type').trigger('change');

    });
</script>
@endsection