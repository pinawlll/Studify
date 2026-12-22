@props(['course' => null])

@php
    $colorTags = [
        'teal' => 'Space Cadet (Utama)',
        'blue' => 'Slate Gray',
        'amber' => 'Tan Hangat',
        'emerald' => 'Coffee',
        'rose' => 'Caput Mortuum',
        'slate' => 'Netral',
    ];
    $emojiOptions = ['📘', '💻', '📐', '📊', '🧪', '📖', '🏛️', '⚖️', '🕌', '🎓'];
@endphp

<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="sm:col-span-2">
            <label class="studify-label" for="name">Nama Mata Kuliah <span class="text-status-danger">*</span></label>
            <input class="studify-input"
                   type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $course?->name) }}"
                   placeholder="Contoh: Rekayasa Perangkat Lunak"
                   required
                   autofocus>
            @error('name') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="code">Kode Mata Kuliah</label>
            <input class="studify-input"
                   type="text"
                   id="code"
                   name="code"
                   value="{{ old('code', $course?->code) }}"
                   placeholder="Contoh: SI-501">
            @error('code') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="studify-label" for="lecturer">Dosen Pengampu</label>
            <input class="studify-input"
                   type="text"
                   id="lecturer"
                   name="lecturer"
                   value="{{ old('lecturer', $course?->lecturer) }}"
                   placeholder="Nama dosen pengampu">
            @error('lecturer') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="room">Ruangan Default</label>
            <input class="studify-input"
                   type="text"
                   id="room"
                   name="room"
                   value="{{ old('room', $course?->room) }}"
                   placeholder="Contoh: Lab Komputer 2">
            @error('room') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
        <div>
            <label class="studify-label" for="credits">Jumlah SKS</label>
            <input class="studify-input"
                   type="number"
                   id="credits"
                   name="credits"
                   min="1"
                   max="8"
                   value="{{ old('credits', $course?->credits) }}"
                   placeholder="1 - 8">
            @error('credits') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="semester">Semester</label>
            <input class="studify-input"
                   type="number"
                   id="semester"
                   name="semester"
                   min="1"
                   max="14"
                   value="{{ old('semester', $course?->semester) }}"
                   placeholder="1 - 14">
            @error('semester') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="icon_emoji">Ikon</label>
            <select class="studify-input" id="icon_emoji" name="icon_emoji">
                @foreach($emojiOptions as $emoji)
                    <option value="{{ $emoji }}" @selected(old('icon_emoji', $course?->icon_emoji ?? '📘') === $emoji)>
                        {{ $emoji }}
                    </option>
                @endforeach
            </select>
            @error('icon_emoji') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="color_tag">Warna Label</label>
            <select class="studify-input" id="color_tag" name="color_tag">
                @foreach($colorTags as $value => $label)
                    <option value="{{ $value }}" @selected(old('color_tag', $course?->color_tag ?? 'teal') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('color_tag') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="studify-label" for="overview_markdown">Deskripsi / Ringkasan Silabus</label>
        <textarea class="studify-input min-h-28"
                  id="overview_markdown"
                  name="overview_markdown"
                  rows="4"
                  placeholder="Tuliskan deskripsi singkat, kontrak kuliah, atau tujuan pembelajaran...">{{ old('overview_markdown', $course?->overview_markdown) }}</textarea>
        @error('overview_markdown') <p class="studify-error">{{ $message }}</p> @enderror
    </div>
</div>
