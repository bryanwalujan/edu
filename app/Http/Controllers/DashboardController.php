<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display dashboard based on user role
     */
    public function index()
    {
        $user = Auth::user();
        
        // Log aktivitas user
        ActivityLog::create([
            'user_id' => $user->id,
            'activity_type' => 'dashboard_access',
            'description' => "User {$user->name} mengakses dashboard {$user->role}",
            'activity_at' => now(),
        ]);

        return match($user->role) {
            'dosen' => $this->dosenDashboard(),
            'mahasiswa' => $this->mahasiswaDashboard(),
            'admin' => $this->adminDashboard(),
            default => abort(403, 'Unauthorized role')
        };
    }

    /**
     * Dashboard untuk Dosen
     */
    private function dosenDashboard()
    {
        $user = Auth::user();
        
        // Get courses dengan statistik
        $courses = Course::where('dosen_id', $user->id)
            ->withCount(['enrollments', 'enrollments as active_enrollments_count' => function($query) {
                $query->where('status', 'active');
            }])
            ->with(['enrollments' => function($query) {
                $query->where('status', 'active')->latest()->limit(5);
            }])
            ->get();
        
        // Total students yang unik
        $totalStudents = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->distinct('student_id')
            ->count('student_id');
        
        // Enrollment terbaru
        $recentEnrollments = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->with(['student', 'course'])
            ->latest()
            ->limit(5)
            ->get();
        
        // Statistik tambahan
        $totalActiveCourses = $courses->where('status', 'active')->count();
        $totalEnrollments = $courses->sum('enrollments_count');
        
        return view('dashboard.dosen', compact(
            'courses', 
            'totalStudents',
            'recentEnrollments',
            'totalActiveCourses',
            'totalEnrollments'
        ));
    }

    /**
     * Dashboard untuk Mahasiswa
     */
    private function mahasiswaDashboard()
    {
        $user = Auth::user();
        
        // Enrollments aktif
        $enrollments = Enrollment::where('student_id', $user->id)
            ->where('status', 'active')
            ->with(['course', 'course.dosen'])
            ->get();
        
        // Enrollments yang sudah selesai
        $completedEnrollments = Enrollment::where('student_id', $user->id)
            ->where('status', 'completed')
            ->with(['course', 'course.dosen'])
            ->get();
        
        // Statistik
        $totalCourses = $enrollments->count();
        $totalCompleted = $completedEnrollments->count();
        
        // Aktivitas terbaru
        $recentActivities = ActivityLog::where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();
        
        return view('dashboard.mahasiswa', compact(
            'enrollments',
            'completedEnrollments',
            'totalCourses',
            'totalCompleted',
            'recentActivities'
        ));
    }

    /**
     * Dashboard untuk Admin
     */
    private function adminDashboard()
    {
        // Statistik utama
        $totalCourses = Course::count();
        $totalStudents = User::where('role', 'mahasiswa')->count();
        $totalDosen = User::where('role', 'dosen')->count();
        $totalEnrollments = Enrollment::count();
        $activeEnrollments = Enrollment::where('status', 'active')->count();
        $completedEnrollments = Enrollment::where('status', 'completed')->count();
        
        // Course terpopuler
        $popularCourses = Course::withCount('enrollments')
            ->with('dosen')
            ->orderBy('enrollments_count', 'desc')
            ->limit(5)
            ->get();
        
        // Dosen dengan student terbanyak
        $topDosens = User::where('role', 'dosen')
            ->withCount(['courses as total_students' => function($query) {
                $query->join('enrollments', 'courses.id', '=', 'enrollments.course_id')
                    ->where('enrollments.status', 'active');
            }])
            ->orderBy('total_students', 'desc')
            ->limit(5)
            ->get();
        
        // Enrollment terbaru
        $recentEnrollments = Enrollment::with(['student', 'course', 'course.dosen'])
            ->latest()
            ->limit(10)
            ->get();
        
        // Statistik enrollment per bulan (6 bulan terakhir)
        $enrollmentStats = Enrollment::select(
                DB::raw('DATE_FORMAT(enrolled_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('enrolled_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // User registrations terbaru
        $recentUsers = User::latest()
            ->limit(5)
            ->get();
        
        // Aktivitas terbaru dari semua user
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->limit(15)
            ->get();
        
        return view('dashboard.admin', compact(
            'totalCourses', 
            'totalStudents', 
            'totalDosen',
            'totalEnrollments',
            'activeEnrollments',
            'completedEnrollments',
            'popularCourses',
            'topDosens',
            'recentEnrollments',
            'enrollmentStats',
            'recentUsers',
            'recentActivities'
        ));
    }
    
    /**
     * Get chart data untuk admin (AJAX)
     */
    public function getChartData()
    {
        $enrollmentsByMonth = Enrollment::select(
                DB::raw('DATE_FORMAT(enrolled_at, "%b %Y") as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('enrolled_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy(DB::raw('MIN(enrolled_at)'))
            ->get();
        
        return response()->json([
            'labels' => $enrollmentsByMonth->pluck('month'),
            'data' => $enrollmentsByMonth->pluck('total')
        ]);
    }
    
    /**
     * Get statistics summary (AJAX)
     */
    public function getStatistics()
    {
        $stats = [
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'total_enrollments' => Enrollment::count(),
            'active_enrollments' => Enrollment::where('status', 'active')->count(),
            'growth_rate' => $this->calculateGrowthRate(),
        ];
        
        return response()->json($stats);
    }
    
    /**
     * Calculate growth rate
     */
    private function calculateGrowthRate()
    {
        $currentMonth = Enrollment::whereMonth('enrolled_at', now()->month)
            ->whereYear('enrolled_at', now()->year)
            ->count();
            
        $lastMonth = Enrollment::whereMonth('enrolled_at', now()->subMonth()->month)
            ->whereYear('enrolled_at', now()->subMonth()->year)
            ->count();
        
        if ($lastMonth == 0) {
            return $currentMonth > 0 ? 100 : 0;
        }
        
        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 2);
    }
}