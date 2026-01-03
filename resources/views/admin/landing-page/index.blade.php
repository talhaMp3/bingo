@extends('admin.layouts.app')
@section('page_title', 'Manage Landing Page')

@section('content')


    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="text-dark mb-1">Manage Landing Page</h4>
                    <p class="text-muted mb-0">Manage your landing page sections</p>
                </div>
                <div>
                    <a href="{{ route('admin.landing-page.create') }}" class="btn btn-dark">
                        <i class="bi bi-plus-circle me-2"></i>Add Landing Page Sections
                    </a>
                </div>
            </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-list-ul me-2"></i>Landing Page Sections
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach ($landingPages as $item)
                        <?php
                        // Decode Features JSON if exists
                        $features = !empty($item->features) ? json_decode($item->features, true) : [];
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-start flex-wrap">

                            <div class="d-flex align-items-start gap-3">
                                <!-- Banner & Circle Images -->
                                <div>
                                    @if(!empty($item->banner_image))
                                            <img src="{{ asset('storage/landing/' . $item->banner_image) }}"
                                                alt="banner"
                                                style="height:50px; width:auto;" class="mb-1">
                                        @endif

                                    @if(!empty($item->circle_image))
                                        <img src="{{ asset('storage/landing/' . $item->circle_image) }}" alt="circle" style="height:40px; width:40px; border-radius:50%;">
                                    @endif
                                </div>

                                <!-- Text Content -->
                                <div>
                                    <strong>{{ htmlspecialchars($item->heading) }}</strong>
                                    <div class="text-muted small">
                                        {{ htmlspecialchars($item->description) }}
                                    </div>

                                    <!-- Show Features -->
                                    @if (!empty($features))
                                        <ul class="mt-2 mb-0 ps-3 small text-dark">
                                            @foreach ($features as $feature)
                                                <li>
                                                    <i class="bi bi-check-circle-fill text-success"></i>
                                                    {{ htmlspecialchars($feature['text']) }}
                                                </li>
                                            @endforeach
                                        </ul>
                                   @endif

                                    <!-- Buttons Preview -->
                                    <div class="mt-2">
                                        @if (!empty($item->primary_btn_text))
                                            <a href="{{ htmlspecialchars($item->primary_btn_link) }}" target="_blank" class="btn btn-sm btn-primary">
                                                {{ htmlspecialchars($item->primary_btn_text) }}
                                            </a>
                                        @endif
                                        @if (!empty($item->secondary_btn_text))
                                            <a href="{{ htmlspecialchars($item->secondary_btn_link) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                {{ htmlspecialchars($item->secondary_btn_text) }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex flex-column align-items-end gap-2">
                                <span class="badge bg-{{ $item->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ $item->status == 'active' ? 'Active' : 'Inactive' }}
                                </span>
                                <a href="{{ route('admin.landing-page.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button class="btn btn-sm btn-danger delete-section" data-id="{{ $item->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>

    <!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Are you sure you want to delete this section?</p>
                <p class="text-muted"><small>This action cannot be undone.</small></p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf   
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.delete-section').forEach(button => {

            button.addEventListener('click', function () {

                let id = this.getAttribute('data-id');

                // Set delete FORM ACTION dynamically
                let url = "{{ route('admin.landing-page.destroy', ':id') }}";
                url = url.replace(':id', id);

                document.getElementById('deleteForm').setAttribute('action', url);

                // Show modal
                let modal = new bootstrap.Modal(document.getElementById('deleteModal'));
                modal.show();
            });

        });

    });
</script>
@endsection
