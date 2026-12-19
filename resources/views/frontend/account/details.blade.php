@extends('frontend.layouts.app')
@section('meta_robots', 'noindex, nofollow')

@section('content')

    <main class="pt-12">
        <!-- Hero Section -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
            <div class="container-fluid text-center">
                <span class="text-animation-word text-h1 text-n100 mb-3">Account Details</span>
                <ul class="breadcrumb d-inline-flex align-items-center gap-lg-2 gap-1">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}">My Account</a></li>
                    <li class="breadcrumb-item active"><a href="#">Account Details</a></li>
                </ul>
            </div>
        </section>

        <!-- Account Details -->
        <section class="account-details-section pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row g-6">
                    <!-- Sidebar Navigation -->
                    <div class="col-xl-3 col-lg-4">
                        <div class="dashboard-sidebar p-6 radius-16 border border-n100-1 bg-n0">
                            <h5 class="mb-4">MY ACCOUNT</h5>
                            <nav class="dashboard-nav">
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <a href="{{route('customer.dashboard')}}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50 ">
                                            <i class="ph ph-squares-four"></i>
                                            Dashboard
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{route('customer.order')}}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 bg-primary-50 text-primary-600 fw-medium ">
                                            <i class="ph ph-shopping-cart-simple"></i>
                                            Orders
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{route('customer.addresses.index')}}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50 ">
                                            <i class="ph ph-map-pin"></i>
                                            Addresses
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{route('customer.profile.edit')}}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50 active">
                                            <i class="ph ph-user-circle"></i>
                                            Account details
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('customer.logout') }}"
                                            class="d-flex align-items-center gap-3 p-3 radius-8 text-n700 hover-bg-n50">
                                            <i class="ph ph-sign-out"></i>
                                            Logout
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>


                    <!-- Main Content -->
                    <div class="col-xl-9 col-lg-8">
                        <div class="account-details-content">
                            <!-- Page Title -->
                            <div class="page-title-card p-6 radius-16 border border-n100-1 bg-n0 mb-6">
                                <h4 class="text-n800 mb-2">Account Details</h4>
                                <p class="text-n600 mb-0">Edit your account information and password</p>
                            </div>

                            <!-- Success/Error Messages -->
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                    <i class="ph ph-check-circle me-2"></i>
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                    <i class="ph ph-x-circle me-2"></i>
                                    {!! session('error') !!}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                    <i class="ph ph-warning me-2"></i>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <!-- Account Details Form -->
                            <div class="account-form-card p-6 radius-16 border border-n100-1 bg-n0">
                                <form method="POST" action="{{ route('customer.profile.update') }}"
                                    class="account-details-form">
                                    @csrf

                                    <div class="row g-4">
                                        <!-- Profile Information Section -->
                                        <div class="col-12">
                                            <h5 class="text-n800 mb-4 pb-3 border-bottom">
                                                <i class="ph ph-user-circle me-2 text-primary-600"></i>
                                                Profile Information
                                            </h5>
                                        </div>

                                        <!-- Profile Image Display (for Google users) -->
                                        @if ($user->login_type === 'google' && $user->profile_image)
                                            <div class="col-12">
                                                <div class="profile-image-section mb-4">
                                                    <label class="form-label text-n700 fw-medium mb-3">Profile Picture</label>
                                                    <div class="d-flex align-items-center gap-4">
                                                        <img src="{{ $user->profile_image }}" alt="Profile Picture"
                                                            class="profile-avatar rounded-circle border border-n200"
                                                            style="width: 80px; height: 80px; object-fit: cover;">
                                                        <div>
                                                            <p class="text-n600 mb-1">Signed in with Google</p>
                                                            <small class="text-n500">Profile picture is managed through your
                                                                Google account</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Full Name -->
                                        <div class="col-md-6">
                                            <label for="full_name" class="form-label text-n700 fw-medium">Full Name
                                                *</label>
                                            <input type="text"
                                                class="form-control form-control-lg p-4 radius-12 border border-n200"
                                                id="full_name" name="full_name"
                                                value="{{ old('full_name', $user->full_name) }}" required>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <label for="email" class="form-label text-n700 fw-medium">Email Address
                                                *</label>

                                            @if ($user->login_type === 'google')
                                                <input type="email"
                                                    class="form-control form-control-lg p-4 radius-12 border border-n200"
                                                    value="{{ $user->email }}" disabled>
                                                <small class="text-n500 mt-1 d-block">
                                                    <i class="ph ph-info me-1"></i>
                                                    This email is linked to your Google account
                                                </small>
                                            @else
                                                <input type="email"
                                                    class="form-control form-control-lg p-4 radius-12 border border-n200"
                                                    id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                            @endif
                                        </div>

                                        <!-- Phone -->
                                        <div class="col-md-6">
                                            <label for="phone" class="form-label text-n700 fw-medium">Phone Number</label>
                                            <input type="tel"
                                                class="form-control form-control-lg p-4 radius-12 border border-n200"
                                                id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                                placeholder="+91 (555) 123-4567">
                                        </div>

                                        <!-- Gender -->
                                        <div class="col-md-6">
                                            <label for="gender" class="form-label text-n700 fw-medium">Gender</label>
                                            <select class="form-select form-select-lg p-4 radius-12 border border-n200"
                                                id="gender" name="gender">
                                                <option value="">Select Gender</option>
                                                <option value="male" @selected(old('gender', $user->gender) === 'male')>Male
                                                </option>
                                                <option value="female" @selected(old('gender', $user->gender) === 'female')>
                                                    Female</option>
                                                <option value="other" @selected(old('gender', $user->gender) === 'other')>
                                                    Other</option>
                                            </select>
                                        </div>

                                        <!-- Account Information -->
                                        <div class="col-12 mt-5">
                                            <h5 class="text-n800 mb-4 pb-3 border-bottom">
                                                <i class="ph ph-info me-2 text-primary-600"></i>
                                                Account Information
                                            </h5>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="info-item p-4 radius-12 bg-n50 mb-3">
                                                        <label class="text-n600 small fw-medium">Account Type</label>
                                                        <p class="text-n800 mb-0 fw-medium">
                                                            @if ($user->login_type === 'google')
                                                                <i class="ph ph-google-logo me-2 text-danger"></i>Google Account
                                                            @else
                                                                <i class="ph ph-envelope me-2 text-primary-600"></i>Email
                                                                Account
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="info-item p-4 radius-12 bg-n50 mb-3">
                                                        <label class="text-n600 small fw-medium">Member Since</label>
                                                        <p class="text-n800 mb-0 fw-medium">
                                                            {{ optional($user->created_at)->format('F j, Y') }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Password Section (only for email accounts OR google with password set) -->
                                        @if($user->login_type === 'email' || ($user->login_type === 'google' && $user->password))
                                            <div class="col-12 mt-5">
                                                <h5 class="text-n800 mb-4 pb-3 border-bottom">
                                                    <i class="ph ph-lock me-2 text-primary-600"></i>
                                                    Password Settings
                                                </h5>
                                            </div>

                                            @if($user->login_type === 'email')
                                                <div class="col-md-6">
                                                    <label for="current_password" class="form-label text-n700 fw-medium">Current
                                                        Password</label>
                                                    <div class="position-relative">
                                                        <input type="password"
                                                            class="form-control form-control-lg p-4 radius-12 border border-n200 pe-5"
                                                            id="current_password" name="current_password"
                                                            placeholder="Enter current password">
                                                        <button type="button"
                                                            class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3 text-n500 toggle-password"
                                                            data-target="current_password">
                                                            <i class="ph ph-eye"></i>
                                                        </button>
                                                    </div>
                                                    <small class="text-n500 mt-1">Leave blank if you don't want to change
                                                        password</small>
                                                </div>
                                                <div class="col-md-6"></div>
                                            @endif

                                            <!-- New Password -->
                                            <div class="col-md-6">
                                                <label for="new_password" class="form-label text-n700 fw-medium">
                                                    {{ ($user->login_type === 'google' && is_null($user->password)) ? 'Set Password' : 'New Password' }}
                                                </label>
                                                <div class="position-relative">
                                                    <input type="password"
                                                        class="form-control form-control-lg p-4 radius-12 border border-n200 pe-5"
                                                        id="new_password" name="new_password" placeholder="Enter new password">
                                                    <button type="button"
                                                        class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3 text-n500 toggle-password"
                                                        data-target="new_password">
                                                        <i class="ph ph-eye"></i>
                                                    </button>
                                                </div>
                                                <small class="text-n500 mt-1">Minimum 6 characters</small>
                                            </div>

                                            <!-- Confirm Password -->
                                            <div class="col-md-6">
                                                <label for="new_password_confirmation"
                                                    class="form-label text-n700 fw-medium">Confirm Password</label>
                                                <div class="position-relative">
                                                    <input type="password"
                                                        class="form-control form-control-lg p-4 radius-12 border border-n200 pe-5"
                                                        id="new_password_confirmation" name="new_password_confirmation"
                                                        placeholder="Confirm new password">
                                                    <button type="button"
                                                        class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3 text-n500 toggle-password"
                                                        data-target="new_password_confirmation">
                                                        <i class="ph ph-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Submit Button -->
                                        <div class="col-12 mt-5">
                                            <div class="d-flex gap-3 flex-wrap">
                                                <button type="submit" class="btn btn-primary btn-lg px-5 py-3 radius-12">
                                                    <i class="ph ph-floppy-disk me-2"></i>
                                                    Save Changes
                                                </button>
                                                <a href="{{ route('customer.dashboard') }}"
                                                    class="btn btn-outline-secondary btn-lg px-5 py-3 radius-12">
                                                    <i class="ph ph-arrow-left me-2"></i>
                                                    Back to Dashboard
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <style>
        .bg-primary-50 {
            background-color: rgba(235, 69, 59, 0.1);
        }

        .text-primary-600 {
            color: #eb453b;
        }

        .hover-bg-n50:hover {
            background-color: #f8fafc;
        }

        .dashboard-nav a.active,
        .dashboard-nav a:hover {
            background-color: #f1f5f9;
            color: #eb453b;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #eb453b;
            box-shadow: 0 0 0 0.2rem rgba(235, 69, 59, 0.25);
        }

        .btn-primary {
            background-color: #eb453b;
            border-color: #eb453b;
        }

        .btn-primary:hover {
            background-color: #d63d33;
            border-color: #d63d33;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .alert-info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
        }

        .toggle-password {
            border: none !important;
            background: none !important;
            padding: 0 !important;
        }

        .toggle-password:focus {
            box-shadow: none !important;
        }

        .profile-avatar {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .info-item {
            transition: all 0.3s ease;
        }

        .info-item:hover {
            background-color: #f1f5f9;
        }

        .form-control-lg,
        .form-select-lg {
            font-size: 1rem;
        }

        .border-n200 {
            border-color: #e5e7eb;
        }

        .bg-n0 {
            background-color: #ffffff;
        }

        .bg-n50 {
            background-color: #f9fafb;
        }

        .text-n500 {
            color: #6b7280;
        }

        .text-n600 {
            color: #4b5563;
        }

        .text-n700 {
            color: #374151;
        }

        .text-n800 {
            color: #1f2937;
        }

        .radius-8 {
            border-radius: 8px;
        }

        .radius-12 {
            border-radius: 12px;
        }

        .radius-16 {
            border-radius: 16px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    const targetInput = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (!targetInput) return;

                    if (targetInput.type === 'password') {
                        targetInput.type = 'text';
                        icon.className = 'ph ph-eye-slash';
                    } else {
                        targetInput.type = 'password';
                        icon.className = 'ph ph-eye';
                    }
                });
            });
        });
    </script>

@endsection