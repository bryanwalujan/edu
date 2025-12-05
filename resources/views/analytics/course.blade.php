@extends('layouts.app')
@section('title', 'Course Analytics')

@section('content')

<div class="container py-3">

    {{-- PAGE TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📊 Course Analytics</h2>
        <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">{{ $course->name }}</span>
    </div>

    {{-- TOP SUMMARY CARDS --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h6 class="text-muted mb-1">Total Students</h6>
                    <h2 class="fw-bold text-primary">{{ count($studentActivity) }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h6 class="text-muted mb-1">Total Quizzes</h6>
                    <h2 class="fw-bold text-primary">{{ count($quizStats) }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h6 class="text-muted mb-1">Average Score</h6>
                    <h2 class="fw-bold text-primary">
                        {{ number_format(
                            collect($quizStats)->avg('average_score'), 
                        2) }}%
                    </h2>
                </div>
            </div>
        </div>

    </div>

    {{-- STUDENT ACTIVITY TABLE --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3 px-4">
            <h4 class="fw-bold mb-0">👨‍🎓 Student Activity</h4>
        </div>

        <div class="card-body px-4 pb-4">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th class="text-center">Materials Completed</th>
                            <th class="text-center">Avg Quiz Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentActivity as $activity)
                        <tr>
                            <td class="fw-semibold">{{ $activity['student']->name }}</td>

                            <td class="text-center">
                                <span class="badge bg-success px-3 py-2">
                                    {{ $activity['materials_completed'] }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="fw-bold text-primary">
                                    {{ number_format($activity['average_quiz_score'], 2) }}%
                                </div>

                                <div class="progress mt-1" style="height: 6px;">
                                    <div class="progress-bar bg-primary" 
                                         role="progressbar" 
                                         style="width: {{ $activity['average_quiz_score'] }}%">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- QUIZ STATS TABLE --}}
    <div class="card shadow-sm border-0 rounded-4 mb-5">
        <div class="card-header bg-white border-0 py-3 px-4">
            <h4 class="fw-bold mb-0">📝 Quiz Statistics</h4>
        </div>

        <div class="card-body px-4 pb-4">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Quiz</th>
                            <th class="text-center">Attempts</th>
                            <th class="text-center">Average</th>
                            <th class="text-center">Highest</th>
                            <th class="text-center">Lowest</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quizStats as $stat)
                        <tr>
                            <td class="fw-semibold">{{ $stat['quiz']->title }}</td>

                            <td class="text-center">
                                <span class="badge bg-info px-3 py-2">
                                    {{ $stat['attempts'] }}
                                </span>
                            </td>

                            <td class="text-center fw-bold text-primary">
                                {{ number_format($stat['average_score'], 2) }}%
                            </td>

                            <td class="text-center text-success fw-bold">
                                {{ number_format($stat['highest_score'], 2) }}%
                            </td>

                            <td class="text-center text-danger fw-bold">
                                {{ number_format($stat['lowest_score'], 2) }}%
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

{{-- EXTRA ELEGANT STYLES --}}
<style>
    th {
        font-weight: 600;
    }
    .table tbody tr:hover {
        background: #f7f9fc;
    }
</style>

@endsection
