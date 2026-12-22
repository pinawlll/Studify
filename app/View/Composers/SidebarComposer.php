<?php

namespace App\View\Composers;

use App\Models\Course;
use App\Models\Note;
use Illuminate\View\View;

class SidebarComposer
{
    /**
     * Bind data navigasi sidebar untuk pengguna yang sedang login.
     */
    public function compose(View $view): void
    {
        $user = auth()->user();

        if (! $user) {
            $view->with([
                'pinnedCourses' => collect(),
                'courses' => collect(),
                'recentNotes' => collect(),
            ]);

            return;
        }

        $pinnedCourses = Course::ownedBy($user)
            ->where('is_archived', false)
            ->where('is_pinned', true)
            ->orderBy('name')
            ->get(['id', 'name', 'icon_emoji']);

        $courses = Course::ownedBy($user)
            ->where('is_archived', false)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'icon_emoji', 'color_tag']);

        $recentNotes = Note::ownedBy($user)
            ->where('is_archived', false)
            ->whereNotNull('last_opened_at')
            ->latest('last_opened_at')
            ->limit(5)
            ->get(['id', 'course_id', 'title', 'icon_emoji']);

        $view->with([
            'pinnedCourses' => $pinnedCourses,
            'courses' => $courses,
            'recentNotes' => $recentNotes,
        ]);
    }
}
