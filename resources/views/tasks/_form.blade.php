@props([
    'task' => null,
    'courses',
    'statuses',
    'priorities',
    'taskTypes',
    'defaultCourseId' => null,
])

@php
    $initialType = old('task_type', $task?->task_type?->value ?? 'individu');
    $initialDueAt = old('due_at', $task?->due_at?->format('Y-m-d\TH:i') ?? '');
@endphp

<div class="space-y-4" x-data="{ taskType: @js($initialType) }">
    <div>
        <label class="studify-label" for="title">Judul Tugas <span class="text-status-danger">*</span></label>
        <input class="studify-input"
               type="text"
               id="title"
               name="title"
               value="{{ old('title', $task?->title) }}"
               placeholder="Contoh: Laporan Analisis Kebutuhan Sistem"
               required
               autofocus>
        @error('title') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="studify-label" for="description">Deskripsi / Ketentuan Tugas</label>
        <textarea class="studify-input min-h-24"
                  id="description"
                  name="description"
                  rows="3"
                  placeholder="Tuliskan detail tugas, format pengumpulan, atau catatan penting...">{{ old('description', $task?->description) }}</textarea>
        @error('description') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="studify-label" for="course_id">Mata Kuliah</label>
            <select class="studify-input" id="course_id" name="course_id">
                <option value="">Tugas Umum (Tanpa Mata Kuliah)</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) old('course_id', $task?->course_id ?? $defaultCourseId ?? '') === (string) $course->id)>
                        {{ $course->icon_emoji ?? '📘' }} {{ $course->name }}
                    </option>
                @endforeach
            </select>
            @error('course_id') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="due_at">Tenggat Waktu (Deadline)</label>
            <input class="studify-input"
                   type="datetime-local"
                   id="due_at"
                   name="due_at"
                   value="{{ $initialDueAt }}">
            @error('due_at') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label class="studify-label" for="status">Status</label>
            <select class="studify-input" id="status" name="status">
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" @selected(old('status', $task?->status?->value ?? 'todo') === $st->value)>
                        {{ $st->label() }}
                    </option>
                @endforeach
            </select>
            @error('status') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="priority">Prioritas</label>
            <select class="studify-input" id="priority" name="priority">
                @foreach($priorities as $pr)
                    <option value="{{ $pr->value }}" @selected(old('priority', $task?->priority?->value ?? 'medium') === $pr->value)>
                        {{ $pr->label() }}
                    </option>
                @endforeach
            </select>
            @error('priority') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="task_type">Jenis Tugas</label>
            <select class="studify-input" id="task_type" name="task_type" x-model="taskType">
                @foreach($taskTypes as $tp)
                    <option value="{{ $tp->value }}">{{ $tp->label() }}</option>
                @endforeach
            </select>
            @error('task_type') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div x-show="taskType === 'kelompok'" x-cloak>
        <label class="studify-label" for="group_members">Anggota Kelompok</label>
        <input class="studify-input"
               type="text"
               id="group_members"
               name="group_members"
               value="{{ old('group_members', $task?->group_members) }}"
               placeholder="Contoh: Andi, Budi, Citra">
        @error('group_members') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    @if(!$task)
        <div x-data="{ items: [''] }" class="space-y-2 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
            <div class="flex items-center justify-between">
                <label class="studify-label mb-0">Sub-tugas / Checklist Awal (Opsional)</label>
                <button type="button" @click="items.push('')" class="studify-btn-ghost px-2 py-1 text-xs">
                    + Tambah Langkah
                </button>
            </div>
            <template x-for="(item, idx) in items" :key="idx">
                <div class="flex items-center gap-2">
                    <input type="text"
                           name="checklists[]"
                           x-model="items[idx]"
                           placeholder="Contoh: Kumpulkan referensi jurnal"
                           class="studify-input">
                    <button type="button"
                            x-show="items.length > 1"
                            @click="items.splice(idx, 1)"
                            class="studify-btn-ghost px-2 py-1 text-xs text-status-danger"
                            aria-label="Hapus baris">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>
            </template>
        </div>
    @endif
</div>
