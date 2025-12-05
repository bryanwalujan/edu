<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAttempt;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);
        $quizzes = Quiz::where('course_id', $courseId)->get();
        
        return view('quizzes.index', compact('course', 'quizzes'));
    }

    public function create($courseId)
    {
        $course = Course::findOrFail($courseId);
        return view('quizzes.create', compact('course'));
    }

    public function store(Request $request, $courseId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|integer',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date'
        ]);

        $quiz = Quiz::create([
            'course_id' => $courseId,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'duration' => $validated['duration'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time']
        ]);

        return redirect()->route('quizzes.questions.create', [$courseId, $quiz->id])
            ->with('success', 'Quiz created. Now add questions');
    }

    public function show($courseId, $id)
    {
        $quiz = Quiz::with('questions')->findOrFail($id);
        
        $attempt = QuizAttempt::where('quiz_id', $id)
            ->where('student_id', Auth::id())
            ->latest()
            ->first();
        
        return view('quizzes.show', compact('quiz', 'attempt'));
    }

    public function start($courseId, $id)
    {
        $quiz = Quiz::with('questions')->findOrFail($id);
        
        $attempt = QuizAttempt::create([
            'quiz_id' => $id,
            'student_id' => Auth::id(),
            'started_at' => now()
        ]);

        return view('quizzes.take', compact('quiz', 'attempt'));
    }

    public function submit(Request $request, $courseId, $id)
    {
        $attempt = QuizAttempt::findOrFail($request->attempt_id);
        $quiz = Quiz::with('questions')->findOrFail($id);
        
        $answers = $request->answers;
        $score = 0;
        $totalPoints = 0;

        foreach ($quiz->questions as $question) {
            $totalPoints += $question->points;
            
            if (isset($answers[$question->id])) {
                if ($question->type == 'multiple_choice' || $question->type == 'true_false') {
                    if ($answers[$question->id] == $question->correct_answer) {
                        $score += $question->points;
                    }
                }
            }
        }

        $finalScore = $totalPoints > 0 ? ($score / $totalPoints) * 100 : 0;

        $attempt->update([
            'answers' => $answers,
            'score' => $finalScore,
            'submitted_at' => now()
        ]);

        return redirect()->route('quizzes.show', [$courseId, $id])
            ->with('success', 'Quiz submitted successfully. Score: ' . number_format($finalScore, 2));
    }
}
