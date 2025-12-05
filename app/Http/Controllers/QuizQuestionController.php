<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;

class QuizQuestionController extends Controller
{
    public function create($courseId, $quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        return view('quizzes.questions.create', compact('quiz', 'courseId'));
    }

    public function store(Request $request, $courseId, $quizId)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'type' => 'required|in:multiple_choice,essay,true_false',
            'options' => 'nullable|array',
            'correct_answer' => 'nullable|string',
            'points' => 'required|integer'
        ]);

        QuizQuestion::create([
            'quiz_id' => $quizId,
            'question' => $validated['question'],
            'type' => $validated['type'],
            'options' => $validated['options'],
            'correct_answer' => $validated['correct_answer'],
            'points' => $validated['points']
        ]);

        Quiz::findOrFail($quizId)->increment('total_questions');

        return redirect()->route('quizzes.questions.create', [$courseId, $quizId])
            ->with('success', 'Question added successfully');
    }
}