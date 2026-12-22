<x-layouts::app title="Study Planner — Studify" header="Study Planner">
    <div class="space-y-6">
        <!-- Header Aurora -->
        <section class="studify-card studify-aurora-hero studify-reveal relative overflow-hidden p-6">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider text-[#6F4D38] uppercase dark:text-[#D5B893]">
                        Study Planner
                    </p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
                        Perencanaan Sesi Belajar
                    </h2>
                    <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
                        Atur jadwal belajar harian dan mingguan, target capaian, durasi, serta pantau progres Anda.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <x-view-switcher
                        :views="[
                            'list' => ['label' => 'Daftar', 'icon' => 'list'],
                            'week' => ['label' => 'Mingguan', 'icon' => 'calendar'],
                        ]"
                        :current="$viewMode" />
                    <a href="{{ route('study-planner.create') }}" class="studify-btn-primary text-xs sm:text-sm">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Rencana Belajar Baru</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Statistik & Progres Belajar -->
        <section class="studify-reveal studify-delay-1 grid grid-cols-2 gap-3.5 sm:grid-cols-4 sm:gap-4">
            <div class="studify-card studify-sweep-card studify-card-navy p-4">
                <p class="text-xs font-semibold text-[#617891] dark:text-[#C7CED8]">Total Sesi</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['total'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-tan p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Belum Dimulai</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['not_started'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-coffee p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Sedang Berlangsung</p>
                <p class="mt-1.5 text-2xl font-bold text-[#6F4D38] dark:text-[#D5B893]">{{ $stats['in_progress'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-maroon p-4">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-[#632024] dark:text-[#e28b8f]">Selesai ({{ $stats['completed'] }})</p>
                    <span class="text-xs font-bold text-[#632024] dark:text-[#D5B893]">{{ $stats['percent'] }}%</span>
                </div>
                <div class="mt-2 studify-progress-track h-1.5">
                    <div class="studify-progress-fill" style="width: {{ $stats['percent'] }}%"></div>
                </div>
                <p class="mt-1.5 text-[11px] text-[#632024] dark:text-[#C7CED8]">{{ $stats['completed_minutes'] }} menit tercapai</p>
            </div>
        </section>

        <!-- Filter -->
        <section class="studify-card studify-reveal studify-delay-1 p-4">
            <form method="GET" action="{{ route('study-planner.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <input type="hidden" name="view" value="{{ $viewMode }}">

                <div class="sm:col-span-3">
                    <label for="date" class="sr-only">Tanggal</label>
                    <input type="date" id="date" name="date" value="{{ $filters['date'] }}" class="studify-input">
                </div>

                <div class="sm:col-span-4">
                    <label for="course_id" class="sr-only">Mata Kuliah</label>
                    <select id="course_id" name="course_id" class="studify-input">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) $filters['course_id'] === (string) $course->id)>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="status" class="sr-only">Status</label>
                    <select id="status" name="status" class="studify-input">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}" @selected($filters['status'] === $st->value)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 sm:col-span-2">
                    <button type="submit" class="studify-btn-secondary w-full">Filter</button>
                    @if($filters['date'] !== '' || $filters['course_id'] !== '' || $filters['status'] !== '')
                        <a href="{{ route('study-planner.index', ['view' => $viewMode]) }}" class="studify-btn-ghost shrink-0">Reset</a>
                    @endif
                </div>
            </form>
        </section>

        @if($viewMode === 'week' && $weeklyData)
            <!-- Navigasi Mingguan -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                    {{ $weeklyData['weekStart']->locale('id')->translatedFormat('d M') }} – {{ $weeklyData['weekEnd']->locale('id')->translatedFormat('d M Y') }}
                </h3>
                <div class="flex items-center gap-2">
                    <a href="{{ route('study-planner.index', array_merge(request()->query(), ['view' => 'week', 'date' => $weeklyData['prevWeek']])) }}"
                       class="studify-btn-secondary px-3 py-1.5 text-xs">&larr; Minggu Sebelumnya</a>
                    <a href="{{ route('study-planner.index', array_merge(request()->query(), ['view' => 'week', 'date' => now()->toDateString()])) }}"
                       class="studify-btn-ghost px-3 py-1.5 text-xs">Hari Ini</a>
                    <a href="{{ route('study-planner.index', array_merge(request()->query(), ['view' => 'week', 'date' => $weeklyData['nextWeek']])) }}"
                       class="studify-btn-secondary px-3 py-1.5 text-xs">Minggu Berikutnya &rarr;</a>
                </div>
            </div>

            <div class="studify-reveal studify-delay-2 grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-7">
                @foreach($weeklyData['days'] as $day)
                    <section class="studify-card flex flex-col p-3 {{ $day['is_today'] ? 'border-[#6F4D38] ring-2 ring-[#D5B893]/60 dark:border-[#D5B893]' : '' }}">
                        <header class="mb-2.5 flex items-center justify-between border-b border-border-subtle pb-2 dark:border-[#3B4655]">
                            <div>
                                <p class="text-xs font-semibold text-text-primary dark:text-[#F0EEF3]">{{ $day['day_name'] }}</p>
                                <p class="text-[11px] text-text-muted dark:text-[#C7CED8]">{{ $day['date']->locale('id')->translatedFormat('d M') }}</p>
                            </div>
                            @if($day['is_today'])
                                <x-badge variant="teal" label="Hari Ini" />
                            @endif
                        </header>

                        <div class="flex-1 space-y-2">
                            @forelse($day['items'] as $plan)
                                <a href="{{ route('study-planner.show', $plan) }}"
                                   class="block rounded-xl border border-border-subtle bg-bg-sidebar/80 p-2.5 transition-all duration-150 hover:-translate-y-0.5 hover:border-[#D5B893] dark:border-[#3B4655] dark:bg-[#171C26]">
                                    <span class="inline-flex rounded px-1.5 py-0.5 text-[10px] font-semibold {{ $plan->status->badgeClass() }}">
                                        {{ $plan->status->label() }}
                                    </span>
                                    <p class="mt-1.5 line-clamp-2 text-xs font-semibold text-text-primary dark:text-[#F0EEF3]">
                                        {{ $plan->title }}
                                    </p>
                                    <p class="mt-1 font-mono text-[10px] text-text-muted dark:text-[#C7CED8]">
                                        {{ \Carbon\Carbon::parse($plan->start_time)->format('H:i') }} · {{ $plan->duration_minutes }} mnt
                                    </p>
                                </a>
                            @empty
                                <p class="py-4 text-center text-[11px] text-text-muted/70 dark:text-[#C7CED8]/60">Kosong</p>
                            @endforelse
                        </div>
                    </section>
                @endforeach
            </div>
        @else
            <!-- List View -->
            @if($plans->isEmpty())
                <x-empty-state
                    icon="check-circle"
                    title="Belum Ada Rencana Belajar"
                    message="Susun jadwal belajar harian atau mingguan agar target akademik Anda tercapai tepat waktu.">
                    <a href="{{ route('study-planner.create') }}" class="studify-btn-primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Buat Rencana Belajar Pertama</span>
                    </a>
                </x-empty-state>
            @else
                <div class="studify-card studify-reveal studify-delay-2 divide-y divide-border-subtle dark:divide-[#3B4655]">
                    @foreach($plans as $plan)
                        <div class="flex flex-col justify-between gap-3 px-5 py-4 sm:flex-row sm:items-center">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('study-planner.show', $plan) }}"
                                       class="truncate text-sm font-semibold {{ $plan->status->value === 'completed' ? 'line-through text-text-muted dark:text-[#C7CED8]' : 'text-text-primary hover:text-[#6F4D38] dark:text-[#F0EEF3] dark:hover:text-[#D5B893]' }}">
                                        {{ $plan->title }}
                                    </a>
                                    <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $plan->status->badgeClass() }}">
                                        {{ $plan->status->label() }}
                                    </span>
                                    @if($plan->course)
                                        <x-badge variant="teal" :label="$plan->course->name" />
                                    @endif
                                </div>

                                <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-muted dark:text-[#C7CED8]">
                                    <span>{{ $plan->study_date->locale('id')->translatedFormat('d M Y') }}</span>
                                    <span>&middot;</span>
                                    <span class="font-mono">{{ \Carbon\Carbon::parse($plan->start_time)->format('H:i') }} ({{ $plan->duration_minutes }} menit)</span>
                                    @if($plan->target_notes)
                                        <span>&middot;</span>
                                        <span class="truncate">{{ \Illuminate\Support\Str::limit($plan->target_notes, 80) }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                                @if($plan->status->value !== 'completed')
                                    <form method="POST" action="{{ route('study-planner.status', $plan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="studify-btn-secondary px-2.5 py-1 text-xs">Selesai</button>
                                    </form>
                                @endif
                                <a href="{{ route('study-planner.edit', $plan) }}" class="studify-btn-ghost px-2 py-1 text-xs">Edit</a>
                                <a href="{{ route('study-planner.show', $plan) }}" class="text-xs font-semibold text-[#6F4D38] hover:underline dark:text-[#D5B893]">
                                    Detail &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($plans->hasPages())
                    <div class="pt-2">{{ $plans->links() }}</div>
                @endif
            @endif
        @endif

        <!-- Riwayat Aktivitas Belajar Selesai -->
        @if($history->isNotEmpty())
            <section class="studify-card studify-reveal studify-delay-3 overflow-hidden">
                <div class="border-b border-border-subtle bg-bg-sidebar/70 px-5 py-3 dark:border-[#3B4655] dark:bg-[#202B3A]">
                    <h3 class="text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                        Riwayat Sesi Belajar Selesai
                    </h3>
                </div>
                <div class="divide-y divide-border-subtle dark:divide-[#3B4655]">
                    @foreach($history as $done)
                        <div class="flex items-center justify-between gap-3 px-5 py-3 text-xs">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-text-primary dark:text-[#F0EEF3]">{{ $done->title }}</p>
                                <p class="text-text-muted dark:text-[#C7CED8]">
                                    {{ $done->study_date->locale('id')->translatedFormat('d M Y') }} &middot; {{ $done->duration_minutes }} menit
                                    @if($done->course) &middot; {{ $done->course->name }} @endif
                                </p>
                            </div>
                            <span class="shrink-0 text-emerald-700 dark:text-[#8ec5ad]">✓ Selesai</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts::app>
