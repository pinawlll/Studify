@props(['variant' => 'neutral', 'status' => null, 'label' => null])

@php
    $statusMap = [
        'todo'        => ['label' => 'Belum Dikerjakan', 'class' => 'bg-bg-surface-hover text-text-muted dark:bg-dark-surface-hover dark:text-dark-text-muted'],
        'in_progress' => ['label' => 'Sedang Dikerjakan', 'class' => 'bg-amber-50 text-amber-800 border border-amber-200/70 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/50'],
        'done'        => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800/50'],
        'low'         => ['label' => 'Rendah', 'class' => 'bg-bg-surface-hover text-text-muted dark:bg-dark-surface-hover dark:text-dark-text-muted'],
        'medium'      => ['label' => 'Sedang', 'class' => 'bg-amber-50 text-amber-800 border border-amber-200/70 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/50'],
        'high'        => ['label' => 'Tinggi', 'class' => 'bg-red-50 text-red-700 border border-red-200/70 dark:bg-red-950/40 dark:text-red-300 dark:border-red-800/50'],
    ];

    $variantMap = [
        'neutral' => 'bg-bg-surface-hover text-text-muted dark:bg-dark-surface-hover dark:text-dark-text-muted',
        'teal'    => 'bg-accent-soft text-[#25344F] border border-[#D5B893]/70 dark:bg-[#35496b] dark:text-[#D5B893] dark:border-[#D5B893]/40',
        'success' => 'bg-emerald-50 text-emerald-900 border border-emerald-200/70 dark:bg-emerald-950/40 dark:text-emerald-200 dark:border-emerald-800/50',
        'warning' => 'bg-[#f5ede3] text-[#6F4D38] border border-[#D5B893]/80 dark:bg-[#493729]/60 dark:text-[#D5B893] dark:border-[#D5B893]/40',
        'danger'  => 'bg-[#f8eaeb] text-[#632024] border border-[#632024]/25 dark:bg-[#632024]/40 dark:text-[#f2b8bc] dark:border-[#e28b8f]/35',
    ];

    if ($status && isset($statusMap[$status])) {
        $text = $label ?? $statusMap[$status]['label'];
        $badgeClass = $statusMap[$status]['class'];
    } else {
        $text = $label ?? ($slot->isNotEmpty() ? $slot : null);
        $badgeClass = $variantMap[$variant] ?? $variantMap['neutral'];
    }
@endphp

@if($text)
    <span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {$badgeClass}"]) }}>
        {{ $text }}
    </span>
@endif
