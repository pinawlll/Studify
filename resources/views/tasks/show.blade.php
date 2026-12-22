@php
    $isOverdue = $task->status->value !== 'done' && $task->due_at && $task->due_at->isPast();
@endphp

<x-layouts::app :title="$task->title . ' — Studify'" :header="$task->title">
    <div class="mx-auto max-w-4xl space-y-6">
        <!-- Breadcrumb & Aksi -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle pb-4 dark:border-dark-border-subtle">
            <div class="flex items-center gap-2 text-xs text-text-muted dark:text-dark-text-muted">
                <a href="{{ route('tasks.index') }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">Daftar Tugas</a>
                @if($task->course)
                    <span>/</span>
                    <a href="{{ route('courses.show', $task->course) }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">
                        {{ $task->course->icon_emoji ?? '📘' }} {{ $task->course->name }}
                    </a>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('tasks.edit', $task) }}" class="studify-btn-secondary text-xs">Edit Tugas</a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" x-ref="deleteTaskForm">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="$dispatch('open-confirm-modal', {
                                title: 'Hapus Tugas?',
                                message: 'Tugas dan seluruh daftar checklist di dalamnya akan dihapus.',
                                onConfirm: () => $refs.deleteTaskForm.submit()
                            })"
                            class="studify-btn-ghost text-xs text-status-danger dark:text-dark-status-danger">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Detail Tugas -->
        <section class="studify-card p-6">
            <div class="flex flex-wrap items-center gap-2">
                <x-badge :status="$task->status->value" />
                <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $task->priority->badgeClass() }}">
                    Prioritas: {{ $task->priority->label() }}
                </span>
                <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $task->task_type->badgeClass() }}">
                    {{ $task->task_type->label() }}
                </span>
                @if($isOverdue)
                    <x-badge variant="danger" label="Terlambat" />
                @endif
            </div>

            <h1 class="mt-3 text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                {{ $task->title }}
            </h1>

            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-text-muted dark:text-dark-text-muted">
                @if($task->course)
                    <span>Mata Kuliah: <strong class="font-medium text-text-primary dark:text-dark-text-primary">{{ $task->course->name }}</strong></span>
                @endif
                @if($task->due_at)
                    <span class="{{ $isOverdue ? 'font-medium text-status-danger dark:text-dark-status-danger' : '' }}">
                        Tenggat: {{ $task->due_at->locale('id')->translatedFormat('l, d M Y · H:i') }}
                    </span>
                @endif
                @if($task->task_type->value === 'kelompok' && $task->group_members)
                    <span>Anggota: {{ $task->group_members }}</span>
                @endif
            </div>

            @if($task->description)
                <div class="mt-4 whitespace-pre-line border-t border-border-subtle pt-4 text-sm leading-relaxed text-text-primary dark:border-dark-border-subtle dark:text-dark-text-primary">
                    {{ $task->description }}
                </div>
            @endif

            <!-- Ubah Status Cepat -->
            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                <span class="text-xs font-medium text-text-muted dark:text-dark-text-muted">Ubah Status:</span>
                @foreach($statuses as $st)
                    <form method="POST" action="{{ route('tasks.status', $task) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $st->value }}">
                        <button type="submit"
                                class="{{ $task->status === $st ? 'studify-btn-primary' : 'studify-btn-secondary' }} px-3 py-1 text-xs">
                            {{ $st->label() }}
                        </button>
                    </form>
                @endforeach
            </div>
        </section>

        <!-- Sub-tugas / Checklist -->
        <section class="studify-card p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-text-primary dark:text-dark-text-primary">
                    Sub-tugas &amp; Checklist
                </h2>
                <span class="text-xs font-medium text-text-muted dark:text-dark-text-muted">
                    {{ $checklistProgress['done'] }} / {{ $checklistProgress['total'] }} selesai ({{ $checklistProgress['percent'] }}%)
                </span>
            </div>

            <div class="mt-2 studify-progress-track">
                <div class="studify-progress-fill"
                     style="width: {{ $checklistProgress['percent'] }}%"></div>
            </div>

            <!-- Form Tambah Checklist -->
            <form method="POST" action="{{ route('tasks.checklists.store', $task) }}" class="mt-4 flex gap-2">
                @csrf
                <input type="text"
                       name="title"
                       placeholder="Tambah langkah pengerjaan baru..."
                       class="studify-input"
                       required>
                <button type="submit" class="studify-btn-primary shrink-0">Tambah</button>
            </form>
            @error('title') <p class="studify-error">{{ $message }}</p> @enderror

            <!-- Daftar Checklist -->
            <div class="mt-4 divide-y divide-border-subtle dark:divide-dark-border-subtle">
                @forelse($task->checklists as $item)
                    <div class="flex items-center justify-between gap-3 py-2.5">
                        <form method="POST" action="{{ route('tasks.checklists.toggle', [$task, $item]) }}" class="flex min-w-0 flex-1 items-center gap-3">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="flex h-5 w-5 shrink-0 items-center justify-center rounded border transition-colors {{ $item->is_done ? 'border-accent-campus bg-accent-campus text-white' : 'border-border-subtle hover:border-accent-campus dark:border-dark-border-subtle' }}"
                                    aria-label="Toggle checklist">
                                @if($item->is_done)
                                    <span class="text-xs">✓</span>
                                @endif
                            </button>
                            <span class="truncate text-sm {{ $item->is_done ? 'line-through text-text-muted dark:text-dark-text-muted' : 'text-text-primary dark:text-dark-text-primary' }}">
                                {{ $item->title }}
                            </span>
                        </form>

                        <form method="POST" action="{{ route('tasks.checklists.destroy', [$task, $item]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="studify-btn-ghost px-2 py-1 text-xs text-status-danger dark:text-dark-status-danger" aria-label="Hapus checklist">
                                Hapus
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-text-muted dark:text-dark-text-muted">
                        Belum ada langkah checklist untuk tugas ini.
                    </p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts::app>
