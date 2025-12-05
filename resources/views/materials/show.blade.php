@extends('layouts.app')
@section('title', $material->title)
@section('content')

<div class="container py-4">

    <!-- Header Section -->
    <div class="bg-primary text-white p-4 rounded-4 shadow-sm mb-4 position-relative">

        <div class="d-flex align-items-center">
            <div class="rounded-circle bg-white text-primary fw-bold me-3 shadow-sm d-flex align-items-center justify-content-center"
                 style="width: 60px; height: 60px; font-size: 1.4rem;">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>

            <div>
                <h2 class="fw-bold mb-1">{{ $material->title }}</h2>
                <p class="mb-0 opacity-75">Learning Material • {{ ucfirst($material->type) }}</p>
            </div>
        </div>
    </div>

    <!-- Main Material Card -->
    <div class="card border-0 shadow-lg rounded-4 p-4 material-card">
        <div class="card-body">

            <!-- Content Section -->
            @if($material->content)
            <div class="mb-4">
                <h4 class="fw-bold text-primary mb-2">
                    <i class="bi bi-file-text"></i> Material Content
                </h4>

                <div class="p-3 rounded-3 bg-light border content-box shadow-sm">
                    <p class="mb-0" style="line-height: 1.7;">
                        {!! nl2br(e($material->content)) !!}
                    </p>
                </div>
            </div>
            @endif

            <!-- Attached File -->
            @if($material->file_path)
            <div class="mb-3">
                <h4 class="fw-bold text-primary mb-2">
                    <i class="bi bi-paperclip"></i> Attached File
                </h4>

                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border bg-white shadow-sm">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-file-earmark-text text-primary me-3" style="font-size: 2rem;"></i>

                        <div>
                            <p class="fw-semibold mb-0">{{ basename($material->file_path) }}</p>
                            <small class="text-muted">Click to open or download</small>
                        </div>
                    </div>

                    <a href="{{ asset('storage/' . $material->file_path) }}"
                       target="_blank"
                       class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-download"></i> Open File
                    </a>
                </div>
            </div>
            @endif

        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="{{ route('courses.show', $material->course_id) }}" 
           class="btn btn-outline-primary px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-arrow-left"></i> Back to Course
        </a>
    </div>
</div>

<!-- Custom Styles -->
<style>
    .material-card {
        transition: 0.3s ease;
    }
    .material-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    }

    .content-box {
        transition: 0.3s ease;
        border-left: 4px solid #0d6efd;
    }

    .content-box:hover {
        background: #eef6ff;
        border-left-color: #0b5ed7;
    }
</style>

@endsection
