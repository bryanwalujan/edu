@extends('layouts.app')
@section('title', 'My Analytics')

@section('content')
<div class="container py-3">

    {{-- PAGE TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📈 My Learning Analytics</h2>
        <span class="badge bg-primary px-3 py-2 rounded-pill">
            {{ count($analytics) }} Courses Tracked
        </span>
    </div>

    {{-- ANALYTICS CARDS --}}
    <div class="row g-4">

        @foreach($analytics as $data)
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                
                {{-- HEADER --}}
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="fw-bold mb-0 text-primary">
                        {{ $data['course']->name }}
                    </h5>
                </div>

                {{-- BODY --}}
                <div class="card-body px-4 pb-4">

                    {{-- PROGRESS --}}
                    <label class="fw-semibold mb-2 text-secondary">
                        Overall Progress
                    </label>
                    <div class="progress mb-3" style="height: 16px;">
                        <div class="progress-bar 
                            @if($data['progress'] >= 75) bg-success
                            @elseif($data['progress'] >= 50) bg-warning
                            @else bg-danger @endif

                            progress-bar-striped"
                             role="progressbar"
                             style="width: {{ $data['progress'] }}%">
                            {{ number_format($data['progress'], 1) }}%
                        </div>
                    </div>

                    {{-- QUIZ ANALYTICS --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        
                        <div>
                            <p class="mb-1 text-secondary">Average Quiz Score</p>
                            <h4 class="fw-bold text-primary">
                                {{ number_format($data['average_score'], 2) }}%
                            </h4>
                        </div>

                        <div class="text-end">
                            <p class="mb-1 text-secondary">Total Quizzes</p>
                            <span class="badge bg-info rounded-pill px-3 py-2 fs-6">
                                {{ $data['total_quizzes'] }}
                            </span>
                        </div>

                    </div>

                    {{-- LEVEL / PERFORMANCE INDICATOR --}}
                    <div class="mt-4">
                        @php
                            $performance = $data['average_score'];

                            if($performance >= 85) {
                                $label = 'Excellent Performance';
                                $color = 'success';
                            } elseif($performance >= 70) {
                                $label = 'Good Performance';
                                $color = 'primary';
                            } elseif($performance >= 50) {
                                $label = 'Needs Improvement';
                                $color = 'warning';
                            } else {
                                $label = 'Poor Performance';
                                $color = 'danger';
                            }
                        @endphp

                        <span class="badge bg-{{ $color }} px-4 py-2 rounded-pill">
                            {{ $label }}
                        </span>
                    </div>

                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>

{{-- EXTRA CUSTOM STYLES --}}
<style>
    .card {
        transition: 0.25s ease;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }
    .progress-bar {
        font-size: 0.8rem;
        font-weight: 600;
    }
</style>

@endsection
