@extends('layouts.app')

@section('content')
<style>
    /* Professional Dashboard Styles */
    .dashboard-wrapper {
        background: #f8f9fa;
        min-height: 100vh;
        padding: 2rem 0;
    }

    /* Header Section */
    .page-header {
        background: white;
        border-radius: 8px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        border-left: 4px solid #0d6efd;
    }

    .page-header h1 {
        font-size: 1.75rem;
        font-weight: 600;
        color: #212529;
        margin: 0 0 0.25rem 0;
    }

    .page-header .text-muted {
        font-size: 0.95rem;
    }

    .page-header .time-info {
        font-size: 0.875rem;
        color: #6c757d;
    }

    /* Stats Cards */
    .stats-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        height: 100%;
    }

    .stats-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }

    .stats-icon {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stats-icon.blue {
        background: #e7f1ff;
        color: #0d6efd;
    }

    .stats-icon.green {
        background: #d1f4e0;
        color: #198754;
    }

    .stats-icon.orange {
        background: #fff4e6;
        color: #fd7e14;
    }

    .stats-icon.purple {
        background: #f3e8ff;
        color: #6f42c1;
    }

    .stats-label {
        font-size: 0.875rem;
        color: #6c757d;
        font-weight: 500;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stats-value {
        font-size: 2rem;
        font-weight: 700;
        color: #212529;
        margin-bottom: 0.5rem;
    }

    .stats-info {
        font-size: 0.875rem;
        color: #6c757d;
    }

    .progress-thin {
        height: 4px;
        margin-top: 1rem;
        background: #e9ecef;
    }

    /* Content Cards */
    .content-section {
        background: white;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }

    .section-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
        background: #fafbfc;
    }

    .section-header h5 {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 600;
        color: #212529;
    }

    .section-body {
        padding: 1.5rem;
    }

    /* Tables */
    .data-table {
        margin: 0;
    }

    .data-table thead th {
        background: #fafbfc;
        border-top: none;
        border-bottom: 2px solid #e9ecef;
        color: #495057;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .data-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        color: #495057;
        border-bottom: 1px solid #f1f3f5;
    }

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .data-table tbody tr:hover {
        background: #f8f9fa;
    }

    /* Badges */
    .tag {
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 600;
        display: inline-block;
    }

    .tag-blue {
        background: #e7f1ff;
        color: #0d6efd;
    }

    .tag-green {
        background: #d1f4e0;
        color: #198754;
    }

    .tag-orange {
        background: #fff4e6;
        color: #fd7e14;
    }

    .tag-gray {
        background: #e9ecef;
        color: #495057;
    }

    /* List Items */
    .list-item {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f1f3f5;
        transition: background 0.2s;
    }

    .list-item:hover {
        background: #f8f9fa;
    }

    .list-item:last-child {
        border-bottom: none;
    }

    .list-item-title {
        font-weight: 600;
        color: #212529;
        margin-bottom: 0.25rem;
        font-size: 0.9375rem;
    }

    .list-item-subtitle {
        color: #6c757d;
        font-size: 0.875rem;
        margin-bottom: 0.125rem;
    }

    .list-item-meta {
        color: #adb5bd;
        font-size: 0.8125rem;
    }

    .list-item-time {
        color: #adb5bd;
        font-size: 0.8125rem;
        white-space: nowrap;
    }

    /* Empty State */
    .empty-box {
        text-align: center;
        padding: 3rem 1.5rem;
        color: #adb5bd;
    }

    .empty-box i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    .empty-box p {
        margin: 0;
        color: #6c757d;
    }

    /* Scrollbar */
    .scroll-area {
        max-height: 400px;
        overflow-y: auto;
    }

    .scroll-area::-webkit-scrollbar {
        width: 6px;
    }

    .scroll-area::-webkit-scrollbar-track {
        background: #f1f3f5;
    }

    .scroll-area::-webkit-scrollbar-thumb {
        background: #adb5bd;
        border-radius: 3px;
    }

    .scroll-area::-webkit-scrollbar-thumb:hover {
        background: #868e96;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-wrapper {
            padding: 1rem 0;
        }

        .page-header {
            padding: 1.25rem 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .stats-value {
            font-size: 1.75rem;
        }

        .stats-card {
            padding: 1.25rem;
        }

        .section-body {
            padding: 1rem;
        }

        .list-item {
            padding: 1rem;
        }
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid px-4">
        {{-- Header --}}
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>Dashboard Admin</h1>
                    <p class="text-muted mb-0">Selamat datang, <strong>{{ Auth::user()->name }}</strong></p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="time-info">
                        <div>{{ now()->format('l, d F Y') }}</div>
                        <div>{{ now()->format('H:i') }} WIB</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="bi bi-book"></i>
                    </div>
                    <div class="stats-label">Total Courses</div>
                    <div class="stats-value">{{ $totalCourses }}</div>
                    <div class="stats-info">Active learning programs</div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon green">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stats-label">Total Mahasiswa</div>
                    <div class="stats-value">{{ $totalStudents }}</div>
                    <div class="stats-info">Registered students</div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon orange">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div class="stats-label">Total Dosen</div>
                    <div class="stats-value">{{ $totalDosen }}</div>
                    <div class="stats-info">Active lecturers</div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon purple">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <div class="stats-label">Active Enrollments</div>
                    <div class="stats-value">{{ $activeEnrollments }}</div>
                    <div class="stats-info">dari {{ $totalEnrollments }} total</div>
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-primary" role="progressbar" 
                             style="width: {{ $totalEnrollments > 0 ? ($activeEnrollments/$totalEnrollments)*100 : 0 }}%" 
                             aria-valuenow="{{ $activeEnrollments }}" 
                             aria-valuemin="0" 
                             aria-valuemax="{{ $totalEnrollments }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="row">
            {{-- Popular Courses --}}
            <div class="col-lg-7">
                <div class="content-section">
                    <div class="section-header">
                        <h5><i class="bi bi-trophy me-2"></i>Course Terpopuler</h5>
                    </div>
                    <div class="section-body p-0">
                        <div class="table-responsive">
                            <table class="table data-table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Course</th>
                                        <th>Dosen</th>
                                        <th class="text-center">Students</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($popularCourses ?? [] as $course)
                                    <tr>
                                        <td>
                                            <span class="tag tag-blue">{{ $course->code }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $course->name }}</strong>
                                        </td>
                                        <td>{{ $course->dosen->name ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="tag tag-green">
                                                {{ $course->enrollments_count }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="p-0">
                                            <div class="empty-box">
                                                <i class="bi bi-inbox"></i>
                                                <p>Belum ada data course</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Enrollments --}}
            <div class="col-lg-5">
                <div class="content-section">
                    <div class="section-header">
                        <h5><i class="bi bi-clock-history me-2"></i>Enrollment Terbaru</h5>
                    </div>
                    <div class="section-body p-0 scroll-area">
                        @forelse($recentEnrollments ?? [] as $enrollment)
                        <div class="list-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="list-item-title">
                                        {{ $enrollment->student->name ?? '-' }}
                                    </div>
                                    <div class="list-item-subtitle">
                                        {{ $enrollment->course->name ?? '-' }}
                                    </div>
                                    <div class="list-item-meta">
                                        {{ $enrollment->course->code ?? '-' }}
                                    </div>
                                </div>
                                <div class="list-item-time">
                                    {{ $enrollment->enrolled_at ? $enrollment->enrolled_at->diffForHumans() : '' }}
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-box">
                            <i class="bi bi-calendar-x"></i>
                            <p>Belum ada enrollment</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Activities --}}
        <div class="row">
            <div class="col-12">
                <div class="content-section">
                    <div class="section-header">
                        <h5><i class="bi bi-activity me-2"></i>Aktivitas Terbaru</h5>
                    </div>
                    <div class="section-body p-0">
                        <div class="table-responsive">
                            <table class="table data-table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Activity</th>
                                        <th>Description</th>
                                        <th>Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentActivities ?? [] as $activity)
                                    <tr>
                                        <td>
                                            <strong>{{ $activity->user->name ?? '-' }}</strong>
                                        </td>
                                        <td>
                                            <span class="tag tag-orange">{{ $activity->activity_type }}</span>
                                        </td>
                                        <td>{{ Str::limit($activity->description, 50) }}</td>
                                        <td class="text-muted">
                                            {{ $activity->activity_at ? $activity->activity_at->diffForHumans() : '' }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="p-0">
                                            <div class="empty-box">
                                                <i class="bi bi-journal-x"></i>
                                                <p>Belum ada aktivitas tercatat</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection