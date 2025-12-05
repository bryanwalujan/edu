<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\MaterialProgress;
use App\Models\QuizAttempt;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function courseAnalytics($courseId)
    {
        $course = Course::with(['enrollments', 'materials', 'quizzes'])->findOrFail($courseId);
        
        // Student activity
        $studentActivity = Enrollment::where('course_id', $courseId)
            ->with(['student'])
            ->get()
            ->map(function($enrollment) use ($courseId) {
                $materialProgress = MaterialProgress::where('student_id', $enrollment->student_id)
                    ->whereHas('material', function($q) use ($courseId) {
                        $q->where('course_id', $courseId);
                    })
                    ->where('is_completed', true)
                    ->count();
                
                $quizScores = QuizAttempt::where('student_id', $enrollment->student_id)
                    ->whereHas('quiz', function($q) use ($courseId) {
                        $q->where('course_id', $courseId);
                    })
                    ->avg('score');
                
                return [
                    'student' => $enrollment->student,
                    'materials_completed' => $materialProgress,
                    'average_quiz_score' => $quizScores ?? 0
                ];
            });
        
        // Quiz statistics
        $quizStats = $course->quizzes->map(function($quiz) {
            return [
                'quiz' => $quiz,
                'attempts' => $quiz->attempts->count(),
                'average_score' => $quiz->attempts->avg('score') ?? 0,
                'highest_score' => $quiz->attempts->max('score') ?? 0,
                'lowest_score' => $quiz->attempts->min('score') ?? 0
            ];
        });
        
        return view('analytics.course', compact('course', 'studentActivity', 'quizStats'));
    }

    public function studentAnalytics()
    {
        $student = Auth::user();
        
        $enrollments = Enrollment::where('student_id', $student->id)
            ->with('course')
            ->get();
        
        $analytics = $enrollments->map(function($enrollment) use ($student) {
            $totalMaterials = $enrollment->course->materials->count();
            $completedMaterials = MaterialProgress::where('student_id', $student->id)
                ->whereHas('material', function($q) use ($enrollment) {
                    $q->where('course_id', $enrollment->course_id);
                })
                ->where('is_completed', true)
                ->count();
            
            $quizScores = QuizAttempt::where('student_id', $student->id)
                ->whereHas('quiz', function($q) use ($enrollment) {
                    $q->where('course_id', $enrollment->course_id);
                })
                ->pluck('score');
            
            return [
                'course' => $enrollment->course,
                'progress' => $totalMaterials > 0 ? ($completedMaterials / $totalMaterials) * 100 : 0,
                'average_score' => $quizScores->avg() ?? 0,
                'total_quizzes' => $quizScores->count()
            ];
        });
        
        return view('analytics.student', compact('analytics'));
    }
}