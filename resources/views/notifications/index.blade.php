<x-layouts::app title="Notification Center — Studify" header="Notifikasi">
    <div class="mx-auto max-w-4xl space-y-6">
        <!-- Header Aurora -->
        <section class="studify-card studify-aurora-hero studify-reveal relative overflow-hidden p-6">
            <div class="studify-shimmer-bar absolute inset-x-0 top-0 h-1"></div>
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider text-[#6F4D38] uppercase dark:text-[#D5B893]">
                        Notification Center
                    </p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-text-primary dark:text-[#F0EEF3]">
                        Pusat Notifikasi Akademik
                    </h2>
                    <p class="mt-1 text-sm text-text-muted dark:text-[#C7CED8]">
                        Pengingat tugas mendekati tenggat, jadwal kuliah, ujian, serta sesi belajar Anda.
                    </p>
                </div>

                @if($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        <button type="submit" class="studify-btn-primary text-xs sm:text-sm">
                            <x-icon name="check-circle" class="h-4 w-4" />
                            <span>Tandai Semua Dibaca ({{ $unreadCount }})</span>
                        </button>
                    </form>
                @endif
            </div>
        </section>

        <!-- Filter Tab (Semua | Belum Dibaca) -->
        <div class="flex items-center justify-between">
            <div class="inline-flex items-center gap-1 rounded-xl border border-border-subtle bg-bg-sidebar p-1 dark:border-[#3B4655] dark:bg-[#1D2633]">
                <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
                   class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $filter === 'all' ? 'bg-white text-[#25344F] shadow-2xs dark:bg-[#293545] dark:text-[#D5B893]' : 'text-text-muted hover:text-text-primary dark:text-[#C7CED8]' }}">
                    Semua ({{ $totalCount }})
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
                   class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $filter === 'unread' ? 'bg-white text-[#25344F] shadow-2xs dark:bg-[#293545] dark:text-[#D5B893]' : 'text-text-muted hover:text-text-primary dark:text-[#C7CED8]' }}">
                    Belum Dibaca ({{ $unreadCount }})
                </a>
            </div>
        </div>

        <!-- Daftar Notifikasi -->
        @if($notifications->isEmpty())
            <x-empty-state
                icon="bell"
                title="{{ $filter === 'unread' ? 'Semua Notifikasi Sudah Dibaca' : 'Belum Ada Notifikasi' }}"
                message="Saat ada deadline tugas mendekat, jadwal kuliah, ujian, atau sesi belajar terdekat, pengingat akan muncul otomatis di sini." />
        @else
            <div class="studify-card studify-reveal studify-delay-1 divide-y divide-border-subtle dark:divide-[#3B4655]">
                @foreach($notifications as $item)
                    <div class="flex flex-col justify-between gap-3 px-5 py-4 transition-colors {{ !$item['is_read'] ? 'bg-[#f7efe3]/45 dark:bg-[#202B3A]/70' : 'opacity-75' }} sm:flex-row sm:items-center">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                @if(!$item['is_read'])
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-[#632024] dark:bg-[#D5B893]" title="Belum dibaca"></span>
                                @endif
                                <span class="inline-flex rounded border px-2 py-0.5 text-[10px] font-semibold {{ $item['badge_class'] }}">
                                    {{ $item['category_label'] }}
                                </span>
                                <span class="text-[11px] text-text-muted dark:text-[#C7CED8]">
                                    {{ $item['time_label'] }}
                                </span>
                            </div>

                            <p class="mt-1.5 text-sm font-semibold text-text-primary dark:text-[#F0EEF3]">
                                {{ $item['title'] }}
                            </p>
                            <p class="mt-0.5 text-xs text-text-muted dark:text-[#C7CED8]">
                                {{ $item['description'] }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <form method="POST" action="{{ route('notifications.read') }}">
                                @csrf
                                <input type="hidden" name="notification_key" value="{{ $item['key'] }}">
                                <input type="hidden" name="redirect_to" value="{{ $item['url'] }}">
                                <button type="submit" class="studify-btn-secondary px-3 py-1.5 text-xs">
                                    Buka &rarr;
                                </button>
                            </form>

                            @if(!$item['is_read'])
                                <form method="POST" action="{{ route('notifications.read') }}">
                                    @csrf
                                    <input type="hidden" name="notification_key" value="{{ $item['key'] }}">
                                    <button type="submit" class="studify-btn-ghost px-2.5 py-1.5 text-xs">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts::app>
