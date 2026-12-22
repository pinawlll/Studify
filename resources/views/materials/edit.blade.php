<x-layouts::app :title="'Edit: ' . $material->title . ' — Studify'" header="Edit Materi">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Edit Materi
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Perbarui informasi atau ganti file materi {{ $material->title }}.
                </p>
            </div>
            <a href="{{ route('materials.show', $material) }}" class="studify-btn-ghost text-xs sm:text-sm">&larr; Kembali</a>
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('materials.update', $material) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                @include('materials._form', [
                    'material' => $material,
                    'courses' => $courses,
                    'categories' => $categories,
                ])

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                    <a href="{{ route('materials.show', $material) }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
