<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id', 'user_id', 'title', 'is_done', 'sort_order'
    ];

    protected $casts = [
        'is_done' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function task(): BelongsTo { return $this->belongsTo(Task::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function scopeOwnedBy($query, $user) { return $query->where('user_id', $user->id); }
}