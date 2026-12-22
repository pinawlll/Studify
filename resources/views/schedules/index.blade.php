<x-layouts::app title="Jadwal Akademik — Studify" header="Jadwal Akademik">
    <div class="space-y-6">
        <!-- Header -->
        <section class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-5 sm:flex-row sm:items-end dark:border-dark-border-subtle">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Jadwal Akademik
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Kelola jadwal kuliah rutin, ujian, proyek, dan kegiatan kemahasiswaan Anda.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-view-switcher
                    :views="[
                        'week' => ['label' => 'Mingguan', 'icon' => 'calendar'],
                        'agenda' => ['label' => 'Agenda', 'icon' => 'list'],
                    ]"
                    :current="$viewMode" />
                <a href="{{ route('schedules.create') }}" class="studify-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Jadwal</span>
                </a>
            </div>
        </section>

        <!-- Statistik Ringkas -->
        <section class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
            <div class="studify-card studify-sweep-card studify-card-navy p-4">
                <p class="text-xs font-semibold text-[#617891] dark:text-[#C7CED8]">Total Jadwal</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['total'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-tan p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Aktif</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['active'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-coffee p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Rutin Mingguan</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['recurring'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-maroon p-4">
                <p class="text-xs font-semibold text-[#632024] dark:text-[#e28b8f]">Satu Kali</p>
                <p class="mt-1.5 text-2xl font-bold text-[#632024] dark:text-[#e28b8f]">{{ $stats['one_time'] }}</p>
            </div>
        </section>

        <!-- Filter -->
        <section class="studify-card p-4">
            <form method="GET" action="{{ route('schedules.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <input type="hidden" name="view" value="{{ $viewMode }}">
                @if($viewMode === 'week')
                    <input type="hidden" name="date" value="{{ $referenceDate->toDateString() }}">
                @endif

                <div class="sm:col-span-4">
                    <label for="category" class="sr-only">Kategori</label>
                    <select id="category" name="category" class="studify-input">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->value }}" @selected($filters['category'] === $cat->value)>{{ $cat->label() }}</option>
                        @endforeach
                    </select>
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

                <div class="flex items-center sm:col-span-2">
                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs text-text-muted dark:text-dark-text-muted">
                        <input type="checkbox" name="show_inactive" value="1" @checked($filters['show_inactive']) class="rounded border-border-subtle text-accent-campus focus:ring-accent-campus">
                        <span>Tampilkan nonaktif</span>
                    </label>
                </div>

                <div class="flex gap-2 sm:col-span-2">
                    <button type="submit" class="studify-btn-secondary w-full">Filter</button>
                </div>
            </form>
        </section>

        @if($viewMode === 'week' && $weekData)
            <!-- Navigasi Minggu -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-sm font-semibold text-text-primary dark:text-dark-text-primary">
                    {{ $weekData['weekStart']->locale('id')->translatedFormat('d M') }} – {{ $weekData['weekEnd']->locale('id')->translatedFormat('d M Y') }}
                </h3>
                <div class="flex items-center gap-2">
                    <a href="{{ route('schedules.index', array_merge(request()->query(), ['view' => 'week', 'date' => $weekData['prevWeek']])) }}"
                       class="studify-btn-secondary px-3 py-1.5 text-xs">
                        &larr; Minggu Sebelumnya
                    </a>
                    <a href="{{ route('schedules.index', array_merge(request()->query(), ['view' => 'week', 'date' => now()->toDateString()])) }}"
                       class="studify-btn-ghost px-3 py-1.5 text-xs">
                        Hari Ini
                    </a>
                    <a href="{{ route('schedules.index', array_merge(request()->query(), ['view' => 'week', 'date' => $weekData['nextWeek']])) }}"
                       class="studify-btn-secondary px-3 py-1.5 text-xs">
                        Minggu Berikutnya &rarr;
                    </a>
                </div>
            </div>

            <!-- Kalender Mingguan (Senin–Minggu) -->
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-7">
                @foreach($weekData['days'] as $day)
                    <section class="studify-card flex flex-col p-3 {{ $day['is_today'] ? 'border-[#6F4D38] ring-2 ring-[#D5B893]/50 dark:border-[#D5B893] dark:ring-[#D5B893]/30' : '' }}">
                        <header class="mb-2.5 flex items-center justify-between border-b border-border-subtle pb-2 dark:border-dark-border-subtle">
                            <div>
                                <p class="text-xs font-semibold text-text-primary dark:text-dark-text-primary">{{ $day['day_name'] }}</p>
                                <p class="text-[11px] text-text-muted dark:text-dark-text-muted">{{ $day['date']->locale('id')->translatedFormat('d M') }}</p>
                            </div>
                            @if($day['is_today'])
                                <x-badge variant="teal" label="Hari Ini" />
                            @endif
                        </header>

                        <div class="flex-1 space-y-2">
                            @forelse($day['items'] as $item)
                                <a href="{{ route('schedules.show', $item) }}"
                                   class="block rounded-xl border border-border-subtle border-l-[3px] border-l-[#D5B893] bg-bg-sidebar/80 p-2.5 transition-all duration-150 hover:-translate-y-0.5 hover:border-[#D5B893] hover:shadow-xs dark:border-[#3B4655] dark:border-l-[#D5B893] dark:bg-[#171C26] {{ !$item->is_active ? 'opacity-60' : '' }}">
                                    <span class="inline-flex rounded px-1.5 py-0.5 text-[10px] font-medium {{ $item->category->badgeClass() }}">
                                        {{ $item->category->label() }}
                                    </span>
                                    <p class="mt-1.5 line-clamp-2 text-xs font-semibold text-text-primary dark:text-dark-text-primary">
                                        {{ $item->title }}
                                    </p>
                                    <p class="mt-1 font-mono text-[11px] text-text-muted dark:text-dark-text-muted">
                                        {{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }}
                                    </p>
                                    @if($item->location)
                                        <p class="mt-0.5 truncate text-[11px] text-text-muted dark:text-dark-text-muted">
                                            {{ $item->location }}
                                        </p>
                                    @endif
                                </a>
                            @empty
                                <p class="py-4 text-center text-[11px] text-text-muted/70 dark:text-dark-text-muted/60">
                                    Tidak ada jadwal
                                </p>
                            @endforelse
                        </div>
                    </section>
                @endforeach
            </div>
        @else
            <!-- Daftar Agenda -->
            @if($agenda->isEmpty())
                <x-empty-state
                    icon="calendar"
                    title="Belum Ada Jadwal Akademik"
                    message="Tambahkan jadwal kuliah rutin mingguan, ujian, proyek, atau kegiatan kemahasiswaan Anda.">
                    <a href="{{ route('schedules.create') }}" class="studify-btn-primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah Jadwal Pertama</span>
                    </a>
                </x-empty-state>
            @else
                <div class="studify-card divide-y divide-border-subtle dark:divide-dark-border-subtle">
                    @foreach($agenda as $item)
                        <div class="flex flex-col justify-between gap-3 px-5 py-4 sm:flex-row sm:items-center {{ !$item->is_active ? 'opacity-65' : '' }}">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('schedules.show', $item) }}" class="truncate text-sm font-semibold text-text-primary hover:text-accent-campus dark:text-dark-text-primary dark:hover:text-dark-accent-campus">
                                        {{ $item->title }}
                                    </a>
                                    <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $item->category->badgeClass() }}">
                                        {{ $item->category->label() }}
                                    </span>
                                    @if(!$item->is_active)
                                        <x-badge variant="neutral" label="Nonaktif" />
                                    @endif
                                </div>

                                <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-muted dark:text-dark-text-muted">
                                    @if($item->schedule_type === 'recurring')
                                        <span>Setiap {{ $dayNames[$item->day_of_week] ?? '-' }}</span>
                                    @else
                                        <span>{{ $item->event_date?->locale('id')->translatedFormat('d M Y') }}</span>
                                    @endif
                                    <span>&middot;</span>
                                    <span class="font-mono">{{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }}</span>
                                    @if($item->course)
                                        <span>&middot;</span>
                                        <span>{{ $item->course->icon_emoji ?? '📘' }} {{ $item->course->name }}</span>
                                    @endif
                                    @if($item->location)
                                        <span>&middot;</span>
                                        <span>{{ $item->location }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <form method="POST" action="{{ route('schedules.toggle-active', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="studify-btn-ghost px-2 py-1 text-xs">
                                        {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <a href="{{ route('schedules.edit', $item) }}" class="studify-btn-ghost px-2 py-1 text-xs">Edit</a>
                                <a href="{{ route('schedules.show', $item) }}" class="text-xs font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
                                    Detail &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($agenda->hasPages())
                    <div class="pt-2">{{ $agenda->links() }}</div>
                @endif
            @endif
        @endif
    </div>
</x-layouts::app>
