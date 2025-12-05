<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim_nip',
        'phone',
        'address',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ===================================
    // RELASI COURSES
    // ===================================

    /**
     * Courses yang diajar oleh dosen
     */
    public function coursesAsInstructor()
    {
        return $this->hasMany(Course::class, 'dosen_id');
    }

    /**
     * Alias untuk coursesAsInstructor (untuk kompatibilitas dengan controller)
     */
    public function courses()
    {
        return $this->coursesAsInstructor();
    }

    // ===================================
    // RELASI ENROLLMENTS
    // ===================================

    /**
     * Enrollments mahasiswa
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    /**
     * Active enrollments only
     */
    public function activeEnrollments()
    {
        return $this->enrollments()->where('status', 'active');
    }

    /**
     * Completed enrollments only
     */
    public function completedEnrollments()
    {
        return $this->enrollments()->where('status', 'completed');
    }

    // ===================================
    // RELASI QUIZ
    // ===================================

    /**
     * Quiz attempts dari mahasiswa
     */
    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class, 'student_id');
    }

    // ===================================
    // RELASI DISCUSSIONS
    // ===================================

    /**
     * Discussions yang dibuat user
     */
    public function discussions()
    {
        return $this->hasMany(Discussion::class);
    }

    /**
     * Replies di discussions
     */
    public function discussionReplies()
    {
        return $this->hasMany(DiscussionReply::class);
    }

    // ===================================
    // RELASI ACTIVITY LOGS
    // ===================================

    /**
     * Activity logs user
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // ===================================
    // RELASI MATERIAL PROGRESS
    // ===================================

    /**
     * Material progress mahasiswa
     */
    public function materialProgress()
    {
        return $this->hasMany(MaterialProgress::class, 'student_id');
    }

    // ===================================
    // HELPER METHODS
    // ===================================

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is dosen
     */
    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    /**
     * Check if user is mahasiswa
     */
    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    /**
     * Get user's full name with role
     */
    public function getFullNameWithRoleAttribute(): string
    {
        return "{$this->name} (" . ucfirst($this->role) . ")";
    }

    /**
     * Get total courses (for dosen)
     */
    public function getTotalCoursesAttribute(): int
    {
        return $this->isDosen() ? $this->courses()->count() : 0;
    }

    /**
     * Get total students (for dosen)
     */
    public function getTotalStudentsAttribute(): int
    {
        if (!$this->isDosen()) {
            return 0;
        }

        return Enrollment::whereIn('course_id', $this->courses()->pluck('id'))
            ->where('status', 'active')
            ->distinct('student_id')
            ->count('student_id');
    }

    /**
     * Get total active enrollments (for mahasiswa)
     */
    public function getTotalActiveEnrollmentsAttribute(): int
    {
        return $this->isMahasiswa() ? $this->activeEnrollments()->count() : 0;
    }

    /**
     * Get completion rate (for mahasiswa)
     */
    public function getCompletionRateAttribute(): float
    {
        if (!$this->isMahasiswa()) {
            return 0;
        }

        $total = $this->enrollments()->count();
        if ($total === 0) {
            return 0;
        }

        $completed = $this->completedEnrollments()->count();
        return round(($completed / $total) * 100, 2);
    }

    /**
     * Get average quiz score (for mahasiswa)
     */
    public function getAverageQuizScoreAttribute(): float
    {
        if (!$this->isMahasiswa()) {
            return 0;
        }

        return $this->quizAttempts()->avg('score') ?? 0;
    }

    /**
     * Log user activity
     */
    public function logActivity(string $activityType, ?string $description = null, ?int $courseId = null): void
    {
        $this->activityLogs()->create([
            'activity_type' => $activityType,
            'description' => $description ?? "User performed {$activityType}",
            'course_id' => $courseId,
            'activity_at' => now(),
        ]);
    }

    /**
     * Get recent activities
     */
    public function getRecentActivities(int $limit = 10)
    {
        return $this->activityLogs()
            ->with('course')
            ->latest('activity_at')
            ->limit($limit)
            ->get();
    }

    // ===================================
    // SCOPES
    // ===================================

    /**
     * Scope: Only dosen
     */
    public function scopeDosen($query)
    {
        return $query->where('role', 'dosen');
    }

    /**
     * Scope: Only mahasiswa
     */
    public function scopeMahasiswa($query)
    {
        return $query->where('role', 'mahasiswa');
    }

    /**
     * Scope: Only admin
     */
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Scope: Search by name or email
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('nim_nip', 'like', "%{$search}%");
        });
    }

    /**
     * Scope: Active users (with enrollments or courses)
     */
    public function scopeActive($query)
    {
        return $query->where(function($q) {
            $q->whereHas('courses')
              ->orWhereHas('enrollments');
        });
    }
}