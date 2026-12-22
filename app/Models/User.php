<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'nim',
        'prodi',
        'fakultas',
        'current_semester',
        'avatar_path',
        'theme_preference',
        'sidebar_collapsed',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'sidebar_collapsed' => 'boolean',
        ];
    }

    public function courses(): HasMany { return $this->hasMany(Course::class); }
    public function notes(): HasMany { return $this->hasMany(Note::class); }
    public function tasks(): HasMany { return $this->hasMany(Task::class); }
    public function schedules(): HasMany { return $this->hasMany(Schedule::class); }
    public function materials(): HasMany { return $this->hasMany(Material::class); }
    public function studyPlans(): HasMany { return $this->hasMany(StudyPlan::class); }
}