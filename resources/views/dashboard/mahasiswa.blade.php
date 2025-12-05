@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa')
@section('content')

<style>
    /* Page Header */
    .welcome-section {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
    }

    .welcome-content h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .welcome-content p {
        font-size: 0.9375rem;
        color: #64748b;
        margin: 0;
    }

    .welcome-illustration {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: white;
    }

    /* Stats Overview */
    .stats-overview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .stat-card-header {
        display: flex;
        align-items: center;
        gap: 1rem;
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

    .stat-icon.primary {
        background: #dbeafe;
        color: #2563eb;
    }

    .stat-icon.success {
        background: #d1fae5;
        color: #10b981;
    }

    .stat-icon.warning {
        background: #fef3c7;
        color: #f59e0b;
    }

    .stat-info {
        flex: 1;
    }

    .stat-label {
        font-size: 0.8125rem;
        color: #64748b;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1;
    }

    /* Section Header */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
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

    .view-all-link {
        font-size: 0.875rem;
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .view-all-link:hover {
        color: #1e40af;
    }

    /* Course Grid */
    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .course-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .course-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transform: translateY(-4px);
        border-color: #cbd5e1;
    }

    .course-header {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
    }

    .course-code {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        background: white;
        border: 1px solid #e2e8f0;
        color: #475569;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        font-family: 'Courier New', monospace;
        margin-bottom: 0.75rem;
        letter-spacing: 0.5px;
    }

    .course-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .course-body {
        padding: 1.5rem;
        flex: 1;
    }

    .course-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #64748b;
        margin-bottom: 0.75rem;
    }

    .course-meta i {
        color: #94a3b8;
    }

    .course-description {
        font-size: 0.875rem;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .course-stats {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        border-top: 1px solid #f1f5f9;
        margin-bottom: 1rem;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8125rem;
    }

    .stat-item i {
        color: #94a3b8;
    }

    .stat-item-value {
        font-weight: 600;
        color: #334155;
    }

    .course-footer {
        padding: 0 1.5rem 1.5rem;
    }

    .btn-view-course {
        width: 100%;
        padding: 0.75rem;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-view-course:hover {
        background: #1e40af;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    /* Empty State */
    .empty-state {
        background: white;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        padding: 4rem 2rem;
        text-align: center;
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 1.5rem;
        background: #f8fafc;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #cbd5e1;
    }

    .empty-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
    }

    .empty-text {
        font-size: 0.9375rem;
        color: #64748b;
        margin-bottom: 1.5rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-browse {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: #2563eb;
        color: white;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-browse:hover {
        background: #1e40af;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    /* Progress Badge */
    .progress-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.25rem 0.625rem;
        background: #d1fae5;
        color: #065f46;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .welcome-section {
            flex-direction: column;
            text-align: center;
        }

        .courses-grid {
            grid-template-columns: 1fr;
        }

        .stats-overview {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .welcome-section {
            padding: 1.5rem;
        }

        .welcome-content h2 {
            font-size: 1.5rem;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
    }
</style>

<!-- Welcome Section -->
<div class="welcome-section">
    <div class="welcome-content">
        <h2>Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
        <p>Kelola pembelajaran Anda dan pantau progress course yang sedang diikuti</p>
    </div>
    <div class="welcome-illustration">
        <i class="bi bi-mortarboard-fill"></i>
    </div>
</div>

<!-- Stats Overview -->
<div class="stats-overview">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon primary">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Courses</div>
                <div class="stat-value">{{ $enrollments->count() }}</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon success">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Active Courses</div>
                <div class="stat-value">{{ $enrollments->where('status', 'active')->count() ?? $enrollments->count() }}</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon warning">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">In Progress</div>
                <div class="stat-value">{{ $enrollments->count() }}</div>
            </div>
        </div>
    </div>
</div>

<!-- My Courses Section -->
<div class="section-header">
    <h3 class="section-title">
        <i class="bi bi-journals"></i>
        My Courses
    </h3>
    <a href="{{ route('courses.index') }}" class="view-all-link">
        Browse All Courses
        <i class="bi bi-arrow-right"></i>
    </a>
</div>

@if($enrollments->count() > 0)
<div class="courses-grid">
    @foreach($enrollments as $enrollment)
    <div class="course-card">
        <div class="course-header">
            <span class="course-code">{{ $enrollment->course->code }}</span>
            <h4 class="course-title">{{ $enrollment->course->name }}</h4>
        </div>
        
        <div class="course-body">
            <div class="course-meta">
                <i class="bi bi-person"></i>
                <span>{{ $enrollment->course->dosen->name ?? 'Dosen' }}</span>
            </div>

            @if($enrollment->course->description)
            <div class="course-description">
                {{ $enrollment->course->description }}
            </div>
            @endif

            <div class="course-stats">
                <div class="stat-item">
                    <i class="bi bi-calendar-check"></i>
                    <span class="stat-item-value">
                        {{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('d M Y') : 'N/A' }}
                    </span>
                </div>
                @if(isset($enrollment->progress))
                <div class="stat-item">
                    <span class="progress-badge">
                        <i class="bi bi-graph-up"></i>
                        {{ $enrollment->progress }}% Complete
                    </span>
                </div>
                @endif
            </div>
        </div>

        <div class="course-footer">
            <a href="{{ route('courses.show', $enrollment->course_id) }}" class="btn-view-course">
                <i class="bi bi-arrow-right-circle"></i>
                View Course
            </a>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="empty-state">
    <div class="empty-icon">
        <i class="bi bi-journal-x"></i>
    </div>
    <div class="empty-title">Belum Ada Course Terdaftar</div>
    <div class="empty-text">
        Mulai perjalanan belajar Anda dengan mendaftar ke course yang tersedia
    </div>
    <a href="{{ route('courses.index') }}" class="btn-browse">
        <i class="bi bi-search"></i>
        Browse Available Courses
    </a>
</div>
@endif

@endsection