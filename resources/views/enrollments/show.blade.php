@extends('layouts.app')

@section('title', 'Enrollment Details')

@section('content')
<div class="container-fluid px-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 pt-2">
        <div>
            <h1 class="fw-bold text-primary display-6 mb-1">
                <i class="fas fa-user-graduate me-2"></i> Enrollment Details
            </h1>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('courses.show', $course->id) }}">{{ $course->title }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('enrollments.index', $course->id) }}">Enrollments</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div>

        <a href="{{ route('enrollments.index', $course->id) }}" 
           class="btn btn-outline-primary rounded-pill px-4 shadow-sm hover-lift">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>


    <div class="row g-4">

        <!-- STUDENT CARD -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-5 bg-glass position-relative overflow-hidden">

                <!-- Subtle decorative accent -->
                <span class="position-absolute top-0 end-0 bg-primary opacity-25 rounded-circle" 
                      style="width: 120px; height: 120px; transform: translate(40%, -40%);"></span>

                <div class="card-body text-center p-4">

                    <!-- Avatar -->
                    <div class="avatar-circle mx-auto mb-3 shadow glowing-avatar">
                        {{ strtoupper(substr($enrollment->student->name, 0, 1)) }}
                    </div>

                    <h4 class="fw-bold mb-0 mt-2">{{ $enrollment->student->name }}</h4>
                    <p class="text-muted">{{ $enrollment->student->email }}</p>

                    @php
                        $statusClass = [
                            'active' => 'success',
                            'completed' => 'info',
                            'dropped' => 'danger'
                        ];
                    @endphp

                    <span class="badge bg-{{ $statusClass[$enrollment->status] ?? 'secondary' }} px-3 py-2 rounded-pill mb-3 shadow-sm">
                        {{ ucfirst($enrollment->status) }}
                    </span>

                    <hr class="my-4">

                    <!-- Student Details -->
                    <div class="text-start">

                        <div class="detail-item mb-3">
                            <small class="text-muted">NIM</small>
                            <div class="fw-semibold">{{ $enrollment->student->nim ?? 'N/A' }}</div>
                        </div>

                        <div class="detail-item mb-3">
                            <small class="text-muted">Phone</small>
                            <div class="fw-semibold">{{ $enrollment->student->phone ?? 'N/A' }}</div>
                        </div>

                        <div class="detail-item mb-3">
                            <small class="text-muted">Enrolled Date</small>
                            <div class="fw-semibold">{{ \Carbon\Carbon::parse($enrollment->enrolled_at)->format('M d, Y') }}</div>
                        </div>

                        <div class="detail-item">
                            <small class="text-muted">Duration</small>
                            <div class="fw-semibold">{{ \Carbon\Carbon::parse($enrollment->enrolled_at)->diffForHumans(null, true) }}</div>
                        </div>

                    </div>
                </div>
            </div>
        </div>



        <!-- RIGHT SIDE CONTENT -->
        <div class="col-lg-8">

            <!-- COURSE INFO -->
            <div class="card border-0 shadow-lg rounded-5 mb-4 bg-glass hover-lift">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold text-primary mb-0">
                        <i class="fas fa-book-open me-2"></i> Course Information
                    </h5>
                </div>

                <div class="card-body">

                    <h4 class="fw-semibold">{{ $course->title }}</h4>
                    <p class="text-muted">{{ $course->description }}</p>

                    <div class="row mt-3 g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Course Code</small>
                            <span class="badge bg-primary rounded-pill px-3 py-2">{{ $course->code }}</span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Instructor</small>
                            <div class="fw-semibold">{{ $course->instructor->name ?? 'N/A' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Start Date</small>
                            <div class="fw-semibold">
                                {{ $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('M d, Y') : 'Not Set' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">End Date</small>
                            <div class="fw-semibold">
                                {{ $course->end_date ? \Carbon\Carbon::parse($course->end_date)->format('M d, Y') : 'Not Set' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>





            <!-- PROGRESS -->
            <div class="card border-0 shadow-lg rounded-5 mb-4 bg-glass hover-lift">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold text-primary mb-0">
                        <i class="fas fa-chart-line me-2"></i> Learning Progress
                    </h5>
                </div>

                <div class="card-body">

                    @php
                        $progress = $enrollment->progress ?? 0;
                        $progressClass = $progress >= 75 ? 'success' : ($progress >= 50 ? 'warning' : 'danger');
                    @endphp

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Overall Progress</span>
                            <span class="fw-bold text-muted">{{ $progress }}%</span>
                        </div>

                        <div class="progress rounded-pill shadow-sm" style="height: 20px;">
                            <div class="progress-bar bg-{{ $progressClass }} rounded-pill fw-bold"
                                 style="width: {{ $progress }}%;">
                                {{ $progress }}%
                            </div>
                        </div>
                    </div>

                    <div class="row text-center g-3">

                        <div class="col-md-4">
                            <div class="metric-box shadow-sm rounded-4 p-3">
                                <h3 class="text-primary fw-bold mb-1">{{ $enrollment->completed_materials ?? 0 }}</h3>
                                <small class="text-muted">Materials Completed</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="metric-box shadow-sm rounded-4 p-3">
                                <h3 class="text-success fw-bold mb-1">{{ $enrollment->quiz_attempts ?? 0 }}</h3>
                                <small class="text-muted">Quiz Attempts</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="metric-box shadow-sm rounded-4 p-3">
                                <h3 class="text-info fw-bold mb-1">{{ $enrollment->average_score ?? 0 }}</h3>
                                <small class="text-muted">Average Score</small>
                            </div>
                        </div>

                    </div>

                </div>
            </div>



            <!-- ACTIONS -->
            <div class="card border-0 shadow-lg rounded-5 bg-glass hover-lift">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold text-primary mb-0">
                        <i class="fas fa-cogs me-2"></i> Actions
                    </h5>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">Update Status</label>

                            <form action="{{ route('enrollments.updateStatus', [$course->id, $enrollment->id]) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <div class="input-group shadow-sm">
                                    <select name="status" class="form-select rounded-start border-0 bg-light" required>
                                        <option value="active" {{ $enrollment->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="completed" {{ $enrollment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="dropped" {{ $enrollment->status == 'dropped' ? 'selected' : '' }}>Dropped</option>
                                    </select>

                                    <button type="submit" class="btn btn-primary px-4 rounded-end">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                            </form>

                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Remove Enrollment</label>

                            <button type="button" class="btn btn-danger w-100 rounded-pill shadow-sm"
                                    onclick="confirmDelete()">
                                <i class="fas fa-trash me-1"></i> Remove from Course
                            </button>

                            <form id="delete-form" action="{{ route('enrollments.destroy', [$course->id, $enrollment->id]) }}"
                                  method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>


@push('styles')
<style>
    /* GLASS EFFECT */
    .bg-glass {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
    }

    /* Avatar */
    .avatar-circle {
        width: 95px;
        height: 95px;
        font-size: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #007bff, #0056d6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        transition: 0.3s ease;
    }

    .glowing-avatar {
        box-shadow: 0 0 15px rgba(0, 123, 255, 0.5);
    }

    /* Card Lift Hover */
    .hover-lift {
        transition: 0.25s ease;
    }
    .hover-lift:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 35px rgba(0, 0, 0, 0.12) !important;
    }

    /* Metric Boxes */
    .metric-box {
        transition: 0.25s ease;
    }
    .metric-box:hover {
        transform: translateY(-4px);
        background: rgba(0, 123, 255, 0.05);
    }
</style>
@endpush

@push('scripts')
<script>
    function confirmDelete() {
        if (confirm('Are you sure you want to remove this student from the course?')) {
            document.getElementById('delete-form').submit();
        }
    }
</script>
@endpush

@endsection
