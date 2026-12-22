<x-layouts::app title="Rencana Belajar Baru — Studify" header="Rencana Belajar Baru">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
                    Buat Rencana Belajar
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
                    Jadwalkan sesi belajar beserta target dan durasi yang ingin dicapai.
                </p>
            </div>
            <a href="{{ route('study-planner.index') }}" class="studify-btn-ghost text-xs sm:text-sm">&larr; Kembali</a>
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('study-planner.store') }}" class="space-y-6">
                @csrf

                @include('study-planner._form', [
                    'courses' => $courses,
                    'statuses' => $statuses,
                    'defaultCourseId' => $defaultCourseId,
                ])

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-[#3B4655]">
                    <a href="{{ route('study-planner.index') }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Rencana</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
