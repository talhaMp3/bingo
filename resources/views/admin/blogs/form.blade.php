@extends('admin.layouts.app')
@section('page_title', isset($blog) ? 'Edit Blog' : 'Add Blog')

@section('content')

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="text-dark mb-1">{{ isset($blog) ? 'Edit Blog' : 'Add New Blog' }}</h4>
                <p class="text-muted mb-0">Create and manage blog content</p>
            </div>
            <div>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-dark">
                    <i class="bi bi-arrow-left me-2"></i>Back to Blogs
                </a>
            </div>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <strong><i class="bi bi-exclamation-triangle me-2"></i>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" 
              action="{{ isset($blog) ? route('admin.blogs.update', $blog->id) : route('admin.blogs.store') }}" 
              enctype="multipart/form-data" 
              id="blogForm">
            @csrf
            @if(isset($blog))
                @method('PUT')
            @endif

            <div class="row">
                <!-- Main Content Column -->
                <div class="col-lg-8">
                    <!-- Basic Information Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>Basic Information</h5>
                        </div>
                        <div class="card-body">
                            <!-- Title -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold">
                                    Blog Title <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       placeholder="Enter blog title"
                                       value="{{ old('title', $blog->title ?? '') }}"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">The main title of your blog post</div>
                            </div>

                            <!-- Slug -->
                            <div class="mb-4">
                                <label for="slug" class="form-label fw-semibold">
                                    Slug <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="text"
                                           name="slug"
                                           id="slug"
                                           class="form-control @error('slug') is-invalid @enderror"
                                           placeholder="auto-generated-from-title"
                                           value="{{ old('slug', $blog->slug ?? '') }}"
                                           required>
                                    <button type="button" class="btn btn-outline-secondary" onclick="generateSlug()">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </div>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">URL-friendly version of the title</div>
                            </div>

                            <!-- Excerpt -->
                            <div class="mb-4">
                                <label for="excerpt" class="form-label fw-semibold">Excerpt</label>
                                <textarea name="excerpt"
                                          id="excerpt"
                                          class="form-control @error('excerpt') is-invalid @enderror"
                                          rows="3"
                                          placeholder="Brief summary of the blog post">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
                                @error('excerpt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Short description shown in blog listings</div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Sections Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-layout-text-window me-2"></i>Content Sections</h5>
                        </div>
                        <div class="card-body">
                            <!-- Content Top -->
                            <div class="mb-4">
                                <label for="content_top" class="form-label fw-semibold">
                                    Top Content <span class="text-danger">*</span>
                                </label>
                                <textarea name="content_top"
                                          id="content_top"
                                          class="form-control tinymce-editor @error('content_top') is-invalid @enderror"
                                          rows="8">{{ old('content_top', $blog->content_top ?? '') }}</textarea>
                                @error('content_top')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Main content section at the top</div>
                            </div>

                            <!-- Content Middle -->
                            <div class="mb-4">
                                <label for="content_middle" class="form-label fw-semibold">Middle Content</label>
                                <textarea name="content_middle"
                                          id="content_middle"
                                          class="form-control tinymce-editor @error('content_middle') is-invalid @enderror"
                                          rows="8">{{ old('content_middle', $blog->content_middle ?? '') }}</textarea>
                                @error('content_middle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Optional middle content section</div>
                            </div>

                            <!-- Content Bottom -->
                            <div class="mb-4">
                                <label for="content_bottom" class="form-label fw-semibold">Bottom Content</label>
                                <textarea name="content_bottom"
                                          id="content_bottom"
                                          class="form-control tinymce-editor @error('content_bottom') is-invalid @enderror"
                                          rows="8">{{ old('content_bottom', $blog->content_bottom ?? '') }}</textarea>
                                @error('content_bottom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Optional bottom content section</div>
                            </div>
                        </div>
                    </div>

                    <!-- Quote Section Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-quote me-2"></i>Quote Section (Optional)</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="quote_text" class="form-label fw-semibold">Quote Text</label>
                                    <textarea name="quote_text"
                                              id="quote_text"
                                              class="form-control @error('quote_text') is-invalid @enderror"
                                              rows="3"
                                              placeholder="Enter inspirational quote">{{ old('quote_text', $blog->quote_text ?? '') }}</textarea>
                                    @error('quote_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="quote_author" class="form-label fw-semibold">Quote Author</label>
                                    <input type="text"
                                           name="quote_author"
                                           id="quote_author"
                                           class="form-control @error('quote_author') is-invalid @enderror"
                                           placeholder="Author name"
                                           value="{{ old('quote_author', $blog->quote_author ?? '') }}">
                                    @error('quote_author')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Column -->
                <div class="col-lg-4">
                    <!-- Publish Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-send me-2"></i>Publish</h5>
                        </div>
                        <div class="card-body">
                            <!-- Status -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="is_published" 
                                           id="is_published"
                                           value="1"
                                           {{ old('is_published', $blog->is_published ?? 0) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_published">
                                        Published
                                    </label>
                                </div>
                            </div>

                            <!-- Published Date -->
                            <div class="mb-3">
                                <label for="published_at" class="form-label fw-semibold">Published Date</label>
                                <input type="date"
                                       name="published_at"
                                       id="published_at"
                                       class="form-control @error('published_at') is-invalid @enderror"
                                       value="{{ old('published_at', isset($blog) && $blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->format('Y-m-d') : '') }}">
                                @error('published_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Author -->
                            <div class="mb-3">
                                <label for="author_id" class="form-label fw-semibold">Author</label>
                                <select name="author_id"
                                        id="author_id"
                                        class="form-select @error('author_id') is-invalid @enderror">
                                    <option value="">Select Author</option>
                                    @foreach($authors as $author)
                                        <option value="{{ $author->id }}" 
                                                {{ old('author_id', $blog->author_id ?? auth()->id()) == $author->id ? 'selected' : '' }}>
                                            {{ $author->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('author_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <button type="submit" name="action" value="publish" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-2"></i>{{ isset($blog) ? 'Update' : 'Publish' }}
                                </button>
                                <button type="submit" name="action" value="draft" class="btn btn-outline-secondary">
                                    <i class="bi bi-save me-2"></i>Save as Draft
                                </button>
                                <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-dark">
                                    <i class="bi bi-x-circle me-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Categories Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-folder me-2"></i>Categories</h5>
                        </div>
                        <div class="card-body">
                            <!-- Category -->
                            <div class="mb-3">
                                <label for="category" class="form-label fw-semibold">Category</label>
                                <input type="text"
                                       name="category"
                                       id="category"
                                       class="form-control @error('category') is-invalid @enderror"
                                       placeholder="e.g., Technology"
                                       value="{{ old('category', $blog->category ?? '') }}"
                                       list="categoryList">
                                <datalist id="categoryList">
                                    @foreach($existingCategories as $cat)
                                        <option value="{{ $cat }}">
                                    @endforeach
                                </datalist>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Sub Category -->
                            <div class="mb-3">
                                <label for="sub_category" class="form-label fw-semibold">Sub Category</label>
                                <input type="text"
                                       name="sub_category"
                                       id="sub_category"
                                       class="form-control @error('sub_category') is-invalid @enderror"
                                       placeholder="e.g., Web Development"
                                       value="{{ old('sub_category', $blog->sub_category ?? '') }}">
                                @error('sub_category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Featured Images Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-image me-2"></i>Images</h5>
                        </div>
                        <div class="card-body">
                            <!-- Banner Image -->
                            <div class="mb-3">
                                <label for="banner_image" class="form-label fw-semibold">
                                    Banner Image
                                    @if(!isset($blog))
                                        <span class="text-danger">*</span>
                                    @endif
                                </label>
                                <input type="file"
                                       name="banner_image"
                                       id="banner_image"
                                       class="form-control @error('banner_image') is-invalid @enderror"
                                       accept="image/*"
                                       onchange="previewImage(this, 'bannerPreview')">
                                @error('banner_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if(isset($blog) && $blog->banner_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/blog/' . $blog->banner_image) }}"
                                             id="bannerPreview"
                                             class="img-thumbnail"
                                             style="max-width: 100%; max-height: 200px;">
                                    </div>
                                @else
                                    <img id="bannerPreview" class="img-thumbnail mt-2" style="display: none; max-width: 100%; max-height: 200px;">
                                @endif
                            </div>

                            <!-- Image One -->
                            <div class="mb-3">
                                <label for="image_one" class="form-label fw-semibold">Additional Image 1</label>
                                <input type="file"
                                       name="image_one"
                                       id="image_one"
                                       class="form-control @error('image_one') is-invalid @enderror"
                                       accept="image/*"
                                       onchange="previewImage(this, 'imageOnePreview')">
                                @error('image_one')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if(isset($blog) && $blog->image_one)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/blog/' . $blog->image_one) }}"
                                             id="imageOnePreview"
                                             class="img-thumbnail"
                                             style="max-width: 100%; max-height: 150px;">
                                    </div>
                                @else
                                    <img id="imageOnePreview" class="img-thumbnail mt-2" style="display: none; max-width: 100%; max-height: 150px;">
                                @endif
                            </div>

                            <!-- Image Two -->
                            <div class="mb-3">
                                <label for="image_two" class="form-label fw-semibold">Additional Image 2</label>
                                <input type="file"
                                       name="image_two"
                                       id="image_two"
                                       class="form-control @error('image_two') is-invalid @enderror"
                                       accept="image/*"
                                       onchange="previewImage(this, 'imageTwoPreview')">
                                @error('image_two')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if(isset($blog) && $blog->image_two)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/blog/' . $blog->image_two) }}"
                                             id="imageTwoPreview"
                                             class="img-thumbnail"
                                             style="max-width: 100%; max-height: 150px;">
                                    </div>
                                @else
                                    <img id="imageTwoPreview" class="img-thumbnail mt-2" style="display: none; max-width: 100%; max-height: 150px;">
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- SEO Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-search me-2"></i>SEO</h5>
                        </div>
                        <div class="card-body">
                            <!-- Meta Title -->
                            <div class="mb-3">
                                <label for="meta_title" class="form-label fw-semibold">Meta Title</label>
                                <input type="text"
                                       name="meta_title"
                                       id="meta_title"
                                       class="form-control @error('meta_title') is-invalid @enderror"
                                       placeholder="SEO title"
                                       value="{{ old('meta_title', $blog->meta_title ?? '') }}">
                                @error('meta_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="char-counter" id="metaTitleCounter">0/60</div>
                            </div>

                            <!-- Meta Description -->
                            <div class="mb-3">
                                <label for="meta_description" class="form-label fw-semibold">Meta Description</label>
                                <textarea name="meta_description"
                                          id="meta_description"
                                          class="form-control @error('meta_description') is-invalid @enderror"
                                          rows="3"
                                          placeholder="SEO description">{{ old('meta_description', $blog->meta_description ?? '') }}</textarea>
                                @error('meta_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="char-counter" id="metaDescCounter">0/160</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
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
</style>

<!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/jfgbu38crkdjwxkyhy118dhqk8afn6maw96t7o92t4dhuyyt/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>


<script>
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

// Generate slug from title
function generateSlug() {
    const title = document.getElementById('title').value;
    const slug = title.toLowerCase()
        .replace(/[^\w\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
    document.getElementById('slug').value = slug;
}

// Auto-generate slug on title change
document.getElementById('title')?.addEventListener('input', function() {
    if (!document.getElementById('slug').value) {
        generateSlug();
    }
});

// Image preview
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Character counters
function setupCharCounter(inputId, counterId, maxLength) {
    const input = document.getElementById(inputId);
    const counter = document.getElementById(counterId);
    
    if (input && counter) {
        function updateCounter() {
            const length = input.value.length;
            counter.textContent = `${length}/${maxLength}`;
            
            counter.className = 'char-counter';
            if (length > maxLength * 0.8) counter.classList.add('warning');
            if (length > maxLength) counter.classList.add('danger');
        }
        
        input.addEventListener('input', updateCounter);
        updateCounter();
    }
}

setupCharCounter('meta_title', 'metaTitleCounter', 60);
setupCharCounter('meta_description', 'metaDescCounter', 160);

// Auto-hide alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

// Warn on unsaved changes
let formChanged = false;
document.getElementById('blogForm')?.addEventListener('input', () => formChanged = true);

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
    }
});

document.getElementById('blogForm')?.addEventListener('submit', () => formChanged = false);
</script>

@endsection