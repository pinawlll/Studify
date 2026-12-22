@props([
    'material' => null,
    'courses',
    'categories',
    'defaultCourseId' => null,
])

@php
    $initialType = old('type', $material?->type ?? 'file');
@endphp

<div class="space-y-4" x-data="{ sourceType: @js($initialType) }">
    <div>
        <label class="studify-label" for="title">Judul Materi <span class="text-status-danger">*</span></label>
        <input class="studify-input"
               type="text"
               id="title"
               name="title"
               value="{{ old('title', $material?->title) }}"
               placeholder="Contoh: Slide Pertemuan 3 — Normalisasi Database"
               required
               autofocus>
        @error('title') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="studify-label" for="description">Deskripsi Singkat</label>
        <textarea class="studify-input min-h-24"
                  id="description"
                  name="description"
                  rows="3"
                  placeholder="Ringkasan isi dokumen atau tautan materi...">{{ old('description', $material?->description) }}</textarea>
        @error('description') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label class="studify-label" for="course_id">Mata Kuliah (Opsional)</label>
            <select class="studify-input" id="course_id" name="course_id">
                <option value="">Materi Umum</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) old('course_id', $material?->course_id ?? $defaultCourseId ?? '') === (string) $course->id)>
                        {{ $course->icon_emoji ?? '📘' }} {{ $course->name }}
                    </option>
                @endforeach
            </select>
            @error('course_id') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="material_category">Kategori Materi <span class="text-status-danger">*</span></label>
            <select class="studify-input" id="material_category" name="material_category" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->value }}" @selected(old('material_category', $material?->material_category?->value ?? 'modul') === $cat->value)>
                        {{ $cat->label() }}
                    </option>
                @endforeach
            </select>
            @error('material_category') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="type">Sumber Materi <span class="text-status-danger">*</span></label>
            <select class="studify-input" id="type" name="type" x-model="sourceType">
                <option value="file">Unggah Dokumen</option>
                <option value="link">Tautan Eksternal (URL)</option>
            </select>
            @error('type') <p class="studify-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Upload File -->
    <div x-show="sourceType === 'file'" class="rounded-xl border border-dashed border-border-subtle bg-bg-sidebar/50 p-4 dark:border-dark-border-subtle dark:bg-dark-canvas/50">
        <label class="studify-label" for="file">
            File Dokumen {{ $material && $material->type === 'file' ? '(Opsional jika tidak mengganti file)' : '*' }}
        </label>
        <input class="block w-full text-sm text-text-muted file:mr-4 file:rounded-lg file:border-0 file:bg-accent-campus file:px-3.5 file:py-2 file:text-xs file:font-medium file:text-white hover:file:bg-accent-campus-hover dark:text-dark-text-muted"
               type="file"
               id="file"
               name="file"
               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png">
        <p class="mt-1.5 text-xs text-text-muted dark:text-dark-text-muted">
            Format diizinkan: PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX, TXT, JPG/PNG. Maksimal 10 MB.
        </p>
        @if($material && $material->original_filename)
            <p class="mt-1 text-xs text-accent-campus dark:text-dark-accent-campus">
                File saat ini: {{ $material->original_filename }}
            </p>
        @endif
        @error('file') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <!-- External URL -->
    <div x-show="sourceType === 'link'" x-cloak>
        <label class="studify-label" for="external_url">Tautan URL <span class="text-status-danger">*</span></label>
        <input class="studify-input"
               type="url"
               id="external_url"
               name="external_url"
               value="{{ old('external_url', $material?->external_url) }}"
               placeholder="https://drive.google.com/... atau https://youtube.com/...">
        @error('external_url') <p class="studify-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="studify-label" for="tags">Tag (pisahkan dengan koma)</label>
        <input class="studify-input"
               type="text"
               id="tags"
               name="tags"
               value="{{ old('tags', $material?->tags) }}"
               placeholder="slide, modul-1, referensi-uts">
        @error('tags') <p class="studify-error">{{ $message }}</p> @enderror
    </div>
</div>
