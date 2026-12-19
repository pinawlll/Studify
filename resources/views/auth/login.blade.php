<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Studify</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded shadow-lg w-full md:w-1/2">
            <h1 class="text-2xl font-bold mb-4 text-center">Login</h1>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="email">
                        Email
                    </label>
                    <input class="mt-1 block w-full" type="email" id="email" name="email" required>
                    @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="password">
                        Kata Sandi
                    </label>
                    <input class="mt-1 block w-full" type="password" id="password" name="password" required>
                    @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <button class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700" type="submit">
                    Login
                </button>
            </form>
            <p class="text-center mt-4">
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Belum punya akun? Daftar</a>
            </p>
        </div>
    </div>
</body>
</html>