<x-layouts::app :title="$studyPlan->title . ' — Studify'" :header="$studyPlan->title">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle pb-4 dark:border-[#3B4655]">
            <div class="flex items-center gap-2 text-xs text-text-muted dark:text-[#C7CED8]">
                <a href="{{ route('study-planner.index') }}" class="hover:text-text-primary dark:hover:text-[#F0EEF3]">Study Planner</a>
                @if($studyPlan->course)
                    <span>/</span>
                    <a href="{{ route('courses.show', $studyPlan->course) }}" class="hover:text-text-primary dark:hover:text-[#F0EEF3]">
                        {{ $studyPlan->course->icon_emoji ?? '📘' }} {{ $studyPlan->course->name }}
                    </a>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('study-planner.edit', $studyPlan) }}" class="studify-btn-secondary text-xs">Edit</a>
                <form method="POST" action="{{ route('study-planner.destroy', $studyPlan) }}" x-ref="deletePlanForm">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="$dispatch('open-confirm-modal', {
                                title: 'Hapus Rencana Belajar?',
                                message: 'Sesi belajar ini akan dihapus permanen dari daftar Study Planner Anda.',
                                onConfirm: () => $refs.deletePlanForm.submit()
                            })"
                            class="studify-btn-ghost text-xs text-status-danger dark:text-dark-status-danger">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <section class="studify-card relative overflow-hidden p-6">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded px-2.5 py-0.5 text-xs font-semibold {{ $studyPlan->status->badgeClass() }}">
                    {{ $studyPlan->status->label() }}
                </span>
                @if($studyPlan->course)
                    <x-badge variant="teal" :label="$studyPlan->course->name" />
                @endif
            </div>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
                {{ $studyPlan->title }}
            </h1>

            <dl class="mt-4 grid grid-cols-1 gap-4 border-t border-border-subtle pt-4 text-sm sm:grid-cols-3 dark:border-[#3B4655]">
                <div>
                    <dt class="text-xs text-text-muted dark:text-[#C7CED8]">Tanggal</dt>
                    <dd class="mt-1 font-semibold">{{ $studyPlan->study_date->locale('id')->translatedFormat('l, d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-text-muted dark:text-[#C7CED8]">Waktu Mulai</dt>
                    <dd class="mt-1 font-mono font-semibold">{{ \Carbon\Carbon::parse($studyPlan->start_time)->format('H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-text-muted dark:text-[#C7CED8]">Durasi</dt>
                    <dd class="mt-1 font-semibold">{{ $studyPlan->duration_minutes }} menit</dd>
                </div>
            </dl>

            @if($studyPlan->target_notes)
                <div class="mt-4 whitespace-pre-line border-t border-border-subtle pt-4 text-sm leading-relaxed text-text-primary dark:border-[#3B4655] dark:text-[#F0EEF3]">
                    {{ $studyPlan->target_notes }}
                </div>
            @endif

            <!-- Ubah Status Cepat -->
            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-border-subtle pt-4 dark:border-[#3B4655]">
                <span class="text-xs font-semibold text-text-muted dark:text-[#C7CED8]">Ubah Status:</span>
                @foreach($statuses as $st)
                    <form method="POST" action="{{ route('study-planner.status', $studyPlan) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $st->value }}">
                        <button type="submit"
                                class="{{ $studyPlan->status === $st ? 'studify-btn-primary' : 'studify-btn-secondary' }} px-3 py-1 text-xs">
                            {{ $st->label() }}
                        </button>
                    </form>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts::app>
