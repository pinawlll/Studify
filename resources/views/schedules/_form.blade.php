@props([
    'schedule' => null,
    'courses',
    'categories',
    'dayNames',
    'defaultCourseId' => null,
])

@php
    $initialType = old('schedule_type', $schedule?->schedule_type ?? 'recurring');
    $initialStart = old('start_time', $schedule?->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') : '08:00');
    $initialEnd = old('end_time', $schedule?->end_time ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i') : '09:40');
    $initialDate = old('event_date', $schedule?->event_date?->format('Y-m-d') ?? '');
@endphp

<div class="space-y-4" x-data="{ scheduleType: @js($initialType) }">
    <div>
        <label class="studify-label" for="title">Judul Jadwal / Kegiatan <span class="text-status-danger">*</span></label>
        <input class="studify-input"
               type="text"
               id="title"
               name="title"
               value="{{ old('title', $schedule?->title) }}"
               placeholder="Contoh: Kuliah Rekayasa Perangkat Lunak"
               required
               autofocus>
        @error('title') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="studify-label" for="category">Kategori <span class="text-status-danger">*</span></label>
            <select class="studify-input" id="category" name="category" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->value }}" @selected(old('category', $schedule?->category?->value ?? 'kuliah') === $cat->value)>
                        {{ $cat->label() }}
                    </option>
                @endforeach
            </select>
            @error('category') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="course_id">Mata Kuliah (Opsional)</label>
            <select class="studify-input" id="course_id" name="course_id">
                <option value="">Kegiatan Umum / Non-MK</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) old('course_id', $schedule?->course_id ?? $defaultCourseId ?? '') === (string) $course->id)>
                        {{ $course->icon_emoji ?? '📘' }} {{ $course->name }}
                    </option>
                @endforeach
            </select>
            @error('course_id') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="studify-label" for="schedule_type">Tipe Jadwal <span class="text-status-danger">*</span></label>
            <select class="studify-input" id="schedule_type" name="schedule_type" x-model="scheduleType">
                <option value="recurring">Rutin Mingguan</option>
                <option value="one_time">Tanggal Tertentu (Satu Kali)</option>
            </select>
            @error('schedule_type') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div x-show="scheduleType === 'recurring'">
            <label class="studify-label" for="day_of_week">Hari <span class="text-status-danger">*</span></label>
            <select class="studify-input" id="day_of_week" name="day_of_week">
                <option value="">Pilih Hari</option>
                @foreach($dayNames as $num => $name)
                    <option value="{{ $num }}" @selected((string) old('day_of_week', $schedule?->day_of_week ?? 1) === (string) $num)>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
            @error('day_of_week') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div x-show="scheduleType === 'one_time'" x-cloak>
            <label class="studify-label" for="event_date">Tanggal Kegiatan <span class="text-status-danger">*</span></label>
            <input class="studify-input"
                   type="date"
                   id="event_date"
                   name="event_date"
                   value="{{ $initialDate }}">
            @error('event_date') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label class="studify-label" for="start_time">Jam Mulai <span class="text-status-danger">*</span></label>
            <input class="studify-input" type="time" id="start_time" name="start_time" value="{{ $initialStart }}" required>
            @error('start_time') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="end_time">Jam Selesai <span class="text-status-danger">*</span></label>
            <input class="studify-input" type="time" id="end_time" name="end_time" value="{{ $initialEnd }}" required>
            @error('end_time') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="location">Ruangan / Lokasi / Link</label>
            <input class="studify-input"
                   type="text"
                   id="location"
                   name="location"
                   value="{{ old('location', $schedule?->location) }}"
                   placeholder="Contoh: Ruang 302 / Zoom">
            @error('location') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="studify-label" for="notes_short">Catatan Singkat</label>
        <input class="studify-input"
               type="text"
               id="notes_short"
               name="notes_short"
               value="{{ old('notes_short', $schedule?->notes_short) }}"
               placeholder="Catatan singkat terkait kelas, ujian, atau kegiatan...">
        @error('notes_short') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2 pt-1">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox"
               id="is_active"
               name="is_active"
               value="1"
               @checked((bool) old('is_active', $schedule?->is_active ?? true))
               class="rounded border-border-subtle text-accent-campus focus:ring-accent-campus">
        <label for="is_active" class="text-sm text-text-primary dark:text-dark-text-primary">
            Jadwal aktif ditampilkan di kalender &amp; ringkasan hari ini
        </label>
    </div>
</div>
