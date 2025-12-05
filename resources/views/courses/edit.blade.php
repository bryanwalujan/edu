@extends('layouts.app')

@section('content')
<div class="container py-5">

    <!-- Back + Header -->
    <div class="mb-4">
        <a href="{{ route('courses.show', $course->id) }}" class="text-decoration-none text-secondary d-flex align-items-center mb-2">
            <i class="bi bi-arrow-left me-2"></i> Back to Course
        </a>

        <h2 class="fw-bold text-primary">Edit Course</h2>
        <p class="text-muted">Update course details and instructor information.</p>
    </div>

    <!-- Card Form -->
    <div class="card shadow rounded-4 border-0">
        <div class="card-body p-4 p-md-5">

            <form action="{{ route('courses.update', $course->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <!-- Course Code -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Course Code <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            name="code"
                            value="{{ old('code', $course->code) }}"
                            class="form-control form-control-lg @error('code') is-invalid @enderror"
                            placeholder="e.g., CS101"
                            required
                        >
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Course Name -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Course Name <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            name="name"
                            value="{{ old('name', $course->name) }}"
                            class="form-control form-control-lg @error('name') is-invalid @enderror"
                            placeholder="Introduction to Computer Science"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- Description -->
                <div class="mt-4">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea 
                        name="description"
                        rows="4"
                        class="form-control form-control-lg @error('description') is-invalid @enderror"
                        placeholder="Describe the course details..."
                    >{{ old('description', $course->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-4 mt-2">

                    <!-- Semester -->
                    <div class="col-md-6 mt-3">
                        <label class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                        <input 
                            type="text"
                            name="semester"
                            value="{{ old('semester', $course->semester) }}"
                            class="form-control form-control-lg @error('semester') is-invalid @enderror"
                            placeholder="Semester 1 / Fall 2024"
                            required
                        >
                        @error('semester')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Credits -->
                    <div class="col-md-6 mt-3">
                        <label class="form-label fw-semibold">Credits <span class="text-danger">*</span></label>
                        <input 
                            type="number"
                            name="credits"
                            min="1"
                            max="6"
                            value="{{ old('credits', $course->credits) }}"
                            class="form-control form-control-lg @error('credits') is-invalid @enderror"
                            required
                        >
                        <small class="text-muted">Credits must be between 1 and 6.</small>

                        @error('credits')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- Instructor Section -->
                <div class="mt-4">
                    @if(Auth::user()->role == 'admin')

                        <label class="form-label fw-semibold">Instructor (Dosen) <span class="text-danger">*</span></label>
                        <select 
                            name="dosen_id"
                            class="form-select form-select-lg @error('dosen_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Select Instructor</option>

                            @foreach($dosens as $dosen)
                                <option value="{{ $dosen->id }}"
                                    {{ old('dosen_id', $course->dosen_id) == $dosen->id ? 'selected' : '' }}>
                                    {{ $dosen->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('dosen_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    @else
                        <div class="p-3 bg-light rounded border mt-2">
                            <strong>Instructor:</strong> {{ $course->dosen->name }}
                            <p class="text-muted mb-0" style="font-size: 0.9rem">
                                Only administrators can modify this field.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-3 mt-5">
                    <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-secondary btn-lg px-4">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        Update Course
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Danger Zone -->
    @if(Auth::user()->role == 'admin' || (Auth::user()->role == 'dosen' && $course->dosen_id == Auth::id()))
    <div class="card border-danger mt-5 shadow-sm rounded-4">
        <div class="card-body">

            <h4 class="text-danger fw-bold">Danger Zone</h4>
            <p class="text-muted">
                Deleting this course will remove all associated materials, quizzes, and enrollments.
                <strong>This action cannot be undone.</strong>
            </p>

            <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this course? This action cannot be undone!');">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-lg px-4">
                    Delete Course
                </button>
            </form>

        </div>
    </div>
    @endif

</div>
@endsection
