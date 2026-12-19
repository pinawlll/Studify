<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Studify</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded shadow-lg w-full md:w-3/4">
            <h1 class="text-2xl font-bold mb-4 text-center">Edit Profil</h1>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="name">
                        Nama Lengkap
                    </label>
                    <input class="mt-1 block w-full" type="text" id="name" name="name" value="{{ $user->name }}" required>
                    @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="email">
                        Email
                    </label>
                    <input class="mt-1 block w-full" type="email" id="email" name="email" value="{{ $user->email }}" required>
                    @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="prodi">
                        Program Studi
                    </label>
                    <input class="mt-1 block w-full" type="text" id="prodi" name="prodi" value="{{ $user->prodi }}" placeholder="Teknik Informatika">
                    @error('prodi') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="fakultas">
                        Fakultas
                    </label>
                    <input class="mt-1 block w-full" type="text" id="fakultas" name="fakultas" value="{{ $user->fakultas }}" placeholder="Sains dan Teknologi">
                    @error('fakultas') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="current_semester">
                        Semester Aktif
                    </label>
                    <input class="mt-1 block w-full" type="number" id="current_semester" name="current_semester" value="{{ $user->current_semester }}" min="1" max="14">
                    @error('current_semester') <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                </div>
                <div class="mb-4">
                    <button class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700" type="submit">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
</env>