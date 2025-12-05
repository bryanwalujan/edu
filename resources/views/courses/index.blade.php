@extends('layouts.app')
@section('title', 'Courses')

@section('content')

<style>
    /* Global Page Styling */
    .page-title {
        font-size: 2.3rem;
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

    /* Create Button */
    .btn-create {
        font-weight: 700;
        padding: 12px 22px;
        border-radius: 12px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border: none;
        box-shadow: 0 4px 12px rgba(34,197,94,0.3);
        transition: 0.3s ease;
        color: white;
    }

    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(34,197,94,0.4);
        color: #fff;
    }

    /* Course Card */
    .course-card {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        border: none;
        transition: 0.35s ease-in-out;
        box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        height: 100%;
        position: relative;
    }

    .course-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(0,0,0,0.12);
    }

    /* Banner */
    .course-banner {
        height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        color: white;
        background: linear-gradient(135deg, #0d6efd, #7b2ff7);
        position: relative;
    }

    .course-banner::after {
        content: "";
        position: absolute;
        bottom: -25px;
        left: 50%;
        transform: translateX(-50%);
        width: 75%;
        height: 40px;
        background: white;
        border-radius: 20px;
        filter: blur(40px);
        opacity: 0.3;
    }

    /* Course Body */
    .course-body h5 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #0f172a;
    }

    .meta-info {
        color: #64748b;
        font-size: 0.9rem;
    }

    /* Badge */
    .badge-code {
        background: #eef2ff;
        color: #4f46e5;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }

    /* Button Details */
    .btn-details {
        width: 100%;
        padding: 12px;
        border-radius: 14px;
        font-weight: 700;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        border: none;
        box-shadow: 0 4px 15px rgba(79,70,229,0.25);
        transition: 0.3s ease;
        color: white;
    }

    .btn-details:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(79,70,229,0.35);
        color: white;
    }

    /* Empty State */
    .empty-box {
        padding: 4rem 2rem;
        text-align: center;
        color: #94a3b8;
    }

    .empty-box i {
        font-size: 5rem;
        opacity: 0.3;
    }
</style>




<div class="container">

    {{-- Title --}}
    <h2 class="page-title">Explore All Courses</h2>

    {{-- Create Button --}}
    @if(Auth::user()->role == 'dosen')
    <a href="{{ route('courses.create') }}" class="btn btn-create mb-4">
        <i class="bi bi-plus-circle me-2"></i> Create New Course
    </a>
    @endif

    {{-- Courses List --}}
    <div class="row">
        @forelse($courses as $course)
        <div class="col-md-4 mb-4">
            <div class="course-card">

                {{-- Banner Icon --}}
                <div class="course-banner">
                    <i class="bi bi-easel3"></i>
                </div>

                {{-- Body --}}
                <div class="card-body course-body">

                    <h5 class="mb-2">{{ $course->name }}</h5>

                    <span class="badge-code mb-3">{{ $course->code }}</span>

                    <p class="meta-info mt-2 mb-1">
                        <i class="bi bi-lightning me-1"></i> {{ $course->credits }} SKS
                    </p>

                    <p class="meta-info mb-4">
                        <i class="bi bi-calendar-event me-1"></i> Semester {{ $course->semester }}
                    </p>

                    <a href="{{ route('courses.show', $course->id) }}" class="btn btn-details">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-box">
            <i class="bi bi-inbox"></i>
            <p class="mt-2">Belum ada course tersedia.</p>
        </div>
        @endforelse
    </div>

</div>

@endsection
