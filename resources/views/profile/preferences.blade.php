<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preferensi - Studify</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded shadow-lg w-full md:w-1/2">
            <h1 class="text-2xl font-bold mb-4 text-center">Preferensi Pengaturan</h1>
            <form method="POST" action="{{ route('profile.preferences') }}">
                @csrf
                @method('PATCH')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="theme">
                        Tema
                    </label>
                    <select class="mt-1 block w-full" id="theme" name="theme">
                        <option value="light" {{ $user->theme_preference == 'light' ? 'selected' : '' }}>Terang</option>
                        <option value="dark" {{ $user->theme_preference == 'dark' ? 'selected' : '' }}>Gelap</option>
                    </select>
                    @error('theme') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="sidebar_collapsed">
                        Sidebar Terlapisi
                    </label>
                    <select class="mt-1 block w-full" id="sidebar_collapsed" name="sidebar_collapsed">
                        <option value="0" {{ $user->sidebar_collapsed == false ? 'selected' : '' }}>Tidak Terlapisi</option>
                        <option value="1" {{ $user->sidebar_collapsed == true ? 'selected' : '' }}>Terlapisi</option>
                    </select>
                    @error('sidebar_collapsed') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <button class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700" type="submit">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</body>
</html>