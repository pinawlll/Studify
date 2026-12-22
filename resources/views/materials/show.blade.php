<x-layouts::app :title="$material->title . ' — Studify'" :header="$material->title">
    <div class="mx-auto max-w-4xl space-y-6">
        <!-- Breadcrumb & Aksi -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle pb-4 dark:border-dark-border-subtle">
            <div class="flex items-center gap-2 text-xs text-text-muted dark:text-dark-text-muted">
                <a href="{{ route('materials.index') }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">Materi</a>
                @if($material->course)
                    <span>/</span>
                    <a href="{{ route('courses.show', $material->course) }}" class="hover:text-text-primary dark:hover:text-dark-text-primary">
                        {{ $material->course->icon_emoji ?? '📘' }} {{ $material->course->name }}
                    </a>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('materials.pin', $material) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="studify-btn-secondary text-xs">
                        {{ $material->is_pinned ? 'Lepas Sematkan' : 'Sematkan' }}
                    </button>
                </form>

                <a href="{{ route('materials.edit', $material) }}" class="studify-btn-secondary text-xs">Edit</a>

                @if($material->type === 'file')
                    <a href="{{ route('materials.download', $material) }}" class="studify-btn-primary text-xs">Unduh Dokumen</a>
                @elseif($material->external_url)
                    <a href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer" class="studify-btn-primary text-xs">
                        Buka Tautan &nearr;
                    </a>
                @endif

                <form method="POST" action="{{ route('materials.destroy', $material) }}" x-ref="deleteMaterialForm">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="$dispatch('open-confirm-modal', {
                                title: 'Hapus Materi?',
                                message: 'Materi dan file terkait akan dihapus permanen.',
                                onConfirm: () => $refs.deleteMaterialForm.submit()
                            })"
                            class="studify-btn-ghost text-xs text-status-danger dark:text-dark-status-danger">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Detail Materi -->
        <section class="studify-card p-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $material->material_category->badgeClass() }}">
                    {{ $material->material_category->label() }}
                </span>
                <x-badge variant="neutral" :label="$material->type === 'file' ? 'File Dokumen' : 'Tautan Eksternal'" />
                @if($material->is_pinned)
                    <x-badge variant="warning" label="Disematkan" />
                @endif
            </div>

            <h1 class="mt-3 text-2xl font-semibold tracking-tight text-text-primary dark:text-dark-text-primary">
                {{ $material->title }}
            </h1>

            <dl class="mt-4 grid grid-cols-1 gap-4 border-t border-border-subtle pt-4 text-sm sm:grid-cols-3 dark:border-dark-border-subtle">
                <div>
                    <dt class="text-xs text-text-muted dark:text-dark-text-muted">Mata Kuliah</dt>
                    <dd class="mt-1 font-medium">{{ $material->course?->name ?? 'Materi Umum' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-text-muted dark:text-dark-text-muted">Tanggal Unggah</dt>
                    <dd class="mt-1 font-medium">{{ $material->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-text-muted dark:text-dark-text-muted">{{ $material->type === 'file' ? 'Ukuran File' : 'URL Tautan' }}</dt>
                    <dd class="mt-1 truncate font-medium">
                        @if($material->type === 'file')
                            {{ $material->original_filename }} ({{ $formattedSize }})
                        @else
                            <a href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer" class="text-accent-campus hover:underline dark:text-dark-accent-campus">
                                {{ $material->external_url }}
                            </a>
                        @endif
                    </dd>
                </div>
            </dl>

            @if($material->description)
                <div class="mt-4 whitespace-pre-line border-t border-border-subtle pt-4 text-sm leading-relaxed text-text-primary dark:border-dark-border-subtle dark:text-dark-text-primary">
                    {{ $material->description }}
                </div>
            @endif

            @if($material->tags)
                <p class="mt-4 text-xs text-text-muted dark:text-dark-text-muted">
                    Tag: {{ $material->tags }}
                </p>
            @endif
        </section>

        <!-- Preview Aman jika Didukung -->
        @if($isPreviewable)
            <section class="studify-card overflow-hidden p-4">
                <h2 class="mb-3 text-sm font-semibold text-text-primary dark:text-dark-text-primary">Pratinjau Dokumen</h2>
                @if(str_starts_with((string) $material->mime_type, 'image/'))
                    <img src="{{ route('materials.preview', $material) }}"
                         alt="{{ $material->title }}"
                         class="mx-auto max-h-[540px] rounded-lg object-contain">
                @else
                    <iframe src="{{ route('materials.preview', $material) }}"
                            title="{{ $material->title }}"
                            class="h-[540px] w-full rounded-lg border border-border-subtle dark:border-dark-border-subtle"></iframe>
                @endif
            </section>
        @endif
    </div>
</x-layouts::app>
