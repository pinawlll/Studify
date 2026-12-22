@props(['type' => 'info', 'message' => null, 'dismissible' => true])

@php
    $variants = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-200',
        'error'   => 'border-red-200 bg-red-50 text-red-900 dark:border-red-800/60 dark:bg-red-950/40 dark:text-red-200',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-800/60 dark:bg-amber-950/40 dark:text-amber-200',
        'info'    => 'border-[#D5B893] bg-accent-soft text-[#25344F] dark:border-[#D5B893]/40 dark:bg-[#2d3e5e] dark:text-[#D5B893]',
    ];

    $icons = [
        'success' => 'check-circle',
        'error'   => 'alert-circle',
        'warning' => 'alert-triangle',
        'info'    => 'info',
    ];

    $defaultMessage = match ($type) {
        'success' => session('success'),
        'error'   => session('error'),
        'warning' => session('warning'),
        default   => session('info'),
    };

    $content = $message ?? $defaultMessage ?? ($slot->isNotEmpty() ? $slot : null);
    $variantClass = $variants[$type] ?? $variants['info'];
    $iconName = $icons[$type] ?? 'info';
@endphp

@if($content)
    <div x-data="{ show: true }"
         x-show="show"
         x-transition.opacity.duration.150ms
         role="alert"
         {{ $attributes->merge(['class' => "mb-4 flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm {$variantClass}"]) }}>
        <div class="flex items-start gap-2.5">
            <x-icon :name="$iconName" class="mt-0.5 h-4 w-4 shrink-0" />
            <div>{{ $content }}</div>
        </div>
        @if($dismissible)
            <button type="button"
                    @click="show = false"
                    class="rounded p-0.5 opacity-70 transition-opacity hover:opacity-100"
                    aria-label="Tutup notifikasi">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        @endif
    </div>
@endif
