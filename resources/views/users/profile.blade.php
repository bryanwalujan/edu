@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-4">My Profile</h2>

    <div class="row g-4">

        {{-- LEFT SIDE — PROFILE FORM --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 px-4 rounded-top-4">
                    <h5 class="fw-bold mb-0">Profile Information</h5>
                </div>

                <div class="card-body px-4 pb-4">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- FULL NAME --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input 
                                type="text" 
                                name="name" 
                                class="form-control shadow-sm rounded-3 @error('name') is-invalid @enderror" 
                                value="{{ old('name', $user->name) }}" 
                                required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control shadow-sm rounded-3 @error('email') is-invalid @enderror" 
                                value="{{ old('email', $user->email) }}" 
                                required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">Change Password <span class="text-muted fs-6">(optional)</span></h5>

                        {{-- CURRENT PASSWORD --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Password</label>
                            <input 
                                type="password" 
                                name="current_password" 
                                class="form-control shadow-sm rounded-3 @error('current_password') is-invalid @enderror">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NEW PASSWORD --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                class="form-control shadow-sm rounded-3 @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- CONFIRM NEW PASSWORD --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                class="form-control shadow-sm rounded-3">
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- RIGHT SIDE — ACCOUNT DETAILS --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">Account Details</h5>

                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="bi bi-person-badge fs-3 text-primary"></i>
                        </div>
                        <div>
                            <strong>Role:</strong>
                            <span class="badge bg-primary ms-2 px-3 py-2">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="bi bi-card-text fs-3 text-success"></i>
                        </div>
                        <div>
                            <strong>NIM/NIP:</strong>
                            <div class="text-muted">{{ $user->nim_nip }}</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="bi bi-calendar-check fs-3 text-warning"></i>
                        </div>
                        <div>
                            <strong>Member Since:</strong>
                            <div class="text-muted">{{ $user->created_at->format('d M Y') }}</div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- OPTIONAL BEAUTIFUL WELCOME CARD --}}
            <div class="card border-0 shadow-sm rounded-4 mt-4 bg-primary text-white">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-2">Hello, {{ $user->name }} 👋</h5>
                    <p class="mb-0">Keep your profile information updated to ensure smooth access to the LMS system.</p>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- EXTRA STYLE FOR ELEGANCE --}}
<style>
    label.form-label {
        font-size: 0.95rem;
    }
    .form-control {
        height: 45px;
        font-size: 0.93rem;
    }
    textarea.form-control {
        height: auto !important;
    }
</style>

@endsection
