<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'code', 'name', 'lecturer', 'credits', 'room', 'semester',
        'icon_emoji', 'color_tag', 'overview_markdown', 'is_pinned', 'is_archived'
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_archived' => 'boolean',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function notes(): HasMany { return $this->hasMany(Note::class); }
    public function tasks(): HasMany { return $this->hasMany(Task::class); }
    public function schedules(): HasMany { return $this->hasMany(Schedule::class); }
    public function materials(): HasMany { return $this->hasMany(Material::class); }
    public function studyPlans(): HasMany { return $this->hasMany(StudyPlan::class); }

    public function scopeOwnedBy($query, $user) { return $query->where('user_id', $user->id); }
}