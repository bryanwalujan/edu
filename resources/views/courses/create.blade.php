@extends('layouts.app')
@section('title', 'Create Course')

@section('content')

<style>
    /* Page Title */
    .page-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 2rem;
        position: relative;
        letter-spacing: -0.5px;
    }

    .page-title::after {
        content: "";
        width: 70px;
        height: 4px;
        background: linear-gradient(90deg, #0d6efd, #7b2ff7);
        position: absolute;
        bottom: -10px;
        left: 0;
        border-radius: 10px;
    }

    /* Main Card */
    .form-card {
        background: #ffffff;
        padding: 2rem;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(0,0,0,0.08);
        border: none;
        animation: fadeIn 0.4s ease;
    }

    /* Animasi masuk */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Form Label */
    .form-label {
        font-weight: 700;
        color: #334155;
    }

    /* Input Styling */
    .form-control {
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        transition: 0.3s ease;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
    }

    textarea.form-control {
        resize: none;
    }

    /* Buttons */
    .btn-submit {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        border: none;
        font-weight: 700;
        padding: 12px 22px;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(79,70,229,0.25);
        transition: 0.3s ease;
        color: #fff;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(79,70,229,0.35);
        color: #fff;
    }

    .btn-cancel {
        padding: 12px 22px;
        border-radius: 12px;
        font-weight: 600;
    }

</style>




<div class="container">

    {{-- Title --}}
    <h2 class="page-title">Create New Course</h2>

    {{-- Form Card --}}
    <div class="form-card">

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Course Code</label>
                <input type="text" name="code" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Course Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Semester</label>
                <input type="text" name="semester" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Credits (SKS)</label>
                <input type="number" name="credits" class="form-control" required>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle me-2"></i> Create Course
                </button>

                <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-cancel">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
