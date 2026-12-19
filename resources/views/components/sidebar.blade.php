@php
    $collapsed = auth()->check() && auth()->user()->sidebar_collapsed;
    $theme = auth()->check() ? auth()->user()->theme_preference : 'light';
@endphp

<div x-data="{ 
    collapsed: {{ $collapsed ? 'true' : 'false' }},
    mobileOpen: false,
    toggle() { this.collapsed = !this.collapsed; },
    toggleMobile() { this.mobileOpen = !this.mobileOpen; },
    closeMobile() { this.mobileOpen = false; }
}" 
:class="{ 'w-64': !collapsed, 'w-16': collapsed }"
class="fixed inset-y-0 left-0 z-40 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-700 transition-all duration-300 flex flex-col"
@click.outside="mobileOpen = false">

    <!-- Top: Brand -->
    <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 dark:border-gray-700">
        <span x-show="!collapsed" class="text-xl font-bold text-blue-600 dark:text-blue-400 transition-opacity">Studify</span>
        <span x-show="collapsed" class="text-xl font-bold text-blue-600 dark:text-blue-400">S</span>
        
        <button @click="toggle()" class="p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800 transition" aria-label="Toggle sidebar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="!collapsed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                <path x-show="collapsed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 12l7 7-7 7"></path>
            </svg>
        </button>
    </div>

    <!-- Mobile overlay -->
    <div x-show="mobileOpen" 
         @click="closeMobile()" 
         class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden"
         x-transition:enter="ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"></div>

    <!-- Middle: Navigation -->
    <nav class="flex-1 overflow-y-auto p-4 space-y-2" x-show="!collapsed">
        <!-- Favorites / Pinned -->
        @if(!empty($favorites))
        <div class="space-y-1">
            <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider px-2 py-1">Disematkan</h3>
            @foreach($favorites as $fav)
                <a href="{{ $fav->noteable->url ?? '#' }}" 
                   class="flex items-center gap-2 px-2 py-1.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition"
                   @click="closeMobile()">
                    <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    <span class="truncate">{{ $fav->noteable->title ?? 'Item' }}</span>
                </a>
            @endforeach
        </div>
        @endif

        <!-- Course Tree -->
        @if(!empty($courses))
        <div class="space-y-1 mt-4">
            <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider px-2 py-1">Mata Kuliah</h3>
            @foreach($courses as $course)
                <div class="border-l-2 border-blue-500 pl-2">
                    <div class="flex items-center gap-2 px-2 py-1.5">
                        <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                        <span class="font-medium text-sm text-gray-900 dark:text-gray-100">{{ $course->name }}</span>
                    </div>
                    @if(!empty($course->modules))
                        <ul class="space-y-1 ml-6 mt-1">
                            @foreach($course->modules->take(3) as $module)
                                <li>
                                    <a href="{{ route('notes.index', ['course' => $course->id, 'module' => $module->id]) }}"
                                       class="flex items-center gap-2 px-2 py-1 text-xs text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 transition">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <span class="truncate">{{ $module->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                            @if($course->modules->count() > 3)
                                <li>
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="flex items-center gap-2 px-2 py-1 text-xs text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition">
                                        <span>+{{ $course->modules->count() - 3 }} modul lainnya</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
        @endif

        <!-- Recent Notes -->
        @if(!empty($recentNotes))
        <div class="space-y-1 mt-4">
            <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider px-2 py-1">Terbaru Dibuka</h3>
            @foreach($recentNotes as $note)
                <a href="{{ route('notes.show', $note) }}"
                   class="flex items-center gap-2 px-2 py-1.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition"
                   @click="closeMobile()">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="truncate">{{ $note->title }}</span>
                </a>
            @endforeach
        </div>
        @endif
    </nav>

    <!-- Collapsed mode indicators -->
    <nav class="flex-1 overflow-y-auto p-2 space-y-1" x-show="collapsed">
        @if(!empty($favorites))
            @foreach($favorites as $fav)
                <a href="{{ $fav->noteable->url ?? '#' }}" 
                   class="flex justify-center px-2 py-1.5 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition"
                   @click="closeMobile()"
                   title="{{ $fav->noteable->title ?? 'Item' }}">
                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                </a>
            @endforeach
        @endif
        
        @if(!empty($courses))
            @foreach($courses as $course)
                <a href="{{ route('courses.show', $course) }}"
                   class="flex justify-center px-2 py-1.5 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition"
                   @click="closeMobile()"
                   title="{{ $course->name }}">
                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                </a>
            @endforeach
        @endif
    </nav>

    <!-- Bottom: Dark mode toggle -->
    <div class="p-4 border-t border-gray-200 dark:border-gray-700" x-show="!collapsed">
        <button @click="$dispatch('toggle-theme')" 
                class="flex items-center gap-3 w-full px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="theme === 'light'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                <path x-show="theme === 'dark'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span>{{ $theme === 'dark' ? 'Mode Terang' : 'Mode Gelap' }}</span>
        </button>
    </div>

    <div class="p-2 border-t border-gray-200 dark:border-gray-700" x-show="collapsed">
        <button @click="$dispatch('toggle-theme')" 
                class="flex justify-center p-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition"
                title="{{ $theme === 'dark' ? 'Mode Terang' : 'Mode Gelap' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="theme === 'light'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                <path x-show="theme === 'dark'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
        </button>
    </div>

</div>

<!-- Alpine store for theme -->
<script>
document.addEventListener('alpine:init', () => {
    Alpine.store('sidebar', {
        collapsed: {{ $collapsed ? 'true' : 'false' }},
        toggle() { this.collapsed = !this.collapsed; }
    });
    
    // Listen for theme toggle
    window.addEventListener('toggle-theme', () => {
        const html = document.documentElement;
        if (html.classList.contains('dark')) {
            html.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        } else {
            html.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        }
    });
});
</script>