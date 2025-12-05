<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display a listing of courses
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role == 'dosen') {
            // Dosen hanya melihat course miliknya
            $courses = Course::where('dosen_id', $user->id)
                ->withCount('enrollments')
                ->latest()
                ->get();
        } elseif ($user->role == 'mahasiswa') {
            // Mahasiswa melihat semua course dengan status enrollment
            $courses = Course::with('dosen')
                ->withCount('enrollments')
                ->get()
                ->map(function($course) use ($user) {
                    $course->is_enrolled = Enrollment::where('course_id', $course->id)
                        ->where('student_id', $user->id)
                        ->exists();
                    return $course;
                });
        } else {
            // Admin melihat semua course
            $courses = Course::with('dosen')
                ->withCount('enrollments')
                ->latest()
                ->get();
        }
        
        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course
     */
    public function create()
    {
        // Hanya dosen dan admin yang bisa create course
        if (Auth::user()->role == 'mahasiswa') {
            abort(403, 'Unauthorized action.');
        }
        
        $dosens = User::where('role', 'dosen')->get();
        
        return view('courses.create', compact('dosens'));
    }

    /**
     * Store a newly created course
     */
    public function store(Request $request)
    {
        // Hanya dosen dan admin yang bisa create course
        if (Auth::user()->role == 'mahasiswa') {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:courses,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'semester' => 'required|string|max:20',
            'credits' => 'required|integer|min:1|max:6',
            'dosen_id' => 'required_if:role,admin|exists:users,id'
        ]);

        // Jika dosen yang membuat, otomatis assign ke dirinya sendiri
        if (Auth::user()->role == 'dosen') {
            $validated['dosen_id'] = Auth::id();
        }

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully');
    }

    /**
     * Display the specified course
     */
    public function show($id)
    {
        $course = Course::with([
            'dosen', 
            'materials' => function($query) {
                $query->orderBy('order_number');
            },
            'quizzes' => function($query) {
                $query->latest();
            },
            'discussions' => function($query) {
                $query->latest()->limit(5);
            }
        ])->findOrFail($id);
        
        $user = Auth::user();
        $isEnrolled = false;
        $enrollment = null;
        
        if ($user->role == 'mahasiswa') {
            $enrollment = Enrollment::where('course_id', $id)
                ->where('student_id', $user->id)
                ->first();
            
            $isEnrolled = $enrollment && $enrollment->status == 'active';
        }
        
        // Check if user can manage this course
        $canManage = $user->role == 'admin' || 
                     ($user->role == 'dosen' && $course->dosen_id == $user->id);
        
        return view('courses.show', compact('course', 'isEnrolled', 'canManage', 'enrollment'));
    }

    /**
     * Show the form for editing the course
     */
    public function edit($id)
    {
        $course = Course::findOrFail($id);
        
        // Check authorization
        if (Auth::user()->role == 'dosen' && $course->dosen_id != Auth::id()) {
            abort(403, 'You are not authorized to edit this course.');
        }
        
        if (Auth::user()->role == 'mahasiswa') {
            abort(403, 'Unauthorized action.');
        }
        
        $dosens = User::where('role', 'dosen')->get();
        
        return view('courses.edit', compact('course', 'dosens'));
    }

    /**
     * Update the specified course
     */
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        
        // Check authorization
        if (Auth::user()->role == 'dosen' && $course->dosen_id != Auth::id()) {
            abort(403, 'You are not authorized to update this course.');
        }
        
        if (Auth::user()->role == 'mahasiswa') {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:courses,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'semester' => 'required|string|max:20',
            'credits' => 'required|integer|min:1|max:6',
            'dosen_id' => 'required_if:role,admin|exists:users,id'
        ]);

        // Hanya admin yang bisa mengubah dosen_id
        if (Auth::user()->role != 'admin') {
            unset($validated['dosen_id']);
        }

        $course->update($validated);

        return redirect()
            ->route('courses.show', $id)
            ->with('success', 'Course updated successfully');
    }

    /**
     * Remove the specified course
     */
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        
        // Check authorization
        if (Auth::user()->role == 'dosen' && $course->dosen_id != Auth::id()) {
            abort(403, 'You are not authorized to delete this course.');
        }
        
        if (Auth::user()->role == 'mahasiswa') {
            abort(403, 'Unauthorized action.');
        }
        
        $courseName = $course->name;
        $course->delete();
        
        return redirect()
            ->route('courses.index')
            ->with('success', "Course '{$courseName}' deleted successfully");
    }

    /**
     * Enroll student in a course
     */
    public function enroll($id)
    {
        // Hanya mahasiswa yang bisa enroll
        if (Auth::user()->role != 'mahasiswa') {
            abort(403, 'Only students can enroll in courses.');
        }
        
        $course = Course::findOrFail($id);
        
        // Cek apakah sudah terdaftar
        $existingEnrollment = Enrollment::where('course_id', $id)
            ->where('student_id', Auth::id())
            ->first();
        
        if ($existingEnrollment) {
            if ($existingEnrollment->status == 'active') {
                return redirect()
                    ->route('courses.show', $id)
                    ->with('info', 'You are already enrolled in this course');
            } else {
                // Reaktivasi jika status dropped
                $existingEnrollment->update([
                    'status' => 'active',
                    'enrolled_at' => now()
                ]);
                
                return redirect()
                    ->route('courses.show', $id)
                    ->with('success', 'Successfully re-enrolled in this course');
            }
        }
        
        // Create new enrollment
        Enrollment::create([
            'course_id' => $id,
            'student_id' => Auth::id(),
            'enrolled_at' => now(),
            'status' => 'active'
        ]);

        return redirect()
            ->route('courses.show', $id)
            ->with('success', 'Successfully enrolled in ' . $course->name);
    }

    /**
     * Unenroll student from a course
     */
    public function unenroll($id)
    {
        if (Auth::user()->role != 'mahasiswa') {
            abort(403, 'Unauthorized action.');
        }
        
        $enrollment = Enrollment::where('course_id', $id)
            ->where('student_id', Auth::id())
            ->firstOrFail();
        
        $enrollment->update(['status' => 'dropped']);

        return redirect()
            ->route('courses.show', $id)
            ->with('success', 'Successfully unenrolled from this course');
    }
}