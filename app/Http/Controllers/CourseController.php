<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(private readonly CourseService $courseService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Course::class);

        $user = $request->user();
        $filters = [
            'search' => $request->query('search', ''),
            'semester' => $request->query('semester', ''),
            'status' => $request->query('status', 'active'),
        ];

        return view('courses.index', [
            'courses' => $this->courseService->listForUser($user, $filters),
            'stats' => $this->courseService->getStatsForUser($user),
            'semesters' => $this->courseService->getAvailableSemesters($user),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Course::class);

        return view('courses.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $this->authorize('create', Course::class);

        $course = $this->courseService->createForUser($request->user(), $request->validated());

        return redirect()->route('courses.show', $course)
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function show(Course $course): View
    {
        $this->authorize('view', $course);

        return view('courses.show', $this->courseService->getWorkspaceData($course));
    }

    public function edit(Course $course): View
    {
        $this->authorize('update', $course);

        return view('courses.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $this->courseService->updateCourse($course, $request->validated());

        return redirect()->route('courses.show', $course)
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function togglePin(Course $course): RedirectResponse
    {
        $this->authorize('togglePin', $course);

        $updated = $this->courseService->togglePin($course);

        return back()->with('success', $updated->is_pinned ? 'Mata kuliah disematkan.' : 'Sematkan mata kuliah dilepas.');
    }

    public function toggleArchive(Course $course): RedirectResponse
    {
        $this->authorize('toggleArchive', $course);

        $updated = $this->courseService->toggleArchive($course);

        return back()->with('success', $updated->is_archived ? 'Mata kuliah diarsipkan.' : 'Mata kuliah dipulihkan ke daftar aktif.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        $this->courseService->deleteCourse($course);

        return redirect()->route('courses.index')
            ->with('success', 'Mata kuliah berhasil dihapus. Catatan, tugas, dan materi terkait tetap tersimpan.');
    }
}
