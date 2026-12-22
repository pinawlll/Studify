<x-layouts::app title="Tambah Mata Kuliah — Studify" header="Tambah Mata Kuliah">
    <div class="max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Tambah Mata Kuliah Baru
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Buat ruang kerja baru untuk mengorganisasikan perkuliahan Anda.
                </p>
            </div>
            <a href="{{ route('courses.index') }}" class="studify-btn-ghost text-xs sm:text-sm">
                &larr; Kembali
            </a>
        </div>

        <div class="studify-card p-6">
            <form method="POST" action="{{ route('courses.store') }}" class="space-y-6">
                @csrf

                @include('courses._form')

                <div class="flex justify-end gap-2.5 border-t border-border-subtle pt-4 dark:border-dark-border-subtle">
                    <a href="{{ route('courses.index') }}" class="studify-btn-secondary">Batal</a>
                    <button type="submit" class="studify-btn-primary">Simpan Mata Kuliah</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
