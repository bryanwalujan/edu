<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);
        $enrollments = Enrollment::where('course_id', $courseId)
            ->with('student')
            ->orderBy('enrolled_at', 'desc')
            ->get();
        
        return view('enrollments.index', compact('course', 'enrollments'));
    }

    public function create($courseId)
    {
        $course = Course::findOrFail($courseId);
        
        // Ambil mahasiswa yang belum terdaftar di course ini
        $enrolledStudentIds = Enrollment::where('course_id', $courseId)
            ->pluck('student_id');
            
        $students = User::where('role', 'mahasiswa')
            ->whereNotIn('id', $enrolledStudentIds)
            ->orderBy('name')
            ->get();
        
        return view('enrollments.create', compact('course', 'students'));
    }

    public function store(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);
        
        $validated = $request->validate([
            'student_id' => 'required|exists:users,id'
        ]);

        // Cek apakah mahasiswa sudah terdaftar
        $existingEnrollment = Enrollment::where('course_id', $courseId)
            ->where('student_id', $validated['student_id'])
            ->first();

        if ($existingEnrollment) {
            return redirect()->back()
                ->withErrors(['student_id' => 'Student is already enrolled in this course'])
                ->withInput();
        }

        try {
            DB::beginTransaction();

            Enrollment::create([
                'course_id' => $courseId,
                'student_id' => $validated['student_id'],
                'enrolled_at' => now(),
                'status' => 'active'
            ]);

            DB::commit();

            return redirect()->route('enrollments.index', $courseId)
                ->with('success', 'Student enrolled successfully');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['error' => 'Failed to enroll student: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function updateStatus(Request $request, $courseId, $id)
    {
        $course = Course::findOrFail($courseId);
        $enrollment = Enrollment::where('id', $id)
            ->where('course_id', $courseId)
            ->firstOrFail();
        
        $validated = $request->validate([
            'status' => 'required|in:active,completed,dropped'
        ]);

        try {
            $enrollment->update([
                'status' => $validated['status'],
                'updated_at' => now()
            ]);

            return redirect()->route('enrollments.index', $courseId)
                ->with('success', 'Enrollment status updated successfully');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Failed to update status: ' . $e->getMessage()]);
        }
    }

    public function destroy($courseId, $id)
    {
        $course = Course::findOrFail($courseId);
        $enrollment = Enrollment::where('id', $id)
            ->where('course_id', $courseId)
            ->firstOrFail();
        
        try {
            DB::beginTransaction();

            $enrollment->delete();

            DB::commit();

            return redirect()->route('enrollments.index', $courseId)
                ->with('success', 'Enrollment removed successfully');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['error' => 'Failed to remove enrollment: ' . $e->getMessage()]);
        }
    }

    public function show($courseId, $id)
    {
        $course = Course::findOrFail($courseId);
        $enrollment = Enrollment::with(['student', 'course'])
            ->where('id', $id)
            ->where('course_id', $courseId)
            ->firstOrFail();
        
        return view('enrollments.show', compact('course', 'enrollment'));
    }
}