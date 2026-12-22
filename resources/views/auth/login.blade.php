<x-layouts::guest title="Masuk — Studify">
    <div class="mb-6">
        <p class="text-[11px] font-semibold tracking-widest text-[#6F4D38] uppercase dark:text-[#D5B893]">
            Portal Mahasiswa
        </p>
        <h1 class="mt-1 text-xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
            Masuk ke Studify
        </h1>
        <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
            Kelola mata kuliah, catatan, tugas, dan jadwal Anda dalam satu ruang kerja.
        </p>
    </div>

    <x-alert type="success" />
    <x-alert type="error" />

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
        @csrf

        <div>
            <label class="studify-label" for="email">Email</label>
            <input class="studify-input"
                   type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="mahasiswa@uinsi.ac.id"
                   required
                   autofocus>
            @error('email')
                <p class="studify-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="studify-label" for="password">Kata Sandi</label>
            <input class="studify-input"
                   type="password"
                   id="password"
                   name="password"
                   placeholder="••••••••"
                   required>
            @error('password')
                <p class="studify-error">{{ $message }}</p>
            @enderror
        </div>

        <button class="studify-btn-primary w-full" type="submit">
            Login
        </button>
    </form>

    <p class="mt-6 border-t border-border-subtle pt-4 text-center text-sm text-text-muted dark:border-dark-border-subtle dark:text-dark-text-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
            Daftar sekarang
        </a>
    </p>
</x-layouts::guest>
