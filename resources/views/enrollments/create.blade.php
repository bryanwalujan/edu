@extends('layouts.app')

@section('title', 'Add Student - ' . $course->title)

@section('content')
<div class="container-fluid px-4 fade-in">

    <!-- Header -->
    <div class="header-section mb-4 pb-2">
        <h1 class="page-title">Add Student to Course</h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                <li class="breadcrumb-item"><a href="{{ route('courses.show', $course->id) }}">{{ $course->title }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enrollments.index', $course->id) }}">Enrollments</a></li>
                <li class="breadcrumb-item active">Add Student</li>
            </ol>
        </nav>

        <div class="header-accent"></div>
    </div>


    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- Course Info Card -->
            <div class="card premium-card shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-book fa-2x"></i>
                        </div>

                        <div class="flex-grow-1 ms-3">
                            <h4 class="fw-bold">{{ $course->title }}</h4>
                            <p class="text-muted">{{ $course->description }}</p>

                            <div class="d-flex flex-wrap gap-3 mt-2">
                                <span class="badge bg-primary px-3 py-2">{{ $course->code }}</span>

                                <span class="text-muted small">
                                    <i class="fas fa-chalkboard-teacher me-1 text-primary"></i>
                                    {{ $course->instructor->name ?? 'No Instructor' }}
                                </span>

                                <span class="text-muted small">
                                    <i class="fas fa-calendar me-1 text-primary"></i>
                                    {{ $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('M d, Y') : 'Not Set' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Enrollment Form -->
            <div class="card premium-card shadow-sm">
                <div class="card-header bg-white py-3 border-0 border-bottom rounded-top">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="fas fa-user-plus me-2"></i>Enroll New Student
                    </h5>
                </div>

                <div class="card-body p-4">

                    {{-- Form Errors --}}
                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show p-3" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Please fix the following:</strong>
                        <ul class="mt-2 mb-0 small">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif


                    @if($students->count() > 0)
                    <form action="{{ route('enrollments.store', $course->id) }}" method="POST" id="enrollmentForm">
                        @csrf

                        <!-- Select Student -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Select Student <span class="text-danger">*</span></label>

                            <select name="student_id"
                                    id="student_id"
                                    class="form-select form-select-lg rounded-3 @error('student_id') is-invalid @enderror"
                                    required>

                                <option value="">-- Choose a student --</option>

                                @foreach($students as $student)
                                <option value="{{ $student->id }}"
                                        {{ old('student_id') == $student->id ? 'selected' : '' }}
                                        data-email="{{ $student->email }}"
                                        data-nim="{{ $student->nim ?? 'N/A' }}">
                                    {{ $student->name }} ({{ $student->nim ?? 'No NIM' }})
                                </option>
                                @endforeach
                            </select>

                            @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Student Info Preview -->
                        <div id="studentInfo" class="student-info-box d-none rounded-3 p-3">
                            <div class="d-flex">
                                <i class="fas fa-user-circle text-primary fa-3x"></i>

                                <div class="ms-3">
                                    <h6 class="mb-1 fw-bold">Student Details</h6>

                                    <small><strong>Name:</strong> <span id="infoName"></span></small><br>
                                    <small><strong>NIM:</strong> <span id="infoNim"></span></small><br>
                                    <small><strong>Email:</strong> <span id="infoEmail"></span></small>
                                </div>
                            </div>
                        </div>

                        <!-- Row Inputs -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Enrollment Date</label>
                                <input type="date" 
                                       name="enrolled_at" 
                                       class="form-control rounded-3"
                                       value="{{ old('enrolled_at', date('Y-m-d')) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="status" class="form-select rounded-3">
                                    <option value="active">Active</option>
                                    <option value="completed">Completed</option>
                                    <option value="dropped">Dropped</option>
                                </select>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" rows="3" class="form-control rounded-3">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Notification -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" checked id="sendNotification" name="send_notification">
                            <label for="sendNotification" class="form-check-label">
                                Send email notification
                            </label>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ route('enrollments.index', $course->id) }}" class="btn btn-outline-secondary rounded-3 px-4">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                                <i class="fas fa-user-plus me-2"></i>Enroll Student
                            </button>
                        </div>
                    </form>


                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-user-slash fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">No Available Students</h5>
                        <p class="text-muted">All students are already enrolled.</p>

                        <a href="{{ route('enrollments.index', $course->id) }}" class="btn btn-outline-primary rounded-3 px-4">
                            Back
                        </a>
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>


@push('styles')
<style>
    .fade-in { animation: fadeIn 0.4s ease-in-out; }

    .header-section { position: relative; }
    .header-accent {
        width: 80px;
        height: 4px;
        background: #0d6efd;
        border-radius: 2px;
        margin-top: 12px;
    }

    .page-title {
        font-weight: 700;
        color: #0d6efd;
        letter-spacing: .5px;
    }

    .premium-card {
        border-radius: 15px;
        transition: .2s ease;
    }
    .premium-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    .icon-box {
        padding: 16px;
        border-radius: 12px;
    }

    .student-info-box {
        background: #e8f1ff;
        border-left: 5px solid #0d6efd;
        animation: fadeIn .3s ease;
    }

    @keyframes fadeIn {
        from { opacity:0; transform: translateY(6px); }
        to { opacity:1; transform: translateY(0); }
    }
</style>
@endpush


@push('scripts')
<script>
    document.getElementById('student_id')?.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const info = document.getElementById('studentInfo');

        if (this.value) {
            document.getElementById('infoName').textContent = selected.text;
            document.getElementById('infoEmail').textContent = selected.dataset.email;
            document.getElementById('infoNim').textContent = selected.dataset.nim;
            info.classList.remove('d-none');
        } else {
            info.classList.add('d-none');
        }
    });
</script>
@endpush

@endsection
