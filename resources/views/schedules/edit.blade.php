<x-layouts::app :title="'Edit: ' . $schedule->title . ' — Studify'" header="Edit Jadwal">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Edit Jadwal
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Perbarui rincian jadwal {{ $schedule->title }}.
                </p>
            </div>
            <a href="{{ route('schedules.show', $schedule) }}" class="studify-btn-ghost text-xs sm:text-sm">&larr; Kembali</a>
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('schedules.update', $schedule) }}" class="space-y-6">
                @csrf
                @method('PUT')

                @include('schedules._form', [
                    'schedule' => $schedule,
                    'courses' => $courses,
                    'categories' => $categories,
                    'dayNames' => $dayNames,
                ])

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                    <a href="{{ route('schedules.show', $schedule) }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
