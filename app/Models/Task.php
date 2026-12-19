<?php

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'course_id', 'title', 'description', 'task_type', 'group_members',
        'due_at', 'priority', 'status', 'position', 'reminder_days_before', 'completed_at', 'is_pinned'
    ];

    protected $casts = [
        'task_type' => TaskType::class,
        'priority' => TaskPriority::class,
        'status' => TaskStatus::class,
        'due_at' => 'datetime',
        'completed_at' => 'datetime',
        'is_pinned' => 'boolean',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function checklists(): HasMany { return $this->hasMany(TaskChecklist::class); }

    public function scopeOwnedBy($query, $user) { return $query->where('user_id', $user->id); }
}