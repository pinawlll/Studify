<x-layouts::app :title="$schedule->title . ' — Studify'" :header="$schedule->title">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle pb-4 dark:border-dark-border-subtle">
            <div class="flex items-center gap-2 text-xs text-text-muted dark:text-dark-text-muted">
                <a href="{{ route('schedules.index') }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">Jadwal Akademik</a>
                @if($schedule->course)
                    <span>/</span>
                    <a href="{{ route('courses.show', $schedule->course) }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">
                        {{ $schedule->course->icon_emoji ?? '📘' }} {{ $schedule->course->name }}
                    </a>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('schedules.toggle-active', $schedule) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="studify-btn-secondary text-xs">
                        {{ $schedule->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>

                <a href="{{ route('schedules.edit', $schedule) }}" class="studify-btn-secondary text-xs">Edit</a>

                <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" x-ref="deleteScheduleForm">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="$dispatch('open-confirm-modal', {
                                title: 'Hapus Jadwal?',
                                message: 'Jadwal ini akan dihapus permanen dari kalender akademik Anda.',
                                onConfirm: () => $refs.deleteScheduleForm.submit()
                            })"
                            class="studify-btn-ghost text-xs text-status-danger dark:text-dark-status-danger">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <section class="studify-card p-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $schedule->category->badgeClass() }}">
                    {{ $schedule->category->label() }}
                </span>
                <x-badge :variant="$schedule->is_active ? 'success' : 'neutral'" :label="$schedule->is_active ? 'Aktif' : 'Nonaktif'" />
                <x-badge variant="teal" :label="$schedule->schedule_type === 'recurring' ? 'Rutin Mingguan' : 'Satu Kali'" />
            </div>

            <h1 class="mt-3 text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                {{ $schedule->title }}
            </h1>

            <dl class="mt-5 grid grid-cols-1 gap-4 border-t border-border-subtle pt-4 text-sm sm:grid-cols-2 dark:border-dark-border-subtle">
                <div>
                    <dt class="text-xs text-text-muted dark:text-dark-text-muted">Waktu</dt>
                    <dd class="mt-1 font-medium">
                        @if($schedule->schedule_type === 'recurring')
                            Setiap {{ $dayNames[$schedule->day_of_week] ?? '-' }}
                        @else
                            {{ $schedule->event_date?->locale('id')->translatedFormat('l, d F Y') }}
                        @endif
                        &middot;
                        <span class="font-mono">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</span>
                    </dd>
                </div>

                <div>
                    <dt class="text-xs text-text-muted dark:text-dark-text-muted">Lokasi / Tautan</dt>
                    <dd class="mt-1 font-medium">{{ $schedule->location ?: '-' }}</dd>
                </div>

                @if($schedule->course)
                    <div>
                        <dt class="text-xs text-text-muted dark:text-dark-text-muted">Mata Kuliah</dt>
                        <dd class="mt-1 font-medium">
                            <a href="{{ route('courses.show', $schedule->course) }}" class="text-accent-campus hover:underline dark:text-dark-accent-campus">
                                {{ $schedule->course->icon_emoji ?? '📘' }} {{ $schedule->course->name }}
                            </a>
                        </dd>
                    </div>
                @endif

                @if($schedule->notes_short)
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-text-muted dark:text-dark-text-muted">Catatan Singkat</dt>
                        <dd class="mt-1 text-text-primary dark:text-dark-text-primary">{{ $schedule->notes_short }}</dd>
                    </div>
                @endif
            </dl>
        </section>
    </div>
</x-layouts::app>
