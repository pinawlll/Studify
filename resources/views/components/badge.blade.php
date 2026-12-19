@props(['type' => 'default', 'status' => null])

@php
    $statusLabels = [
        'draft' => ['label' => 'Draft', 'class' => 'bg-gray-100 text-gray-800'],
        'in_progress' => ['label' => 'In Progress', 'class' => 'bg-blue-100 text-blue-800'],
        'review' => ['label' => 'Review', 'class' => 'bg-yellow-100 text-yellow-800'],
        'completed' => ['label' => 'Completed', 'class' => 'bg-green-100 text-green-800'],
        'archived' => ['label' => 'Archived', 'class' => 'bg-slate-100 text-slate-800'],
        'urgent' => ['label' => 'Urgent', 'class' => 'bg-red-100 text-red-800'],
        'normal' => ['label' => 'Normal', 'class' => 'bg-slate-100 text-slate-800'],
    ];

    $defaultTypes = [
        'default' => ['class' => 'bg-slate-100 text-slate-800', 'label' => null],
        'primary' => ['class' => 'bg-primary-100 text-primary-800', 'label' => null],
        'secondary' => ['class' => 'bg-secondary-100 text-secondary-800', 'label' => null],
        'success' => ['class' => 'bg-green-100 text-green-800', 'label' => null],
        'danger' => ['class' => 'bg-red-100 text-red-800', 'label' => null],
        'warning' => ['class' => 'bg-yellow-100 text-yellow-800', 'label' => null],
        'info' => ['class' => 'bg-blue-100 text-blue-800', 'label' => null],
    ];

    if ($status && isset($statusLabels[$status])) {
        $label = $statusLabels[$status]['label'];
        $class = $statusLabels[$status]['class'];
    } elseif (isset($defaultTypes[$type])) {
        $label = $defaultTypes[$type]['label'] ?? null;
        $class = $defaultTypes[$type]['class'];
    } else {
        $label = $slot->isEmpty() ? null : $slot;
        $class = 'bg-slate-100 text-slate-800';
    }
@endphp

@unless($label === null)
    <span {{ $attributes->merge(['class' => [$class, 'px-2 py-0.5 text-xs font-medium rounded', $attributes->get('class', [])]]) }}>
        {{ $label ?? $slot }}
    </span>
@endunless