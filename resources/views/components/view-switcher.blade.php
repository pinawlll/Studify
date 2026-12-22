@props(['views' => [], 'current' => null])

@php
    $defaultViews = [
        'list' => ['label' => 'Daftar', 'icon' => 'list'],
        'grid' => ['label' => 'Kartu', 'icon' => 'layout-grid'],
    ];
    $items = !empty($views) ? $views : $defaultViews;
    $active = $current ?? request()->query('view', array_key_first($items));
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-lg border border-border-subtle bg-bg-sidebar p-1 dark:border-dark-border-subtle dark:bg-dark-sidebar']) }}
     role="group"
     aria-label="Pilih tampilan">
    @foreach($items as $key => $item)
        @php
            $isActive = $active === $key;
            $label = is_array($item) ? ($item['label'] ?? ucfirst($key)) : $item;
            $icon = is_array($item) ? ($item['icon'] ?? 'list') : 'list';
            $url = request()->fullUrlWithQuery(['view' => $key]);
        @endphp
        <a href="{{ $url }}"
           class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-medium transition-colors {{ $isActive ? 'bg-bg-canvas text-accent-campus shadow-2xs dark:bg-dark-canvas dark:text-dark-accent-campus' : 'text-text-muted hover:text-text-primary dark:text-dark-text-muted dark:hover:text-dark-text-primary' }}">
            <x-icon :name="$icon" class="h-3.5 w-3.5" />
            <span>{{ $label }}</span>
        </a>
    @endforeach
</div>
