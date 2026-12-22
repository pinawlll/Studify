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

<aside x-data="{
           tip: { show: false, label: '', top: 0, left: 0 },
           showTip(event, label, isCollapsed) {
               if (! isCollapsed || window.innerWidth < 1024) return;
               const item = event.currentTarget.getBoundingClientRect();
               const sidebar = event.currentTarget.closest('aside').getBoundingClientRect();
               this.tip = {
                   show: true,
                   label: label,
                   top: item.top + item.height / 2,
                   left: sidebar.right + 12
               };
           },
           hideTip() {
               this.tip.show = false;
           }
       }"
       :class="[
           collapsed ? 'is-collapsed' : '',
           mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
       ]"
       class="studify-sidebar fixed inset-y-0 left-0 z-40 flex shrink-0 flex-col lg:sticky lg:top-0 lg:h-screen"
       aria-label="Navigasi utama">

    <!-- Header Brand -->
    <div class="studify-sidebar-header flex min-h-[76px] shrink-0 items-center justify-between px-5 py-3">
        <a href="{{ route('dashboard') }}"
           class="studify-sidebar-brand flex min-w-0 flex-1 items-center"
           title="Studify — Beranda"
           aria-label="Studify — Dashboard">
            <span class="studify-sidebar-brand-crop flex h-14 w-full items-center overflow-hidden">
                <x-brand-logo variant="compact" />
            </span>
        </a>

        <button type="button"
                @click="mobileOpen = false"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-text-muted transition-colors duration-150 hover:bg-[#D5B893]/20 hover:text-[#25344F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6F4D38] dark:text-[#C7CED8] dark:hover:bg-white/5 dark:hover:text-[#F0EEF3] dark:focus-visible:outline-[#D5B893] lg:hidden"
                aria-label="Tutup navigasi">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>

    <!-- Menu Navigasi Utama -->
    <nav class="studify-sidebar-scroll flex-1 overflow-y-auto px-3.5 py-4 lg:py-5" aria-label="Menu utama">
        <p class="studify-sidebar-section-label flex items-center gap-2.5 px-2.5 pb-2.5 text-[10px] font-semibold tracking-[0.2em] uppercase">
            <span>Ruang Kerja</span>
            <span class="h-px flex-1 bg-[#D5B893]/35 dark:bg-[#D5B893]/20" aria-hidden="true"></span>
        </p>

        <div class="space-y-1.5">
            @foreach ($navItems as $item)
                @php
                    $hasRoute = \Illuminate\Support\Facades\Route::has($item['route']);
                    $href = $hasRoute ? route($item['route']) : '#';
                @endphp

                <a href="{{ $href }}"
                   @click="mobileOpen = false; @if(!$hasRoute) $event.preventDefault() @endif"
                   @if(!$hasRoute) aria-disabled="true" tabindex="-1" @endif
                   @if($item['active']) aria-current="page" @endif
                   aria-label="{{ $item['label'] }}"
                   @mouseenter="showTip($event, @js($item['label']), collapsed)"
                   @mouseleave="hideTip()"
                   @focus="showTip($event, @js($item['label']), collapsed)"
                   @blur="hideTip()"
                   class="studify-nav-item {{ $item['active'] ? 'studify-nav-item-active' : '' }} {{ !$hasRoute ? 'studify-nav-item-disabled' : '' }}">
                    <span class="studify-nav-icon">
                        <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0" />
                    </span>
                    <span class="studify-nav-label flex-1 truncate">{{ $item['label'] }}</span>
                    @if (!$hasRoute)
                        <span class="studify-nav-badge">Segera</span>
                    @endif
                </a>
            @endforeach
        </div>
    </nav>

    <!-- Bagian Bawah: Tema & Profil -->
    <div class="studify-sidebar-footer shrink-0 space-y-1 px-3.5 pt-3 pb-[max(0.875rem,env(safe-area-inset-bottom))]">
        <button type="button"
                @click="toggleTheme()"
                @mouseenter="showTip($event, darkMode ? 'Mode Terang' : 'Mode Gelap', collapsed)"
                @mouseleave="hideTip()"
                @focus="showTip($event, darkMode ? 'Mode Terang' : 'Mode Gelap', collapsed)"
                @blur="hideTip()"
                :aria-label="darkMode ? 'Mode Terang' : 'Mode Gelap'"
                class="studify-nav-item w-full">
            <span class="studify-nav-icon">
                <span x-show="!darkMode" class="inline-flex"><x-icon name="moon" class="h-[18px] w-[18px]" /></span>
                <span x-show="darkMode" x-cloak class="inline-flex"><x-icon name="sun" class="h-[18px] w-[18px]" /></span>
            </span>
            <span class="studify-nav-label flex-1 truncate text-left" x-text="darkMode ? 'Mode Terang' : 'Mode Gelap'">Mode Gelap</span>
        </button>

        <a href="{{ route('profile.edit') }}"
           @click="mobileOpen = false"
           @if(request()->routeIs('profile.*')) aria-current="page" @endif
           aria-label="Profil & Biodata"
           @mouseenter="showTip($event, 'Profil & Biodata', collapsed)"
           @mouseleave="hideTip()"
           @focus="showTip($event, 'Profil & Biodata', collapsed)"
           @blur="hideTip()"
           class="studify-nav-item {{ request()->routeIs('profile.*') ? 'studify-nav-item-active' : '' }}">
            <span class="studify-nav-icon">
                <x-icon name="user" class="h-[18px] w-[18px] shrink-0" />
            </span>
            <span class="studify-nav-label flex-1 truncate">Profil &amp; Biodata</span>
        </a>
    </div>

    <!-- Tooltip Desktop saat Sidebar Collapsed -->
    <template x-teleport="body">
        <div x-show="tip.show"
             x-cloak
             x-transition.opacity.duration.120ms
             :style="'top: ' + tip.top + 'px; left: ' + tip.left + 'px;'"
             class="studify-sidebar-tooltip pointer-events-none fixed z-[60] -translate-y-1/2 rounded-lg px-2.5 py-1.5 text-[11px] font-medium tracking-wide whitespace-nowrap"
             role="tooltip">
            <span x-text="tip.label"></span>
        </div>
    </template>
</aside>
