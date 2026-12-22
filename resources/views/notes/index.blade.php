<x-layouts::app title="Catatan Kuliah — Studify" header="Catatan Kuliah">
    <div class="space-y-6">
        <!-- Header -->
        <section class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-5 sm:flex-row sm:items-end dark:border-dark-border-subtle">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Catatan Kuliah
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Tulis, susun, dan kelola catatan perkuliahan Anda secara terstruktur.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-view-switcher
                    :views="[
                        'grid' => ['label' => 'Kartu', 'icon' => 'layout-grid'],
                        'list' => ['label' => 'Daftar', 'icon' => 'list'],
                    ]"
                    :current="$viewMode" />
                <a href="{{ route('notes.create') }}" class="studify-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Catatan Baru</span>
                </a>
            </div>
        </section>

        <!-- Statistik Ringkas -->
        <section class="grid grid-cols-3 gap-3 sm:gap-4">
            <div class="studify-card studify-sweep-card studify-card-navy p-4">
                <p class="text-xs font-semibold text-[#617891] dark:text-[#C7CED8]">Catatan Aktif</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['active'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-tan p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Disematkan</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['pinned'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-maroon p-4">
                <p class="text-xs font-semibold text-[#632024] dark:text-[#e28b8f]">Diarsipkan</p>
                <p class="mt-1.5 text-2xl font-bold text-[#632024] dark:text-[#e28b8f]">{{ $stats['archived'] }}</p>
            </div>
        </section>

        <!-- Search & Filter -->
        <section class="studify-card p-4">
            <form method="GET" action="{{ route('notes.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <input type="hidden" name="view" value="{{ $viewMode }}">

                <div class="sm:col-span-4">
                    <label for="search" class="sr-only">Cari catatan</label>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $filters['search'] }}"
                           placeholder="Cari judul, isi, atau tag..."
                           class="studify-input">
                </div>

                <div class="sm:col-span-3">
                    <label for="course_id" class="sr-only">Filter mata kuliah</label>
                    <select id="course_id" name="course_id" class="studify-input">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) $filters['course_id'] === (string) $course->id)>
                                {{ $course->name }}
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

                <div class="flex items-center sm:col-span-1">
                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs text-text-muted dark:text-dark-text-muted">
                        <input type="checkbox" name="pinned" value="1" @checked($filters['pinned']) class="rounded border-border-subtle text-accent-campus focus:ring-accent-campus">
                        <span>Pin</span>
                    </label>
                </div>

                <div class="flex gap-2 sm:col-span-2">
                    <button type="submit" class="studify-btn-secondary w-full">Filter</button>
                    @if($filters['search'] !== '' || $filters['course_id'] !== '' || $filters['status'] !== 'active' || $filters['pinned'])
                        <a href="{{ route('notes.index') }}" class="studify-btn-ghost shrink-0">Reset</a>
                    @endif
                </div>
            </form>
        </section>

        <!-- Daftar Catatan -->
        @if($notes->isEmpty())
            <x-empty-state
                icon="file-text"
                title="Belum Ada Catatan Kuliah"
                message="Mulai mencatat materi kuliah, ringkasan ujian, atau notulensi tugas kelompok Anda.">
                <a href="{{ route('notes.create') }}" class="studify-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Buat Catatan Pertama</span>
                </a>
            </x-empty-state>
        @elseif($viewMode === 'list')
            <div class="studify-card divide-y divide-border-subtle dark:divide-dark-border-subtle">
                @foreach($notes as $note)
                    <div class="flex flex-col justify-between gap-3 px-5 py-4 sm:flex-row sm:items-center">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span aria-hidden="true">{{ $note->icon_emoji ?? '📝' }}</span>
                                <a href="{{ route('notes.show', $note) }}" class="truncate text-sm font-semibold text-text-primary hover:text-accent-campus dark:text-dark-text-primary dark:hover:text-dark-accent-campus">
                                    {{ $note->title }}
                                </a>
                                @if($note->is_pinned)
                                    <x-badge variant="warning" label="Disematkan" />
                                @endif
                                @if($note->course)
                                    <x-badge variant="teal" :label="$note->course->name" />
                                @endif
                            </div>
                            <p class="mt-1 line-clamp-1 text-xs text-text-muted dark:text-dark-text-muted">
                                {{ \Illuminate\Support\Str::limit(strip_tags((string) $note->content_markdown), 120) ?: 'Belum ada isi catatan.' }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-3 text-xs text-text-muted dark:text-dark-text-muted">
                            <span>{{ $note->updated_at->locale('id')->diffForHumans() }}</span>
                            <a href="{{ route('notes.edit', $note) }}" class="studify-btn-ghost px-2 py-1 text-xs">Edit</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($notes as $note)
                    <article class="studify-card-interactive studify-sweep-card group relative flex flex-col justify-between overflow-hidden p-5">
                        <div class="absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r from-[#D5B893] via-[#6F4D38] to-[#25344F] opacity-75 transition-opacity group-hover:opacity-100"></div>
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-lg" aria-hidden="true">{{ $note->icon_emoji ?? '📝' }}</span>
                                    @if($note->course)
                                        <x-badge variant="teal" :label="$note->course->name" />
                                    @endif
                                    @if($note->is_pinned)
                                        <x-badge variant="warning" label="Disematkan" />
                                    @endif
                                    @if($note->is_archived)
                                        <x-badge variant="neutral" label="Arsip" />
                                    @endif
                                </div>
                            </div>

                            <h3 class="mt-3 line-clamp-2 text-base font-semibold text-text-primary dark:text-dark-text-primary">
                                <a href="{{ route('notes.show', $note) }}" class="hover:text-accent-campus dark:hover:text-dark-accent-campus">
                                    {{ $note->title }}
                                </a>
                            </h3>

                            <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-text-muted dark:text-dark-text-muted">
                                {{ \Illuminate\Support\Str::limit(strip_tags((string) $note->content_markdown), 140) ?: 'Belum ada isi catatan.' }}
                            </p>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-border-subtle pt-3 text-xs dark:border-dark-border-subtle">
                            <span class="text-text-muted dark:text-dark-text-muted">
                                {{ $note->updated_at->locale('id')->diffForHumans() }}
                            </span>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('notes.edit', $note) }}" class="studify-btn-ghost px-2 py-1 text-xs">Edit</a>
                                <a href="{{ route('notes.show', $note) }}" class="text-xs font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
                                    Buka &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if($notes->hasPages())
            <div class="pt-2">{{ $notes->links() }}</div>
        @endif
    </div>
</x-layouts::app>
