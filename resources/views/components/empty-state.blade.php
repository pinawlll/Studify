@props(['title' => null, 'message' => null, 'icon' => 'inbox'])

@php
    $icons = [
        'inbox' => 'M 4 4 L 20 4 L 20 20 L 4 20 Z M 4 4 L 20 4 L 20 20 L 4 20 Z M 8 8 L 16 8 L 16 16 L 8 16 Z',
        'search' => 'M 21 21 L 15 15 M 17 10 A 7 7 0 1 0 13 3 A 7 7 0 0 0 17 10 Z',
        'calendar' => 'M 3 4 L 21 4 L 21 8 L 3 8 Z M 8 12 L 16 12 M 8 16 L 16 16 M 5 20 L 19 20',
        'folder' => 'M 5 20 L 5 8 L 11 8 L 13 5 L 19 5 L 19 20 Z',
    ];
@endphp

<div class="flex flex-col items-center justify-center py-12 px-4 text-center">
    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        @if(isset($icons[$icon]))
            <path d="{{ $icons[$icon] }}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        @else
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 12h14M5 16h14"></path>
        @endif
    </svg>
    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $title ?? $slot }}</h3>
    @if($message)
        <p class="text-gray-500 mb-4">{{ $message }}</p>
    @endif
    <div class="flex space-x-3 justify-center">
        {{ $slot}}
    </div>
</div>