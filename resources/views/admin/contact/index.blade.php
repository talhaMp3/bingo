@extends('admin.layouts.app')

@section('page_title', 'Contact Message')

@section('content')
<div class="container-fluid p-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="text-dark mb-1">Contact Message</h4>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $contactesMessages->total() }}</h4>
                            <p class="mb-0">Total Query</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages Table -->
    <div class="card">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0 text-dark">All Messages</h5>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Contact Info</th>
                            <th>Contact Details</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contactesMessages as $item)
                            <tr>
                                <!-- Contact Info -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <strong>{{ $item->name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                Query: {{ $item->created_at->format('M j, Y') }}
                                            </small>
                                            <br>
                                            @if($item->ip_address)
                                                <small class="text-muted">
                                                    IP: {{ $item->ip_address }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Contact Details -->
                                <td>
                                    <div>
                                        <small class="text-muted">Email:</small>
                                        <br>{{ $item->email }}
                                        @if($item->phone)
                                            <br>
                                            <small class="text-muted">Phone:</small>
                                            <br>{{ $item->phone }}
                                        @endif
                                    </div>
                                </td>

                                <!-- Message -->
                                <td>
                                    <div>
                                        <small class="text-muted">Message:</small>
                                        <br>{{ $item->message }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                                        No Message found
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($contactesMessages->total() > 0)
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">
                        Showing {{ $contactesMessages->firstItem() }} to {{ $contactesMessages->lastItem() }}
                        of {{ $contactesMessages->total() }} entries
                    </span>
                    {{ $contactesMessages->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
