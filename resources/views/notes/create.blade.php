<x-layouts::app title="Buat Catatan Baru — Studify" header="Catatan Baru">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Buat Catatan Kuliah
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Pilih template siap pakai atau mulai dari halaman kosong.
                </p>
            </div>
            <a href="{{ route('notes.index') }}" class="studify-btn-ghost text-xs sm:text-sm">&larr; Kembali</a>
        </div>

        <!-- Pilihan Template -->
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach($templates as $key => $tpl)
                <a href="{{ route('notes.create', array_filter(['template' => $key, 'course_id' => $defaultCourseId, 'parent_note_id' => $defaultParentId])) }}"
                   class="studify-card-interactive p-3 {{ $selectedTemplateKey === $key ? 'border-[#25344F] bg-accent-soft/70 dark:border-[#D5B893] dark:bg-[#35496b]' : '' }}">
                    <div class="flex items-center gap-2">
                        <span aria-hidden="true">{{ $tpl['icon'] }}</span>
                        <span class="text-xs font-semibold text-text-primary dark:text-dark-text-primary">{{ $tpl['label'] }}</span>
                    </div>
                    <p class="mt-1 line-clamp-2 text-[11px] text-text-muted dark:text-dark-text-muted">{{ $tpl['description'] }}</p>
                </a>
            @endforeach
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('notes.store') }}" class="space-y-6">
                @csrf

                @include('notes._editor', [
                    'courses' => $courses,
                    'parentNotes' => $parentNotes,
                    'defaultCourseId' => $defaultCourseId,
                    'defaultParentId' => $defaultParentId,
                    'defaultTitle' => $selectedTemplate['default_title'] ?? '',
                    'defaultContent' => $selectedTemplate['content'] ?? '',
                    'defaultIcon' => $selectedTemplate['icon'] ?? '📝',
                    'templateType' => $selectedTemplateKey,
                ])

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                    <a href="{{ route('notes.index') }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Catatan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
