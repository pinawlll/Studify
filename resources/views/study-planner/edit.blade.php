<x-layouts::app :title="'Edit: ' . $studyPlan->title . ' — Studify'" header="Edit Rencana Belajar">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
                    Edit Rencana Belajar
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
                    Perbarui detail sesi belajar {{ $studyPlan->title }}.
                </p>
            </div>
            <a href="{{ route('study-planner.show', $studyPlan) }}" class="studify-btn-ghost text-xs sm:text-sm">&larr; Kembali</a>
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('study-planner.update', $studyPlan) }}" class="space-y-6">
                @csrf
                @method('PUT')

                @include('study-planner._form', [
                    'studyPlan' => $studyPlan,
                    'courses' => $courses,
                    'statuses' => $statuses,
                ])

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-[#3B4655]">
                    <a href="{{ route('study-planner.show', $studyPlan) }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
