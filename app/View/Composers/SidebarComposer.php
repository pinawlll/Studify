<?php

namespace App\View\Composers;

use App\Models\Course;
use App\Models\Note;
use Illuminate\View\View;

class SidebarComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $user = auth()->user();
        
        if (!$user) {
            $view->with('sidebarData', []);
            return;
        }

        // Eager-load dengan minimal query
        $favorites = $user->favorites()->with('noteable')->get();
        
        $courses = Course::forUser($user)
            ->with(['modules' => function ($q) {
                $q->orderBy('order');
            }, 'modules.notes' => function ($q) {
                $q->limit(3);
            }])
            ->orderBy('name')
            ->get();

        // 5 note terakhir dibuka
        $recentNotes = $user->recentNotes()
            ->with('course')
            ->limit(5)
            ->get();

        $view->with([
            'favorites' => $favorites,
            'courses' => $courses,
            'recentNotes' => $recentNotes,
        ]);
    }
}