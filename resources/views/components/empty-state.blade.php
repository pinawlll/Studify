@props(['title' => 'Belum ada data', 'message' => null, 'icon' => 'inbox'])

<div {{ $attributes->merge(['class' => 'studify-card studify-reveal flex flex-col items-center justify-center border-dashed px-6 py-14 text-center']) }}>
    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-border-subtle bg-accent-soft text-[#6F4D38] shadow-2xs dark:border-[#3B4655] dark:bg-[#171C26] dark:text-[#D5B893]">
        <x-icon :name="$icon" class="h-5 w-5" />
    </div>

    <h3 class="text-base font-semibold tracking-tight text-text-primary dark:text-[#F0EEF3]">{{ $title }}</h3>

    @if($message)
        <p class="mt-1.5 max-w-md text-sm leading-relaxed text-text-muted dark:text-[#C7CED8]">{{ $message }}</p>
    @endif

    @if($slot->isNotEmpty())
        <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
            {{ $slot }}
        </div>
    @endif
</div>
