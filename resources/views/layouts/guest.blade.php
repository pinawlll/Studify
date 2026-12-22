@props(['title' => 'Studify — Academic Workspace'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/studify-logo.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="studify-paper-grid relative min-h-screen overflow-x-hidden text-text-primary antialiased dark:text-dark-text-primary">
    <!-- Decorative Soft Aurora Orbs -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="studify-aurora-orb absolute -top-24 -left-24 h-80 w-80 rounded-full bg-[#D5B893]/25 blur-3xl dark:bg-[#617891]/20"></div>
        <div class="studify-aurora-orb absolute right-[-4rem] bottom-[-4rem] h-96 w-96 rounded-full bg-[#617891]/20 blur-3xl dark:bg-[#632024]/20" style="animation-delay: -5s;"></div>
    </div>

    <div class="relative z-10 flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:py-14">
        <div class="studify-reveal mb-5 w-full max-w-md px-2">
            <x-brand-logo variant="full" />
        </div>

        <div class="studify-card studify-reveal studify-delay-1 relative w-full max-w-md overflow-hidden p-6 shadow-[0_18px_45px_-18px_rgba(37,52,79,0.22)] sm:p-8 dark:shadow-[0_20px_50px_-14px_rgba(0,0,0,0.55)]">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>
            {{ $slot ?? '' }}
            @yield('content')
        </div>

        <p class="studify-reveal studify-delay-2 mt-7 text-center text-xs tracking-wide text-text-muted dark:text-dark-text-muted">
            &copy; {{ date('Y') }} Studify &middot; Ruang Kerja Akademik Mahasiswa
        </p>
    </div>
</body>
</html>
