@extends('admin.layouts.app')

@section('page_title', $product ? 'Edit Product' : 'Add Product')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="text-dark mb-1">
                {{ $product ? 'Edit Product' : 'Add New Product' }}
            </h4>
            <p class="text-muted mb-0">Manage detailed information, images, variants and SEO.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="productForm"
          method="POST"
          action="{{ $product ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if ($product)
            @method('PUT')
        @endif

        <div class="row">
            {{-- LEFT COLUMN --}}
            <div class="col-lg-8">

                {{-- BASIC INFO --}}
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-info-circle me-2"></i>Basic Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            {{-- name --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Product Name *</label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $product->name ?? '') }}"
                                       placeholder="Enter product name"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- slug --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Slug *</label>
                                <input type="text"
                                       id="slug"
                                       name="slug"
                                       class="form-control @error('slug') is-invalid @enderror"
                                       value="{{ old('slug', $product->slug ?? '') }}"
                                       placeholder="product-slug">
                                <div class="form-text">URL-friendly version (leave blank to auto-generate).</div>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- long description --}}
                        <div class="mb-3">
                            <label class="form-label">Product Description *</label>
                            <textarea class="form-control tinymce-editor @error('long_description') is-invalid @enderror"
                                      id="long_description"
                                      name="long_description"
                                      rows="6">{{ old('long_description', $product->long_description ?? '') }}</textarea>
                            <div class="form-text">Detailed description of features and benefits.</div>
                            @error('long_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- short description --}}
                        <div class="mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea class="form-control tinymce-editor @error('short_description') is-invalid @enderror"
                                      id="short_description"
                                      name="short_description"
                                      rows="3">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                            <div class="form-text">Brief summary (used on listing pages).</div>
                            @error('short_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- IMAGES --}}
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-images me-2"></i>Product Images
                        </h5>
                    </div>
                    <div class="card-body">
                        {{-- existing images --}}
                        @if ($product && !empty($product->image))
                            <div class="mb-4">
                                <h6>Existing Images:</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($product->image as $img)
                                        <div class="position-relative" style="width:100px;height:100px;">
                                            <img src="{{ asset('storage/products/'.$img) }}"
                                                 class="img-thumbnail"
                                                 style="width:100%;height:100%;object-fit:cover;">
                                            <button type="button"
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                                    onclick="removeExistingImage('{{ $img }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- dropzone-like uploader --}}
                        <div class="image-upload-area border rounded p-4 text-center" id="imageUploadArea">
                            <i class="bi bi-cloud-upload fs-1 text-muted mb-3"></i>
                            <h6 class="text-muted">Drag & Drop Images Here</h6>
                            <p class="text-muted mb-2">or</p>
                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="document.getElementById('imageInput').click()">
                                <i class="bi bi-folder2-open me-2"></i>Browse Files
                            </button>
                            <input type="file"
                                   id="imageInput"
                                   multiple
                                   accept="image/*"
                                   name="image[]"
                                   class="d-none">
                            <div class="form-text mt-3">Upload multiple images. Max 5MB each.</div>
                        </div>

                        <div id="imagePreviews" class="mt-4"></div>
                    </div>
                </div>
    <div id="removed-images-container"></div>

                {{-- VIDEOS --}}
                <div class="card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-camera-video me-2"></i>Product Video URLs
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="add-video">
                            <i class="bi bi-plus"></i> Add Video URL
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="video-container">
                            @php
                                $videoUrls = old('video', $product ? ($product->video ?? []) : []);
                            @endphp

                            @if (!empty($videoUrls))
                                @foreach ($videoUrls as $url)
                                    <div class="video-item mb-3">
                                        <div class="row align-items-end">
                                            <div class="col-md-10">
                                                <input type="url"
                                                       class="form-control"
                                                       name="video[]"
                                                       value="{{ $url }}"
                                                       placeholder="https://youtube.com/watch?v=...">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button"
                                                        class="btn btn-outline-danger btn-sm w-100 remove-video">
                                                    <i class="bi bi-trash"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="video-item mb-3">
                                    <div class="row align-items-end">
                                        <div class="col-md-10">
                                            <input type="url"
                                                   class="form-control"
                                                   name="video[]"
                                                   placeholder="https://youtube.com/watch?v=...">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm w-100 remove-video">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- SPECIFICATIONS --}}
                <div class="card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-gear me-2"></i>Product Specifications
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="add-spec">
                            <i class="bi bi-plus"></i> Add Specification
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="spec-container">
                            @php
                                $specs = old('spec_names')
                                    ? collect(old('spec_names'))->map(fn($n,$i)=>[
                                        'name'=>$n,
                                        'value'=>old('spec_values')[$i] ?? ''
                                      ])
                                    : ($product ? ($product->specifications ?? []) : []);
                            @endphp

                            @if (!empty($specs))
                                @foreach ($specs as $spec)
                                    <div class="spec-item mb-3">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label class="form-label">Specification Name</label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="spec_names[]"
                                                       value="{{ $spec['name'] ?? '' }}"
                                                       placeholder="e.g., Frame Material">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Specification Value</label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="spec_values[]"
                                                       value="{{ $spec['value'] ?? '' }}"
                                                       placeholder="e.g., Aluminum Alloy">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">&nbsp;</label>
                                                <button type="button"
                                                        class="btn btn-outline-danger btn-sm w-100 remove-spec">
                                                    <i class="bi bi-trash"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="spec-item mb-3">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="form-label">Specification Name</label>
                                            <input type="text"
                                                   class="form-control"
                                                   name="spec_names[]"
                                                   placeholder="Frame Material">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Specification Value</label>
                                            <input type="text"
                                                   class="form-control"
                                                   name="spec_values[]"
                                                   placeholder="Aluminum Alloy">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">&nbsp;</label>
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm w-100 remove-spec">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

               {{-- VARIANTS SECTION - Replace your existing variants section with this --}}
<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark">
            <i class="bi bi-collection me-2"></i>Product Variants
        </h5>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="add-variant">
            <i class="bi bi-plus"></i> Add Variant
        </button>
    </div>
    <div class="card-body">
        <div id="variants-container">
            @if ($variants->count())
                @foreach ($variants as $variant)
                    @php
                        $vImage = $variant->image ? json_decode($variant->image, true) : [];
                    @endphp
                    <div class="variant-row mb-4 p-3 border rounded">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label class="form-label">Variant Name</label>
                                <input type="text" name="variant_name[]" class="form-control"
                                       value="{{ $variant->variant_name }}"
                                       placeholder="Size S, Red, etc.">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label">Price</label>
                                <input type="number" step="0.01" name="variant_price[]"
                                       class="form-control"
                                       value="{{ $variant->price }}"
                                       placeholder="299.99">
                            </div>
                            <div class="col-md-2 mb-2">
                                <label class="form-label">SKU</label>
                                <input type="text" name="variant_sku[]" class="form-control"
                                       value="{{ $variant->sku }}"
                                       placeholder="BIKE-001-S">
                            </div>
                            <div class="col-md-2 mb-2">
                                <label class="form-label d-flex justify-content-between align-items-center">
                                    Stock
                                </label>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input variant-stock-toggle" type="checkbox" 
                                           {{ ($variant->stock_quantity ?? 0) == 999 ? 'checked' : '' }}>
                                </div>
                                <input type="hidden" name="variant_stock[]" 
                                       class="form-control variant-stock-input"
                                       value="{{ $variant->stock_quantity ?? 0 }}"
                                       readonly>
                            </div>
                            <div class="col-md-2 mb-2">
                                <label class="form-label">Discount Price</label>
                                <input type="number" step="0.01" name="variant_discount_price[]"
                                       class="form-control"
                                       value="{{ $variant->discount_price }}"
                                       placeholder="249.99">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label">Image</label>
                                
                                {{-- EXISTING IMAGE PREVIEW --}}
                                @if (!empty($vImage))
                                    <div class="mb-2 position-relative" style="width: 80px; height: 80px;">
                                        <img src="{{ asset('storage/products/'.$vImage[0]) }}"
                                             class="img-thumbnail existing-variant-image"
                                             style="width:100%;height:100%;object-fit:cover;">
                                        <button type="button" 
                                                class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-variant-image"
                                                style="padding: 2px 6px; font-size: 10px;">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                    {{-- HIDDEN INPUT TO PRESERVE EXISTING IMAGE --}}
                                    <input type="hidden" 
                                           name="variant_existing_image[]" 
                                           class="variant-existing-image-input"
                                           value="{{ $variant->image }}">
                                @else
                                    <input type="hidden" 
                                           name="variant_existing_image[]" 
                                           value="">
                                @endif
                                
                                {{-- FILE INPUT FOR NEW IMAGE --}}
                                <input type="file" name="variant_image[]" class="form-control variant-image-input">
                                <small class="text-muted">Upload new image or keep existing</small>
                            </div>
                            <div class="col-md-2 mb-2">
                                <label class="form-label">Status</label>
                                <select name="variant_status[]" class="form-control">
                                    <option value="active"
                                        {{ $variant->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive"
                                        {{ $variant->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="button"
                                        class="btn btn-danger btn-sm remove-variant form-control">
                                    <i class="bi bi-trash"></i> Remove Variant
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="variant-row mb-4 p-3 border rounded">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Variant Name</label>
                            <input type="text" name="variant_name[]" class="form-control"
                                   placeholder="Size S, Red, etc.">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" name="variant_price[]"
                                   class="form-control" placeholder="299.99">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label">SKU</label>
                            <input type="text" name="variant_sku[]" class="form-control"
                                   placeholder="BIKE-001-S">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label d-flex justify-content-between align-items-center">
                                Stock
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input variant-stock-toggle" type="checkbox">
                                </div>
                            </label>
                            <input type="hidden" name="variant_stock[]" 
                                   class="form-control variant-stock-input"
                                   value="0"
                                   readonly>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label">Discount Price</label>
                            <input type="number" step="0.01" name="variant_discount_price[]"
                                   class="form-control" placeholder="249.99">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Image</label>
                            <input type="hidden" name="variant_existing_image[]" value="">
                            <input type="file" name="variant_image[]" class="form-control variant-image-input">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label">Status</label>
                            <select name="variant_status[]" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="button"
                                    class="btn btn-danger btn-sm remove-variant form-control">
                                <i class="bi bi-trash"></i> Remove Variant
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
                {{-- SEO --}}
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-search me-2"></i>SEO Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Meta Title</label>
                                <input type="text"
                                       id="meta_title"
                                       name="meta_title"
                                       class="form-control"
                                       value="{{ old('meta_title', $product->meta_title ?? '') }}"
                                       placeholder="SEO optimized title">
                                <div class="form-text">Recommended: 50-60 characters</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Meta Description</label>
                                <textarea id="meta_description"
                                          name="meta_description"
                                          rows="3"
                                          class="form-control"
                                          placeholder="SEO description">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                                <div class="form-text">Recommended: 150-160 characters</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-lg-4">

                {{-- Pricing & Inventory --}}
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-currency-dollar me-2"></i>Pricing & Inventory
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Regular Price *</label>
                            <input type="number"
                                   class="form-control @error('price') is-invalid @enderror"
                                   id="price"
                                   name="price"
                                   value="{{ old('price', $product->price ?? '') }}"
                                   placeholder="0.00"
                                   step="0.01"
                                   min="0"
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sale Price</label>
                            <input type="number"
                                   class="form-control @error('discount_price') is-invalid @enderror"
                                   id="discount_price"
                                   name="discount_price"
                                   value="{{ old('discount_price', $product->discount_price ?? '') }}"
                                   placeholder="0.00"
                                   step="0.01"
                                   min="0">
                            <div class="form-text">Leave empty if not on sale.</div>
                            @error('discount_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

            <div class="mb-3">
    <label class="form-label d-flex justify-content-between align-items-center">
        Stock Quantity *
        <div class="form-check form-switch m-0">
            <input
                class="form-check-input"
                type="checkbox"
                id="stockToggle"
                {{ old('stock_quantity', $product->stock_quantity ?? 0) == 999 ? 'checked' : '' }}
            >
        </div>
    </label>

    <input
        type="hidden"
        class="form-control @error('stock_quantity') is-invalid @enderror"
        id="stock_quantity"
        name="stock_quantity"
        value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"
        readonly
    >

    @error('stock_quantity')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<script>
    const toggle = document.getElementById('stockToggle');
    const input  = document.getElementById('stock_quantity');

    function syncStockValue() {
        input.value = toggle.checked ? 999 : 0;
    }

    syncStockValue();
    toggle.addEventListener('change', syncStockValue);
</script>


                        <div class="mb-3">
                            <label class="form-label">SKU</label>
                            <input type="text"
                                   class="form-control"
                                   id="sku"
                                   name="sku"
                                   value="{{ old('sku', $product->sku ?? '') }}"
                                   placeholder="Enter product SKU">
                            <div class="form-text">Stock Keeping Unit.</div>
                        </div>
                    </div>
                </div>

                {{-- Organization --}}
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-tags me-2"></i>Product Organization
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select id="category_id"
                                    name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ (int) old('category_id', $product->category_id ?? 0) === $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Brand</label>
                            <select id="brand_id"
                                    name="brand_id"
                                    class="form-select @error('brand_id') is-invalid @enderror">
                                <option value="">Select Brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ (int) old('brand_id', $product->brand_id ?? 0) === $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tags</label>
                            <input type="text"
                                   id="tags"
                                   name="tags"
                                   class="form-control @error('tags') is-invalid @enderror"
                                   value="{{ old('tags', $product->tags ?? '') }}"
                                   placeholder="mountain, outdoor, sport">
                            <div class="form-text">Separate tags with commas.</div>
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-toggle-on me-2"></i>Publication Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select id="status"
                                    name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>
                                @php
                                    $currentStatus = old('status', $product->status ?? 'active');
                                @endphp
                                <option value="active"   {{ $currentStatus === 'active' ? 'selected' : '' }}>Published</option>
                                <option value="draft"    {{ $currentStatus === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="deleted"  {{ $currentStatus === 'deleted' ? 'selected' : '' }}>Deleted</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="is_featured"
                                       name="is_featured"
                                       value="1"
                                       {{ old('is_featured', $product->is_featured ?? 0) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    <i class="bi bi-star me-1"></i>Featured Product
                                </label>
                            </div>
                            <div class="form-text">Highlight this product on the storefront.</div>
                        </div>
                    </div>
                </div>

                {{-- actions --}}
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark btn-lg">
                                <i class="bi bi-check-circle me-2"></i>
                                {{ $product ? 'Update Product' : 'Create Product' }}
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-danger">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
<script src="https://cdn.tiny.cloud/1/jfgbu38crkdjwxkyhy118dhqk8afn6maw96t7o92t4dhuyyt/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>



{{-- include your existing JS logic, just adapt selectors --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Function to remove existing image
    function removeExistingImage(imageName) {
        // if (confirm('Are you sure you want to remove this image?')) {
        //     // You can implement AJAX call here to remove the image from server

        //     const imageElement = document.querySelector(`img[src*="${imageName}"]`).parentElement;
        //     imageElement.remove();

        //     // Add a hidden input to track removed images
        //     const removedInput = document.createElement('input');
        //     removedInput.type = 'hidden';
        //     removedInput.name = 'removed_images[]';
        //     removedInput.value = imageName;
        //     document.getElementById('productForm').appendChild(removedInput);
        // }
        if (confirm('Are you sure you want to remove this image?')) {
            const imageElement = document.querySelector(`img[src*="${imageName}"]`).parentElement;
            imageElement.remove();

            // Track removed image in hidden input
            const removedInput = document.createElement('input');
            removedInput.type = 'hidden';
            removedInput.name = 'removed_images[]';
            removedInput.value = imageName;
            document.getElementById('productForm').appendChild(removedInput);
        }
    }

    // Rest of your existing JavaScript code remains the same...
    document.addEventListener('DOMContentLoaded', function() {
        const videoContainer = document.getElementById('video-container');
        const addVideoBtn = document.getElementById('add-video');

        addVideoBtn.addEventListener('click', function() {
            const newVideo = document.createElement('div');
            newVideo.classList.add('video-item', 'mb-3');

            newVideo.innerHTML = `
                <div class="row align-items-end">
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="video[]" placeholder="https://youtube.com/watch?v=...">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-video">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                </div>
            `;

            videoContainer.appendChild(newVideo);
        });

        videoContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-video')) {
                e.target.closest('.video-item').remove();
            }
        });
    });

    // ...

    document.addEventListener('DOMContentLoaded', function() {
        const videoContainer = document.getElementById('video-container');
        const addVideoBtn = document.getElementById('add-video');

        addVideoBtn.addEventListener('click', function() {
            const newVideo = document.createElement('div');
            newVideo.classList.add('video-item', 'mb-3');

            newVideo.innerHTML = `
        <div class="row align-items-end">
            <div class="col-md-10">
                <label class="form-label">Video URL</label>
                <input type="url" class="form-control" name="video[]" placeholder="https://youtube.com/watch?v=..." required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-video">
                    <i class="bi bi-trash"></i> Remove
                </button>
            </div>
        </div>
    `;

            videoContainer.appendChild(newVideo);
        });

        videoContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-video')) {
                e.target.closest('.video-item').remove();
            }
        });





         // Remove existing variant image
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-variant-image')) {
            const button = e.target.closest('.remove-variant-image');
            const imageContainer = button.closest('.position-relative');
            const hiddenInput = imageContainer.parentElement.querySelector('.variant-existing-image-input');
            
            if (confirm('Remove this image?')) {
                imageContainer.remove();
                if (hiddenInput) {
                    hiddenInput.value = '';
                }
            }
        }
    });
    
    // Update the add variant functionality
    document.getElementById('add-variant').addEventListener('click', function() {
        const container = document.getElementById('variants-container');
        const variantRow = document.createElement('div');
        variantRow.className = 'variant-row mb-4 p-3 border rounded';
        variantRow.innerHTML = `
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="form-label">Variant Name</label>
                    <input type="text" name="variant_name[]" class="form-control" placeholder="Size S, Red, etc.">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="variant_price[]" class="form-control" placeholder="299.99">
                </div>
                <div class="col-md-2 mb-2">
                    <label class="form-label">SKU</label>
                    <input type="text" name="variant_sku[]" class="form-control" placeholder="BIKE-001-S">
                </div>
                <div class="col-md-2 mb-2">
                    <label class="form-label d-flex justify-content-between align-items-center">
                        Stock
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input variant-stock-toggle" type="checkbox">
                        </div>
                    </label>
                    <input type="hidden" name="variant_stock[]" class="form-control variant-stock-input" value="0" readonly>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="form-label">Discount Price</label>
                    <input type="number" step="0.01" name="variant_discount_price[]" class="form-control" placeholder="249.99">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Image</label>
                    <input type="hidden" name="variant_existing_image[]" value="">
                    <input type="file" name="variant_image[]" class="form-control variant-image-input">
                    <small class="text-muted">Upload variant image</small>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="form-label">Status</label>
                    <select name="variant_status[]" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm remove-variant form-control">
                        <i class="bi bi-trash"></i> Remove Variant
                    </button>
                </div>
            </div>
        `;
        container.appendChild(variantRow);
        
        // Initialize stock toggle for new variant
        const newRow = container.lastElementChild;
        syncVariantStock(newRow);
        newRow.querySelector('.variant-stock-toggle').addEventListener('change', () => syncVariantStock(newRow));
    });
    
    // Variant stock toggle sync function
    function syncVariantStock(row) {
        const toggle = row.querySelector('.variant-stock-toggle');
        const input = row.querySelector('.variant-stock-input');
        if (!toggle || !input) return;
        input.value = toggle.checked ? 999 : 0;
    }
    
    // Initialize existing variants
    document.querySelectorAll('.variant-row').forEach(row => {
        syncVariantStock(row);
        const toggle = row.querySelector('.variant-stock-toggle');
        if (toggle) {
            toggle.addEventListener('change', () => syncVariantStock(row));
        }
    });
    
    // Remove variant
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-variant')) {
            if (confirm('Remove this variant?')) {
                e.target.closest('.variant-row').remove();
            }
        }
    });
    
    // Preview new variant images
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('variant-image-input')) {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Check if preview already exists
                    let preview = e.target.parentElement.querySelector('.variant-image-preview');
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.className = 'variant-image-preview mt-2';
                        e.target.parentElement.insertBefore(preview, e.target.nextSibling);
                    }
                    preview.innerHTML = `
                        <div class="position-relative" style="width: 80px; height: 80px;">
                            <img src="${event.target.result}" 
                                 class="img-thumbnail" 
                                 style="width:100%;height:100%;object-fit:cover;">
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            }
        }
    });
    });
</script>

<script>
    // Auto-generate slug from product name
    document.getElementById('name').addEventListener('input', function() {
        const name = this.value;
        const slug = name.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        document.getElementById('slug').value = slug;
    });

    // Auto-generate SKU from name
    document.getElementById('name').addEventListener('input', function() {
        const name = this.value;
        const sku = name.toUpperCase()
            .replace(/[^A-Z0-9\s]/g, '')
            .replace(/\s+/g, '-')
            .substring(0, 10) + '-' + Math.random().toString(36).substr(2, 4).toUpperCase();
        document.getElementById('sku').value = sku;
    });

    // Auto-populate meta title from product name
    document.getElementById('name').addEventListener('input', function() {
        const name = this.value;
        if (name && !document.getElementById('meta_title').value) {
            document.getElementById('meta_title').value = name + ' - Premium Cycles';
        }
    });

    // Add Specification functionality
    document.getElementById('add-spec').addEventListener('click', function() {
        const container = document.getElementById('spec-container');
        const specItem = document.createElement('div');
        specItem.className = 'spec-item';
        specItem.innerHTML = `
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Specification Name</label>
                <input type="text" class="form-control" name="spec_names[]" placeholder="e.g., Gear System">
            </div>
            <div class="col-md-6">
                <label class="form-label">Specification Value</label>
                <input type="text" class="form-control" name="spec_values[]" placeholder="e.g., 21 Speed Shimano">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-spec">
                    <i class="bi bi-trash"></i> Remove
                </button>
            </div>
        </div>
    `;
        container.appendChild(specItem);
    });

    // Remove specification
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-spec')) {
            e.target.closest('.spec-item').remove();
        }
    });

   

    // Remove variant
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-variant')) {
            e.target.closest('.variant-row').remove();
        }
    });

    // Image upload functionality
    const imageUploadArea = document.getElementById('imageUploadArea');
    const imageInput = document.getElementById('imageInput');
    const imagePreviews = document.getElementById('imagePreviews');

    // Drag and drop functionality
    imageUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        imageUploadArea.classList.add('dragover');
    });

    imageUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        imageUploadArea.classList.remove('dragover');
    });

    imageUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        imageUploadArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        handleFiles(files);
    });

    imageInput.addEventListener('change', function() {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        for (let file of files) {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    addImagePreview(e.target.result, file.name);
                };
                reader.readAsDataURL(file);
            }
        }
    }

    function addImagePreview(src, filename) {
        const previewContainer = document.createElement('div');
        previewContainer.className = 'image-preview-container';
        previewContainer.innerHTML = `
        <img src="${src}" class="image-preview" alt="${filename}" style="width:100px;height:100px;object-fit:cover;">
        <button type="button" class="remove-image" onclick="this.parentElement.remove()">
            <i class="bi bi-x"></i>
        </button>
    `;
        imagePreviews.appendChild(previewContainer);
    }

    // Reset form function
    function resetForm() {
        if (confirm('Are you sure you want to reset the form? All data will be lost.')) {
            document.getElementById('productForm').reset();
            imagePreviews.innerHTML = '';
            // Reset specifications to default
            const specContainer = document.getElementById('spec-container');
            const variantsContainer = document.getElementById('variants-container');

            // Keep only first 2 spec items
            const specItems = specContainer.querySelectorAll('.spec-item');
            for (let i = 2; i < specItems.length; i++) {
                specItems[i].remove();
            }

            // Keep only first variant
            const variantItems = variantsContainer.querySelectorAll('.variant-row');
            for (let i = 1; i < variantItems.length; i++) {
                variantItems[i].remove();
            }
        }
    }

    // Form validation
    document.getElementById('productForm').addEventListener('submit', function(e) {
        // const price = parseFloat(document.getElementById('price').value);
        // const discountPrice = parseFloat(document.getElementById('discount_price').value) || 0;

        // if (discountPrice > 0 && discountPrice >= price) {
        //     e.preventDefault();
        //     alert('Sale price must be less than regular price');
        //     return false;
        // }

        // const stockQty = parseInt(document.getElementById('stock_quantity').value);
        // const stockStatus = document.getElementById('stock_status').value;

        // if (stockQty === 0 && stockStatus === 'in-stock') {
        //     if (!confirm('Stock quantity is 0 but status is "In Stock". Continue anyway?')) {
        //         e.preventDefault();
        //         return false;
        //     }
        // }
    });

    // Character counter for meta description
    document.getElementById('meta_description').addEventListener('input', function() {
        const length = this.value.length;
        const formText = this.parentElement.querySelector('.form-text');
        let color = 'text-muted';
        if (length > 160) color = 'text-danger';
        else if (length > 150) color = 'text-warning';
        else if (length > 120) color = 'text-success';

        formText.className = `form-text ${color}`;
        formText.textContent = `${length}/160 characters - Recommended: 150-160 characters`;
    });

    // Character counter for meta title
    document.getElementById('meta_title').addEventListener('input', function() {
        const length = this.value.length;
        const formText = this.parentElement.querySelector('.form-text');
        let color = 'text-muted';
        if (length > 60) color = 'text-danger';
        else if (length > 50) color = 'text-success';

        formText.className = `form-text ${color}`;
        formText.textContent = `${length}/60 characters - Recommended: 50-60 characters`;
    });

    // Price formatting
    // document.getElementById('price').addEventListener('blur', function() {
    //     if (this.value) {
    //         this.value = parseFloat(this.value).toFixed(2);
    //     }
    // });

    // document.getElementById('discount_price').addEventListener('blur', function() {
    //     if (this.value) {
    //         this.value = parseFloat(this.value).toFixed(2);
    //     }
    // });



    // Clear draft on successful submission
    window.addEventListener('beforeunload', function() {
        if (autoSaveInterval) {
            clearInterval(autoSaveInterval);
        }
    });


    function syncVariantStock(row) {
        const toggle = row.querySelector('.variant-stock-toggle');
        const input  = row.querySelector('.variant-stock-input');
        if (!toggle || !input) return;
        input.value = toggle.checked ? 999 : 0;
    }

    document.querySelectorAll('.variant-row').forEach(row => {
        syncVariantStock(row);
        row.querySelector('.variant-stock-toggle')
           .addEventListener('change', () => syncVariantStock(row));
    });

    // If you add variants dynamically later
    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('variant-stock-toggle')) {
            syncVariantStock(e.target.closest('.variant-row'));
        }
    });


// Initialize TinyMCE
tinymce.init({
    selector: '.tinymce-editor',
    height: 400,
    menubar: false,
    plugins: [
        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
        'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
    content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px }'
});

</script>
@endsection
