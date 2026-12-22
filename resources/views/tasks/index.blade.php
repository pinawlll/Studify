<x-layouts::app title="Daftar Tugas — Studify" header="Daftar Tugas">
    <div class="space-y-6">
        <!-- Header -->
        <section class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-5 sm:flex-row sm:items-end dark:border-dark-border-subtle">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Manajemen Tugas Akademik
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Pantau deadline, prioritas, tugas individu maupun kelompok, serta progres checklist.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-view-switcher
                    :views="[
                        'list' => ['label' => 'Daftar', 'icon' => 'list'],
                        'kanban' => ['label' => 'Kanban', 'icon' => 'kanban'],
                    ]"
                    :current="$viewMode" />
                <a href="{{ route('tasks.create') }}" class="studify-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tugas Baru</span>
                </a>
            </div>
        </section>

        <!-- Statistik 5 Kartu -->
        <section class="grid grid-cols-2 gap-3 sm:grid-cols-5 sm:gap-4">
            <div class="studify-card studify-sweep-card studify-card-navy p-4">
                <p class="text-xs font-semibold text-[#617891] dark:text-[#C7CED8]">Total Tugas</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['total'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-tan p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Belum Dimulai</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['todo'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-coffee p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Dikerjakan</p>
                <p class="mt-1.5 text-2xl font-bold text-[#6F4D38] dark:text-[#D5B893]">{{ $stats['in_progress'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card p-4">
                <p class="text-xs font-semibold text-[#2f5e4e] dark:text-[#8ec5ad]">Selesai</p>
                <p class="mt-1.5 text-2xl font-bold text-[#2f5e4e] dark:text-[#8ec5ad]">{{ $stats['done'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-maroon col-span-2 p-4 sm:col-span-1">
                <p class="text-xs font-semibold text-[#632024] dark:text-[#e28b8f]">Terlambat</p>
                <p class="mt-1.5 text-2xl font-bold text-[#632024] dark:text-[#e28b8f]">{{ $stats['overdue'] }}</p>
            </div>
        </section>

        <!-- Filter & Sorting -->
        <section class="studify-card p-4">
            <form method="GET" action="{{ route('tasks.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <input type="hidden" name="view" value="{{ $viewMode }}">

                <div class="sm:col-span-3">
                    <label for="search" class="sr-only">Cari tugas</label>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $filters['search'] }}"
                           placeholder="Cari judul tugas..."
                           class="studify-input">
                </div>

                <div class="sm:col-span-2">
                    <label for="course_id" class="sr-only">Mata Kuliah</label>
                    <select id="course_id" name="course_id" class="studify-input">
                        <option value="">Semua MK</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) $filters['course_id'] === (string) $course->id)>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="status" class="sr-only">Status</label>
                    <select id="status" name="status" class="studify-input">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}" @selected($filters['status'] === $st->value)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-1">
                    <label for="priority" class="sr-only">Prioritas</label>
                    <select id="priority" name="priority" class="studify-input">
                        <option value="">Prioritas</option>
                        @foreach($priorities as $pr)
                            <option value="{{ $pr->value }}" @selected($filters['priority'] === $pr->value)>{{ $pr->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-1">
                    <label for="task_type" class="sr-only">Jenis</label>
                    <select id="task_type" name="task_type" class="studify-input">
                        <option value="">Jenis</option>
                        @foreach($taskTypes as $tp)
                            <option value="{{ $tp->value }}" @selected($filters['task_type'] === $tp->value)>{{ $tp->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="sort" class="sr-only">Urutkan</label>
                    <select id="sort" name="sort" class="studify-input">
                        <option value="due_asc" @selected($filters['sort'] === 'due_asc')>Deadline Terdekat</option>
                        <option value="due_desc" @selected($filters['sort'] === 'due_desc')>Deadline Terjauh</option>
                        <option value="priority_desc" @selected($filters['sort'] === 'priority_desc')>Prioritas Tertinggi</option>
                    </select>
                </div>

                <div class="flex gap-1 sm:col-span-1">
                    <button type="submit" class="studify-btn-secondary w-full px-2">Filter</button>
                </div>
            </form>
        </section>

        @if($viewMode === 'kanban')
            <!-- Papan Kanban 3 Kolom -->
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                @foreach($statuses as $colStatus)
                    @php
                        $colTasks = $boardColumns[$colStatus->value] ?? collect();
                    @endphp
                    <section class="studify-card flex flex-col bg-bg-sidebar/80 p-3.5 dark:bg-[#1D2633]">
                        <div class="mb-3 flex items-center justify-between px-1">
                            <div class="flex items-center gap-2">
                                <x-badge :status="$colStatus->value" />
                            </div>
                            <span class="text-xs font-medium text-text-muted dark:text-dark-text-muted">
                                {{ $colTasks->count() }}
                            </span>
                        </div>

                        <div class="space-y-3">
                            @forelse($colTasks as $task)
                                @php
                                    $isOverdue = $task->status->value !== 'done' && $task->due_at && $task->due_at->isPast();
                                @endphp
                                <article class="studify-card-interactive studify-sweep-card p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-1.5">
                                        <span class="inline-flex rounded px-1.5 py-0.5 text-[11px] font-medium {{ $task->priority->badgeClass() }}">
                                            {{ $task->priority->label() }}
                                        </span>
                                        <span class="inline-flex rounded px-1.5 py-0.5 text-[11px] font-medium {{ $task->task_type->badgeClass() }}">
                                            {{ $task->task_type->label() }}
                                        </span>
                                    </div>

                                    <h4 class="mt-2 text-sm font-semibold text-text-primary dark:text-dark-text-primary">
                                        <a href="{{ route('tasks.show', $task) }}" class="hover:text-accent-campus dark:hover:text-dark-accent-campus">
                                            {{ $task->title }}
                                        </a>
                                    </h4>

                                    @if($task->course)
                                        <p class="mt-1 text-xs text-text-muted dark:text-dark-text-muted">
                                            {{ $task->course->icon_emoji ?? '📘' }} {{ $task->course->name }}
                                        </p>
                                    @endif

                                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-text-muted dark:text-dark-text-muted">
                                        @if($task->due_at)
                                            <span class="{{ $isOverdue ? 'font-medium text-status-danger dark:text-dark-status-danger' : '' }}">
                                                {{ $task->due_at->locale('id')->translatedFormat('d M Y, H:i') }}
                                            </span>
                                        @endif
                                        @if($isOverdue)
                                            <x-badge variant="danger" label="Terlambat" />
                                        @endif
                                    </div>

                                    @if($task->checklists_count > 0)
                                        <p class="mt-2 text-[11px] text-text-muted dark:text-dark-text-muted">
                                            Checklist: {{ $task->completed_checklists_count }}/{{ $task->checklists_count }} selesai
                                        </p>
                                    @endif

                                    <!-- Pindah Status Cepat -->
                                    <div class="mt-3 flex flex-wrap gap-1 border-t border-border-subtle pt-2.5 dark:border-dark-border-subtle">
                                        @foreach($statuses as $target)
                                            @if($target !== $task->status)
                                                <form method="POST" action="{{ route('tasks.status', $task) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $target->value }}">
                                                    <button type="submit" class="studify-btn-ghost px-2 py-0.5 text-[11px]">
                                                        &rarr; {{ $target->label() }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endforeach
                                    </div>
                                </article>
                            @empty
                                <p class="py-6 text-center text-xs text-text-muted dark:text-dark-text-muted">
                                    Kosong
                                </p>
                            @endforelse
                        </div>
                    </section>
                @endforeach
            </div>
        @else
            <!-- List View -->
            @if($tasks->isEmpty())
                <x-empty-state
                    icon="check-square"
                    title="Belum Ada Tugas Akademik"
                    message="Catat seluruh tugas kuliah individu maupun kelompok Anda di sini agar tidak ada deadline yang terlewat.">
                    <a href="{{ route('tasks.create') }}" class="studify-btn-primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah Tugas Pertama</span>
                    </a>
                </x-empty-state>
            @else
                <div class="studify-card divide-y divide-border-subtle dark:divide-dark-border-subtle">
                    @foreach($tasks as $task)
                        @php
                            $isOverdue = $task->status->value !== 'done' && $task->due_at && $task->due_at->isPast();
                        @endphp
                        <div class="flex flex-col justify-between gap-3 px-5 py-4 sm:flex-row sm:items-center">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('tasks.show', $task) }}"
                                       class="truncate text-sm font-semibold {{ $task->status->value === 'done' ? 'line-through text-text-muted dark:text-dark-text-muted' : 'text-text-primary hover:text-accent-campus dark:text-dark-text-primary dark:hover:text-dark-accent-campus' }}">
                                        {{ $task->title }}
                                    </a>
                                    <x-badge :status="$task->status->value" />
                                    <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $task->priority->badgeClass() }}">
                                        {{ $task->priority->label() }}
                                    </span>
                                    <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $task->task_type->badgeClass() }}">
                                        {{ $task->task_type->label() }}
                                    </span>
                                    @if($isOverdue)
                                        <x-badge variant="danger" label="Terlambat" />
                                    @endif
                                </div>

                                <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-muted dark:text-dark-text-muted">
                                    @if($task->course)
                                        <span>{{ $task->course->icon_emoji ?? '📘' }} {{ $task->course->name }}</span>
                                    @endif
                                    @if($task->due_at)
                                        <span>Tenggat: {{ $task->due_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                                    @endif
                                    @if($task->checklists_count > 0)
                                        <span>Checklist: {{ $task->completed_checklists_count }}/{{ $task->checklists_count }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                @if($task->status->value !== 'done')
                                    <form method="POST" action="{{ route('tasks.status', $task) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="done">
                                        <button type="submit" class="studify-btn-secondary px-2.5 py-1 text-xs">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('tasks.edit', $task) }}" class="studify-btn-ghost px-2 py-1 text-xs">Edit</a>
                                <a href="{{ route('tasks.show', $task) }}" class="text-xs font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
                                    Detail &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($tasks->hasPages())
                    <div class="pt-2">{{ $tasks->links() }}</div>
                @endif
            @endif
        @endif
    </div>
</x-layouts::app>
