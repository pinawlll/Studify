@props(['title' => 'Studify — Academic Workspace', 'header' => 'Dashboard'])

@php
    $user = auth()->user();
    $initialDark = $user && $user->theme_preference === 'dark';
    $initialCollapsed = $user ? (bool) $user->sidebar_collapsed : false;
@endphp

<!DOCTYPE html>
<html lang="id" class="{{ $initialDark ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/studify-logo.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script>
        (function () {
            const saved = localStorage.getItem('studify:theme');
            if (saved === 'dark') document.documentElement.classList.add('dark');
            else if (saved === 'light') document.documentElement.classList.remove('dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg-canvas text-text-primary antialiased dark:bg-dark-canvas dark:text-dark-text-primary"
      x-data="{
          collapsed: JSON.parse(localStorage.getItem('studify:sidebar_collapsed') ?? '{{ $initialCollapsed ? 'true' : 'false' }}'),
          mobileOpen: false,
          darkMode: document.documentElement.classList.contains('dark'),
          toggleSidebar() {
              this.collapsed = !this.collapsed;
              localStorage.setItem('studify:sidebar_collapsed', JSON.stringify(this.collapsed));
              this.savePreferences({ sidebar_collapsed: this.collapsed });
          },
          toggleTheme() {
              this.darkMode = !this.darkMode;
              document.documentElement.classList.toggle('dark', this.darkMode);
              const theme = this.darkMode ? 'dark' : 'light';
              localStorage.setItem('studify:theme', theme);
              this.savePreferences({ theme });
          },
          savePreferences(payload) {
              const token = document.querySelector('meta[name=csrf-token]')?.getAttribute('content');
              fetch('{{ route('profile.preferences') }}', {
                  method: 'PATCH',
                  headers: {
                      'Content-Type': 'application/json',
                      'Accept': 'application/json',
                      'X-CSRF-TOKEN': token ?? ''
                  },
                  body: JSON.stringify(payload)
              }).catch(() => {});
          }
      }"
      @keydown.window.escape="mobileOpen = false">

    <div class="flex min-h-screen">
        <!-- Mobile Backdrop -->
        <div x-show="mobileOpen"
             x-cloak
             x-transition.opacity.duration.150ms
             @click="mobileOpen = false"
             class="fixed inset-0 z-30 bg-black/40 lg:hidden"
             aria-hidden="true"></div>

        <!-- Zona 1: Sidebar Kiri -->
        <x-sidebar />

        <!-- Wrapper Konten -->
        <div class="studify-aurora-canvas flex min-w-0 flex-1 flex-col transition-all duration-200">
            <!-- Zona 2: Topbar Kontekstual -->
            <header class="sticky top-0 z-20 flex min-h-16 items-center justify-between border-b border-border-subtle bg-bg-canvas/85 px-4 py-2 backdrop-blur-md transition-colors duration-200 sm:px-6 dark:border-[#3B4655] dark:bg-[#202B3A]/90">
                <div class="studify-shimmer-bar absolute inset-x-0 bottom-0 h-[1.5px] opacity-60"></div>
                <div class="flex min-w-0 items-center gap-3">
                    <!-- Mobile Menu Trigger -->
                    <button type="button"
                            @click="mobileOpen = !mobileOpen"
                            class="studify-btn-ghost p-1.5 lg:hidden"
                            aria-label="Buka navigasi">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>

                    <!-- Desktop Sidebar Collapse/Expand -->
                    <button type="button"
                            @click="toggleSidebar()"
                            class="studify-btn-ghost hidden p-1.5 lg:inline-flex"
                            :aria-label="collapsed ? 'Perluas sidebar' : 'Lipat sidebar'"
                            :title="collapsed ? 'Perluas sidebar' : 'Lipat sidebar'">
                        <span x-show="!collapsed"><x-icon name="panel-left-close" class="h-4 w-4" /></span>
                        <span x-show="collapsed" x-cloak><x-icon name="panel-left-open" class="h-4 w-4" /></span>
                    </button>

                    <div class="flex min-w-0 items-center gap-2.5 text-sm">
                        <a href="{{ route('dashboard') }}" class="hidden shrink-0 items-center sm:inline-flex" title="Studify">
                            <x-brand-logo variant="mark" />
                        </a>
                        <span class="hidden text-border-subtle sm:inline dark:text-dark-border-subtle">/</span>
                        <h1 class="truncate font-semibold text-text-primary dark:text-dark-text-primary">{{ $header }}</h1>
                    </div>
                </div>

                <!-- Kanan Topbar: Quick Find, Notification Center & Profil -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <x-command-palette />

                    <!-- Notification Center Dropdown -->
                    <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false" @keydown.escape.window="notifOpen = false">
                        <button type="button"
                                @click="notifOpen = !notifOpen"
                                class="relative flex h-9 w-9 items-center justify-center rounded-xl border border-border-subtle bg-bg-sidebar/80 text-text-muted transition-all duration-150 hover:-translate-y-0.5 hover:border-[#D5B893] hover:text-text-primary dark:border-[#3B4655] dark:bg-[#293545] dark:text-[#C7CED8] dark:hover:border-[#D5B893]/70 dark:hover:text-[#F0EEF3]"
                                aria-label="Notifikasi">
                            <x-icon name="bell" class="h-4 w-4" />
                            @if(($unreadNotificationsCount ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#632024] px-1 text-[10px] font-bold text-white dark:bg-[#D5B893] dark:text-[#171C26]">
                                    {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                                </span>
                            @endif
                        </button>

                        <div x-show="notifOpen"
                             x-cloak
                             x-transition:enter="ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="ease-in duration-120"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                             class="studify-card absolute right-0 z-40 mt-2 w-80 overflow-hidden shadow-xl sm:w-96">
                            <div class="flex items-center justify-between border-b border-border-subtle bg-bg-sidebar/70 px-4 py-3 dark:border-[#3B4655] dark:bg-[#202B3A]">
                                <span class="text-xs font-semibold text-text-primary dark:text-[#F0EEF3]">
                                    Notifikasi ({{ $unreadNotificationsCount ?? 0 }} belum dibaca)
                                </span>
                                @if(($unreadNotificationsCount ?? 0) > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-semibold text-[#6F4D38] hover:underline dark:text-[#D5B893]">
                                            Tandai Semua Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="max-h-80 divide-y divide-border-subtle overflow-y-auto dark:divide-[#3B4655]">
                                @forelse(($topbarNotifications ?? collect()) as $notif)
                                    <form method="POST" action="{{ route('notifications.read') }}">
                                        @csrf
                                        <input type="hidden" name="notification_key" value="{{ $notif['key'] }}">
                                        <input type="hidden" name="redirect_to" value="{{ $notif['url'] }}">
                                        <button type="submit"
                                                class="flex w-full items-start gap-2.5 px-4 py-3 text-left transition-colors hover:bg-bg-surface-hover/60 dark:hover:bg-[#324052]/60 {{ !$notif['is_read'] ? 'bg-[#f7efe3]/40 dark:bg-[#202B3A]/55' : '' }}">
                                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ !$notif['is_read'] ? 'bg-[#632024] dark:bg-[#D5B893]' : 'bg-transparent' }}"></span>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-[10px] font-semibold text-[#6F4D38] uppercase dark:text-[#D5B893]">
                                                        {{ $notif['category_label'] }}
                                                    </span>
                                                    <span class="text-[10px] text-text-muted dark:text-[#C7CED8]">{{ $notif['time_label'] }}</span>
                                                </div>
                                                <p class="mt-0.5 truncate text-xs font-semibold text-text-primary dark:text-[#F0EEF3]">
                                                    {{ $notif['title'] }}
                                                </p>
                                                <p class="truncate text-[11px] text-text-muted dark:text-[#C7CED8]">
                                                    {{ $notif['description'] }}
                                                </p>
                                            </div>
                                        </button>
                                    </form>
                                @empty
                                    <p class="px-4 py-8 text-center text-xs text-text-muted dark:text-[#C7CED8]">
                                        Tidak ada pengingat aktif saat ini.
                                    </p>
                                @endforelse
                            </div>

                            <a href="{{ route('notifications.index') }}"
                               class="block border-t border-border-subtle bg-bg-sidebar/70 px-4 py-2.5 text-center text-xs font-semibold text-[#25344F] hover:bg-bg-surface-hover dark:border-[#3B4655] dark:bg-[#1D2633] dark:text-[#D5B893] dark:hover:bg-[#293545]">
                                Lihat Semua Notifikasi &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button"
                                @click="open = !open"
                                class="flex items-center gap-2 rounded-lg px-2 py-1 text-sm transition-colors hover:bg-bg-surface-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-campus/30 dark:hover:bg-dark-surface-hover"
                                aria-label="Menu profil">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-accent-campus text-xs font-semibold text-white">
                                {{ strtoupper(substr($user->name ?? 'M', 0, 1)) }}
                            </span>
                            <span class="hidden max-w-32 truncate text-sm font-medium md:inline">
                                {{ $user->name ?? 'Mahasiswa' }}
                            </span>
                            <x-icon name="chevron-down" class="hidden h-3.5 w-3.5 text-text-muted md:inline dark:text-dark-text-muted" />
                        </button>

                        <div x-show="open"
                             x-cloak
                             x-transition.origin.top.right.duration.120ms
                             class="studify-card absolute right-0 z-40 mt-2 w-52 py-1 shadow-md">
                            <div class="border-b border-border-subtle px-3.5 py-2 dark:border-dark-border-subtle">
                                <p class="truncate text-sm font-medium">{{ $user->name ?? 'Mahasiswa' }}</p>
                                <p class="truncate text-xs text-text-muted dark:text-dark-text-muted">{{ $user->email ?? '' }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-2 px-3.5 py-2 text-sm text-text-primary hover:bg-bg-surface-hover dark:text-dark-text-primary dark:hover:bg-dark-surface-hover">
                                <x-icon name="user" class="h-4 w-4 text-text-muted dark:text-dark-text-muted" />
                                <span>Profil &amp; Biodata</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex w-full items-center gap-2 px-3.5 py-2 text-left text-sm text-status-danger hover:bg-bg-surface-hover dark:text-dark-status-danger dark:hover:bg-dark-surface-hover">
                                    <x-icon name="log-out" class="h-4 w-4" />
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Zona 3: Kanvas Konten Utama -->
            <main class="flex-1 px-4 py-5 sm:px-6 lg:px-7">
                <div class="studify-page-enter mx-auto w-full max-w-[1600px]">
                    <x-alert type="success" />
                    <x-alert type="error" />
                    {{ $slot ?? '' }}
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <x-confirm-modal />
</body>
</html>
