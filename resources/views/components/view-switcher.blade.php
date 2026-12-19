@props(['view', 'default' => null])

<div x-data="{ currentView: '{{ $default ?? ($view ?? 'grid') }}' }" class="flex items-center space-x-2">
    <span class="text-sm text-gray-600 mr-2">Tampilan:</span>
    
    <button @click="currentView = 'grid'; @dispatch('view-changed', { view: 'grid' })"
            :class="{'bg-blue-600 text-white', 'bg-gray-200 text-gray-700'}"
            class="px-3 py-1 text-xs font-medium rounded-full transition-colors">
        Grid
    </button>
    
    <button @click="currentView = 'list'; @dispatch('view-changed', { view: 'list' })"
            :class="{'bg-blue-600 text-white', 'bg-gray-200 text-gray-700'}"
            class="px-3 py-1 text-xs font-medium rounded-full transition-colors">
        List
    </button>
</div>