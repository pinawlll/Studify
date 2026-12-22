<x-layouts::app title="Tambah Tugas — Studify" header="Tugas Baru">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Tambah Tugas Baru
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Catat detail tugas, tenggat waktu, prioritas, dan langkah pengerjaan.
                </p>
            </div>
            <a href="{{ route('tasks.index') }}" class="studify-btn-ghost text-xs sm:text-sm">&larr; Kembali</a>
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-6">
                @csrf

                @include('tasks._form', [
                    'courses' => $courses,
                    'statuses' => $statuses,
                    'priorities' => $priorities,
                    'taskTypes' => $taskTypes,
                    'defaultCourseId' => $defaultCourseId,
                ])

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                    <a href="{{ route('tasks.index') }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
