@extends('layouts.app')
@section('title', $course->name)

@section('content')

<style>
    .course-header {
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        border-radius: 20px;
        padding: 35px;
        color: white;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .info-badge {
        background: rgba(255,255,255,0.2);
        padding: 8px 14px;
        border-radius: 12px;
        font-weight: 600;
        display: inline-block;
        margin-right: 10px;
        backdrop-filter: blur(4px);
    }

    .tab-card {
        border-radius: 18px;
        border: none;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    .nav-tabs .nav-link {
        font-weight: 600;
        padding: 12px 20px;
        border-radius: 10px 10px 0 0;
    }

    .nav-tabs .nav-link.active {
        background: #fff !important;
        color: #0d6efd !important;
        border-bottom: 3px solid #0d6efd;
    }

    .section-title {
        font-weight: 700;
        margin-bottom: 10px;
        color: #333;
    }
</style>

<div class="container py-4">

    <!-- HEADER CARD -->
    <div class="course-header mb-4">

        <h2 class="fw-bold mb-2">{{ $course->name }}</h2>

        <!-- Info Badges -->
        <div class="mb-3">
            <span class="info-badge"><i class="bi bi-code-square me-1"></i> Code: {{ $course->code }}</span>
            <span class="info-badge"><i class="bi bi-person-badge me-1"></i> Dosen: {{ $course->dosen->name }}</span>
            <span class="info-badge"><i class="bi bi-currency-exchange me-1"></i> {{ $course->credits }} SKS</span>
            <span class="info-badge"><i class="bi bi-calendar-event me-1"></i> {{ $course->semester }}</span>
        </div>

        <!-- Actions -->
        @if(Auth::user()->role == 'mahasiswa' && !$isEnrolled)
        <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
            @csrf
            <button class="btn btn-light text-primary fw-bold px-4 py-2 rounded-pill">
                <i class="bi bi-plus-circle me-1"></i> Enroll in Course
            </button>
        </form>
        @endif

        @if(Auth::user()->role == 'mahasiswa' && $isEnrolled)
        <div class="alert alert-success mt-3 mb-0 fw-semibold">
            <i class="bi bi-check-circle-fill me-2"></i> You are enrolled in this course
        </div>
        @endif

        @if(Auth::user()->role == 'dosen' && $course->dosen_id == Auth::id())
        <div class="mt-3 d-flex gap-2 flex-wrap">
            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning fw-semibold">
                <i class="bi bi-pencil-square me-1"></i> Edit Course
            </a>
            <a href="{{ route('enrollments.index', $course->id) }}" class="btn btn-info fw-semibold text-white">
                <i class="bi bi-people-fill me-1"></i> Manage Students
            </a>
            <a href="{{ route('analytics.course', $course->id) }}" class="btn btn-primary fw-semibold">
                <i class="bi bi-bar-chart-line-fill me-1"></i> View Analytics
            </a>
        </div>
        @endif

    </div>


    <!-- DESCRIPTION CARD -->
    @if($course->description)
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <h5 class="section-title">Course Description</h5>
            <p class="text-muted">{{ $course->description }}</p>
        </div>
    </div>
    @endif


    <!-- TABS -->
    <ul class="nav nav-tabs" id="courseTabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#materials">
                <i class="bi bi-folder2-open me-1"></i> Materials
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#quizzes">
                <i class="bi bi-ui-checks-grid me-1"></i> Quizzes
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#discussions">
                <i class="bi bi-chat-dots me-1"></i> Discussions
            </button>
        </li>
    </ul>


    <!-- TAB CONTENT -->
    <div class="tab-content mt-3">

        <!-- MATERIALS -->
        <div class="tab-pane fade show active" id="materials">
            @if(Auth::user()->role == 'dosen' && $course->dosen_id == Auth::id())
            <a href="{{ route('materials.create', $course->id) }}" class="btn btn-success btn-sm mb-3 fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Add Material
            </a>
            @endif

            @forelse($course->materials as $material)
            <div class="card tab-card mb-3 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">{{ $material->title }}</h5>
                        <span class="badge bg-info">{{ ucfirst($material->type) }}</span>
                    </div>
                    <a href="{{ route('materials.show', [$course->id, $material->id]) }}" class="btn btn-primary btn-sm fw-semibold">
                        View
                    </a>
                </div>
            </div>
            @empty
            <div class="alert alert-primary">No materials available.</div>
            @endforelse
        </div>


        <!-- QUIZZES -->
        <div class="tab-pane fade" id="quizzes">
            @if(Auth::user()->role == 'dosen' && $course->dosen_id == Auth::id())
            <a href="{{ route('quizzes.create', $course->id) }}" class="btn btn-success btn-sm mb-3 fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Create Quiz
            </a>
            @endif

            @forelse($course->quizzes as $quiz)
            <div class="card tab-card mb-3 p-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $quiz->title }}</h5>
                    <small class="text-muted">{{ $quiz->total_questions }} questions • {{ $quiz->duration }} min</small>
                </div>
                <div class="mt-2">
                    <a href="{{ route('quizzes.show', [$course->id, $quiz->id]) }}" class="btn btn-primary btn-sm fw-semibold">
                        View Quiz
                    </a>
                </div>
            </div>
            @empty
            <div class="alert alert-info">No quizzes available yet.</div>
            @endforelse
        </div>


        <!-- DISCUSSIONS -->
        <div class="tab-pane fade" id="discussions">

            <a href="{{ route('discussions.create', $course->id) }}" class="btn btn-success btn-sm mb-3 fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> New Discussion
            </a>

            @forelse($course->discussions as $discussion)
            <div class="card tab-card mb-3 p-3">
                <h5 class="fw-bold">{{ $discussion->title }}</h5>
                <p class="text-muted mb-2">
                    <i class="bi bi-person-circle me-1"></i> {{ $discussion->user->name }}
                    • {{ $discussion->created_at->diffForHumans() }}
                </p>
                <a href="{{ route('discussions.show', [$course->id, $discussion->id]) }}" class="btn btn-primary btn-sm fw-semibold">
                    View Discussion
                </a>
            </div>
            @empty
            <div class="alert alert-warning">No discussions yet.</div>
            @endforelse

        </div>

    </div>


    <!-- FOOTER ACTION -->
    <div class="mt-4">
        <a href="{{ route('courses.index') }}" class="btn btn-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Back to Courses
        </a>
    </div>

</div>

@endsection
