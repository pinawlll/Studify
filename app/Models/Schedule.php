<?php

namespace App\Models;

use App\Enums\ScheduleCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'course_id', 'title', 'category', 'schedule_type', 'day_of_week',
        'event_date', 'start_time', 'end_time', 'location', 'notes_short', 'color_tag', 'is_active'
    ];

    protected $casts = [
        'category' => ScheduleCategory::class,
        'event_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }

    public function scopeOwnedBy($query, $user) { return $query->where('user_id', $user->id); }
}