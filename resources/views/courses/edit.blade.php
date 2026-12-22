<x-layouts::app title="Edit Mata Kuliah — Studify" header="Edit Mata Kuliah">
    <div class="max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Edit Mata Kuliah
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Perbarui informasi mata kuliah {{ $course->name }}.
                </p>
            </div>
            <a href="{{ route('courses.show', $course) }}" class="studify-btn-ghost text-xs sm:text-sm">
                &larr; Kembali ke Workspace
            </a>
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('courses.update', $course) }}" class="space-y-6">
                @csrf
                @method('PUT')

                @include('courses._form', ['course' => $course])

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                    <a href="{{ route('courses.show', $course) }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
