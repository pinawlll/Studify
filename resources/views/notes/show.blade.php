<x-layouts::app :title="$note->title . ' — Studify'" :header="$note->title">
    <div class="mx-auto max-w-4xl space-y-6">
        <!-- Breadcrumb & Aksi -->
        <div class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-4 sm:flex-row sm:items-center dark:border-dark-border-subtle">
            <div class="flex flex-wrap items-center gap-2 text-xs text-text-muted dark:text-dark-text-muted">
                <a href="{{ route('notes.index') }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">Catatan</a>
                @if($note->course)
                    <span>/</span>
                    <a href="{{ route('courses.show', $note->course) }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">
                        {{ $note->course->icon_emoji ?? '📘' }} {{ $note->course->name }}
                    </a>
                @endif
                @if($note->parentNote)
                    <span>/</span>
                    <a href="{{ route('notes.show', $note->parentNote) }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">
                        {{ $note->parentNote->title }}
                    </a>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('notes.create', ['parent_note_id' => $note->id, 'course_id' => $note->course_id]) }}"
                   class="studify-btn-secondary text-xs">
                    + Sub-halaman
                </a>

                <form method="POST" action="{{ route('notes.pin', $note) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="studify-btn-secondary text-xs">
                        {{ $note->is_pinned ? 'Lepas Sematkan' : 'Sematkan' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('notes.duplicate', $note) }}">
                    @csrf
                    <button type="submit" class="studify-btn-secondary text-xs">Duplikat</button>
                </form>

                <a href="{{ route('notes.edit', $note) }}" class="studify-btn-primary text-xs">
                    Edit Catatan
                </a>

                <form method="POST" action="{{ route('notes.destroy', $note) }}" x-ref="deleteNoteForm">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="$dispatch('open-confirm-modal', {
                                title: 'Hapus Catatan?',
                                message: 'Catatan ini akan dihapus dari daftar aktif.',
                                onConfirm: () => $refs.deleteNoteForm.submit()
                            })"
                            class="studify-btn-ghost text-xs text-status-danger dark:text-dark-status-danger">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Kanvas Baca Bersih -->
        <article class="studify-card studify-reveal relative overflow-hidden p-6 sm:p-10">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>
            <header class="border-b border-border-subtle pb-4 dark:border-dark-border-subtle">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-2xl" aria-hidden="true">{{ $note->icon_emoji ?? '📝' }}</span>
                    @if($note->is_pinned)
                        <x-badge variant="warning" label="Disematkan" />
                    @endif
                    @if($note->is_archived)
                        <x-badge variant="neutral" label="Diarsipkan" />
                    @endif
                    @if($note->course)
                        <x-badge variant="teal" :label="$note->course->name" />
                    @endif
                </div>

                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    {{ $note->title }}
                </h1>

                <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-muted dark:text-dark-text-muted">
                    <span>Diperbarui {{ $note->updated_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                    @if($note->tags)
                        <span>&middot;</span>
                        <span>Tag: {{ $note->tags }}</span>
                    @endif
                </div>
            </header>

            <div class="mt-6 space-y-3 text-sm leading-relaxed text-text-primary dark:text-dark-text-primary [&_blockquote]:border-l-2 [&_blockquote]:border-accent-campus [&_blockquote]:bg-bg-sidebar [&_blockquote]:px-4 [&_blockquote]:py-2 [&_blockquote]:text-text-muted dark:[&_blockquote]:bg-dark-canvas dark:[&_blockquote]:text-dark-text-muted [&_code]:rounded [&_code]:bg-bg-surface-hover [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-xs dark:[&_code]:bg-dark-surface-hover [&_h2]:mt-5 [&_h2]:text-lg [&_h2]:font-semibold [&_h3]:mt-4 [&_h3]:text-base [&_h3]:font-semibold [&_ol]:list-decimal [&_ol]:pl-5 [&_pre]:overflow-x-auto [&_pre]:rounded-lg [&_pre]:bg-bg-sidebar [&_pre]:p-3 dark:[&_pre]:bg-dark-canvas [&_ul]:list-disc [&_ul]:pl-5">
                @if(trim($renderedHtml) !== '')
                    {!! $renderedHtml !!}
                @else
                    <p class="text-text-muted dark:text-dark-text-muted">Catatan ini belum memiliki isi.</p>
                @endif
            </div>
        </article>

        <!-- Sub-halaman -->
        @if($note->subNotes->isNotEmpty())
            <section class="studify-card p-5">
                <h3 class="text-sm font-semibold text-text-primary dark:text-dark-text-primary">Sub-halaman</h3>
                <div class="mt-3 divide-y divide-border-subtle dark:divide-dark-border-subtle">
                    @foreach($note->subNotes as $sub)
                        <a href="{{ route('notes.show', $sub) }}"
                           class="flex items-center justify-between py-2.5 text-sm text-text-primary hover:text-accent-campus dark:text-dark-text-primary dark:hover:text-dark-accent-campus">
                            <span>{{ $sub->icon_emoji ?? '📝' }} {{ $sub->title }}</span>
                            <span class="text-xs text-text-muted dark:text-dark-text-muted">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts::app>
