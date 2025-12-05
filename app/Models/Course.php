<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'dosen_id',
        'code',
        'name',
        'description',
        'semester',
        'credits',
        'status',
        'max_students',
        'thumbnail',
        'start_date',
        'end_date',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'total_students',
        'active_students',
        'is_full',
        'completion_rate',
    ];

    // ===================================
    // RELASI
    // ===================================

    /**
     * Course belongs to a dosen (User)
     */
    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    /**
     * Course has many enrollments
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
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

    /**
     * Course has many students through enrollments
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments', 'course_id', 'student_id')
            ->withPivot('status', 'enrolled_at', 'completed_at')
            ->withTimestamps();
    }

    /**
     * Active students only
     */
    public function activeStudents()
    {
        return $this->students()->wherePivot('status', 'active');
    }

    /**
     * Course has many materials
     */
    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    /**
     * Published materials only
     */
    public function publishedMaterials()
    {
        return $this->materials()->where('is_published', true);
    }

    /**
     * Course has many quizzes
     */
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    /**
     * Active quizzes only
     */
    public function activeQuizzes()
    {
        return $this->quizzes()->where('is_active', true);
    }

    /**
     * Course has many discussions
     */
    public function discussions()
    {
        return $this->hasMany(Discussion::class)->latest();
    }

    /**
     * Course has many activity logs
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Course has many assignments (if exists)
     * Uncomment if Assignment model exists
     */
    // public function assignments()
    // {
    //     return $this->hasMany(Assignment::class);
    // }

    // ===================================
    // ACCESSORS (Attributes)
    // ===================================

    /**
     * Get total students enrolled
     */
    public function getTotalStudentsAttribute(): int
    {
        return $this->enrollments()->count();
    }

    /**
     * Get active students count
     */
    public function getActiveStudentsAttribute(): int
    {
        return $this->activeEnrollments()->count();
    }

    /**
     * Check if course is full
     */
    public function getIsFullAttribute(): bool
    {
        if (!$this->max_students) {
            return false;
        }
        return $this->active_students >= $this->max_students;
    }

    /**
     * Get course completion rate
     */
    public function getCompletionRateAttribute(): float
    {
        $total = $this->enrollments()->count();
        if ($total === 0) {
            return 0;
        }

        $completed = $this->completedEnrollments()->count();
        return round(($completed / $total) * 100, 2);
    }

    /**
     * Get course status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'Aktif',
            'inactive' => 'Tidak Aktif',
            'draft' => 'Draft',
            'archived' => 'Diarsipkan',
            default => 'Unknown'
        };
    }

    /**
     * Get full course code with name
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->code} - {$this->name}";
    }

    /**
     * Check if course is active
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if enrollment is open
     */
    public function getIsEnrollmentOpenAttribute(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->is_full) {
            return false;
        }

        if ($this->start_date && now()->isBefore($this->start_date)) {
            return false;
        }

        if ($this->end_date && now()->isAfter($this->end_date)) {
            return false;
        }

        return true;
    }

    // ===================================
    // HELPER METHODS
    // ===================================

    /**
     * Enroll a student to this course
     */
    public function enrollStudent(int $studentId): Enrollment
    {
        return $this->enrollments()->create([
            'student_id' => $studentId,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);
    }

    /**
     * Check if user is enrolled
     */
    public function isEnrolledBy(int $userId): bool
    {
        return $this->enrollments()
            ->where('student_id', $userId)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Get student's enrollment
     */
    public function getEnrollment(int $studentId): ?Enrollment
    {
        return $this->enrollments()
            ->where('student_id', $studentId)
            ->first();
    }

    /**
     * Get course progress for a student
     */
    public function getProgressForStudent(int $studentId): float
    {
        $totalMaterials = $this->materials()->count();
        if ($totalMaterials === 0) {
            return 0;
        }

        $completedMaterials = MaterialProgress::where('student_id', $studentId)
            ->whereIn('material_id', $this->materials()->pluck('id'))
            ->where('is_completed', true)
            ->count();

        return round(($completedMaterials / $totalMaterials) * 100, 2);
    }

    /**
     * Get recent activities for this course
     */
    public function getRecentActivities(int $limit = 10)
    {
        return $this->activityLogs()
            ->with('user')
            ->latest('activity_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get average quiz score for this course
     */
    public function getAverageQuizScore(): float
    {
        $quizIds = $this->quizzes()->pluck('id');
        
        return QuizAttempt::whereIn('quiz_id', $quizIds)
            ->avg('score') ?? 0;
    }

    /**
     * Log activity for this course
     */
    public function logActivity(int $userId, string $activityType, ?string $description = null): void
    {
        $this->activityLogs()->create([
            'user_id' => $userId,
            'activity_type' => $activityType,
            'description' => $description ?? "Activity in course: {$this->name}",
            'activity_at' => now(),
        ]);
    }

    // ===================================
    // SCOPES
    // ===================================

    /**
     * Scope: Only active courses
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Only inactive courses
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope: Only draft courses
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope: By dosen
     */
    public function scopeByDosen($query, int $dosenId)
    {
        return $query->where('dosen_id', $dosenId);
    }

    /**
     * Scope: By semester
     */
    public function scopeBySemester($query, string $semester)
    {
        return $query->where('semester', $semester);
    }

    /**
     * Scope: Search courses
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /**
     * Scope: With enrollment counts
     */
    public function scopeWithEnrollmentCounts($query)
    {
        return $query->withCount([
            'enrollments',
            'enrollments as active_enrollments_count' => function($q) {
                $q->where('status', 'active');
            },
            'enrollments as completed_enrollments_count' => function($q) {
                $q->where('status', 'completed');
            }
        ]);
    }

    /**
     * Scope: Popular courses (most enrolled)
     */
    public function scopePopular($query, int $limit = 10)
    {
        return $query->withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->limit($limit);
    }

    /**
     * Scope: Courses with available slots
     */
    public function scopeAvailable($query)
    {
        return $query->active()
            ->where(function($q) {
                $q->whereNull('max_students')
                  ->orWhereRaw('(SELECT COUNT(*) FROM enrollments WHERE course_id = courses.id AND status = "active") < max_students');
            });
    }

    // ===================================
    // MUTATORS
    // ===================================

    /**
     * Set course code to uppercase
     */
    public function setCodeAttribute($value)
    {
        $this->attributes['code'] = strtoupper($value);
    }
}