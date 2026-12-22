<?php

namespace App\Models;

use App\Enums\MaterialCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'course_id', 'title', 'description', 'type', 'material_category',
        'original_filename', 'storage_disk', 'file_path', 'mime_type', 'file_size_bytes',
        'external_url', 'tags', 'is_pinned'
    ];

    protected $casts = [
        'material_category' => MaterialCategory::class,
        'is_pinned' => 'boolean',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }

    public function scopeOwnedBy($query, $user) { return $query->where('user_id', $user->id); }
}