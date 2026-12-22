@php
    $navItems = [
        [
            'label' => 'Dashboard',
            'icon' => 'layout-dashboard',
            'route' => 'dashboard',
            'active' => request()->routeIs('dashboard'),
        ],
        [
            'label' => 'Mata Kuliah',
            'icon' => 'book-open',
            'route' => 'courses.index',
            'active' => request()->routeIs('courses.*'),
        ],
        [
            'label' => 'Catatan',
            'icon' => 'file-text',
            'route' => 'notes.index',
            'active' => request()->routeIs('notes.*'),
        ],
        [
            'label' => 'Tugas',
            'icon' => 'check-square',
            'route' => 'tasks.index',
            'active' => request()->routeIs('tasks.*'),
        ],
        [
            'label' => 'Jadwal',
            'icon' => 'calendar',
            'route' => 'schedules.index',
            'active' => request()->routeIs('schedules.*'),
        ],
        [
            'label' => 'Kalender',
            'icon' => 'layout-grid',
            'route' => 'calendar.index',
            'active' => request()->routeIs('calendar.*'),
        ],
        [
            'label' => 'Study Planner',
            'icon' => 'check-circle',
            'route' => 'study-planner.index',
            'active' => request()->routeIs('study-planner.*'),
        ],
        [
            'label' => 'Materi',
            'icon' => 'folder-open',
            'route' => 'materials.index',
            'active' => request()->routeIs('materials.*'),
        ],
    ];
@endphp

<aside :class="[
           collapsed ? 'lg:w-16' : 'lg:w-64',
           mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
       ]"
       class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col border-r border-border-subtle bg-bg-sidebar transition-all duration-200 lg:sticky lg:top-0 lg:h-screen dark:border-dark-border-subtle dark:bg-dark-sidebar"
       aria-label="Navigasi utama">

    <!-- Header Brand -->
    <div class="flex min-h-16 items-center justify-between border-b border-border-subtle px-3 py-2.5 dark:border-dark-border-subtle">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 flex-1 items-center" :class="collapsed ? 'justify-center' : ''" title="Studify">
            <x-brand-logo variant="compact" ::class="collapsed ? 'max-w-[42px]' : 'max-w-[185px]'" />
        </a>

        <button type="button"
                @click="mobileOpen = false"
                class="studify-btn-ghost p-1 lg:hidden"
                aria-label="Tutup navigasi">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>

    <!-- Menu Navigasi Utama -->
    <nav class="flex-1 space-y-1 overflow-y-auto px-2.5 py-3">
        <p x-show="!collapsed"
           class="px-2.5 pb-1 text-[11px] font-semibold tracking-wider text-text-muted uppercase dark:text-dark-text-muted">
            Ruang Kerja
        </p>

        @foreach ($navItems as $item)
            @php
                $hasRoute = \Illuminate\Support\Facades\Route::has($item['route']);
                $href = $hasRoute ? route($item['route']) : '#';
            @endphp

            <a href="{{ $href }}"
               @click="mobileOpen = false; @if(!$hasRoute) $event.preventDefault() @endif"
               title="{{ $item['label'] }}"
               :class="collapsed ? 'justify-center px-2' : 'justify-between'"
               class="studify-nav-item {{ $item['active'] ? 'studify-nav-item-active' : '' }} {{ !$hasRoute ? 'cursor-not-allowed opacity-60' : '' }}">
                <span class="flex min-w-0 items-center gap-2.5">
                    <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0" />
                    <span x-show="!collapsed" class="truncate">{{ $item['label'] }}</span>
                </span>
                @if (!$hasRoute)
                    <span x-show="!collapsed"
                          class="rounded bg-bg-surface-hover px-1.5 py-0.5 text-[10px] font-medium text-text-muted dark:bg-dark-surface-hover dark:text-dark-text-muted">
                        Segera
                    </span>
                @endif
            </a>
        @endforeach
    </nav>

    <!-- Bagian Bawah: Tema & Profil -->
    <div class="space-y-1 border-t border-border-subtle p-2.5 dark:border-dark-border-subtle">
        <button type="button"
                @click="toggleTheme()"
                :class="collapsed ? 'justify-center px-2' : ''"
                :title="darkMode ? 'Mode Terang' : 'Mode Gelap'"
                class="studify-nav-item w-full">
            <span x-show="!darkMode"><x-icon name="moon" class="h-4 w-4 shrink-0" /></span>
            <span x-show="darkMode" x-cloak><x-icon name="sun" class="h-4 w-4 shrink-0" /></span>
            <span x-show="!collapsed" x-text="darkMode ? 'Mode Terang' : 'Mode Gelap'">Mode Gelap</span>
        </button>

        <a href="{{ route('profile.edit') }}"
           @click="mobileOpen = false"
           :class="collapsed ? 'justify-center px-2' : ''"
           title="Profil & Biodata"
           class="studify-nav-item {{ request()->routeIs('profile.*') ? 'studify-nav-item-active' : '' }}">
            <x-icon name="user" class="h-4 w-4 shrink-0" />
            <span x-show="!collapsed" class="truncate">Profil &amp; Biodata</span>
        </a>
    </div>
</aside>
