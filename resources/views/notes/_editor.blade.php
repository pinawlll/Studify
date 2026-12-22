@props([
    'note' => null,
    'courses',
    'parentNotes',
    'defaultCourseId' => null,
    'defaultParentId' => null,
    'defaultTitle' => '',
    'defaultContent' => '',
    'defaultIcon' => '📝',
    'templateType' => 'blank',
])

@php
    $emojiOptions = ['📝', '📖', '🎯', '👥', '💡', '📌', '🧪', '💻', '📊', '🗂️'];
    $initialTitle = old('title', $note?->title ?? $defaultTitle);
    $initialContent = old('content_markdown', $note?->content_markdown ?? $defaultContent);
    $initialCourseId = (string) old('course_id', $note?->course_id ?? $defaultCourseId ?? '');
    $initialTags = old('tags', $note?->tags ?? '');
@endphp

<div x-data="createNoteEditor({
         userId: {{ auth()->id() ?? 'null' }},
         noteId: {{ $note?->id ?? 'null' }},
         autosaveUrl: {{ $note ? json_encode(route('notes.autosave', $note)) : 'null' }},
         previewUrl: {{ json_encode(route('notes.preview')) }},
         serverUpdatedAtIso: {{ $note?->updated_at ? json_encode($note->updated_at->toIso8601String()) : 'null' }},
         title: {{ json_encode($initialTitle) }},
         courseId: {{ json_encode($initialCourseId) }},
         tags: {{ json_encode($initialTags) }},
         content: {{ json_encode($initialContent) }}
     })"
     x-init="init()"
     @submit.window="if ($event.target.closest('form')?.action?.includes('/notes')) onFormSubmit()"
     class="space-y-5">

    @if(!$note)
        <input type="hidden" name="template_type" value="{{ $templateType }}">
    @endif

    <!-- Status Bar & Mode Switcher -->
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle pb-3 dark:border-dark-border-subtle">
        <div class="inline-flex items-center gap-1 rounded-lg border border-border-subtle bg-bg-sidebar p-1 dark:border-dark-border-subtle dark:bg-dark-sidebar">
            <button type="button"
                    @click="switchMode('write')"
                    :class="mode === 'write' ? 'bg-bg-canvas text-accent-campus shadow-2xs dark:bg-dark-canvas dark:text-dark-accent-campus' : 'text-text-muted hover:text-text-primary dark:text-dark-text-muted'"
                    class="rounded-md px-3 py-1 text-xs font-medium transition-colors">
                Tulis
            </button>
            <button type="button"
                    @click="switchMode('preview')"
                    :class="mode === 'preview' ? 'bg-bg-canvas text-accent-campus shadow-2xs dark:bg-dark-canvas dark:text-dark-accent-campus' : 'text-text-muted hover:text-text-primary dark:text-dark-text-muted'"
                    class="rounded-md px-3 py-1 text-xs font-medium transition-colors">
                Pratinjau
            </button>
        </div>

        <div class="flex items-center gap-2 text-xs">
            <span x-show="!isOnline" x-cloak class="rounded bg-amber-100 px-2 py-0.5 font-medium text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                Offline
            </span>
            <span class="text-text-muted dark:text-dark-text-muted" x-text="saveStatus"></span>
        </div>
    </div>

    <!-- Banner Pemulihan Draft Lokal -->
    <div x-show="draftAvailable"
         x-cloak
         class="flex flex-col justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900 sm:flex-row sm:items-center dark:border-amber-800/60 dark:bg-amber-950/40 dark:text-amber-200">
        <div>
            <p class="font-semibold">Ditemukan draft lokal yang belum tersinkronisasi</p>
            <p class="mt-0.5 opacity-85">Pilih Pulihkan untuk melanjutkan ketikan terakhir Anda, atau Abaikan untuk memakai versi server.</p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <button type="button" @click="restoreLocalDraft()" class="studify-btn-primary px-3 py-1.5 text-xs">
                Pulihkan Draft
            </button>
            <button type="button"
                    @click="$dispatch('open-confirm-modal', {
                        title: 'Abaikan Draft Lokal?',
                        message: 'Draft lokal yang belum tersimpan ke server akan dihapus permanen.',
                        onConfirm: () => discardLocalDraft()
                    })"
                    class="studify-btn-secondary px-3 py-1.5 text-xs">
                Abaikan
            </button>
        </div>
    </div>

    <!-- Banner Konflik Sinkronisasi -->
    <div x-show="conflictDetected"
         x-cloak
         class="flex flex-col justify-between gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-900 sm:flex-row sm:items-center dark:border-red-800/60 dark:bg-red-950/40 dark:text-red-200">
        <div>
            <p class="font-semibold">Konflik Perubahan Terdeteksi</p>
            <p class="mt-0.5 opacity-85">Catatan di server lebih baru daripada versi saat ini. Pilih Timpa Server atau muat ulang halaman.</p>
        </div>
        <button type="button" @click="performAutosave(true)" class="studify-btn-danger px-3 py-1.5 text-xs">
            Timpa Versi Server
        </button>
    </div>

    <!-- Judul & Ikon -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
        <div class="sm:col-span-2">
            <label class="studify-label" for="icon_emoji">Ikon</label>
            <select class="studify-input" id="icon_emoji" name="icon_emoji">
                @foreach($emojiOptions as $emoji)
                    <option value="{{ $emoji }}" @selected(old('icon_emoji', $note?->icon_emoji ?? $defaultIcon) === $emoji)>
                        {{ $emoji }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-10">
            <label class="studify-label" for="title">Judul Catatan <span class="text-status-danger">*</span></label>
            <input class="studify-input text-base font-medium"
                   type="text"
                   id="title"
                   name="title"
                   x-model="title"
                   @input="scheduleLocalAndServerSave()"
                   placeholder="Tuliskan judul catatan kuliah..."
                   required
                   autofocus>
            @error('title') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Relasi Mata Kuliah, Halaman Induk & Tag -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label class="studify-label" for="course_id">Mata Kuliah</label>
            <select class="studify-input" id="course_id" name="course_id" x-model="courseId" @change="scheduleLocalAndServerSave()">
                <option value="">Catatan Umum (Tanpa MK)</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">
                        {{ $course->icon_emoji ?? '📘' }} {{ $course->name }}
                    </option>
                @endforeach
            </select>
            @error('course_id') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="parent_note_id">Halaman Induk (Sub-halaman)</label>
            <select class="studify-input" id="parent_note_id" name="parent_note_id">
                <option value="">Halaman Utama</option>
                @foreach($parentNotes as $parent)
                    <option value="{{ $parent->id }}" @selected((string) old('parent_note_id', $note?->parent_note_id ?? $defaultParentId ?? '') === (string) $parent->id)>
                        {{ $parent->icon_emoji ?? '📝' }} {{ $parent->title }}
                    </option>
                @endforeach
            </select>
            @error('parent_note_id') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="tags">Tag (pisahkan dengan koma)</label>
            <input class="studify-input"
                   type="text"
                   id="tags"
                   name="tags"
                   x-model="tags"
                   @input="scheduleLocalAndServerSave()"
                   placeholder="uts, pertemuan-1, rangkuman">
            @error('tags') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Editor Area -->
    <div x-show="mode === 'write'" class="relative space-y-2">
        <div class="flex flex-wrap items-center gap-1 rounded-lg border border-border-subtle bg-bg-sidebar px-2 py-1.5 dark:border-dark-border-subtle dark:bg-dark-sidebar">
            <button type="button" @click="insertSnippet('## ')" class="studify-btn-ghost px-2 py-1 text-xs font-semibold" title="Heading 2">H2</button>
            <button type="button" @click="insertSnippet('### ')" class="studify-btn-ghost px-2 py-1 text-xs font-semibold" title="Heading 3">H3</button>
            <button type="button" @click="wrapSelection('**', '**')" class="studify-btn-ghost px-2 py-1 text-xs font-bold" title="Tebal">B</button>
            <button type="button" @click="wrapSelection('*', '*')" class="studify-btn-ghost px-2 py-1 text-xs italic" title="Miring">I</button>
            <span class="mx-1 h-4 w-px bg-border-subtle dark:bg-dark-border-subtle"></span>
            <button type="button" @click="insertSnippet('- ')" class="studify-btn-ghost px-2 py-1 text-xs">• Poin</button>
            <button type="button" @click="insertSnippet('1. ')" class="studify-btn-ghost px-2 py-1 text-xs">1. Angka</button>
            <button type="button" @click="insertSnippet('- [ ] ')" class="studify-btn-ghost px-2 py-1 text-xs">☑ Checklist</button>
            <button type="button" @click="insertSnippet('> ')" class="studify-btn-ghost px-2 py-1 text-xs">❝ Kutipan</button>
            <button type="button" @click="insertSnippet('> [!NOTE] ')" class="studify-btn-ghost px-2 py-1 text-xs">💡 Callout</button>
            <span class="ml-auto hidden text-[11px] text-text-muted sm:inline dark:text-dark-text-muted">
                Ketik <code class="font-mono">/</code> di baris baru untuk menu cepat
            </span>
        </div>

        <textarea x-ref="editorTextarea"
                  x-model="content"
                  @input="onInputChange()"
                  @keydown.escape="slashOpen = false"
                  id="content_markdown"
                  name="content_markdown"
                  rows="14"
                  placeholder="Mulai menulis catatan kuliah Anda di sini (mendukung Markdown)..."
                  class="studify-input min-h-80 font-sans leading-relaxed"></textarea>
        @error('content_markdown') <p class="studify-error">{{ $message }}</p> @enderror

        <!-- Slash Command Popup -->
        <div x-show="slashOpen"
             x-cloak
             @click.outside="slashOpen = false"
             class="studify-card absolute left-2 z-30 mt-1 w-64 py-1.5 shadow-lg">
            <p class="px-3 py-1 text-[11px] font-semibold tracking-wider text-text-muted uppercase dark:text-dark-text-muted">
                Sisipkan Blok
            </p>
            <template x-for="item in slashCommands" :key="item.cmd">
                <button type="button"
                        @click="insertSnippet(item.snippet, true)"
                        class="flex w-full items-center justify-between px-3 py-1.5 text-left text-xs text-text-primary hover:bg-bg-surface-hover dark:text-dark-text-primary dark:hover:bg-dark-surface-hover">
                    <span x-text="item.label"></span>
                    <code class="font-mono text-[11px] text-text-muted dark:text-dark-text-muted" x-text="item.cmd"></code>
                </button>
            </template>
        </div>
    </div>

    <!-- Preview Area -->
    <div x-show="mode === 'preview'"
         x-cloak
         class="studify-card min-h-80 p-6">
        <div class="prose prose-sm max-w-none text-text-primary dark:prose-invert dark:text-dark-text-primary"
             x-html="previewHtml || '<p class=\'text-sm text-text-muted\'>Belum ada isi catatan untuk dipratinjau.</p>'"></div>
    </div>
</div>
