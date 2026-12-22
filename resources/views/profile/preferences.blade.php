<x-layouts::app title="Preferensi — Studify" header="Preferensi Workspace">
    <div class="max-w-xl">
        <div class="studify-card p-6">
            <h2 class="text-base font-semibold text-text-primary dark:text-dark-text-primary">
                Preferensi Tampilan
            </h2>
            <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                Atur tema tampilan dan kondisi awal sidebar ruang kerja Anda.
            </p>

            <form method="POST" action="{{ route('profile.preferences') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="studify-label" for="theme">Tema</label>
                    <select class="studify-input" id="theme" name="theme">
                        <option value="light" {{ $user->theme_preference === 'light' ? 'selected' : '' }}>Terang</option>
                        <option value="dark" {{ $user->theme_preference === 'dark' ? 'selected' : '' }}>Gelap</option>
                    </select>
                    @error('theme') <p class="studify-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="studify-label" for="sidebar_collapsed">Sidebar Awal</label>
                    <select class="studify-input" id="sidebar_collapsed" name="sidebar_collapsed">
                        <option value="0" {{ !$user->sidebar_collapsed ? 'selected' : '' }}>Terbuka</option>
                        <option value="1" {{ $user->sidebar_collapsed ? 'selected' : '' }}>Dilipat</option>
                    </select>
                    @error('sidebar_collapsed') <p class="studify-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button class="studify-btn-primary" type="submit">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
