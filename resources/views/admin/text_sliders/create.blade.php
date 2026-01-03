@extends('admin.layouts.app')
@section('page_title', isset($banner) ? 'Edit Text Slider' : 'Add Text Slider')

@section('content')
<div class="main-content">
    <div class="container-fluid p-4">

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>Please fix the errors below.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form id="productForm"
              method="POST"
              action="{{ isset($banner)
                    ? route('admin.text-sliders.update', $banner->id)
                    : route('admin.text-sliders.store') }}">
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
                                <i class="bi bi-info-circle me-2"></i>Basic Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Message*</label>
                                    <input type="text"
                                           class="form-control @error('message') is-invalid @enderror"
                                           name="message"
                                           placeholder="Enter message"
                                           value="{{ old('message', $banner->message ?? '') }}"
                                           required>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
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
                            <div class="mb-3">
                                <select class="form-select @error('status') is-invalid @enderror"
                                        name="status"
                                        required>
                                    @php
                                        $currentStatus = old('status', $banner->status ?? 'active');
                                    @endphp
                                    <option value="active"   {{ $currentStatus === 'active' ? 'selected' : '' }}>Published</option>
                                    <option value="draft"    {{ $currentStatus === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-dark btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>
                                    {{ isset($banner) ? 'Update' : 'Create' }}
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Form
                                </button>
                                <a href="{{ route('admin.text-sliders.index') }}" class="btn btn-outline-danger">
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
