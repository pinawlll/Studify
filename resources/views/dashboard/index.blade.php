@php
    $quickLinks = [
        ['label' => 'Mata Kuliah', 'icon' => 'book-open', 'route' => 'courses.index', 'iconBg' => 'bg-[#25344F]/10 text-[#25344F] dark:bg-[#617891]/25 dark:text-[#D5B893]'],
        ['label' => 'Catatan', 'icon' => 'file-text', 'route' => 'notes.index', 'iconBg' => 'bg-[#D5B893]/30 text-[#6F4D38] dark:bg-[#D5B893]/20 dark:text-[#D5B893]'],
        ['label' => 'Tugas', 'icon' => 'check-square', 'route' => 'tasks.index', 'iconBg' => 'bg-[#632024]/10 text-[#632024] dark:bg-[#632024]/35 dark:text-[#e28b8f]'],
        ['label' => 'Jadwal', 'icon' => 'calendar', 'route' => 'schedules.index', 'iconBg' => 'bg-[#617891]/15 text-[#25344F] dark:bg-[#617891]/30 dark:text-[#C7CED8]'],
        ['label' => 'Materi', 'icon' => 'folder-open', 'route' => 'materials.index', 'iconBg' => 'bg-[#6F4D38]/15 text-[#6F4D38] dark:bg-[#6F4D38]/35 dark:text-[#D5B893]'],
    ];
    $courseStrips = [
        'from-[#25344F] to-[#617891]',
        'from-[#D5B893] to-[#6F4D38]',
        'from-[#617891] to-[#25344F]',
        'from-[#632024] to-[#6F4D38]',
    ];
    $totalTasks = $stats['pending_tasks'] + $stats['completed_tasks'];
    $taskRate = $totalTasks > 0 ? (int) round(($stats['completed_tasks'] / $totalTasks) * 100) : 0;
@endphp

<x-layouts::app title="Dashboard — Studify" header="Dashboard">
    <div class="space-y-7">
        <!-- 1. Luxury Aurora Hero Greeting -->
        <section class="studify-card studify-aurora-hero studify-reveal relative overflow-hidden p-6 sm:p-7">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>
            <div class="studify-aurora-orb pointer-events-none absolute -top-12 -right-12 h-44 w-44 rounded-full bg-[#D5B893]/25 blur-2xl dark:bg-[#D5B893]/10" aria-hidden="true"></div>

            <div class="relative flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-[#D5B893]/60 bg-white/80 px-3 py-1 text-[11px] font-semibold tracking-wider text-[#6F4D38] uppercase shadow-2xs backdrop-blur-xs dark:border-[#D5B893]/35 dark:bg-[#171C26]/70 dark:text-[#D5B893]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#632024] dark:bg-[#D5B893]"></span>
                        <span>{{ $todayFormatted }}</span>
                    </div>

                    <h2 class="mt-3 text-2xl font-bold tracking-tight text-text-primary sm:text-3xl dark:text-[#F0EEF3]">
                        {{ $greeting }}, {{ $user->name }}
                    </h2>

                    @if($user->prodi || $user->current_semester)
                        <p class="mt-1.5 text-sm text-text-muted dark:text-[#C7CED8]">
                            {{ collect([$user->prodi, $user->fakultas, $user->current_semester ? 'Semester ' . $user->current_semester : null])->filter()->implode(' · ') }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if(\Illuminate\Support\Facades\Route::has('notes.create'))
                        <a href="{{ route('notes.create') }}" class="studify-btn-primary text-xs sm:text-sm">
                            <x-icon name="plus" class="h-4 w-4" />
                            <span>Catatan Baru</span>
                        </a>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('tasks.create'))
                        <a href="{{ route('tasks.create') }}" class="studify-btn-secondary text-xs sm:text-sm">
                            <x-icon name="check-square" class="h-4 w-4" />
                            <span>Tugas Baru</span>
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <!-- 2. Statistik Akademik (4 Multi-Color KPI Cards + Light Sweep) -->
        <section aria-label="Statistik Akademik" class="studify-reveal studify-delay-1 grid grid-cols-2 gap-3.5 sm:gap-4 lg:grid-cols-4">
            <div class="studify-card-interactive studify-sweep-card studify-card-navy p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-wide text-[#617891] uppercase dark:text-[#C7CED8]">Mata Kuliah</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#25344F] text-white shadow-xs dark:bg-[#617891] dark:text-[#F0EEF3]">
                        <x-icon name="book-open" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#25344F] dark:text-[#F0EEF3]">
                    {{ $stats['total_courses'] }}
                </p>
                <p class="mt-1 text-xs text-[#617891] dark:text-[#C7CED8]">Aktif semester ini</p>
            </div>

            <div class="studify-card-interactive studify-sweep-card studify-card-tan p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-wide text-[#6F4D38] uppercase dark:text-[#D5B893]">Catatan</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#D5B893] text-[#25344F] shadow-xs dark:bg-[#D5B893] dark:text-[#171C26]">
                        <x-icon name="file-text" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#25344F] dark:text-[#F0EEF3]">
                    {{ $stats['total_notes'] }}
                </p>
                <p class="mt-1 text-xs text-[#6F4D38] dark:text-[#C7CED8]">Dokumen tersimpan</p>
            </div>

            <div class="studify-card-interactive studify-sweep-card studify-card-coffee p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-wide text-[#6F4D38] uppercase dark:text-[#D5B893]">Tugas Aktif</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#6F4D38] text-white shadow-xs dark:bg-[#6F4D38] dark:text-[#F0EEF3]">
                        <x-icon name="check-square" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#25344F] dark:text-[#F0EEF3]">
                    {{ $stats['pending_tasks'] }}
                </p>
                <p class="mt-1 text-xs text-[#6F4D38] dark:text-[#C7CED8]">Menunggu diselesaikan</p>
            </div>

            <div class="studify-card-interactive studify-sweep-card studify-card-maroon p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-wide text-[#632024] uppercase dark:text-[#e28b8f]">Tugas Selesai</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#632024] text-white shadow-xs dark:bg-[#632024] dark:text-[#F0EEF3]">
                        <x-icon name="check-circle" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#25344F] dark:text-[#F0EEF3]">
                    {{ $stats['completed_tasks'] }}
                </p>
                <div class="mt-2 flex items-center gap-2">
                    <div class="studify-progress-track h-1.5 flex-1">
                        <div class="studify-progress-fill" style="width: {{ $taskRate }}%"></div>
                    </div>
                    <span class="text-[11px] font-semibold text-[#632024] dark:text-[#D5B893]">{{ $taskRate }}%</span>
                </div>
            </div>
        </section>

        <!-- 3. Quick Access (Color-Coded Module Pills) -->
        <section aria-label="Akses Cepat" class="studify-reveal studify-delay-2">
            <h3 class="mb-3 text-xs font-semibold tracking-wider text-text-muted uppercase dark:text-[#C7CED8]">
                Akses Cepat Modul
            </h3>
            <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-5">
                @foreach($quickLinks as $item)
                    @php $available = \Illuminate\Support\Facades\Route::has($item['route']); @endphp
                    @if($available)
                        <a href="{{ route($item['route']) }}"
                           class="studify-card-interactive studify-sweep-card group flex items-center justify-between gap-2 px-3.5 py-3 text-sm font-medium text-text-primary dark:text-[#F0EEF3]">
                            <span class="flex min-w-0 items-center gap-2.5">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg transition-transform duration-150 group-hover:scale-110 {{ $item['iconBg'] }}">
                                    <x-icon :name="$item['icon']" class="h-3.5 w-3.5" />
                                </span>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>
                            <span class="text-xs text-text-muted transition-transform duration-150 group-hover:translate-x-0.5 dark:text-[#C7CED8]">&rarr;</span>
                        </a>
                    @else
                        <div class="studify-card flex items-center justify-between gap-2 px-3.5 py-3 text-sm text-text-muted opacity-70 dark:text-[#C7CED8]" aria-disabled="true">
                            <span class="flex min-w-0 items-center gap-2.5">
                                <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0" />
                                <span class="truncate font-medium">{{ $item['label'] }}</span>
                            </span>
                            <span class="shrink-0 rounded bg-bg-surface-hover px-1.5 py-0.5 text-[10px] font-medium dark:bg-[#171C26]">Segera</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        <!-- 7. Global Empty State -->
        @if(!$hasAnyData)
            <x-empty-state
                icon="layout-dashboard"
                title="Ruang Kerja Akademik Anda Masih Kosong"
                message="Mulailah dengan menambahkan mata kuliah semester ini, lalu hubungkan catatan kuliah, tugas, jadwal, dan materi Anda.">
                <a href="{{ route('courses.create') }}" class="studify-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Mata Kuliah Pertama</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="studify-btn-secondary">
                    <x-icon name="user" class="h-4 w-4" />
                    <span>Lengkapi Profil &amp; Biodata</span>
                </a>
            </x-empty-state>
        @else
            <!-- 4 & 5. Tugas Terdekat & Jadwal Hari Ini -->
            <div class="studify-reveal studify-delay-3 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Tugas Terdekat -->
                <section class="studify-card flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between border-b border-border-subtle bg-gradient-to-r from-[#f7ecef] via-[#fbf9f6] to-[#f7efe3] px-5 py-3.5 dark:border-[#3B4655] dark:from-[#34262c] dark:via-[#293545] dark:to-[#202B3A]">
                        <div class="flex items-center gap-2">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#632024]/15 text-[#632024] dark:bg-[#632024]/45 dark:text-[#e28b8f]">
                                <x-icon name="check-square" class="h-3.5 w-3.5" />
                            </span>
                            <h3 class="text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                Tugas Terdekat
                            </h3>
                        </div>
                        <a href="{{ route('tasks.index') }}" class="text-xs font-semibold text-[#632024] hover:underline dark:text-[#D5B893]">
                            Lihat Semua ({{ $upcomingTasks->count() }})
                        </a>
                    </div>

                    <div class="divide-y divide-border-subtle dark:divide-[#3B4655]">
                        @forelse($upcomingTasks as $task)
                            @php $isOverdue = $task->due_at && $task->due_at->isPast(); @endphp
                            <div class="flex items-start justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-bg-surface-hover/40 dark:hover:bg-[#324052]/50">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('tasks.show', $task) }}" class="block truncate text-sm font-semibold text-text-primary hover:text-[#632024] dark:text-[#F0EEF3] dark:hover:text-[#D5B893]">
                                        {{ $task->title }}
                                    </a>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-text-muted dark:text-[#C7CED8]">
                                        @if($task->course)
                                            <span>{{ $task->course->icon_emoji ?? '📘' }} {{ $task->course->name }}</span>
                                            <span>&middot;</span>
                                        @endif
                                        <span>Tenggat: {{ $task->due_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    @if($isOverdue)
                                        <x-badge variant="danger" label="Terlambat" />
                                    @endif
                                    <x-badge :status="$task->status->value" />
                                    <form method="POST" action="{{ route('tasks.status', $task) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="done">
                                        <button type="submit" class="studify-btn-secondary px-2 py-1 text-xs" title="Tandai Selesai">
                                            ✓
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-sm text-text-muted dark:text-[#C7CED8]">
                                Tidak ada tugas aktif dengan tenggat waktu terdekat.
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- Jadwal Hari Ini -->
                <section class="studify-card flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between border-b border-border-subtle bg-gradient-to-r from-[#eef2f6] via-[#fbf9f6] to-[#f7efe3] px-5 py-3.5 dark:border-[#3B4655] dark:from-[#243042] dark:via-[#293545] dark:to-[#202B3A]">
                        <div class="flex items-center gap-2">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#25344F]/10 text-[#25344F] dark:bg-[#D5B893]/20 dark:text-[#D5B893]">
                                <x-icon name="calendar" class="h-3.5 w-3.5" />
                            </span>
                            <h3 class="text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                Jadwal Hari Ini
                            </h3>
                        </div>
                        <a href="{{ route('schedules.index') }}" class="text-xs font-semibold text-[#25344F] hover:underline dark:text-[#D5B893]">
                            Kalender ({{ $todaySchedules->count() }})
                        </a>
                    </div>

                    <div class="divide-y divide-border-subtle dark:divide-[#3B4655]">
                        @forelse($todaySchedules as $schedule)
                            <a href="{{ route('schedules.show', $schedule) }}"
                               class="flex items-start justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-bg-surface-hover/40 dark:hover:bg-[#324052]/50">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                        {{ $schedule->title }}
                                    </p>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-text-muted dark:text-[#C7CED8]">
                                        <span class="font-mono font-medium">
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                        </span>
                                        @if($schedule->location)
                                            <span>&middot;</span>
                                            <span>{{ $schedule->location }}</span>
                                        @endif
                                    </div>
                                </div>
                                <span class="inline-flex shrink-0 items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $schedule->category->badgeClass() }}">
                                    {{ $schedule->category->label() }}
                                </span>
                            </a>
                        @empty
                            <div class="px-5 py-10 text-center text-sm text-text-muted dark:text-[#C7CED8]">
                                Tidak ada jadwal kegiatan atau kuliah untuk hari ini.
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            <!-- 6. Study Planner & Notifikasi Terbaru -->
            <div class="studify-reveal studify-delay-3 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Study Planner Summary & Next Session -->
                <section class="studify-card flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between border-b border-border-subtle bg-gradient-to-r from-[#f5ede3] via-[#fbf9f6] to-[#eef2f6] px-5 py-3.5 dark:border-[#3B4655] dark:from-[#342f2a] dark:via-[#293545] dark:to-[#202B3A]">
                        <div class="flex items-center gap-2">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#6F4D38]/15 text-[#6F4D38] dark:bg-[#D5B893]/20 dark:text-[#D5B893]">
                                <x-icon name="check-circle" class="h-3.5 w-3.5" />
                            </span>
                            <h3 class="text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                Study Planner
                            </h3>
                        </div>
                        <a href="{{ route('study-planner.index') }}" class="text-xs font-semibold text-[#6F4D38] hover:underline dark:text-[#D5B893]">
                            Kelola Sesi &rarr;
                        </a>
                    </div>

                    <div class="space-y-4 p-5">
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-text-muted dark:text-[#C7CED8]">Progres Rencana Belajar</span>
                                <span class="font-semibold text-text-primary dark:text-[#F0EEF3]">
                                    {{ $studyProgress['completed'] }} / {{ $studyProgress['total'] }} selesai ({{ $studyProgress['percent'] }}%)
                                </span>
                            </div>
                            <div class="mt-2 studify-progress-track">
                                <div class="studify-progress-fill" style="width: {{ $studyProgress['percent'] }}%"></div>
                            </div>
                        </div>

                        @if($nextStudyPlan)
                            <a href="{{ route('study-planner.show', $nextStudyPlan) }}"
                               class="block rounded-xl border border-border-subtle bg-bg-sidebar/70 p-4 transition-all duration-150 hover:-translate-y-0.5 hover:border-[#D5B893] dark:border-[#3B4655] dark:bg-[#171C26]">
                                <p class="text-[10px] font-semibold tracking-wider text-[#6F4D38] uppercase dark:text-[#D5B893]">
                                    Sesi Belajar Berikutnya
                                </p>
                                <p class="mt-1 text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                    {{ $nextStudyPlan->title }}
                                </p>
                                <p class="mt-1 text-xs text-text-muted dark:text-[#C7CED8]">
                                    {{ $nextStudyPlan->study_date->locale('id')->translatedFormat('d M Y') }} &middot;
                                    <span class="font-mono">{{ \Carbon\Carbon::parse($nextStudyPlan->start_time)->format('H:i') }}</span>
                                    ({{ $nextStudyPlan->duration_minutes }} menit)
                                    @if($nextStudyPlan->course) &middot; {{ $nextStudyPlan->course->name }} @endif
                                </p>
                            </a>
                        @else
                            <div class="rounded-xl border border-dashed border-border-subtle px-4 py-5 text-center text-xs text-text-muted dark:border-[#3B4655] dark:text-[#C7CED8]">
                                Belum ada sesi belajar terjadwal berikutnya.
                            </div>
                        @endif
                    </div>
                </section>

                <!-- Notifikasi Terbaru -->
                <section class="studify-card flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between border-b border-border-subtle bg-gradient-to-r from-[#f7ecef] via-[#fbf9f6] to-[#eef2f6] px-5 py-3.5 dark:border-[#3B4655] dark:from-[#34262c] dark:via-[#293545] dark:to-[#202B3A]">
                        <div class="flex items-center gap-2">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#632024]/15 text-[#632024] dark:bg-[#632024]/45 dark:text-[#e28b8f]">
                                <x-icon name="bell" class="h-3.5 w-3.5" />
                            </span>
                            <h3 class="text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                Notifikasi Terbaru
                            </h3>
                        </div>
                        <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-[#632024] hover:underline dark:text-[#D5B893]">
                            Semua ({{ $unreadNotificationsCount }} baru)
                        </a>
                    </div>

                    <div class="divide-y divide-border-subtle dark:divide-[#3B4655]">
                        @forelse($recentNotifications as $notif)
                            <form method="POST" action="{{ route('notifications.read') }}">
                                @csrf
                                <input type="hidden" name="notification_key" value="{{ $notif['key'] }}">
                                <input type="hidden" name="redirect_to" value="{{ $notif['url'] }}">
                                <button type="submit"
                                        class="flex w-full items-start justify-between gap-3 px-5 py-3 text-left transition-colors hover:bg-bg-surface-hover/40 dark:hover:bg-[#324052]/50">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            @if(!$notif['is_read'])
                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#632024] dark:bg-[#D5B893]"></span>
                                            @endif
                                            <span class="text-[10px] font-semibold text-[#6F4D38] uppercase dark:text-[#D5B893]">
                                                {{ $notif['category_label'] }}
                                            </span>
                                        </div>
                                        <p class="mt-0.5 truncate text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                            {{ $notif['title'] }}
                                        </p>
                                        <p class="truncate text-xs text-text-muted dark:text-[#C7CED8]">
                                            {{ $notif['description'] }}
                                        </p>
                                    </div>
                                    <span class="shrink-0 text-[11px] text-text-muted dark:text-[#C7CED8]">
                                        {{ $notif['time_label'] }}
                                    </span>
                                </button>
                            </form>
                        @empty
                            <div class="px-5 py-10 text-center text-sm text-text-muted dark:text-[#C7CED8]">
                                Tidak ada pengingat aktif saat ini.
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            <!-- 7. Mata Kuliah Aktif -->
            <section class="studify-reveal studify-delay-3">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                        Mata Kuliah Aktif
                    </h3>
                    <a href="{{ route('courses.index') }}" class="text-xs font-semibold text-[#6F4D38] hover:underline dark:text-[#D5B893]">
                        Kelola ({{ $stats['total_courses'] }}) &rarr;
                    </a>
                </div>

                @if($courses->isEmpty())
                    <div class="studify-card px-5 py-8 text-center text-sm text-text-muted dark:text-[#C7CED8]">
                        Belum ada mata kuliah aktif yang terdaftar.
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($courses as $course)
                            @php $strip = $courseStrips[$loop->index % count($courseStrips)]; @endphp
                            <a href="{{ route('courses.show', $course) }}" class="studify-card-interactive studify-sweep-card group relative overflow-hidden p-4">
                                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $strip }}"></div>
                                <div class="flex items-start justify-between gap-2 pt-1">
                                    <span class="text-xl transition-transform duration-150 group-hover:scale-110" aria-hidden="true">{{ $course->icon_emoji ?? '📘' }}</span>
                                    @if($course->code)
                                        <x-badge variant="teal" :label="$course->code" />
                                    @endif
                                </div>
                                <h4 class="mt-3 line-clamp-2 text-sm font-semibold text-text-primary group-hover:text-[#6F4D38] dark:text-[#F0EEF3] dark:group-hover:text-[#D5B893]">
                                    {{ $course->name }}
                                </h4>
                                @if($course->lecturer)
                                    <p class="mt-1 truncate text-xs text-text-muted dark:text-[#C7CED8]">
                                        {{ $course->lecturer }}
                                    </p>
                                @endif
                                <div class="mt-3 flex items-center gap-2 border-t border-border-subtle pt-2.5 text-[11px] text-text-muted dark:border-[#3B4655] dark:text-[#C7CED8]">
                                    @if($course->credits)
                                        <span>{{ $course->credits }} SKS</span>
                                    @endif
                                    @if($course->credits && $course->semester)
                                        <span>&middot;</span>
                                    @endif
                                    @if($course->semester)
                                        <span>Semester {{ $course->semester }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif
    </div>
</x-layouts::app>
