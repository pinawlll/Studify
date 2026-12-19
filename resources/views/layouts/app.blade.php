<!DOCTYPE html>
<html lang="id" class="{{ auth()->check() && auth()->user()->theme_preference === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Studify' }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 min-h-screen flex antialiased">

    <!-- Sidebar (Zona 1) -->
    <x-sidebar />

    <!-- Main Wrapper -->
    <div :class="{ 'ml-64': !Alpine.store('sidebar').collapsed, 'ml-16': Alpine.store('sidebar').collapsed }" 
         class="flex-1 flex flex-col min-h-screen transition-all duration-300">

        <!-- Topbar & Breadcrumb (Zona 2) -->
        <header class="h-16 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between px-6 sticky top-0 z-30">
            <!-- Breadcrumb / Page Title -->
            <div class="flex items-center gap-4">
                <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h1 class="text-lg font-semibold">{{ $header ?? 'Workspace' }}</h1>
            </div>

            <!-- Right: Search & Profile Dropdown -->
            <div class="flex items-center gap-4">
                <!-- Command Palette Trigger -->
                <div class="hidden sm:block">
                    <x-command-palette />
                </div>

                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-medium">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                        <span class="text-sm font-medium hidden md:inline">{{ auth()->user()->name ?? 'Pengguna' }}</span>
                    </button>

                    <div x-show="open" @click.outside="open = false" 
                         class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow-lg py-1 z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Profil & Biodata</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content (Zona 3) -->
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>

    </div>

</body>
</html>