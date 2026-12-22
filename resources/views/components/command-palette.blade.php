@props(['placeholder' => 'Cari cepat...'])

<div x-data="createCommandPalette(@js(route('search.quick')))"
     @keydown.window.ctrl.k.prevent="open ? closePalette() : openPalette()"
     @keydown.window.meta.k.prevent="open ? closePalette() : openPalette()"
     @keydown.escape.window="closePalette()">

    <!-- Tombol Pemicu Topbar -->
    <button type="button"
            @click="openPalette()"
            class="flex items-center gap-2.5 rounded-xl border border-border-subtle bg-bg-sidebar/80 px-3 py-1.5 text-xs text-text-muted transition-all duration-150 hover:-translate-y-0.5 hover:border-[#D5B893] hover:text-text-primary active:translate-y-0 dark:border-[#3B4655] dark:bg-[#293545] dark:text-[#C7CED8] dark:hover:border-[#D5B893]/70 dark:hover:text-[#F0EEF3]"
            aria-label="Buka pencarian cepat">
        <x-icon name="search" class="h-3.5 w-3.5" />
        <span class="hidden sm:inline">{{ $placeholder }}</span>
        <kbd class="hidden rounded-md border border-border-subtle bg-white px-1.5 py-0.5 font-mono text-[10px] font-medium text-text-muted sm:inline dark:border-[#3B4655] dark:bg-[#171C26] dark:text-[#D5B893]">
            Ctrl+K
        </kbd>
    </button>

    <!-- Modal Quick Find -->
    <div x-show="open"
         x-cloak
         class="fixed inset-0 z-50 flex items-start justify-center p-4 pt-16 sm:pt-24"
         role="dialog"
         aria-modal="true"
         aria-label="Pencarian Cepat">
        <div @click="closePalette()"
             x-show="open"
             x-transition.opacity.duration.180ms
             class="fixed inset-0 bg-[#171C26]/55 backdrop-blur-xs"></div>

        <div x-show="open"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             class="studify-card relative z-10 w-full max-w-xl overflow-hidden shadow-2xl">
            <div class="flex items-center gap-3 border-b border-border-subtle px-4 py-3.5 dark:border-[#3B4655]">
                <x-icon name="search" class="h-4 w-4 shrink-0 text-text-muted dark:text-[#D5B893]" />
                <input x-ref="paletteInput"
                       x-model="query"
                       @input="onQueryInput()"
                       @keydown.arrow-down.prevent="moveDown()"
                       @keydown.arrow-up.prevent="moveUp()"
                       @keydown.enter.prevent="selectActive()"
                       type="text"
                       placeholder="Cari mata kuliah, catatan, tugas, jadwal, atau materi..."
                       class="w-full bg-transparent text-sm text-text-primary placeholder:text-text-muted/70 focus:outline-none dark:text-[#F0EEF3] dark:placeholder:text-[#C7CED8]/60">
                <button type="button" @click="closePalette()" class="studify-btn-ghost p-1" aria-label="Tutup">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>

            <!-- Area Hasil -->
            <div class="max-h-96 overflow-y-auto p-2.5">
                <template x-if="loading">
                    <div class="space-y-2.5 p-2">
                        <div class="studify-skeleton h-3 w-24 rounded"></div>
                        <div class="studify-skeleton h-11 w-full rounded-xl"></div>
                        <div class="studify-skeleton h-11 w-full rounded-xl"></div>
                        <div class="studify-skeleton h-11 w-4/5 rounded-xl"></div>
                    </div>
                </template>

                <template x-if="!loading && results.length === 0">
                    <div class="px-4 py-10 text-center text-xs text-text-muted dark:text-[#C7CED8]">
                        <span x-show="query.trim() !== ''">Tidak ada hasil yang cocok untuk "<span class="font-semibold text-text-primary dark:text-[#F0EEF3]" x-text="query"></span>".</span>
                        <span x-show="query.trim() === ''">Ketik kata kunci untuk mencari lintas Mata Kuliah, Catatan, Tugas, Jadwal, dan Materi.</span>
                    </div>
                </template>

                <template x-if="!loading && results.length > 0">
                    <div class="space-y-3 p-1">
                        <template x-for="(items, groupName) in grouped" :key="groupName">
                            <div>
                                <p class="px-2.5 pb-1 text-[11px] font-semibold tracking-wider text-text-muted uppercase dark:text-[#D5B893]"
                                   x-text="groupName"></p>
                                <div class="space-y-1">
                                    <template x-for="item in items" :key="item.type + '-' + item.id">
                                        <a :href="item.url"
                                           :class="flatIndexOf(item) === activeIndex ? 'bg-accent-soft text-[#25344F] dark:bg-[#324052] dark:text-[#D5B893]' : 'text-text-primary hover:bg-bg-surface-hover/70 dark:text-[#F0EEF3] dark:hover:bg-[#324052]/60'"
                                           class="flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-sm transition-colors">
                                            <div class="min-w-0 flex-1">
                                                <p class="truncate font-medium" x-text="item.title"></p>
                                                <p class="truncate text-xs text-text-muted dark:text-[#C7CED8]" x-text="item.subtitle"></p>
                                            </div>
                                            <span class="shrink-0 rounded-md bg-bg-sidebar px-2 py-0.5 text-[10px] font-semibold text-text-muted dark:bg-[#171C26] dark:text-[#C7CED8]"
                                                  x-text="item.module"></span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-between border-t border-border-subtle bg-bg-sidebar/70 px-4 py-2 text-[11px] text-text-muted dark:border-[#3B4655] dark:bg-[#1D2633] dark:text-[#C7CED8]">
                <span>Navigasi: ↑ ↓ &middot; Buka: Enter</span>
                <span>Tutup: Esc</span>
            </div>
        </div>
    </div>
</div>
