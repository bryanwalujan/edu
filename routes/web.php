<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizQuestionController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Auth::routes();

/*
|--------------------------------------------------------------------------
| Protected Routes (Require Authentication)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Dashboard - Redirect based on role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home.index');

    // Profile Management
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/photo', [UserController::class, 'updatePhoto'])->name('profile.photo');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');

    /*
    |--------------------------------------------------------------------------
    | Admin Only Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {
        // User Management
        Route::resource('users', UserController::class);
        Route::patch('users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
        Route::post('users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');
        
        // System Analytics
        Route::get('analytics/overview', [AnalyticsController::class, 'overallAnalytics'])->name('analytics.overview');
    });

    /*
    |--------------------------------------------------------------------------
    | Course Routes
    |--------------------------------------------------------------------------
    */
    // Course Management (Dosen & Admin Only) - HARUS DI ATAS routes dengan {id}
    Route::middleware(['role:dosen,admin'])->group(function () {
        Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
    });
    
    // Public course viewing (all authenticated users)
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    
    // Course detail and management with {id}
    Route::get('courses/{id}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit')->middleware('role:dosen,admin');
    Route::put('courses/{id}', [CourseController::class, 'update'])->name('courses.update')->middleware('role:dosen,admin');
    Route::delete('courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy')->middleware('role:dosen,admin');
    
    // Course Status Management
    Route::patch('courses/{id}/publish', [CourseController::class, 'publish'])->name('courses.publish')->middleware('role:dosen,admin');
    Route::patch('courses/{id}/archive', [CourseController::class, 'archive'])->name('courses.archive')->middleware('role:dosen,admin');
    
    // Student Enrollment & Unenrollment
    Route::middleware(['role:mahasiswa'])->group(function () {
        Route::post('courses/{id}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
        Route::delete('courses/{id}/unenroll', [CourseController::class, 'unenroll'])->name('courses.unenroll');
    });

    /*
    |--------------------------------------------------------------------------
    | Enrollment Management (Dosen & Admin Only)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:dosen,admin'])->group(function () {
        Route::prefix('courses/{course_id}/enrollments')->name('enrollments.')->group(function () {
            // SPECIFIC ROUTES FIRST
            Route::get('/create', [EnrollmentController::class, 'create'])->name('create');
            Route::post('/bulk-enroll', [EnrollmentController::class, 'bulkEnroll'])->name('bulkEnroll');
            Route::post('/export', [EnrollmentController::class, 'export'])->name('export');
            
            // GENERAL ROUTES AFTER
            Route::get('/', [EnrollmentController::class, 'index'])->name('index');
            Route::post('/', [EnrollmentController::class, 'store'])->name('store');
            Route::get('/{id}', [EnrollmentController::class, 'show'])->name('show');
            Route::patch('/{id}/status', [EnrollmentController::class, 'updateStatus'])->name('updateStatus');
            Route::delete('/{id}', [EnrollmentController::class, 'destroy'])->name('destroy');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Material Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('courses/{course_id}/materials')->name('materials.')->group(function () {
        // Manage materials (Dosen & Admin only) - SPECIFIC ROUTES FIRST
        Route::middleware(['role:dosen,admin'])->group(function () {
            Route::get('/create', [MaterialController::class, 'create'])->name('create');
            Route::post('/', [MaterialController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [MaterialController::class, 'edit'])->name('edit');
            Route::patch('/{id}/reorder', [MaterialController::class, 'reorder'])->name('reorder');
        });
        
        // View materials (all authenticated users enrolled in course)
        Route::get('/', [MaterialController::class, 'index'])->name('index');
        Route::get('/{id}', [MaterialController::class, 'show'])->name('show');
        Route::get('/{id}/download', [MaterialController::class, 'download'])->name('download');
        Route::put('/{id}', [MaterialController::class, 'update'])->name('update')->middleware('role:dosen,admin');
        Route::delete('/{id}', [MaterialController::class, 'destroy'])->name('destroy')->middleware('role:dosen,admin');
        
        // Track material progress (mahasiswa)
        Route::middleware(['role:mahasiswa'])->group(function () {
            Route::post('/{id}/complete', [MaterialController::class, 'markComplete'])->name('complete');
            Route::post('/{id}/track-time', [MaterialController::class, 'trackTime'])->name('trackTime');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Quiz Routes - FIXED ORDER
    |--------------------------------------------------------------------------
    */
    Route::prefix('courses/{course_id}/quizzes')->name('quizzes.')->group(function () {
        
        // MANAGE QUIZZES (Dosen & Admin only) - SPECIFIC ROUTES FIRST!
        Route::middleware(['role:dosen,admin'])->group(function () {
            // PENTING: /create HARUS SEBELUM /{id}
            Route::get('/create', [QuizController::class, 'create'])->name('create');
            Route::post('/', [QuizController::class, 'store'])->name('store');
            
            // Routes with {id} parameter
            Route::get('/{id}/edit', [QuizController::class, 'edit'])->name('edit');
            Route::get('/{id}/results', [QuizController::class, 'viewResults'])->name('results');
            Route::get('/{id}/analytics', [QuizController::class, 'analytics'])->name('analytics');
            Route::put('/{id}', [QuizController::class, 'update'])->name('update');
            Route::delete('/{id}', [QuizController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/export', [QuizController::class, 'exportResults'])->name('exportResults');
            
            // Quiz Questions Management
            Route::prefix('/{quiz_id}/questions')->name('questions.')->group(function () {
                Route::get('/create', [QuizQuestionController::class, 'create'])->name('create');
                Route::post('/bulk-create', [QuizQuestionController::class, 'bulkCreate'])->name('bulkCreate');
                Route::post('/reorder', [QuizQuestionController::class, 'reorder'])->name('reorder');
                
                Route::get('/', [QuizQuestionController::class, 'index'])->name('index');
                Route::post('/', [QuizQuestionController::class, 'store'])->name('store');
                Route::get('/{question_id}/edit', [QuizQuestionController::class, 'edit'])->name('edit');
                Route::put('/{question_id}', [QuizQuestionController::class, 'update'])->name('update');
                Route::delete('/{question_id}', [QuizQuestionController::class, 'destroy'])->name('destroy');
            });
        });
        
        // Student actions - SPECIFIC ROUTES FIRST
        Route::middleware(['role:mahasiswa'])->group(function () {
            Route::get('/{id}/start', [QuizController::class, 'start'])->name('start');
            Route::get('/{id}/result', [QuizController::class, 'result'])->name('result');
            Route::post('/{id}/submit', [QuizController::class, 'submit'])->name('submit');
            Route::post('/{id}/retry', [QuizController::class, 'retry'])->name('retry');
        });
        
        // View quizzes (all authenticated users) - GENERAL ROUTES LAST
        Route::get('/', [QuizController::class, 'index'])->name('index');
        Route::get('/{id}', [QuizController::class, 'show'])->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | Discussion Forum Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('courses/{course_id}/discussions')->name('discussions.')->group(function () {
        // SPECIFIC ROUTES FIRST
        Route::get('/create', [DiscussionController::class, 'create'])->name('create');
        Route::post('/', [DiscussionController::class, 'store'])->name('store');
        
        Route::get('/', [DiscussionController::class, 'index'])->name('index');
        Route::get('/{id}', [DiscussionController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DiscussionController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DiscussionController::class, 'update'])->name('update');
        Route::delete('/{id}', [DiscussionController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/reply', [DiscussionController::class, 'reply'])->name('reply');
        
        // Like/Unlike
        Route::post('/{id}/like', [DiscussionController::class, 'toggleLike'])->name('like');
        Route::post('/{id}/replies/{reply_id}/like', [DiscussionController::class, 'toggleReplyLike'])->name('replies.like');
        Route::delete('/{id}/replies/{reply_id}', [DiscussionController::class, 'destroyReply'])->name('replies.destroy');
        
        // Pin discussion (dosen & admin only)
        Route::middleware(['role:dosen,admin'])->group(function () {
            Route::patch('/{id}/pin', [DiscussionController::class, 'togglePin'])->name('togglePin');
            Route::patch('/{id}/lock', [DiscussionController::class, 'toggleLock'])->name('toggleLock');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Analytics Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('analytics')->name('analytics.')->group(function () {
        // Student Analytics (Students only)
        Route::middleware(['role:mahasiswa'])->group(function () {
            Route::get('/student', [AnalyticsController::class, 'studentAnalytics'])->name('student');
            Route::get('/performance', [AnalyticsController::class, 'studentPerformance'])->name('student.performance');
            Route::get('/course/{id}/progress', [AnalyticsController::class, 'studentCourseProgress'])->name('course.progress');
        });
        
        // Course Analytics (Dosen & Admin)
        Route::middleware(['role:dosen,admin'])->group(function () {
            Route::get('/my-courses', [AnalyticsController::class, 'myCoursesAnalytics'])->name('myCourses');
            Route::get('/course/{id}', [AnalyticsController::class, 'courseAnalytics'])->name('course');
            Route::get('/course/{id}/students', [AnalyticsController::class, 'courseStudents'])->name('course.students');
            Route::get('/course/{id}/export', [AnalyticsController::class, 'exportCourseData'])->name('course.export');
        });
        
        // System Analytics (Admin only)
        Route::middleware(['role:admin'])->group(function () {
            Route::get('/overview', [AnalyticsController::class, 'overallAnalytics'])->name('overview');
            Route::get('/users', [AnalyticsController::class, 'userAnalytics'])->name('users');
            Route::get('/enrollments', [AnalyticsController::class, 'enrollmentTrends'])->name('enrollments');
            Route::get('/courses', [AnalyticsController::class, 'coursesAnalytics'])->name('courses');
            Route::get('/export-all', [AnalyticsController::class, 'exportAllData'])->name('exportAll');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Notifications Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [UserController::class, 'notifications'])->name('index');
        Route::post('/read-all', [UserController::class, 'markAllAsRead'])->name('readAll');
        Route::delete('/clear-all', [UserController::class, 'clearAll'])->name('clearAll');
        Route::post('/{id}/read', [UserController::class, 'markAsRead'])->name('read');
        Route::delete('/{id}', [UserController::class, 'deleteNotification'])->name('destroy');
    });
    
    /*
    |--------------------------------------------------------------------------
    | Search Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/search', [CourseController::class, 'search'])->name('search');
    Route::get('/search/courses', [CourseController::class, 'searchCourses'])->name('search.courses');
    Route::get('/search/materials', [MaterialController::class, 'search'])->name('search.materials');
    
    /*
    |--------------------------------------------------------------------------
    | Activity Logs (Admin only)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/activity-logs', [AnalyticsController::class, 'activityLogs'])->name('activity.logs');
        Route::get('/activity-logs/export', [AnalyticsController::class, 'exportLogs'])->name('activity.export');
        Route::delete('/activity-logs/clear', [AnalyticsController::class, 'clearLogs'])->name('activity.clear');
    });

    /*
    |--------------------------------------------------------------------------
    | Settings Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('settings')->middleware(['role:admin'])->name('settings.')->group(function () {
        Route::get('/', [UserController::class, 'settings'])->name('index');
        Route::put('/general', [UserController::class, 'updateSettings'])->name('update');
        Route::put('/email', [UserController::class, 'updateEmailSettings'])->name('email');
        Route::put('/security', [UserController::class, 'updateSecuritySettings'])->name('security');
    });
});

/*
|--------------------------------------------------------------------------
| API Routes (for AJAX requests)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->middleware(['auth'])->name('api.')->group(function () {
    // Dashboard data
    Route::get('/dashboard/stats', [DashboardController::class, 'getStatistics'])->name('dashboard.stats');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart');
    Route::get('/dashboard/recent-activities', [DashboardController::class, 'getRecentActivities'])->name('dashboard.activities');
    
    // Course data
    Route::get('/courses/{id}/students', [CourseController::class, 'getStudents'])->name('courses.students');
    Route::get('/courses/{id}/progress', [CourseController::class, 'getProgress'])->name('courses.progress');
    Route::get('/courses/{id}/statistics', [CourseController::class, 'getStatistics'])->name('courses.stats');
    
    // Enrollment data
    Route::get('/enrollments/check/{course_id}', [EnrollmentController::class, 'checkEnrollment'])->name('enrollments.check');
    
    // Quiz data
    Route::get('/quizzes/{id}/questions', [QuizController::class, 'getQuestions'])->name('quizzes.questions');
    Route::post('/quizzes/{id}/save-answer', [QuizController::class, 'saveAnswer'])->name('quizzes.saveAnswer');
    
    // Analytics data
    Route::get('/analytics/student-progress/{student_id}', [AnalyticsController::class, 'getStudentProgress'])->name('analytics.studentProgress');
    Route::get('/analytics/course-stats/{course_id}', [AnalyticsController::class, 'getCourseStats'])->name('analytics.courseStats');
    
    // Notifications
    Route::get('/notifications/unread-count', [UserController::class, 'getUnreadCount'])->name('notifications.unreadCount');
    
    // Search autocomplete
    Route::get('/search/autocomplete', [CourseController::class, 'autocomplete'])->name('search.autocomplete');
});

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    if (auth()->check()) {
        return view('errors.404');
    }
    return redirect()->route('home');
});