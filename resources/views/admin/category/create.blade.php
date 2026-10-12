@extends('admin.layouts.app')

@section('page_title', 'Category Information')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <h4 class="text-dark mb-1">Category Information</h4>
                <p class="text-muted mb-0">Fill in the details below to add a category</p>
            </div>

            {{-- Global validation errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Category Form -->
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-tags me-2"></i>Category Details
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST"
                        action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}"
                        enctype="multipart/form-data" novalidate>
                        @csrf
                        @if(isset($category))
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-8">
                                <!-- Category Name -->
                                <div class="mb-4">
                                    <label for="categoryName" class="form-label fw-semibold">
                                        Category Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="name"
                                           id="categoryName"
                                           class="form-control @error('name') is-invalid @enderror"
                                           placeholder="Enter category name"
                                           value="{{ old('name', $category->name ?? '') }}"
                                           maxlength="100"
                                           required>
                                    <div class="form-text">
                                        Enter a unique name for this category (max 100 characters)
                                    </div>
                                    <div class="char-counter" id="nameCounter">0/100</div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Parent Category -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Parent Category</label>
                                    <select name="parent_id"
                                            class="form-select @error('parent_id') is-invalid @enderror">
                                        <option value="">-- None (Top Level) --</option>
                                        @foreach($parents as $parent)
                                            <option value="{{ $parent->id }}"
                                                {{ old('parent_id', $category->parent_id ?? null) == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Select a parent category to create a subcategory</div>
                                    @error('parent_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Category Description -->
                                <div class="mb-4">
                                    <label for="categoryDescription" class="form-label fw-semibold">Description</label>
                                    <textarea name="description"
                                              id="categoryDescription"
                                              class="form-control @error('description') is-invalid @enderror"
                                              rows="4"
                                              maxlength="500">{{ old('description', $category->description ?? '') }}</textarea>
                                    <div class="form-text">
                                        Provide a brief description of this category (max 500 characters)
                                    </div>
                                    <div class="char-counter" id="descCounter">0/500</div>
                                    @error('description')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Category Status -->
                                <div class="mb-4">
                                    <label for="categoryStatus" class="form-label fw-semibold">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select name="status"
                                            id="categoryStatus"
                                            class="form-select @error('status') is-invalid @enderror"
                                            required>
                                        <option value="">Select status</option>
                                        <option value="active"
                                            {{ old('status', $category->status ?? 'active') == 'active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="inactive"
                                            {{ old('status', $category->status ?? '') == 'inactive' ? 'selected' : '' }}>
                                            Inactive
                                        </option>
                                    </select>
                                    <div class="form-text">Active categories will be visible to customers</div>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Category Image -->
                                <div class="mb-4">
                                    <label for="categoryImage" class="form-label fw-semibold">Category Image</label>
                                    <input type="file"
                                           class="form-control @error('image') is-invalid @enderror"
                                           name="image"
                                           id="categoryImage"
                                           accept="image/jpeg,image/png,image/gif,image/webp">
                                    <div class="form-text">
                                        Upload an image (JPEG, PNG, GIF, WebP - max 5MB)
                                    </div>
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                    {{-- Existing Image Preview --}}
                                    @if(isset($category) && $category->image)
                                        <div class="mt-3">
                                            <label class="form-label small text-muted">Current Image:</label>
                                            <div>
                                                <img src="{{ asset('storage/categories/'.$category->image) }}"
                                                     alt="Current image"
                                                     class="preview-image" style="width:300px">
                                            </div>
                                        </div>
                                    @endif

                                    <!-- New Image Preview -->
                                    <div id="imagePreview" class="mt-3" style="display: none;">
                                        <label class="form-label small text-muted">New Image Preview:</label>
                                        <div>
                                            <img id="previewImg" src="" alt="Image preview" class="preview-image">
                                        </div>
                                    </div>
                                <div class="mb-4">
                                    <label for="metaImage" class="form-label fw-semibold">Banner Image</label>
                                    <input type="file"
                                           class="form-control @error('banner_image') is-invalid @enderror"
                                           name="banner_image"
                                           id="metaImage"
                                           accept="image/jpeg,image/png,image/gif,image/webp">
                                    <div class="form-text">
                                        Upload an image (JPEG, PNG, GIF, WebP - max 5MB)
                                    </div>
                                    @error('banner_image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                    {{-- Existing Image Preview --}}
                                    @if(isset($category) && $category->banner_image)
                                        <div class="mt-3">
                                            <label class="form-label small text-muted">Current Image:</label>
                                            <div>
                                                <img src="{{ asset('storage/categories/'.$category->banner_image) }}"
                                                     alt="Current image"
                                                     class="preview-image" style="width:300px">
                                            </div>
                                        </div>
                                    @endif

                                    <!-- New Image Preview -->
                                    <div id="metaImagePreview" class="mt-3" style="display: none;">
                                        <label class="form-label small text-muted">New Image Preview:</label>
                                        <div>
                                            <img id="metaImagePreviewImg" src="" alt="Image preview" class="preview-image" style="width:250px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Settings -->
                        <div class="card bg-light mb-4">
                            <div class="card-header bg-transparent">
                                <h6 class="mb-0 text-dark">
                                    <i class="bi bi-search me-2"></i>SEO Settings
                                    <small class="text-muted">(Optional but recommended)</small>
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="metaTitle" class="form-label fw-semibold">Meta Title</label>
                                            <input type="text"
                                                   name="meta_title"
                                                   id="metaTitle"
                                                   class="form-control @error('meta_title') is-invalid @enderror"
                                                   maxlength="60"
                                                   placeholder="Enter meta title"
                                                   value="{{ old('meta_title', $category->meta_title ?? '') }}">
                                            <div class="form-text">Recommended: 50-60 characters</div>
                                            <div class="char-counter" id="metaTitleCounter">0/60</div>
                                            @error('meta_title')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="categorySlug" class="form-label fw-semibold">URL Slug</label>
                                            <input type="text"
                                                   name="slug"
                                                   id="categorySlug"
                                                   class="form-control @error('slug') is-invalid @enderror"
                                                   pattern="[a-z0-9-]+"
                                                   placeholder="category-url-slug"
                                                   value="{{ old('slug', $category->slug ?? '') }}">
                                            <div class="form-text">
                                                URL-friendly version (lowercase, hyphens only)
                                            </div>
                                            @error('slug')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-0">
                                    <label for="metaDescription" class="form-label fw-semibold">Meta Description</label>
                                    <textarea name="meta_description"
                                              id="metaDescription"
                                              class="form-control @error('meta_description') is-invalid @enderror"
                                              rows="3"
                                              maxlength="160">{{ old('meta_description', $category->meta_description ?? '') }}</textarea>
                                    <div class="form-text">Recommended: 150-160 characters</div>
                                    <div class="char-counter" id="metaDescCounter">0/160</div>
                                    @error('meta_description')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-2"></i>Cancel
                                </a>
                            </div>
                            <div>
                                <button type="button"
                                        class="btn btn-outline-primary me-2"
                                        onclick="previewCategory()">
                                    <i class="bi bi-eye me-2"></i>Preview
                                </button>
                                <button type="submit" name="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-2"></i>
                                    {{ isset($category) ? 'Update Category' : 'Save Category' }}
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
                        <i class="bi bi-info-circle me-2"></i>Help &amp; Tips
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-semibold">Category Guidelines:</h6>
                            <ul class="text-muted mb-0">
                                <li>Category names should be unique and descriptive</li>
                                <li>Use clear, concise names that customers will understand</li>
                                <li>Inactive categories won't be visible to customers</li>
                                <li>Parent categories help organize your catalog</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold">SEO Best Practices:</h6>
                            <ul class="text-muted mb-0">
                                <li>Meta titles should be descriptive and under 60 characters</li>
                                <li>Meta descriptions should summarize the category content</li>
                                <li>Use relevant keywords naturally in your content</li>
                                <li>Category images should be at least 300x300 pixels</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
{{-- Put this at the bottom of the Blade (before </body>) --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(function () {
        // -------- CHAR COUNTERS --------
        function updateCounter($input, $counter, max) {
            var len = $.trim($input.val()).length;
            $counter.text(len + '/' + max);
        }

        // Name
        var $name       = $('#categoryName');
        var $nameCount  = $('#nameCounter');
        updateCounter($name, $nameCount, 100);
        $name.on('input', function () {
            updateCounter($name, $nameCount, 100);
            autoSlugFromName();
        });

        // Description
        var $desc       = $('#categoryDescription');
        var $descCount  = $('#descCounter');
        updateCounter($desc, $descCount, 500);
        $desc.on('input', function () {
            updateCounter($desc, $descCount, 500);
        });

        // Meta title
        var $metaTitle      = $('#metaTitle');
        var $metaTitleCount = $('#metaTitleCounter');
        updateCounter($metaTitle, $metaTitleCount, 60);
        $metaTitle.on('input', function () {
            updateCounter($metaTitle, $metaTitleCount, 60);
        });

        // Meta description
        var $metaDesc      = $('#metaDescription');
        var $metaDescCount = $('#metaDescCounter');
        updateCounter($metaDesc, $metaDescCount, 160);
        $metaDesc.on('input', function () {
            updateCounter($metaDesc, $metaDescCount, 160);
        });

        // -------- IMAGE PREVIEW --------
        var $imageInput   = $('#categoryImage');
        var $previewBlock = $('#imagePreview');
        var $previewImg   = $('#previewImg');

        $imageInput.on('change', function (e) {
            var file = this.files[0];
            if (!file) {
                $previewBlock.hide();
                $previewImg.attr('src', '');
                return;
            }

            // Basic validation (5MB, image only)
            var allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if ($.inArray(file.type, allowedTypes) === -1) {
                alert('Invalid file type. Allowed: JPG, PNG, GIF, WebP.');
                $imageInput.val('');
                $previewBlock.hide();
                $previewImg.attr('src', '');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB.');
                $imageInput.val('');
                $previewBlock.hide();
                $previewImg.attr('src', '');
                return;
            }

            var reader = new FileReader();
            reader.onload = function (event) {
                $previewImg.attr('src', event.target.result);
                $previewBlock.show();
            };
            reader.readAsDataURL(file);
        });
        // -------- META IMAGE PREVIEW --------
        var $metaImageInput   = $('#metaImage');
        var $metaImagePreviewBlock = $('#metaImagePreview');
        var $metaImagePreviewImg   = $('#metaImagePreviewImg');

        $metaImageInput.on('change', function (e) {
            var file = this.files[0];
            if (!file) {
                $metaImagePreviewBlock.hide();
                $metaImagePreviewImg.attr('src', '');
                return;
            }

            // Basic validation (5MB, image only)
            var allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if ($.inArray(file.type, allowedTypes) === -1) {
                alert('Invalid file type. Allowed: JPG, PNG, GIF, WebP.');
                $metaImageInput.val('');
                $metaImagePreviewBlock.hide();
                $metaImagePreviewImg.attr('src', '');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB.');
                $metaImageInput.val('');
                $metaImagePreviewBlock.hide();
                $metaImagePreviewImg.attr('src', '');
                return;
            }

            var reader = new FileReader();
            reader.onload = function (event) {
                $metaImagePreviewImg.attr('src', event.target.result);
                $metaImagePreviewBlock.show();
            };
            reader.readAsDataURL(file);
        });

        // -------- SLUG AUTO-GENERATION --------
        var $slugInput  = $('#categorySlug');
        var slugTouched = false;

        // If user types manually in slug, stop auto-generation
        $slugInput.on('input', function () {
            if ($.trim($slugInput.val()).length > 0) {
                slugTouched = true;
            }
        });

        function slugify(text) {
            return text
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')  // non alphanumeric -> -
                .replace(/-+/g, '-')          // collapse multiple -
                .replace(/^-|-$/g, '');       // trim -
        }

        function autoSlugFromName() {
            if (slugTouched) return; // respect manual changes
            var name = $.trim($name.val());
            if (!name.length) {
                $slugInput.val('');
                return;
            }
            $slugInput.val(slugify(name));
        }

        // Also slugify on blur (if user pasted a name once)
        $name.on('blur', function () {
            autoSlugFromName();
        });
    });

    // -------- PREVIEW FUNCTION --------
    // Hooked to: onclick="previewCategory()"
    function previewCategory() {
        var name        = $('#categoryName').val();
        var parentText  = $('select[name="parent_id"] option:selected').text();
        if ($('select[name="parent_id"]').val() === '') {
            parentText = 'None (Top Level)';
        }
        var status      = $('#categoryStatus').val();
        var description = $('#categoryDescription').val();
        var metaTitle   = $('#metaTitle').val();
        var slug        = $('#categorySlug').val();
        var metaDesc    = $('#metaDescription').val();

        var previewText =
            'Category Preview\n' +
            '----------------------\n' +
            'Name: ' + name + '\n' +
            'Parent: ' + parentText + '\n' +
            'Status: ' + status + '\n' +
            'Description: ' + description + '\n' +
            'Meta Title: ' + metaTitle + '\n' +
            'Slug: ' + slug + '\n' +
            'Meta Description: ' + metaDesc;

        alert(previewText);
    }
</script>

@endsection
