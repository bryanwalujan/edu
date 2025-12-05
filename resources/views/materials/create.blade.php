@extends('layouts.app')
@section('title', 'Add Material')
@section('content')

<div class="container py-4">

    <!-- Header -->
    <div class="bg-primary text-white p-4 rounded-4 shadow-sm mb-4">
        <h2 class="fw-bold mb-1"><i class="bi bi-journal-plus"></i> Add Material</h2>
        <p class="mb-0 opacity-75">Course: {{ $course->name }}</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-lg rounded-4 p-4 form-wrapper">

        <form action="{{ route('materials.store', $course->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Title -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Material Title</label>
                <input type="text" name="title" 
                       class="form-control form-control-lg rounded-3 shadow-sm border-0 input-focus"
                       placeholder="Enter material title..." required>
            </div>

            <!-- Type -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Material Type</label>
                <select name="type" 
                        class="form-select form-select-lg rounded-3 shadow-sm border-0 input-focus" required>
                    <option value="document">📄 Document</option>
                    <option value="video">🎥 Video</option>
                    <option value="presentation">🖥️ Presentation</option>
                    <option value="link">🔗 Link</option>
                </select>
            </div>

            <!-- Content -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Description / Content</label>
                <textarea name="content" rows="5"
                          class="form-control rounded-3 shadow-sm border-0 input-focus"
                          placeholder="Write the material content or description..."></textarea>
            </div>

            <!-- File Upload -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Attach File (Optional)</label>
                <div class="upload-box p-4 border rounded-4 shadow-sm text-center">
                    <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                    <p class="mb-2 mt-2 fw-semibold">Drop file here or click to upload</p>
                    <input type="file" name="file" class="form-control mt-2">
                </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end mt-4 gap-2">
                <a href="{{ route('courses.show', $course->id) }}" 
                   class="btn btn-outline-primary px-4 py-2 rounded-pill">
                    <i class="bi bi-arrow-left"></i> Cancel
                </a>

                <button type="submit" 
                        class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-plus-circle"></i> Add Material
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

    .upload-box:hover {
        background: #f4f9ff;
        border-color: #0d6efd;
        cursor: pointer;
        transition: 0.2s ease-in-out;
    }

    .upload-box input[type="file"] {
        border: none;
        background: transparent;
    }
</style>

@endsection
