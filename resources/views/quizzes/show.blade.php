@extends('layouts.app')
@section('title', 'Quiz Details')

@section('content')
<div class="container py-4">

    <!-- QUIZ HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ $quiz->title }}</h2>
            <p class="text-muted">{{ $quiz->description }}</p>
        </div>
        <span class="badge bg-primary fs-6 px-3 py-2 shadow-sm">
            {{ $quiz->total_questions }} Questions
        </span>
    </div>

    <!-- QUIZ INFO CARD -->
    <div class="card shadow-sm mb-4 border-0 rounded-4">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="border rounded-4 p-3 bg-light h-100">
                        <h6 class="text-muted mb-1">Duration</h6>
                        <p class="fs-5 fw-semibold">{{ $quiz->duration }} minutes</p>
                    </div>
                </div>

                @if($quiz->start_time)
                <div class="col-md-4">
                    <div class="border rounded-4 p-3 bg-light h-100">
                        <h6 class="text-muted mb-1">Available From</h6>
                        <p class="fs-5 fw-semibold">{{ $quiz->start_time->format('d M Y H:i') }}</p>
                    </div>
                </div>
                @endif

                @if($quiz->end_time)
                <div class="col-md-4">
                    <div class="border rounded-4 p-3 bg-light h-100">
                        <h6 class="text-muted mb-1">Available Until</h6>
                        <p class="fs-5 fw-semibold">{{ $quiz->end_time->format('d M Y H:i') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- MAHASISWA VIEW -->
    @if(Auth::user()->role == 'mahasiswa')
        @if($attempt && $attempt->submitted_at)
            <div class="alert alert-success shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-2">✔ Quiz Completed</h4>
                <p class="mb-1"><strong>Score:</strong> 
                    <span class="badge bg-success fs-6 ms-2">
                        {{ number_format($attempt->score, 2) }}%
                    </span>
                </p>
                <p><strong>Submitted:</strong> {{ $attempt->submitted_at->format('d M Y H:i') }}</p>
            </div>

        @else
            <div class="text-center my-4">
                <a href="{{ route('quizzes.start', [$quiz->course_id, $quiz->id]) }}" 
                   class="btn btn-lg btn-primary px-5 py-3 rounded-4 shadow-sm">
                    Start Quiz
                </a>
            </div>
        @endif
    @endif

    <!-- DOSEN VIEW -->
    @if(Auth::user()->role == 'dosen')
        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
            <h3 class="fw-bold">Questions</h3>
            <a href="{{ route('quizzes.questions.create', [$quiz->course_id, $quiz->id]) }}" 
               class="btn btn-success rounded-4 px-4 shadow-sm">
               + Add Question
            </a>
        </div>

        <div class="list-group">
            @foreach($quiz->questions as $index => $question)
                <div class="list-group-item shadow-sm border-0 mb-3 rounded-4 p-4">
                    <h5 class="fw-bold">
                        Question {{ $index + 1 }}
                        <span class="badge bg-info text-dark ms-2">{{ $question->points }} pts</span>
                    </h5>

                    <p class="mt-2">{{ $question->question }}</p>

                    <p class="text-muted mb-1">
                        <strong>Type:</strong> {{ ucfirst($question->type) }}
                    </p>

                    @if($question->type == 'multiple_choice')
                        <ul class="mt-2">
                            @foreach($question->options as $option)
                                <li>{{ $option }}</li>
                            @endforeach
                        </ul>
                        <p class="mt-2">
                            <strong>Correct Answer:</strong> 
                            <span class="badge bg-success">{{ $question->correct_answer }}</span>
                        </p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
