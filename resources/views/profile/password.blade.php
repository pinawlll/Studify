<x-layouts::app title="Ubah Kata Sandi — Studify" header="Ubah Kata Sandi">
    <div class="max-w-xl">
        <div class="studify-card p-6">
            <h2 class="text-base font-semibold text-text-primary dark:text-dark-text-primary">
                Ubah Kata Sandi
            </h2>
            <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                Masukkan kata sandi lama dan kata sandi baru Anda.
            </p>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="studify-label" for="current_password">Kata Sandi Lama</label>
                    <input class="studify-input" type="password" id="current_password" name="current_password" required>
                    @error('current_password') <p class="studify-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="studify-label" for="password">Kata Sandi Baru</label>
                    <input class="studify-input" type="password" id="password" name="password" required>
                    @error('password') <p class="studify-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="studify-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <input class="studify-input" type="password" id="password_confirmation" name="password_confirmation" required>
                    @error('password_confirmation') <p class="studify-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button class="studify-btn-primary" type="submit">
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
