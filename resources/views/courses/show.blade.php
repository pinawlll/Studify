<x-layouts::app :title="$course->name . ' — Studify'" :header="$course->name">
    <div class="space-y-6" x-data="{ tab: 'overview' }">
        <!-- Header Course Workspace -->
        <section class="studify-card studify-aurora-hero studify-reveal relative overflow-hidden p-6">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-2xl" aria-hidden="true">{{ $course->icon_emoji ?? '📘' }}</span>
                        @if($course->code)
                            <x-badge variant="teal" :label="$course->code" />
                        @endif
                        @if($course->is_pinned)
                            <x-badge variant="warning" label="Disematkan" />
                        @endif
                        @if($course->is_archived)
                            <x-badge variant="neutral" label="Diarsipkan" />
                        @endif
                    </div>

                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                        {{ $course->name }}
                    </h2>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-text-muted dark:text-dark-text-muted">
                        @if($course->lecturer)
                            <span>Dosen: <strong class="font-medium text-text-primary dark:text-dark-text-primary">{{ $course->lecturer }}</strong></span>
                        @endif
                        @if($course->credits)
                            <span>{{ $course->credits }} SKS</span>
                        @endif
                        @if($course->semester)
                            <span>Semester {{ $course->semester }}</span>
                        @endif
                        @if($course->room)
                            <span>Ruang: {{ $course->room }}</span>
                        @endif
                    </div>
                </div>

                <!-- Aksi Course -->
                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('courses.pin', $course) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="studify-btn-secondary text-xs">
                            {{ $course->is_pinned ? 'Lepas Sematkan' : 'Sematkan' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('courses.archive', $course) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="studify-btn-secondary text-xs">
                            {{ $course->is_archived ? 'Pulihkan' : 'Arsipkan' }}
                        </button>
                    </form>

                    <a href="{{ route('courses.edit', $course) }}" class="studify-btn-secondary text-xs">
                        Edit
                    </a>

                    <form method="POST" action="{{ route('courses.destroy', $course) }}" x-ref="deleteCourseForm">
                        @csrf
                        @method('DELETE')
                        <button type="button"
                                @click="$dispatch('open-confirm-modal', {
                                    title: 'Hapus Mata Kuliah?',
                                    message: 'Mata kuliah akan dihapus permanen. Catatan, tugas, jadwal, dan materi terkait tetap tersimpan.',
                                    onConfirm: () => $refs.deleteCourseForm.submit()
                                })"
                                class="studify-btn-ghost text-xs text-status-danger dark:text-dark-status-danger">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

            <!-- Progress Tugas -->
            <div class="mt-5 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                <div class="flex items-center justify-between text-xs text-text-muted dark:text-dark-text-muted">
                    <span>Progres Penyelesaian Tugas</span>
                    <span class="font-medium text-text-primary dark:text-dark-text-primary">
                        {{ $taskProgress['completed'] }} / {{ $taskProgress['total'] }} selesai ({{ $taskProgress['percent'] }}%)
                    </span>
                </div>
                <div class="mt-1.5 studify-progress-track">
                    <div class="studify-progress-fill"
                         style="width: {{ $taskProgress['percent'] }}%"></div>
                </div>
            </div>
        </section>

        <!-- Navigasi Tab Workspace -->
        <div class="flex flex-wrap gap-1 border-b border-border-subtle dark:border-dark-border-subtle" role="tablist">
            @foreach([
                'overview' => 'Ringkasan',
                'notes' => 'Catatan (' . $notes->count() . ')',
                'tasks' => 'Tugas (' . $tasks->count() . ')',
                'schedules' => 'Jadwal (' . $schedules->count() . ')',
                'materials' => 'Materi (' . $materials->count() . ')',
            ] as $key => $label)
                <button type="button"
                        role="tab"
                        @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}'
                            ? 'border-accent-campus text-accent-campus dark:border-dark-accent-campus dark:text-dark-accent-campus'
                            : 'border-transparent text-text-muted hover:text-text-primary dark:text-dark-text-muted dark:hover:text-dark-text-primary'"
                        class="border-b-2 px-4 py-2.5 text-sm font-medium transition-colors">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Tab 1: Ringkasan -->
        <section x-show="tab === 'overview'" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="studify-card p-5 lg:col-span-2">
                <h3 class="text-sm font-semibold text-text-primary dark:text-dark-text-primary">
                    Deskripsi &amp; Silabus Singkat
                </h3>
                @if($course->overview_markdown)
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-text-primary dark:text-dark-text-primary">
                        {{ $course->overview_markdown }}
                    </div>
                @else
                    <p class="mt-3 text-sm text-text-muted dark:text-dark-text-muted">
                        Belum ada deskripsi atau ringkasan silabus untuk mata kuliah ini.
                    </p>
                @endif
            </div>

            <div class="studify-card space-y-3 p-5">
                <h3 class="text-sm font-semibold text-text-primary dark:text-dark-text-primary">
                    Ringkasan Workspace
                </h3>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-text-muted dark:text-dark-text-muted">Catatan Kuliah</dt>
                        <dd class="font-medium">{{ $notes->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-text-muted dark:text-dark-text-muted">Daftar Tugas</dt>
                        <dd class="font-medium">{{ $tasks->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-text-muted dark:text-dark-text-muted">Jadwal Aktif</dt>
                        <dd class="font-medium">{{ $schedules->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-text-muted dark:text-dark-text-muted">Materi &amp; Tautan</dt>
                        <dd class="font-medium">{{ $materials->count() }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- Tab 2: Catatan -->
        <section x-show="tab === 'notes'" x-cloak class="space-y-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-text-muted dark:text-dark-text-muted">
                    Catatan yang terhubung dengan {{ $course->name }}
                </p>
                <a href="{{ route('notes.create', ['course_id' => $course->id]) }}" class="studify-btn-primary text-xs">
                    <x-icon name="plus" class="h-3.5 w-3.5" />
                    <span>Buat Catatan</span>
                </a>
            </div>
            @if($notes->isEmpty())
                <x-empty-state
                    icon="file-text"
                    title="Belum Ada Catatan Kuliah"
                    message="Buat catatan pertama untuk mata kuliah ini agar materi belajar Anda terorganisasi rapi." />
            @else
                <div class="studify-card divide-y divide-border-subtle dark:divide-dark-border-subtle">
                    @foreach($notes as $note)
                        <a href="{{ route('notes.show', $note) }}"
                           class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-bg-surface-hover/50 dark:hover:bg-dark-surface-hover/50">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-text-primary dark:text-dark-text-primary">
                                    {{ $note->icon_emoji ?? '📝' }} {{ $note->title }}
                                </p>
                                <p class="mt-0.5 text-xs text-text-muted dark:text-dark-text-muted">
                                    Diperbarui {{ $note->updated_at->locale('id')->diffForHumans() }}
                                </p>
                            </div>
                            <span class="text-xs font-medium text-accent-campus dark:text-dark-accent-campus">Buka &rarr;</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Tab 3: Tugas -->
        <section x-show="tab === 'tasks'" x-cloak class="space-y-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-text-muted dark:text-dark-text-muted">
                    Tugas yang terhubung dengan {{ $course->name }}
                </p>
                <a href="{{ route('tasks.create', ['course_id' => $course->id]) }}" class="studify-btn-primary text-xs">
                    <x-icon name="plus" class="h-3.5 w-3.5" />
                    <span>Tambah Tugas</span>
                </a>
            </div>
            @if($tasks->isEmpty())
                <x-empty-state
                    icon="check-square"
                    title="Belum Ada Tugas Terkait"
                    message="Tambahkan tugas untuk mata kuliah ini agar deadline dan progresnya terpantau." />
            @else
                <div class="studify-card divide-y divide-border-subtle dark:divide-dark-border-subtle">
                    @foreach($tasks as $task)
                        <a href="{{ route('tasks.show', $task) }}"
                           class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-bg-surface-hover/50 dark:hover:bg-dark-surface-hover/50">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-text-primary dark:text-dark-text-primary">
                                    {{ $task->title }}
                                </p>
                                @if($task->due_at)
                                    <p class="mt-0.5 text-xs text-text-muted dark:text-dark-text-muted">
                                        Tenggat: {{ $task->due_at->locale('id')->translatedFormat('d M Y, H:i') }}
                                    </p>
                                @endif
                            </div>
                            <x-badge :status="$task->status->value" />
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Tab 4: Jadwal -->
        <section x-show="tab === 'schedules'" x-cloak class="space-y-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-text-muted dark:text-dark-text-muted">
                    Jadwal kuliah dan ujian untuk {{ $course->name }}
                </p>
                <a href="{{ route('schedules.create', ['course_id' => $course->id]) }}" class="studify-btn-primary text-xs">
                    <x-icon name="plus" class="h-3.5 w-3.5" />
                    <span>Tambah Jadwal</span>
                </a>
            </div>
            @if($schedules->isEmpty())
                <x-empty-state
                    icon="calendar"
                    title="Belum Ada Jadwal Terkait"
                    message="Tambahkan jadwal kuliah rutin atau ujian untuk mata kuliah ini." />
            @else
                <div class="studify-card divide-y divide-border-subtle dark:divide-dark-border-subtle">
                    @foreach($schedules as $schedule)
                        <a href="{{ route('schedules.show', $schedule) }}"
                           class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-bg-surface-hover/50 dark:hover:bg-dark-surface-hover/50">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-text-primary dark:text-dark-text-primary">
                                    {{ $schedule->title }}
                                </p>
                                <p class="mt-0.5 text-xs text-text-muted dark:text-dark-text-muted">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                    @if($schedule->location)
                                        &middot; {{ $schedule->location }}
                                    @endif
                                </p>
                            </div>
                            <span class="inline-flex shrink-0 items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $schedule->category->badgeClass() }}">
                                {{ $schedule->category->label() }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Tab 5: Materi -->
        <section x-show="tab === 'materials'" x-cloak class="space-y-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-text-muted dark:text-dark-text-muted">
                    Dokumen dan tautan referensi untuk {{ $course->name }}
                </p>
                <a href="{{ route('materials.create', ['course_id' => $course->id]) }}" class="studify-btn-primary text-xs">
                    <x-icon name="plus" class="h-3.5 w-3.5" />
                    <span>Tambah Materi</span>
                </a>
            </div>
            @if($materials->isEmpty())
                <x-empty-state
                    icon="folder-open"
                    title="Belum Ada Materi Terkait"
                    message="Unggah slide, modul, atau tautan referensi untuk mata kuliah ini." />
            @else
                <div class="studify-card divide-y divide-border-subtle dark:divide-dark-border-subtle">
                    @foreach($materials as $material)
                        <a href="{{ route('materials.show', $material) }}"
                           class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-bg-surface-hover/50 dark:hover:bg-dark-surface-hover/50">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-text-primary dark:text-dark-text-primary">
                                    {{ $material->title }}
                                </p>
                                <p class="mt-0.5 text-xs text-text-muted dark:text-dark-text-muted">
                                    {{ $material->material_category->label() }} &middot; {{ strtoupper($material->type) }}
                                </p>
                            </div>
                            <span class="text-xs font-medium text-accent-campus dark:text-dark-accent-campus">Buka &rarr;</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts::app>
