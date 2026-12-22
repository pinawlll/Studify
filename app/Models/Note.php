<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Note extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'course_id', 'parent_note_id', 'title', 'icon_emoji',
        'content_markdown', 'template_type', 'tags', 'is_pinned', 'is_archived', 'last_opened_at'
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_archived' => 'boolean',
        'last_opened_at' => 'datetime',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function parentNote(): BelongsTo { return $this->belongsTo(Note::class, 'parent_note_id'); }
    public function subNotes(): HasMany { return $this->hasMany(Note::class, 'parent_note_id'); }

    public function scopeOwnedBy($query, $user) { return $query->where('user_id', $user->id); }
}