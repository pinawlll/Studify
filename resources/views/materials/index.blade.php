<x-layouts::app title="Materi Pembelajaran — Studify" header="Materi Pembelajaran">
    <div class="space-y-6">
        <!-- Header -->
        <section class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-5 sm:flex-row sm:items-end dark:border-dark-border-subtle">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                    Pustaka Materi Pembelajaran
                </h2>
                <p class="mt-1 text-sm text-text-muted dark:text-dark-text-muted">
                    Simpan dokumen kuliah dan tautan referensi penting secara terpusat dan aman.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-view-switcher
                    :views="[
                        'gallery' => ['label' => 'Kartu', 'icon' => 'layout-grid'],
                        'list' => ['label' => 'Daftar', 'icon' => 'list'],
                    ]"
                    :current="$viewMode" />
                <a href="{{ route('materials.create') }}" class="studify-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Materi</span>
                </a>
            </div>
        </section>

        <!-- Statistik -->
        <section class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
            <div class="studify-card studify-sweep-card studify-card-navy p-4">
                <p class="text-xs font-semibold text-[#617891] dark:text-[#C7CED8]">Total Materi</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['total'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-tan p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Dokumen File</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['files'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-coffee p-4">
                <p class="text-xs font-semibold text-[#6F4D38] dark:text-[#D5B893]">Tautan URL</p>
                <p class="mt-1.5 text-2xl font-bold text-[#25344F] dark:text-[#F0EEF3]">{{ $stats['links'] }}</p>
            </div>
            <div class="studify-card studify-sweep-card studify-card-maroon p-4">
                <p class="text-xs font-semibold text-[#632024] dark:text-[#e28b8f]">Disematkan</p>
                <p class="mt-1.5 text-2xl font-bold text-[#632024] dark:text-[#e28b8f]">{{ $stats['pinned'] }}</p>
            </div>
        </section>

        <!-- Search & Filter -->
        <section class="studify-card p-4">
            <form method="GET" action="{{ route('materials.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <input type="hidden" name="view" value="{{ $viewMode }}">

                <div class="sm:col-span-4">
                    <label for="search" class="sr-only">Cari materi</label>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $filters['search'] }}"
                           placeholder="Cari judul, deskripsi, atau tag..."
                           class="studify-input">
                </div>

                <div class="sm:col-span-2">
                    <label for="course_id" class="sr-only">Mata Kuliah</label>
                    <select id="course_id" name="course_id" class="studify-input">
                        <option value="">Semua MK</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) $filters['course_id'] === (string) $course->id)>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="type" class="sr-only">Tipe</label>
                    <select id="type" name="type" class="studify-input">
                        <option value="">Semua Tipe</option>
                        <option value="file" @selected($filters['type'] === 'file')>File Dokumen</option>
                        <option value="link" @selected($filters['type'] === 'link')>Tautan URL</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="category" class="sr-only">Kategori</label>
                    <select id="category" name="category" class="studify-input">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->value }}" @selected($filters['category'] === $cat->value)>{{ $cat->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-1">
                    <label for="sort" class="sr-only">Urutkan</label>
                    <select id="sort" name="sort" class="studify-input">
                        <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                        <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                        <option value="alpha" @selected($filters['sort'] === 'alpha')>A–Z</option>
                    </select>
                </div>

                <div class="sm:col-span-1">
                    <button type="submit" class="studify-btn-secondary w-full px-2">Filter</button>
                </div>
            </form>
        </section>

        <!-- Daftar Materi -->
        @if($materials->isEmpty())
            <x-empty-state
                icon="folder-open"
                title="Belum Ada Materi Pembelajaran"
                message="Unggah dokumen kuliah (PDF, slide, modul) atau simpan tautan referensi agar mudah ditemukan kembali.">
                <a href="{{ route('materials.create') }}" class="studify-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Materi Pertama</span>
                </a>
            </x-empty-state>
        @elseif($viewMode === 'list')
            <div class="studify-card divide-y divide-border-subtle dark:divide-dark-border-subtle">
                @foreach($materials as $material)
                    <div class="flex flex-col justify-between gap-3 px-5 py-4 sm:flex-row sm:items-center">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('materials.show', $material) }}" class="truncate text-sm font-semibold text-text-primary hover:text-accent-campus dark:text-dark-text-primary dark:hover:text-dark-accent-campus">
                                    {{ $material->title }}
                                </a>
                                <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $material->material_category->badgeClass() }}">
                                    {{ $material->material_category->label() }}
                                </span>
                                @if($material->is_pinned)
                                    <x-badge variant="warning" label="Disematkan" />
                                @endif
                            </div>

                            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-muted dark:text-dark-text-muted">
                                @if($material->course)
                                    <span>{{ $material->course->icon_emoji ?? '📘' }} {{ $material->course->name }}</span>
                                    <span>&middot;</span>
                                @endif
                                <span>{{ $material->type === 'file' ? 'File (' . $materialService->formatFileSize($material->file_size_bytes) . ')' : 'Tautan Eksternal' }}</span>
                                <span>&middot;</span>
                                <span>{{ $material->created_at->locale('id')->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            @if($material->type === 'file')
                                <a href="{{ route('materials.download', $material) }}" class="studify-btn-secondary px-2.5 py-1 text-xs">Unduh</a>
                            @elseif($material->external_url)
                                <a href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer" class="studify-btn-secondary px-2.5 py-1 text-xs">Buka Link</a>
                            @endif
                            <a href="{{ route('materials.show', $material) }}" class="text-xs font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
                                Detail &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($materials as $material)
                    <article class="studify-card-interactive studify-sweep-card group relative flex flex-col justify-between overflow-hidden p-5">
                        <div class="absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r from-[#25344F] via-[#D5B893] to-[#632024] opacity-75 transition-opacity group-hover:opacity-100"></div>
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $material->material_category->badgeClass() }}">
                                    {{ $material->material_category->label() }}
                                </span>
                                <div class="flex items-center gap-1.5">
                                    @if($material->is_pinned)
                                        <x-badge variant="warning" label="Disematkan" />
                                    @endif
                                    <x-badge variant="neutral" :label="$material->type === 'file' ? 'FILE' : 'LINK'" />
                                </div>
                            </div>

                            <h3 class="mt-3 line-clamp-2 text-base font-semibold text-text-primary dark:text-dark-text-primary">
                                <a href="{{ route('materials.show', $material) }}" class="hover:text-accent-campus dark:hover:text-dark-accent-campus">
                                    {{ $material->title }}
                                </a>
                            </h3>

                            @if($material->description)
                                <p class="mt-1.5 line-clamp-2 text-xs text-text-muted dark:text-dark-text-muted">
                                    {{ $material->description }}
                                </p>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-muted dark:text-dark-text-muted">
                                @if($material->course)
                                    <span>{{ $material->course->icon_emoji ?? '📘' }} {{ $material->course->name }}</span>
                                @endif
                                @if($material->type === 'file')
                                    <span>{{ $materialService->formatFileSize($material->file_size_bytes) }}</span>
                                @endif
                                <span>{{ $material->created_at->locale('id')->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-border-subtle pt-3 text-xs dark:border-dark-border-subtle">
                            @if($material->type === 'file')
                                <a href="{{ route('materials.download', $material) }}" class="font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
                                    Unduh File
                                </a>
                            @elseif($material->external_url)
                                <a href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-accent-campus hover:underline dark:text-dark-accent-campus">
                                    Buka Tautan &nearr;
                                </a>
                            @else
                                <span></span>
                            @endif

                            <div class="flex items-center gap-2">
                                <a href="{{ route('materials.edit', $material) }}" class="studify-btn-ghost px-2 py-1 text-xs">Edit</a>
                                <a href="{{ route('materials.show', $material) }}" class="studify-btn-ghost px-2 py-1 text-xs">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if($materials->hasPages())
            <div class="pt-2">{{ $materials->links() }}</div>
        @endif
    </div>
</x-layouts::app>
