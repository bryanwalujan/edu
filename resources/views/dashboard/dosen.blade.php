@extends('layouts.app')
@section('title', 'Dashboard Dosen')
@section('content')

<style>
    /* Page Header */
    .page-title {
        margin-bottom: 2rem;
    }

    .page-title h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .page-subtitle {
        font-size: 0.9375rem;
        color: #64748b;
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-box {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }

    .stat-box:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-icon.blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .stat-icon.green {
        background: #d1fae5;
        color: #10b981;
    }

    .stat-icon.purple {
        background: #f3e8ff;
        color: #9333ea;
    }

    .stat-icon.orange {
        background: #fed7aa;
        color: #ea580c;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1;
    }

    .stat-footer {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.8125rem;
        color: #64748b;
    }

    .stat-footer i {
        margin-right: 0.25rem;
    }

    /* Section Header */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title i {
        color: #2563eb;
    }

    /* Action Buttons */
    .btn-primary-custom {
        background: #2563eb;
        color: white;
        border: none;
        padding: 0.625rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-primary-custom:hover {
        background: #1e40af;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    /* Table Container */
    .table-container {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        margin: 0;
    }

    .data-table thead {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }

    .data-table thead th {
        padding: 1rem 1.5rem;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .data-table tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .data-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Course Code Badge */
    .course-code {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        background: #eff6ff;
        color: #1e40af;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 600;
        font-family: 'Courier New', monospace;
    }

    /* Course Name */
    .course-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .course-description {
        font-size: 0.8125rem;
        color: #64748b;
    }

    /* Students Count Badge */
    .students-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        background: #d1fae5;
        color: #065f46;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 600;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-action {
        padding: 0.5rem 0.875rem;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .btn-view {
        background: #eff6ff;
        color: #1e40af;
    }

    .btn-view:hover {
        background: #dbeafe;
        color: #1e40af;
    }

    .btn-analytics {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-analytics:hover {
        background: #fde68a;
        color: #92400e;
    }

    .btn-edit {
        background: #f3e8ff;
        color: #6b21a8;
    }

    .btn-edit:hover {
        background: #e9d5ff;
        color: #6b21a8;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #94a3b8;
    }

    .empty-state-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        font-size: 0.9375rem;
        color: #64748b;
        margin-bottom: 1.5rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .action-buttons {
            flex-direction: column;
            width: 100%;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }

        .data-table thead th,
        .data-table tbody td {
            padding: 0.75rem 1rem;
        }
    }
</style>

<!-- Page Header -->
<div class="page-title">
    <h2>Dashboard Dosen</h2>
    <p class="page-subtitle">Kelola courses dan pantau performa mahasiswa Anda</p>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-header">
            <div class="stat-icon blue">
                <i class="bi bi-book"></i>
            </div>
        </div>
        <div class="stat-label">Total Courses</div>
        <div class="stat-value">{{ $courses->count() }}</div>
        <div class="stat-footer">
            <i class="bi bi-arrow-up-right"></i>
            Courses yang Anda kelola
        </div>
    </div>

    <div class="stat-box">
        <div class="stat-header">
            <div class="stat-icon green">
                <i class="bi bi-people"></i>
            </div>
        </div>
        <div class="stat-label">Total Students</div>
        <div class="stat-value">{{ $totalStudents }}</div>
        <div class="stat-footer">
            <i class="bi bi-person-check"></i>
            Mahasiswa aktif terdaftar
        </div>
    </div>

    <div class="stat-box">
        <div class="stat-header">
            <div class="stat-icon purple">
                <i class="bi bi-clipboard-check"></i>
            </div>
        </div>
        <div class="stat-label">Avg. Enrollment</div>
        <div class="stat-value">{{ $courses->count() > 0 ? round($totalStudents / $courses->count(), 1) : 0 }}</div>
        <div class="stat-footer">
            <i class="bi bi-graph-up"></i>
            Students per course
        </div>
    </div>

    <div class="stat-box">
        <div class="stat-header">
            <div class="stat-icon orange">
                <i class="bi bi-trophy"></i>
            </div>
        </div>
        <div class="stat-label">Active Courses</div>
        <div class="stat-value">{{ $courses->where('status', 'active')->count() ?? $courses->count() }}</div>
        <div class="stat-footer">
            <i class="bi bi-calendar-check"></i>
            Sedang berlangsung
        </div>
    </div>
</div>

<!-- My Courses Section -->
<div class="section-header">
    <h3 class="section-title">
        <i class="bi bi-journals"></i>
        My Courses
    </h3>
    <a href="{{ route('courses.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-circle"></i>
        Create New Course
    </a>
</div>

<div class="table-container">
    <div class="table-wrapper">
        @if($courses->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th class="text-center">Students</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr>
                    <td>
                        <span class="course-code">{{ $course->code }}</span>
                    </td>
                    <td>
                        <div class="course-name">{{ $course->name }}</div>
                        @if($course->description)
                        <div class="course-description">{{ Str::limit($course->description, 60) }}</div>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="students-badge">
                            <i class="bi bi-people-fill"></i>
                            {{ $course->enrollments_count }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('courses.show', $course->id) }}" class="btn-action btn-view">
                                <i class="bi bi-eye"></i>
                                View
                            </a>
                            <a href="{{ route('analytics.course', $course->id) }}" class="btn-action btn-analytics">
                                <i class="bi bi-graph-up"></i>
                                Analytics
                            </a>
                            <a href="{{ route('courses.edit', $course->id) }}" class="btn-action btn-edit">
                                <i class="bi bi-pencil"></i>
                                Edit
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="bi bi-journal-x"></i>
            </div>
            <div class="empty-state-title">Belum Ada Course</div>
            <div class="empty-state-text">Mulai buat course pertama Anda untuk mengajar mahasiswa</div>
            <a href="{{ route('courses.create') }}" class="btn-primary-custom">
                <i class="bi bi-plus-circle"></i>
                Create Your First Course
            </a>
        </div>
        @endif
    </div>
</div>

@endsection