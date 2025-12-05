@extends('layouts.app')
@section('title', 'Create Quiz')

@section('content')

<div class="container py-4">

    <!-- Header Section -->
    <div class="bg-primary text-white p-4 rounded-4 shadow-sm mb-4">
        <h2 class="fw-bold mb-1"><i class="bi bi-pencil-square me-2"></i>Create Quiz</h2>
        <p class="opacity-75 mb-0">Course: {{ $course->name }}</p>
    </div>

    <!-- Quiz Form Card -->
    <div class="card border-0 shadow-lg rounded-4 p-4 form-wrapper">

        <form action="{{ route('quizzes.store', $course->id) }}" method="POST">
            @csrf

            <!-- Title -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Quiz Title</label>
                <input type="text" 
                       name="title" 
                       class="form-control form-control-lg rounded-3 shadow-sm border-0 input-focus"
                       placeholder="Enter quiz title..."
                       required>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Description</label>
                <textarea name="description" 
                          rows="3"
                          class="form-control rounded-3 shadow-sm border-0 input-focus"
                          placeholder="Describe what this quiz is about..."></textarea>
            </div>

            <!-- Duration -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Duration (minutes)</label>
                <input type="number" 
                       name="duration"
                       class="form-control form-control-lg rounded-3 shadow-sm border-0 input-focus"
                       placeholder="e.g. 30">
            </div>

            <!-- Time Range -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold text-primary">Start Time</label>
                    <input type="datetime-local" 
                           name="start_time"
                           class="form-control rounded-3 shadow-sm border-0 input-focus">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold text-primary">End Time</label>
                    <input type="datetime-local" 
                           name="end_time"
                           class="form-control rounded-3 shadow-sm border-0 input-focus">
                </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('courses.show', $course->id) }}" 
                   class="btn btn-outline-primary px-4 py-2 rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Cancel
                </a>

                <button type="submit" 
                        class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-check-circle me-1"></i> Create Quiz
                </button>
            </div>
        </form>

    </div>

</div>

<!-- Custom Styles -->
<style>
    .form-wrapper {
        transition: 0.3s ease;
    }
    .form-wrapper:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    }

    .input-focus:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, .25) !important;
    }
</style>

@endsection
