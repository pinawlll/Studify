<x-layouts::app title="Profil & Biodata — Studify" header="Profil & Biodata">
    <div class="space-y-6">
        <!-- Ringkasan Identitas Mahasiswa -->
        <section class="studify-card studify-aurora-hero studify-reveal relative overflow-hidden p-6">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#25344F] text-lg font-bold text-[#F0EEF3] dark:bg-[#D5B893] dark:text-[#171C26]">
                    {{ strtoupper(substr($user->name ?? 'M', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h2 class="truncate text-xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-0.5 text-sm text-text-muted dark:text-[#C7CED8]">
                        {{ $user->email }}
                        @if($user->nim) &middot; NIM {{ $user->nim }} @endif
                    </p>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Biodata Akademik -->
            <div class="studify-card studify-reveal studify-delay-1 p-6 lg:col-span-7">
                <h3 class="text-base font-semibold text-text-primary dark:text-[#F0EEF3]">
                    Informasi Akademik Mahasiswa
                </h3>
                <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
                    Perbarui biodata Anda agar informasi semester dan program studi tetap akurat.
                </p>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="studify-label" for="name">Nama Lengkap</label>
                        <input class="studify-input" type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <p class="studify-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="studify-label" for="email">Email</label>
                        <input class="studify-input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <p class="studify-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="studify-label" for="nim">NIM</label>
                            <input class="studify-input" type="text" id="nim" name="nim" value="{{ old('nim', $user->nim) }}" placeholder="12345678">
                            @error('nim') <p class="studify-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="studify-label" for="current_semester">Semester Aktif</label>
                            <input class="studify-input" type="number" id="current_semester" name="current_semester" value="{{ old('current_semester', $user->current_semester) }}" min="1" max="14">
                            @error('current_semester') <p class="studify-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="studify-label" for="prodi">Program Studi</label>
                            <input class="studify-input" type="text" id="prodi" name="prodi" value="{{ old('prodi', $user->prodi) }}" placeholder="Sistem Informasi">
                            @error('prodi') <p class="studify-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="studify-label" for="fakultas">Fakultas</label>
                            <input class="studify-input" type="text" id="fakultas" name="fakultas" value="{{ old('fakultas', $user->fakultas) }}" placeholder="Sains dan Teknologi">
                            @error('fakultas') <p class="studify-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button class="studify-btn-primary" type="submit">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Keamanan & Kata Sandi -->
            <div class="studify-card studify-reveal studify-delay-2 p-6 lg:col-span-5">
                <h3 class="text-base font-semibold text-text-primary dark:text-[#F0EEF3]">
                    Keamanan &amp; Kata Sandi
                </h3>
                <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
                    Gunakan kata sandi minimal 8 karakter untuk menjaga keamanan ruang kerja Anda.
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
                        <label class="studify-label" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                        <input class="studify-input" type="password" id="password_confirmation" name="password_confirmation" required>
                        @error('password_confirmation') <p class="studify-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end pt-2">
                        <button class="studify-btn-primary" type="submit">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>
