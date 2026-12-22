<?php

namespace App\Http\Controllers;

use App\Http\Requests\Note\AutosaveNoteRequest;
use App\Http\Requests\Note\StoreNoteRequest;
use App\Http\Requests\Note\UpdateNoteRequest;
use App\Models\Note;
use App\Services\MarkdownSanitizerService;
use App\Services\NoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function __construct(
        private readonly NoteService $noteService,
        private readonly MarkdownSanitizerService $markdownSanitizer
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Note::class);

        $user = $request->user();
        $filters = [
            'search' => $request->query('search', ''),
            'course_id' => $request->query('course_id', ''),
            'status' => $request->query('status', 'active'),
            'pinned' => $request->boolean('pinned'),
        ];

        return view('notes.index', [
            'notes' => $this->noteService->listForUser($user, $filters),
            'stats' => $this->noteService->getStatsForUser($user),
            'courses' => $this->noteService->getUserCourses($user),
            'filters' => $filters,
            'viewMode' => $request->query('view', 'grid') === 'list' ? 'list' : 'grid',
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Note::class);

        $user = $request->user();
        $templates = config('studify_templates', []);
        $selectedTemplateKey = $request->query('template', 'blank');
        $selectedTemplate = $templates[$selectedTemplateKey] ?? ($templates['blank'] ?? []);

        return view('notes.create', [
            'courses' => $this->noteService->getUserCourses($user),
            'parentNotes' => $this->noteService->getParentCandidates($user),
            'templates' => $templates,
            'selectedTemplateKey' => array_key_exists($selectedTemplateKey, $templates) ? $selectedTemplateKey : 'blank',
            'selectedTemplate' => $selectedTemplate,
            'defaultCourseId' => $request->query('course_id'),
            'defaultParentId' => $request->query('parent_note_id'),
        ]);
    }

    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $this->authorize('create', Note::class);

        $note = $this->noteService->createForUser($request->user(), $request->validated());

        return redirect()->route('notes.show', $note)
            ->with('success', 'Catatan berhasil disimpan.');
    }

    public function show(Note $note): View
    {
        $this->authorize('view', $note);

        $this->noteService->markAsOpened($note);
        $note->load([
            'course:id,name,code,icon_emoji',
            'parentNote:id,title,icon_emoji',
            'subNotes' => fn ($q) => $q->where('is_archived', false)->orderBy('title'),
        ]);

        return view('notes.show', [
            'note' => $note,
            'renderedHtml' => $this->markdownSanitizer->toSafeHtml($note->content_markdown),
        ]);
    }

    public function edit(Request $request, Note $note): View
    {
        $this->authorize('update', $note);

        $user = $request->user();

        return view('notes.edit', [
            'note' => $note,
            'courses' => $this->noteService->getUserCourses($user),
            'parentNotes' => $this->noteService->getParentCandidates($user, $note->id),
        ]);
    }

    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $this->noteService->updateNote($note, $request->validated());

        return redirect()->route('notes.show', $note)
            ->with('success', 'Catatan berhasil diperbarui.');
    }

    public function autosave(AutosaveNoteRequest $request, Note $note): JsonResponse
    {
        $this->authorize('autosave', $note);

        $expected = $request->validated('expected_updated_at');
        if ($expected && $note->updated_at && $note->updated_at->gt(\Carbon\Carbon::parse($expected))) {
            return response()->json([
                'status' => 'conflict',
                'message' => 'Catatan telah diperbarui di sesi lain. Konfirmasi sebelum menimpa.',
                'server_updated_at_iso' => $note->updated_at->toIso8601String(),
            ], 409);
        }

        $updated = $this->noteService->autosave($note, $request->validated());

        return response()->json([
            'status' => 'saved',
            'saved_at' => $updated->updated_at?->format('H:i:s'),
            'updated_at_iso' => $updated->updated_at?->toIso8601String(),
        ]);
    }

    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'content_markdown' => ['nullable', 'string'],
        ]);

        return response()->json([
            'html' => $this->markdownSanitizer->toSafeHtml($validated['content_markdown'] ?? ''),
        ]);
    }

    public function duplicate(Note $note): RedirectResponse
    {
        $this->authorize('duplicate', $note);

        $copy = $this->noteService->duplicateNote($note);

        return redirect()->route('notes.edit', $copy)
            ->with('success', 'Catatan berhasil diduplikasi.');
    }

    public function togglePin(Note $note): RedirectResponse
    {
        $this->authorize('togglePin', $note);

        $updated = $this->noteService->togglePin($note);

        return back()->with('success', $updated->is_pinned ? 'Catatan disematkan.' : 'Sematkan catatan dilepas.');
    }

    public function toggleArchive(Note $note): RedirectResponse
    {
        $this->authorize('toggleArchive', $note);

        $updated = $this->noteService->toggleArchive($note);

        return back()->with('success', $updated->is_archived ? 'Catatan diarsipkan.' : 'Catatan dipulihkan ke daftar aktif.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);

        $this->noteService->deleteNote($note);

        return redirect()->route('notes.index')
            ->with('success', 'Catatan berhasil dihapus.');
    }
}
