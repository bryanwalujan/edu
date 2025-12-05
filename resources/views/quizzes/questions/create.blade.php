@extends('layouts.app')
@section('title', 'Add Question')

@section('content')

<div class="container py-4">

    <!-- Header -->
    <div class="bg-primary text-white p-4 rounded-4 shadow-sm mb-4">
        <h2 class="fw-bold mb-1">
            <i class="bi bi-question-circle me-2"></i>
            Add Question
        </h2>
        <p class="opacity-75 mb-0">Quiz: {{ $quiz->title }}</p>
    </div>

    <!-- Card Wrapper -->
    <div class="card border-0 shadow-lg p-4 rounded-4 form-wrapper">

        <form action="{{ route('quizzes.questions.store', [$courseId, $quiz->id]) }}" method="POST">
            @csrf

            <!-- Question -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Question</label>
                <textarea name="question"
                          rows="3"
                          class="form-control form-control-lg rounded-3 shadow-sm border-0 input-focus"
                          placeholder="Write your question here..."
                          required></textarea>
            </div>

            <!-- Type -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Question Type</label>
                <select name="type" id="questionType"
                        class="form-control form-control-lg rounded-3 shadow-sm border-0 input-focus"
                        required>
                    <option value="multiple_choice">Multiple Choice</option>
                    <option value="true_false">True / False</option>
                    <option value="essay">Essay</option>
                </select>
            </div>

            <!-- Multiple Choice Options -->
            <div id="multipleChoiceOptions" class="mb-4">
                <label class="form-label fw-semibold text-primary">Options</label>

                <div id="optionsContainer">
                    <input type="text" name="options[]" class="form-control mb-2 rounded-3 shadow-sm border-0 input-focus" placeholder="Option 1">
                    <input type="text" name="options[]" class="form-control mb-2 rounded-3 shadow-sm border-0 input-focus" placeholder="Option 2">
                    <input type="text" name="options[]" class="form-control mb-2 rounded-3 shadow-sm border-0 input-focus" placeholder="Option 3">
                    <input type="text" name="options[]" class="form-control mb-2 rounded-3 shadow-sm border-0 input-focus" placeholder="Option 4">
                </div>

                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill mt-2" onclick="addOption()">
                    <i class="bi bi-plus-circle me-1"></i> Add Option
                </button>
            </div>

            <!-- Correct Answer -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Correct Answer</label>
                <input type="text"
                       name="correct_answer"
                       class="form-control form-control-lg rounded-3 shadow-sm border-0 input-focus"
                       placeholder="Enter correct answer"
                       required>
                <small class="text-muted">
                    For multiple choice: enter the exact text of the correct option.
                </small>
            </div>

            <!-- Points -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-primary">Points</label>
                <input type="number"
                       name="points"
                       value="10"
                       class="form-control form-control-lg rounded-3 shadow-sm border-0 input-focus"
                       required>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('quizzes.show', [$courseId, $quiz->id]) }}"
                   class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Finish
                </a>

                <button type="submit"
                        class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-check-circle me-1"></i> Add Question
                </button>
            </div>

        </form>

    </div>
</div>

<!-- Styles -->
<style>
    .form-wrapper {
        transition: 0.3s ease;
    }
    .form-wrapper:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.10);
    }
    .input-focus:focus {
        box-shadow: 0 0 0 .25rem rgba(13,110,253,.25) !important;
    }
</style>

<!-- Script Dynamic Options -->
<script>
function addOption() {
    const container = document.getElementById('optionsContainer');
    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'options[]';
    input.className = 'form-control mb-2 rounded-3 shadow-sm border-0 input-focus';
    input.placeholder = 'Option ' + (container.children.length + 1);
    container.appendChild(input);
}

document.getElementById('questionType').addEventListener('change', function() {
    const optionsDiv = document.getElementById('multipleChoiceOptions');
    optionsDiv.style.display = this.value === 'multiple_choice' ? 'block' : 'none';
});
</script>

@endsection
