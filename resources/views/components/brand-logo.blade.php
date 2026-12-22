@props([
    'variant' => 'compact', // full | compact | mark
])

@php
    $sizeClass = match ($variant) {
        'full' => 'mx-auto block h-auto w-full max-w-[280px] sm:max-w-[360px]',
        'mark' => 'block h-auto w-full max-w-[150px] sm:max-w-[180px]',
        default => 'block h-auto w-[172px] max-w-none',
    };
@endphp

<img {{ $attributes->merge([
        'src' => asset('images/studify-logo.png'),
        'alt' => 'Studify — All-in-One Academic Workspace',
        'class' => "{$sizeClass} bg-transparent object-contain select-none",
    ]) }}>
