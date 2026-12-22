<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Note;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class NoteService
{
    /**
     * Ambil daftar catatan milik pengguna dengan pencarian dan filter.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $status = $filters['status'] ?? 'active';
        $search = trim((string) ($filters['search'] ?? ''));
        $courseId = $filters['course_id'] ?? null;
        $pinnedOnly = (bool) ($filters['pinned'] ?? false);

        return Note::ownedBy($user)
            ->with(['course:id,name,code,icon_emoji', 'parentNote:id,title'])
            ->when($status === 'active', fn ($q) => $q->where('is_archived', false))
            ->when($status === 'archived', fn ($q) => $q->where('is_archived', true))
            ->when($pinnedOnly, fn ($q) => $q->where('is_pinned', true))
            ->when($courseId !== null && $courseId !== '', fn ($q) => $q->where('course_id', (int) $courseId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('content_markdown', 'like', "%{$search}%")
                        ->orWhere('tags', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_pinned')
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();
    }

    /**
     * Hitung ringkasan statistik catatan pengguna.
     *
     * @return array<string, int>
     */
    public function getStatsForUser(User $user): array
    {
        $base = Note::ownedBy($user);

        return [
            'active' => (clone $base)->where('is_archived', false)->count(),
            'pinned' => (clone $base)->where('is_archived', false)->where('is_pinned', true)->count(),
            'archived' => (clone $base)->where('is_archived', true)->count(),
        ];
    }

    /**
     * Daftar mata kuliah aktif milik user untuk pilihan dropdown.
     */
    public function getUserCourses(User $user): Collection
    {
        return Course::ownedBy($user)
            ->where('is_archived', false)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'icon_emoji']);
    }

    /**
     * Daftar catatan induk potensial milik user.
     */
    public function getParentCandidates(User $user, ?int $excludeNoteId = null): Collection
    {
        return Note::ownedBy($user)
            ->where('is_archived', false)
            ->whereNull('parent_note_id')
            ->when($excludeNoteId, fn ($q) => $q->where('id', '!=', $excludeNoteId))
            ->orderBy('title')
            ->get(['id', 'title', 'icon_emoji']);
    }

    /**
     * Simpan catatan baru.
     *
     * @param  array<string, mixed>  $data
     */
    public function createForUser(User $user, array $data): Note
    {
        return Note::create([
            'user_id' => $user->id,
            'course_id' => $data['course_id'] ?? null,
            'parent_note_id' => $data['parent_note_id'] ?? null,
            'title' => $data['title'],
            'icon_emoji' => ($data['icon_emoji'] ?? null) ?: '📝',
            'content_markdown' => $data['content_markdown'] ?? '',
            'template_type' => ($data['template_type'] ?? null) ?: 'blank',
            'tags' => $data['tags'] ?? null,
            'is_pinned' => false,
            'is_archived' => false,
            'last_opened_at' => now(),
        ]);
    }

    /**
     * Perbarui catatan.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateNote(Note $note, array $data): Note
    {
        $note->update([
            'course_id' => $data['course_id'] ?? null,
            'parent_note_id' => $data['parent_note_id'] ?? null,
            'title' => $data['title'],
            'icon_emoji' => ($data['icon_emoji'] ?? null) ?: '📝',
            'content_markdown' => $data['content_markdown'] ?? '',
            'tags' => $data['tags'] ?? null,
            'last_opened_at' => now(),
        ]);

        return $note->refresh();
    }

    /**
     * Autosave catatan ringan.
     *
     * @param  array<string, mixed>  $data
     */
    public function autosave(Note $note, array $data): Note
    {
        $note->update([
            'title' => $data['title'],
            'course_id' => array_key_exists('course_id', $data) ? $data['course_id'] : $note->course_id,
            'content_markdown' => $data['content_markdown'] ?? '',
            'tags' => array_key_exists('tags', $data) ? $data['tags'] : $note->tags,
        ]);

        return $note->refresh();
    }

    public function markAsOpened(Note $note): void
    {
        $note->update(['last_opened_at' => now()]);
    }

    public function duplicateNote(Note $note): Note
    {
        return Note::create([
            'user_id' => $note->user_id,
            'course_id' => $note->course_id,
            'parent_note_id' => $note->parent_note_id,
            'title' => $note->title . ' (Salinan)',
            'icon_emoji' => $note->icon_emoji,
            'content_markdown' => $note->content_markdown,
            'template_type' => $note->template_type,
            'tags' => $note->tags,
            'is_pinned' => false,
            'is_archived' => false,
            'last_opened_at' => now(),
        ]);
    }

    public function togglePin(Note $note): Note
    {
        $note->update(['is_pinned' => ! $note->is_pinned]);

        return $note->refresh();
    }

    public function toggleArchive(Note $note): Note
    {
        $note->update(['is_archived' => ! $note->is_archived]);

        return $note->refresh();
    }

    public function deleteNote(Note $note): void
    {
        $note->delete();
    }
}
