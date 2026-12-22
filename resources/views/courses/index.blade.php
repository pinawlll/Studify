<x-layouts::app title="Mata Kuliah — Studify" header="Mata Kuliah">
    <div class="space-y-6">
        <!-- Header Halaman -->
        <section class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-5 sm:flex-row sm:items-end dark:border-dark-border-subtle">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Ruang Mata Kuliah
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Kelola mata kuliah Anda dan buka workspace terpadu untuk catatan, tugas, jadwal, dan materi.
                </p>
            </div>

            <a href="{{ route('courses.create') }}" class="studify-btn-primary shrink-0">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Tambah Mata Kuliah</span>
            </a>
        </section>

        <!-- Statistik Ringkas -->
        <section aria-label="Statistik Mata Kuliah" class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
            <div class="studify-card studify-sweep-card studify-card-navy p-4">
                <p class="text-xs font-semibold text-[#617891] dark:text-[#C7CED8]">Total Mata Kuliah</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['total'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-tan p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Aktif</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['active'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-coffee p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Disematkan</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['pinned'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-maroon p-4">
                <p class="text-xs font-semibold text-[#632024] dark:text-[#e28b8f]">Diarsipkan</p>
                <p class="mt-1.5 text-2xl font-bold text-[#632024] dark:text-[#e28b8f]">{{ $stats['archived'] }}</p>
            </div>
        </section>

        <!-- Pencarian & Filter -->
        <section class="studify-card p-4">
            <form method="GET" action="{{ route('courses.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <div class="sm:col-span-5">
                    <label for="search" class="sr-only">Cari mata kuliah</label>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $filters['search'] }}"
                           placeholder="Cari nama, kode, atau dosen..."
                           class="studify-input">
                </div>

                <div class="sm:col-span-3">
                    <label for="semester" class="sr-only">Filter semester</label>
                    <select id="semester" name="semester" class="studify-input">
                        <option value="">Semua Semester</option>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem }}" @selected((string) $filters['semester'] === (string) $sem)>
                                Semester {{ $sem }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="status" class="sr-only">Filter status</label>
                    <select id="status" name="status" class="studify-input">
                        <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                        <option value="archived" @selected($filters['status'] === 'archived')>Diarsipkan</option>
                        <option value="all" @selected($filters['status'] === 'all')>Semua</option>
                    </select>
                </div>

                <div class="flex gap-2 sm:col-span-2">
                    <button type="submit" class="studify-btn-secondary w-full">Filter</button>
                    @if($filters['search'] !== '' || $filters['semester'] !== '' || $filters['status'] !== 'active')
                        <a href="{{ route('courses.index') }}" class="studify-btn-ghost shrink-0" title="Reset filter">Reset</a>
                    @endif
                </div>
            </form>
        </section>

        <!-- Daftar Grid Card -->
        @if($courses->isEmpty())
            <x-empty-state
                icon="book-open"
                title="Belum Ada Mata Kuliah"
                message="{{ ($filters['search'] !== '' || $filters['semester'] !== '' || $filters['status'] !== 'active') ? 'Tidak ada mata kuliah yang cocok dengan filter pencarian Anda.' : 'Tambahkan mata kuliah pertama Anda untuk mulai mengorganisasikan catatan, tugas, jadwal, dan materi.' }}">
                @if($filters['search'] !== '' || $filters['semester'] !== '' || $filters['status'] !== 'active')
                    <a href="{{ route('courses.index') }}" class="studify-btn-secondary">Reset Filter</a>
                @endif
                <a href="{{ route('courses.create') }}" class="studify-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Mata Kuliah</span>
                </a>
            </x-empty-state>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $courseCardStrips = ['from-[#25344F] to-[#617891]', 'from-[#D5B893] to-[#6F4D38]', 'from-[#632024] to-[#6F4D38]'];
                @endphp
                @foreach($courses as $course)
                    <article class="studify-card-interactive studify-sweep-card group relative flex flex-col justify-between overflow-hidden p-5">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $courseCardStrips[$loop->index % 3] }}"></div>
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-xl" aria-hidden="true">{{ $course->icon_emoji ?? '📘' }}</span>
                                    @if($course->code)
                                        <x-badge variant="teal" :label="$course->code" />
                                    @endif
                                    @if($course->is_pinned)
                                        <x-badge variant="warning" label="Disematkan" />
                                    @endif
                                    @if($course->is_archived)
                                        <x-badge variant="neutral" label="Arsip" />
                                    @endif
                                </div>
                            </div>

                            <h3 class="mt-3 text-base font-semibold text-text-primary dark:text-dark-text-primary">
                                <a href="{{ route('courses.show', $course) }}" class="hover:text-accent-campus dark:hover:text-dark-accent-campus">
                                    {{ $course->name }}
                                </a>
                            </h3>

                            @if($course->lecturer)
                                <p class="mt-1 truncate text-xs text-text-muted dark:text-dark-text-muted">
                                    Dosen: {{ $course->lecturer }}
                                </p>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-muted dark:text-dark-text-muted">
                                @if($course->credits)
                                    <span>{{ $course->credits }} SKS</span>
                                @endif
                                @if($course->semester)
                                    <span>Semester {{ $course->semester }}</span>
                                @endif
                                @if($course->room)
                                    <span>{{ $course->room }}</span>
                                @endif
                            </div>

                            <div class="mt-3 grid grid-cols-4 gap-1.5 rounded-xl border border-border-subtle/70 bg-bg-sidebar/80 p-2 text-center text-[11px] dark:border-[#3B4655] dark:bg-[#171C26]">
                                <div>
                                    <p class="font-semibold text-text-primary dark:text-dark-text-primary">{{ $course->notes_count }}</p>
                                    <p class="text-text-muted dark:text-dark-text-muted">Catatan</p>
                                </div>
                                <div>
                                    <p class="font-semibold text-text-primary dark:text-dark-text-primary">{{ $course->tasks_count }}</p>
                                    <p class="text-text-muted dark:text-dark-text-muted">Tugas</p>
                                </div>
                                <div>
                                    <p class="font-semibold text-text-primary dark:text-dark-text-primary">{{ $course->schedules_count }}</p>
                                    <p class="text-text-muted dark:text-dark-text-muted">Jadwal</p>
                                </div>
                                <div>
                                    <p class="font-semibold text-text-primary dark:text-dark-text-primary">{{ $course->materials_count }}</p>
                                    <p class="text-text-muted dark:text-dark-text-muted">Materi</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-border-subtle pt-3 dark:border-dark-border-subtle">
                            <a href="{{ route('courses.show', $course) }}" class="text-xs font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
                                Buka Workspace &rarr;
                            </a>

                            <div class="flex items-center gap-1">
                                <a href="{{ route('courses.edit', $course) }}" class="studify-btn-ghost px-2 py-1 text-xs">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('courses.archive', $course) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="studify-btn-ghost px-2 py-1 text-xs">
                                        {{ $course->is_archived ? 'Pulihkan' : 'Arsipkan' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pt-2">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</x-layouts::app>
