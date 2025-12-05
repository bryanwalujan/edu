@extends('layouts.app')

@section('title', 'Manage Enrollments - ' . $course->title)

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1 text-primary">{{ $course->title }}</h1>
            <p class="text-muted mb-2">{{ $course->description }}</p>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('courses.index') }}">Courses</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('courses.show', $course->id) }}">{{ $course->title }}</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <strong>Enrollments</strong>
                    </li>
                </ol>
            </nav>
        </div>

        <div>
            <a href="{{ route('courses.show', $course->id) }}"
               class="btn btn-light border me-2 rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('enrollments.create', $course->id) }}"
               class="btn btn-primary rounded-pill px-3 shadow-sm">
                <i class="fas fa-user-plus me-1"></i> Add Student
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="stats-card bg-white shadow-sm rounded-4 p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-square bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Total Enrolled</p>
                        <h3 class="fw-bold mb-0">{{ $enrollments->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stats-card bg-white shadow-sm rounded-4 p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-square bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="fas fa-user-check fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Active</p>
                        <h3 class="fw-bold mb-0">{{ $enrollments->where('status','active')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stats-card bg-white shadow-sm rounded-4 p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-square bg-info bg-opacity-10 text-info rounded-3 p-3">
                        <i class="fas fa-graduation-cap fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Completed</p>
                        <h3 class="fw-bold mb-0">{{ $enrollments->where('status','completed')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stats-card bg-white shadow-sm rounded-4 p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-square bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="fas fa-user-times fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Dropped</p>
                        <h3 class="fw-bold mb-0">{{ $enrollments->where('status','dropped')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Table -->
    <div class="card shadow-sm border-0 rounded-4">

        <div class="card-header bg-white border-0 py-3 px-4 rounded-top-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <h5 class="fw-semibold mb-2 mb-md-0">Enrolled Students</h5>

                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control border-start-0"
                           placeholder="Search students...">
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0 modern-table" id="enrollmentsTable">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4"><input type="checkbox" id="selectAll"></th>
                            <th>Student</th>
                            <th>Email</th>
                            <th>Enrolled</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($enrollments as $enrollment)
                        <tr>
                            <td class="ps-4">
                                <input type="checkbox" class="student-checkbox" value="{{ $enrollment->id }}">
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar shadow-sm bg-primary text-white">
                                        {{ strtoupper(substr($enrollment->student->name,0,1)) }}
                                    </div>
                                    <div class="ms-2">
                                        <div class="fw-semibold">{{ $enrollment->student->name }}</div>
                                        <small class="text-muted">{{ $enrollment->student->nim }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $enrollment->student->email }}</td>

                            <td>
                                <small>{{ \Carbon\Carbon::parse($enrollment->enrolled_at)->format('M d, Y') }}</small><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($enrollment->enrolled_at)->diffForHumans() }}</small>
                            </td>

                            <td>
                                <form method="POST" action="{{ route('enrollments.updateStatus', [$course->id,$enrollment->id]) }}">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="form-select form-select-sm rounded-pill shadow-sm border-0 bg-light"
                                            onchange="this.form.submit()">
                                        <option value="active" {{ $enrollment->status=='active'?'selected':'' }}>Active</option>
                                        <option value="completed" {{ $enrollment->status=='completed'?'selected':'' }}>Completed</option>
                                        <option value="dropped" {{ $enrollment->status=='dropped'?'selected':'' }}>Dropped</option>
                                    </select>
                                </form>
                            </td>

                            <td>
                                @php
                                    $progress = $enrollment->progress;
                                    $color = $progress >= 75 ? 'success' : ($progress >= 50 ? 'warning' : 'danger');
                                @endphp

                                <div class="progress rounded-pill" style="height: 7px;">
                                    <div class="progress-bar bg-{{ $color }}" style="width: {{ $progress }}%"></div>
                                </div>
                                <small class="text-muted">{{ $progress }}%</small>
                            </td>

                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('enrollments.show', [$course->id,$enrollment->id]) }}"
                                       class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <button onclick="confirmDelete({{ $enrollment->id }})"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <form id="delete-form-{{ $enrollment->id }}"
                                      action="{{ route('enrollments.destroy', [$course->id,$enrollment->id]) }}"
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>

        @if($enrollments->count() > 0)
        <div class="card-footer bg-white rounded-bottom-4 py-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">Showing {{ $enrollments->count() }} students</small>
                <div>
                    <span class="text-muted me-2" id="selectedCount">0 selected</span>
                    <button id="bulkRemoveBtn" class="btn btn-sm btn-outline-danger rounded-pill px-3 d-none">
                        <i class="fas fa-trash"></i> Remove Selected
                    </button>
                </div>
            </div>
        </div>
        @endif

    </div>

</div>

@push('styles')
<style>
    .stats-card:hover { transform: translateY(-3px); transition: .2s; }

    .avatar {
        width: 42px; height: 42px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
    }

    .modern-table tbody tr:hover {
        background: #f5faff !important;
    }

    .icon-square {
        display: flex; align-items: center; justify-content: center;
    }
</style>
@endpush

@endsection
