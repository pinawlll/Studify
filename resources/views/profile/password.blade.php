<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password - Studify</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded shadow-lg w-full md:w-1/2">
            <h1 class="text-2xl font-bold mb-4 text-center">Ubah Password</h1>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="current_password">
                        Kata Sandi Lama
                    </label>
                    <input class="mt-1 block w-full" type="password" id="current_password" name="current_password" required>
                    @error('current_password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="password">
                        Kata Sandi Baru
                    </label>
                    <input class="mt-1 block w-full" type="password" id="password" name="password" required>
                    @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="password_confirmation">
                        Konfirmasi Kata Sandi
                    </label>
                    <input class="mt-1 block w-full" type="password" id="password_confirmation" name="password_confirmation" required>
                    @error('password_confirmation') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <button class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700" type="submit">
                    Ubah Password
                </button>
            </form>
        </div>
    </div>
</body>
</html>