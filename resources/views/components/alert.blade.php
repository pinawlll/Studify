@props(['type' => 'info', 'message' => null])

@php
    $styles = [
        'success' => 'background: #dcfce7; color: #14532d; border-color: #86efac;',
        'error'   => 'background: #fee2e2; color: #7f1d1d; border-color: #fca5a5;',
        'warning' => 'background: #fef9c3; color: #713f12; border-color: #fde047;',
        'info'    => 'background: #dbeafe; color: #1e3a8a; border-color: #93c5fd;',
    ];
    $style = $styles[$type] ?? $styles['info'];
    $defaultMessage = null;
    if ($type === 'success') {
        $defaultMessage = session('success');
    } elseif ($type === 'error') {
        $defaultMessage = session('error');
    }
    $msg = $message ?? $defaultMessage ?? $slot;
@endphp

@if($msg)
    <div style="{{ $style }}" class="border rounded px-4 py-3 mb-4" role="alert">
        <p class="text-sm">{{ $msg }}</p>
    </div>
@endif
