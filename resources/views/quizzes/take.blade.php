@extends('layouts.app')
@section('title', 'Take Quiz')

@section('content')
<div class="container py-4">

    <!-- QUIZ HEADER -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <h2 class="fw-bold mb-1">{{ $quiz->title }}</h2>

            <div class="text-muted mb-3">{{ $quiz->description }}</div>

            <div class="d-flex gap-3 flex-wrap">
                <span class="badge bg-primary fs-6 px-3 py-2 rounded-3">
                    Duration: {{ $quiz->duration }} minutes
                </span>
                <span class="badge bg-success fs-6 px-3 py-2 rounded-3">
                    Total Questions: {{ $quiz->questions->count() }}
                </span>
            </div>
        </div>
    </div>

    <!-- QUIZ FORM -->
    <form action="{{ route('quizzes.submit', [$quiz->course_id, $quiz->id]) }}" method="POST">
        @csrf
        <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">

        @foreach($quiz->questions as $index => $question)
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 py-3 px-4 rounded-top-4">
                <h5 class="mb-0 fw-bold">
                    Question {{ $index + 1 }}
                    <span class="badge bg-info text-dark ms-2">{{ $question->points }} pts</span>
                </h5>
            </div>

            <div class="card-body px-4 pb-4">

                <p class="fs-5 mb-3">{{ $question->question }}</p>

                {{-- MULTIPLE CHOICE --}}
                @if($question->type == 'multiple_choice')
                    <div class="mt-3">
                        @foreach($question->options as $key => $option)
                        <label class="custom-radio mb-2 d-flex align-items-center p-3 rounded-3 shadow-sm w-100">
                            <input type="radio"
                                   name="answers[{{ $question->id }}]"
                                   value="{{ $option }}"
                                   class="me-3"
                                   id="q{{ $question->id }}_{{ $key }}">
                            <span>{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>

                {{-- TRUE / FALSE --}}
                @elseif($question->type == 'true_false')
                    <div class="mt-3">
                        <label class="custom-radio mb-2 d-flex align-items-center p-3 rounded-3 shadow-sm w-100">
                            <input type="radio"
                                   name="answers[{{ $question->id }}]"
                                   value="True"
                                   class="me-3"
                                   id="q{{ $question->id }}_true">
                            <span>True</span>
                        </label>

                        <label class="custom-radio d-flex align-items-center p-3 rounded-3 shadow-sm w-100">
                            <input type="radio"
                                   name="answers[{{ $question->id }}]"
                                   value="False"
                                   class="me-3"
                                   id="q{{ $question->id }}_false">
                            <span>False</span>
                        </label>
                    </div>

                {{-- ESSAY --}}
                @elseif($question->type == 'essay')
                    <textarea 
                        name="answers[{{ $question->id }}]" 
                        class="form-control shadow-sm rounded-3" 
                        rows="4"
                        placeholder="Write your answer here..."></textarea>
                @endif

            </div>
        </div>
        @endforeach

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5 py-3 rounded-4 shadow-sm">
                Submit Quiz
            </button>
        </div>

    </form>
</div>

{{-- EXTRA CSS FOR CUSTOM RADIO --}}
<style>
    .custom-radio {
        border: 1px solid #e5e7eb;
        cursor: pointer;
        transition: 0.2s ease;
        background: #fff;
    }
    .custom-radio:hover {
        border-color: #0d6efd;
        transform: translateY(-2px);
    }
    .custom-radio input[type="radio"] {
        transform: scale(1.3);
    }
</style>
@endsection
