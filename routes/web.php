<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StudyPlanController;
use App\Http\Controllers\TaskChecklistController;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Route didaftarkan bertahap mengikuti TASKS.md. Fase 2 hanya memuat
| autentikasi, profil/biodata, dan dashboard placeholder.
|
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt')->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store')->middleware('throttle:5,1');
});

// Protected routes (auth middleware)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (placeholder, lengkap di Fase 8)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Biodata (FR-02)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::patch('/profile/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.preferences');

    // Quick search (CTRL+K - T-3.3)
    Route::get('/search/quick', [SearchController::class, 'quick'])->name('search.quick');

    // Course Workspace (FR-04)
    Route::resource('courses', CourseController::class);
    Route::patch('/courses/{course}/pin', [CourseController::class, 'togglePin'])->name('courses.pin');
    Route::patch('/courses/{course}/archive', [CourseController::class, 'toggleArchive'])->name('courses.archive');

    // Notes / Catatan Kuliah (FR-05)
    Route::resource('notes', NoteController::class);
    Route::post('/notes/{note}/autosave', [NoteController::class, 'autosave'])->name('notes.autosave');
    Route::post('/notes/{note}/duplicate', [NoteController::class, 'duplicate'])->name('notes.duplicate');
    Route::patch('/notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
    Route::patch('/notes/{note}/archive', [NoteController::class, 'toggleArchive'])->name('notes.archive');
    Route::post('/notes/preview', [NoteController::class, 'preview'])->name('notes.preview');

    // Task Management (FR-06)
    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');
    Route::post('/tasks/{task}/checklists', [TaskChecklistController::class, 'store'])->name('tasks.checklists.store');
    Route::patch('/tasks/{task}/checklists/{checklist}', [TaskChecklistController::class, 'toggle'])->name('tasks.checklists.toggle');
    Route::put('/tasks/{task}/checklists/{checklist}', [TaskChecklistController::class, 'update'])->name('tasks.checklists.update');
    Route::delete('/tasks/{task}/checklists/{checklist}', [TaskChecklistController::class, 'destroy'])->name('tasks.checklists.destroy');

    // Schedule Management (FR-07)
    Route::resource('schedules', ScheduleController::class);
    Route::patch('/schedules/{schedule}/toggle-active', [ScheduleController::class, 'toggleActive'])->name('schedules.toggle-active');

    // Academic Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

    // Study Planner
    Route::resource('study-planner', StudyPlanController::class)->parameters(['study-planner' => 'studyPlan']);
    Route::patch('/study-planner/{studyPlan}/status', [StudyPlanController::class, 'updateStatus'])->name('study-planner.status');

    // Materials Management (FR-08)
    Route::resource('materials', MaterialController::class);
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');
    Route::get('/materials/{material}/preview', [MaterialController::class, 'preview'])->name('materials.preview');
    Route::patch('/materials/{material}/pin', [MaterialController::class, 'togglePin'])->name('materials.pin');

    // Notification Center
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});