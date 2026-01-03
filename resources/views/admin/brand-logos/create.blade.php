    @extends('admin.layouts.app')
    @section('page_title', $brand ? 'Edit Brand Logo' : 'Add New Brand Logo')

    @section('content')
    <nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <a href="{{ route('admin.brand-logos.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                    <i class="bi bi-arrow-left"></i> Back to Brand Logos
                </a>
                <h5 class="mb-0 text-dark">
                    {{ $brand ? 'Edit Brand Logo' : 'Add New Brand Logo' }}
                </h5>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="container-fluid p-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                action="{{ $brand
                            ? route('admin.brand-logos.update', $brand->id)
                            : route('admin.brand-logos.store') }}"
                enctype="multipart/form-data">

                @csrf
                @if($brand)
                    @method('PUT')
                @endif

                <div class="row">
                    <!-- LEFT COLUMN -->
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0 text-dark"><i class="bi bi-info-circle me-2"></i>Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Brand Name *</label>
                                    <input type="text"
                                        name="brand_name"
                                        class="form-control @error('brand_name') is-invalid @enderror"
                                        value="{{ old('brand_name', $brand->brand_name ?? '') }}"
                                        required>
                                    @error('brand_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Brand Link</label>
                                    <input type="text"
                                        name="link"
                                        class="form-control @error('link') is-invalid @enderror"
                                        value="{{ old('link', $brand->link ?? '') }}">
                                    @error('link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Logo {{ $brand ? '' : '*' }}</label>
                                    <input type="file"
                                        name="logo"
                                        class="form-control @error('logo') is-invalid @enderror">
                                    @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @if(!empty($brand?->logo))
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/brands/' . $brand->logo) }}"
                                                height="50"
                                                alt="Brand Logo">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0 text-dark">
                                    <i class="bi bi-toggle-on me-2"></i>Publication Status *
                                </h5>
                            </div>
                            <div class="card-body">
                                <select name="status"
                                        class="form-select @error('status') is-invalid @enderror"
                                        required>
                                    <option value="active"
                                        {{ old('status', $brand->status ?? 'active') == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive"
                                        {{ old('status', $brand->status ?? '') == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- ACTION BUTTONS -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-dark btn-lg">
                                        <i class="bi bi-check-circle me-2"></i>
                                        {{ $brand ? 'Update' : 'Create' }}
                                    </button>
                                    <a href="{{ route('admin.brand-logos.index') }}" class="btn btn-outline-danger">
                                        <i class="bi bi-x-circle me-2"></i>Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- row -->
            </form>
        </div>
    </div>
    @endsection
