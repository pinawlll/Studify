<x-layouts::app :title="'Edit: ' . $note->title . ' — Studify'" header="Edit Catatan">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Edit Catatan
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Perubahan tersimpan otomatis saat Anda mengetik, atau klik Simpan Perubahan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('notes.pin', $note) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="studify-btn-secondary text-xs">
                        {{ $note->is_pinned ? 'Lepas Sematkan' : 'Sematkan' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('notes.archive', $note) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="studify-btn-secondary text-xs">
                        {{ $note->is_archived ? 'Pulihkan' : 'Arsipkan' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('notes.destroy', $note) }}" x-ref="deleteNoteEditForm">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="$dispatch('open-confirm-modal', {
                                title: 'Hapus Catatan?',
                                message: 'Catatan ini akan dipindahkan ke arsip hapus.',
                                onConfirm: () => $refs.deleteNoteEditForm.submit()
                            })"
                            class="studify-btn-ghost text-xs text-status-danger dark:text-dark-status-danger">
                        Hapus
                    </button>
                </form>

                <a href="{{ route('notes.show', $note) }}" class="studify-btn-ghost text-xs">
                    &larr; Mode Baca
                </a>
            </div>
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('notes.update', $note) }}" class="space-y-6">
                @csrf
                @method('PUT')

                @include('notes._editor', [
                    'note' => $note,
                    'courses' => $courses,
                    'parentNotes' => $parentNotes,
                ])

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                    <a href="{{ route('notes.show', $note) }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
