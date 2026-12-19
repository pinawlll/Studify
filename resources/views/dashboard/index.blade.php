<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Studify</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen p-8">
        <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
        <p class="mb-4">Selamat datang, {{ $user->name }}!</p>
        <div class="space-x-4">
            <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:underline">Edit Profil</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-red-600 hover:underline">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>