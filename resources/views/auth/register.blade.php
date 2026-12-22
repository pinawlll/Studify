<x-layouts::guest title="Daftar Akun — Studify">
    <div class="mb-6">
        <p class="text-[11px] font-semibold tracking-widest text-[#6F4D38] uppercase dark:text-[#D5B893]">
            Registrasi Akun
        </p>
        <h1 class="mt-1 text-xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
            Daftar Akun Baru
        </h1>
        <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
            Buat ruang kerja akademik pribadi Anda di Studify.
        </p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="studify-label" for="name">Nama Lengkap</label>
            <input class="studify-input" type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus>
            @error('name') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="email">Email</label>
            <input class="studify-input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="mahasiswa@uinsi.ac.id" required>
            @error('email') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="studify-label" for="nim">NIM (Opsional)</label>
                <input class="studify-input" type="text" id="nim" name="nim" value="{{ old('nim') }}" placeholder="12345678">
                @error('nim') <p class="studify-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="studify-label" for="current_semester">Semester Aktif</label>
                <input class="studify-input" type="number" id="current_semester" name="current_semester" value="{{ old('current_semester') }}" min="1" max="14" placeholder="1 - 14">
                @error('current_semester') <p class="studify-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="studify-label" for="prodi">Program Studi</label>
                <input class="studify-input" type="text" id="prodi" name="prodi" value="{{ old('prodi') }}" placeholder="Sistem Informasi">
                @error('prodi') <p class="studify-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="studify-label" for="fakultas">Fakultas</label>
                <input class="studify-input" type="text" id="fakultas" name="fakultas" value="{{ old('fakultas') }}" placeholder="Sains dan Teknologi">
                @error('fakultas') <p class="studify-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="studify-label" for="password">Kata Sandi</label>
            <input class="studify-input" type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
            @error('password') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="studify-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
            <input class="studify-input" type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required>
            @error('password_confirmation') <p class="studify-error">{{ $message }}</p> @enderror
        </div>

        <button class="studify-btn-primary w-full" type="submit">
            Daftar
        </button>
    </form>

    <p class="mt-6 border-t border-border-subtle pt-4 text-center text-sm text-text-muted dark:border-dark-border-subtle dark:text-dark-text-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
            Masuk di sini
        </a>
    </p>
</x-layouts::guest>
