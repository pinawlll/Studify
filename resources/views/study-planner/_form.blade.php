@props([
    'studyPlan' => null,
    'courses',
    'statuses',
    'defaultCourseId' => null,
])

@php
    $initialDate = old('study_date', $studyPlan?->study_date?->format('Y-m-d') ?? now()->toDateString());
    $initialTime = old('start_time', $studyPlan?->start_time ? \Carbon\Carbon::parse($studyPlan->start_time)->format('H:i') : '19:00');
@endphp

<div class="space-y-4">
    <div>
        <label class="studify-label" for="title">Judul Sesi Belajar <span class="text-status-danger">*</span></label>
        <input class="studify-input"
               type="text"
               id="title"
               name="title"
               value="{{ old('title', $studyPlan?->title) }}"
               placeholder="Contoh: Review Bab 4 — Normalisasi Basis Data"
               required
               autofocus>
        @error('title') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="studify-label" for="course_id">Mata Kuliah (Opsional)</label>
            <select class="studify-input" id="course_id" name="course_id">
                <option value="">Belajar Mandiri / Umum</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) old('course_id', $studyPlan?->course_id ?? $defaultCourseId ?? '') === (string) $course->id)>
                        {{ $course->icon_emoji ?? '📘' }} {{ $course->name }}
                    </option>
                @endforeach
            </select>
            @error('course_id') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="status">Status <span class="text-status-danger">*</span></label>
            <select class="studify-input" id="status" name="status">
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" @selected(old('status', $studyPlan?->status?->value ?? 'not_started') === $st->value)>
                        {{ $st->label() }}
                    </option>
                @endforeach
            </select>
            @error('status') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label class="studify-label" for="study_date">Tanggal Belajar <span class="text-status-danger">*</span></label>
            <input class="studify-input" type="date" id="study_date" name="study_date" value="{{ $initialDate }}" required>
            @error('study_date') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="start_time">Waktu Mulai <span class="text-status-danger">*</span></label>
            <input class="studify-input" type="time" id="start_time" name="start_time" value="{{ $initialTime }}" required>
            @error('start_time') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="duration_minutes">Durasi (Menit) <span class="text-status-danger">*</span></label>
            <input class="studify-input"
                   type="number"
                   id="duration_minutes"
                   name="duration_minutes"
                   min="10"
                   max="720"
                   step="5"
                   value="{{ old('duration_minutes', $studyPlan?->duration_minutes ?? 60) }}"
                   required>
            @error('duration_minutes') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="studify-label" for="target_notes">Target Belajar</label>
        <textarea class="studify-input min-h-24"
                  id="target_notes"
                  name="target_notes"
                  rows="3"
                  placeholder="Tuliskan target capaian sesi belajar ini (misal: merangkum 2 bab, mengerjakan 5 soal latihan)...">{{ old('target_notes', $studyPlan?->target_notes) }}</textarea>
        @error('target_notes') <p class="studify-error">{{ $message }}</p> @enderror
    </div>
</div>
