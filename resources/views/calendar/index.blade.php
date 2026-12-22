<x-layouts::app title="Kalender Akademik — Studify" header="Kalender Akademik">
    <div class="space-y-6"
         x-data="{
             selectedEvent: null,
             openEvent(item) {
                 this.selectedEvent = item;
             },
             closeEvent() {
                 this.selectedEvent = null;
             }
         }"
         @keydown.escape.window="closeEvent()">

        <!-- Header Hero -->
        <section class="studify-card studify-aurora-hero studify-reveal relative overflow-hidden p-6">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider text-[#6F4D38] uppercase dark:text-[#D5B893]">
                        Academic Calendar
                    </p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
                        Kalender Akademik Terpadu
                    </h2>
                    <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
                        Seluruh jadwal kuliah, ujian, proyek, kegiatan mahasiswa, dan deadline tugas dalam satu kalender.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <x-view-switcher
                        :views="[
                            'month' => ['label' => 'Bulanan', 'icon' => 'layout-grid'],
                            'week' => ['label' => 'Mingguan', 'icon' => 'calendar'],
                            'agenda' => ['label' => 'Agenda', 'icon' => 'list'],
                        ]"
                        :current="$viewMode" />

                    <a href="{{ route('schedules.create') }}" class="studify-btn-primary text-xs sm:text-sm">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah Jadwal</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Filter, Toggle Deadline & Legenda Warna -->
        <section class="studify-card studify-reveal studify-delay-1 space-y-4 p-4">
            <form method="GET" action="{{ route('calendar.index') }}" class="flex flex-wrap items-center justify-between gap-3">
                <input type="hidden" name="view" value="{{ $viewMode }}">
                <input type="hidden" name="date" value="{{ $referenceDate->toDateString() }}">

                <div class="flex flex-wrap items-center gap-3">
                    <div>
                        <label for="category" class="sr-only">Filter kategori</label>
                        <select id="category" name="category" onchange="this.form.submit()" class="studify-input py-2 text-xs sm:w-52">
                            <option value="">Semua Kategori</option>
                            @foreach($categoryStyles as $key => $style)
                                <option value="{{ $key }}" @selected($filters['category'] === $key)>
                                    {{ $style['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-border-subtle bg-bg-sidebar/70 px-3 py-2 text-xs font-medium text-text-primary dark:border-[#3B4655] dark:bg-[#171C26] dark:text-[#F0EEF3]">
                        <input type="hidden" name="show_tasks" value="0">
                        <input type="checkbox"
                               name="show_tasks"
                               value="1"
                               onchange="this.form.submit()"
                               @checked($filters['show_tasks'])
                               class="rounded border-border-subtle text-[#25344F] focus:ring-[#25344F] dark:text-[#D5B893]">
                        <span>Tampilkan Deadline Tugas</span>
                    </label>
                </div>

                <!-- Navigasi Tanggal -->
                <div class="flex items-center gap-2">
                    <a href="{{ route('calendar.index', array_merge(request()->query(), ['view' => $viewMode, 'date' => $prevDate])) }}"
                       class="studify-btn-secondary px-3 py-1.5 text-xs">
                        &larr; Sebelumnya
                    </a>
                    <a href="{{ route('calendar.index', array_merge(request()->query(), ['view' => $viewMode, 'date' => now()->toDateString()])) }}"
                       class="studify-btn-ghost px-3 py-1.5 text-xs font-semibold">
                        Hari Ini
                    </a>
                    <a href="{{ route('calendar.index', array_merge(request()->query(), ['view' => $viewMode, 'date' => $nextDate])) }}"
                       class="studify-btn-secondary px-3 py-1.5 text-xs">
                        Berikutnya &rarr;
                    </a>
                </div>
            </form>

            <!-- Legenda & Judul Periode -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-border-subtle pt-3 dark:border-[#3B4655]">
                <h3 class="text-base font-bold tracking-tight text-text-primary capitalize dark:text-[#F0EEF3]">
                    {{ $periodLabel }}
                </h3>

                <div class="flex flex-wrap items-center gap-3">
                    @foreach($categoryStyles as $style)
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-text-muted dark:text-[#C7CED8]">
                            <span class="h-2 w-2 rounded-full {{ $style['dotClass'] }}"></span>
                            <span>{{ $style['label'] }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </section>

        @if($viewMode === 'month')
            <!-- Tampilan Kalender Bulanan (Grid Senin–Minggu) -->
            <section class="studify-card studify-reveal studify-delay-2 overflow-hidden">
                <div class="overflow-x-auto">
                    <div class="min-w-[720px]">
                        <div class="grid grid-cols-7 border-b border-border-subtle bg-bg-sidebar/80 dark:border-[#3B4655] dark:bg-[#1D2633]">
                            @foreach($dayShortNames as $dayName)
                                <div class="px-3 py-2.5 text-center text-xs font-semibold tracking-wider text-text-muted uppercase dark:text-[#C7CED8]">
                                    {{ $dayName }}
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-7 divide-x divide-y divide-border-subtle dark:divide-[#3B4655]">
                            @foreach($days as $day)
                                <div class="min-h-28 p-2 transition-colors {{ $day['is_current_month'] ? 'bg-white dark:bg-[#293545]' : 'bg-bg-sidebar/45 opacity-65 dark:bg-[#171C26]/70' }} {{ $day['is_today'] ? 'ring-2 ring-inset ring-[#D5B893]' : '' }}">
                                    <div class="mb-1.5 flex items-center justify-between">
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-semibold {{ $day['is_today'] ? 'bg-[#25344F] text-white dark:bg-[#D5B893] dark:text-[#171C26]' : 'text-text-primary dark:text-[#F0EEF3]' }}">
                                            {{ $day['day_number'] }}
                                        </span>
                                        @if($day['items']->count() > 0)
                                            <span class="text-[10px] font-medium text-text-muted dark:text-[#C7CED8]">
                                                {{ $day['items']->count() }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="space-y-1">
                                        @foreach($day['items']->take(3) as $item)
                                            <button type="button"
                                                    @click='openEvent(@json($item))'
                                                    class="block w-full truncate rounded-md border px-1.5 py-1 text-left text-[11px] font-medium transition-transform duration-150 hover:scale-[1.01] {{ $item['pill_class'] }}">
                                                {{ $item['title'] }}
                                            </button>
                                        @endforeach
                                        @if($day['items']->count() > 3)
                                            <p class="px-1 text-[10px] font-semibold text-[#6F4D38] dark:text-[#D5B893]">
                                                +{{ $day['items']->count() - 3 }} lainnya
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @elseif($viewMode === 'week')
            <!-- Tampilan Mingguan -->
            <section class="studify-reveal studify-delay-2 grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-7">
                @foreach($days as $day)
                    <div class="studify-card flex flex-col p-3 {{ $day['is_today'] ? 'border-[#6F4D38] ring-2 ring-[#D5B893]/60 dark:border-[#D5B893]' : '' }}">
                        <header class="mb-2.5 flex items-center justify-between border-b border-border-subtle pb-2 dark:border-[#3B4655]">
                            <div>
                                <p class="text-xs font-semibold text-text-primary dark:text-[#F0EEF3]">{{ $day['day_short'] }}</p>
                                <p class="text-[11px] text-text-muted dark:text-[#C7CED8]">{{ $day['date']->locale('id')->translatedFormat('d M') }}</p>
                            </div>
                            @if($day['is_today'])
                                <x-badge variant="teal" label="Hari Ini" />
                            @endif
                        </header>

                        <div class="flex-1 space-y-2">
                            @forelse($day['items'] as $item)
                                <button type="button"
                                        @click='openEvent(@json($item))'
                                        class="block w-full rounded-xl border p-2.5 text-left transition-all duration-150 hover:-translate-y-0.5 hover:shadow-xs {{ $item['pill_class'] }}">
                                    <p class="text-[10px] font-semibold uppercase opacity-80">{{ $item['category_label'] }}</p>
                                    <p class="mt-1 line-clamp-2 text-xs font-semibold">{{ $item['title'] }}</p>
                                    <p class="mt-1 font-mono text-[10px] opacity-85">{{ $item['time_label'] }}</p>
                                </button>
                            @empty
                                <p class="py-6 text-center text-[11px] text-text-muted/70 dark:text-[#C7CED8]/60">
                                    Kosong
                                </p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </section>
        @else
            <!-- Tampilan Agenda -->
            @if($agendaItems->isEmpty())
                <x-empty-state
                    icon="calendar"
                    title="Belum Ada Agenda Akademik"
                    message="Tidak ada jadwal kuliah, ujian, kegiatan, atau deadline tugas pada rentang 30 hari ini.">
                    <a href="{{ route('schedules.create') }}" class="studify-btn-primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah Jadwal</span>
                    </a>
                </x-empty-state>
            @else
                <section class="studify-reveal studify-delay-2 space-y-4">
                    @foreach($agendaItems as $group)
                        <div class="studify-card overflow-hidden">
                            <div class="flex items-center justify-between border-b border-border-subtle bg-bg-sidebar/70 px-5 py-3 dark:border-[#3B4655] dark:bg-[#202B3A]">
                                <h4 class="text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                    {{ $group['date_label'] }}
                                </h4>
                                @if($group['is_today'])
                                    <x-badge variant="teal" label="Hari Ini" />
                                @endif
                            </div>

                            <div class="divide-y divide-border-subtle dark:divide-[#3B4655]">
                                @foreach($group['items'] as $item)
                                    <button type="button"
                                            @click='openEvent(@json($item))'
                                            class="flex w-full items-center justify-between gap-3 px-5 py-3.5 text-left transition-colors hover:bg-bg-surface-hover/50 dark:hover:bg-[#324052]/50">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $item['dot_class'] }}"></span>
                                                <span class="truncate text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                                    {{ $item['title'] }}
                                                </span>
                                                <span class="inline-flex rounded border px-2 py-0.5 text-[10px] font-semibold {{ $item['pill_class'] }}">
                                                    {{ $item['category_label'] }}
                                                </span>
                                            </div>
                                            <p class="mt-1 pl-4.5 text-xs text-text-muted dark:text-[#C7CED8]">
                                                <span class="font-mono">{{ $item['time_label'] }}</span>
                                                @if($item['course_name'])
                                                    &middot; {{ $item['course_name'] }}
                                                @endif
                                                @if($item['location'])
                                                    &middot; {{ $item['location'] }}
                                                @endif
                                            </p>
                                        </div>
                                        <span class="shrink-0 text-xs font-medium text-[#6F4D38] dark:text-[#D5B893]">Detail &rarr;</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
        @endif

        <!-- Modal Detail Kegiatan -->
        <div x-show="selectedEvent !== null"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             role="dialog"
             aria-modal="true"
             aria-label="Detail Kegiatan Kalender">
            <div @click="closeEvent()"
                 x-show="selectedEvent !== null"
                 x-transition.opacity.duration.180ms
                 class="fixed inset-0 bg-[#171C26]/55 backdrop-blur-xs"></div>

            <div x-show="selectedEvent !== null"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="studify-card relative z-10 w-full max-w-md overflow-hidden p-6 shadow-2xl">
                <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>

                <template x-if="selectedEvent">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <span :class="selectedEvent.pill_class"
                                  class="inline-flex rounded-md border px-2.5 py-0.5 text-xs font-semibold"
                                  x-text="selectedEvent.category_label"></span>
                            <button type="button" @click="closeEvent()" class="studify-btn-ghost p-1" aria-label="Tutup">
                                <x-icon name="x" class="h-4 w-4" />
                            </button>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-text-primary dark:text-[#F0EEF3]" x-text="selectedEvent.title"></h3>
                            <p class="mt-1 text-xs text-text-muted dark:text-[#C7CED8]" x-text="selectedEvent.date_label + ' · ' + selectedEvent.time_label"></p>
                        </div>

                        <div class="space-y-2 border-t border-border-subtle pt-3 text-sm dark:border-[#3B4655]">
                            <template x-if="selectedEvent.course_name">
                                <p class="text-xs text-text-muted dark:text-[#C7CED8]">
                                    Mata Kuliah: <span class="font-semibold text-text-primary dark:text-[#F0EEF3]" x-text="selectedEvent.course_name"></span>
                                </p>
                            </template>
                            <template x-if="selectedEvent.location">
                                <p class="text-xs text-text-muted dark:text-[#C7CED8]">
                                    Lokasi: <span class="font-semibold text-text-primary dark:text-[#F0EEF3]" x-text="selectedEvent.location"></span>
                                </p>
                            </template>
                            <template x-if="selectedEvent.description">
                                <p class="text-xs leading-relaxed text-text-muted dark:text-[#C7CED8]" x-text="selectedEvent.description"></p>
                            </template>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="closeEvent()" class="studify-btn-secondary text-xs">Tutup</button>
                            <a :href="selectedEvent.url" class="studify-btn-primary text-xs">
                                Buka Halaman Terkait &rarr;
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-layouts::app>
