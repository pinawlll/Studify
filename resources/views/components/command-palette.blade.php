@props(['placeholder' => 'Cari...', 'on:submit' => null])

<div x-data="{ search: '', visible: false, items: [] }"
     class="relative w-full max-w-xs mx-auto mt-2 mt-min-h-[2.5rem] rounded-md bg-white border border-gray-300 focus-within:outline-none focus-within:ring-1 focus-within:ring-blue-500"
     @keydown.escape="visible = false"
     @keydown.enter="if (search.trim()) @dispatch('submit', search.trim())"
     @keydown.up="if (search.trim()) @dispatch('up')"
     @keydown.down="if (search.trim()) @dispatch('down')"
     @keydown.esc="visible = false">

    <div x-show="visible" class="absolute z-50 w-full mt-2 m-0 s-0 bg-white border border-gray-300 rounded-md shadow-lg ring-1 focus:outline-none">
        <div class="px-4 py-2" x-show="search.trim()">
            <input type="text"
                   x-model="search"
                   :placeholder="placeholder"
                   class="w-full text-sm text-gray-700 border border-gray-300 rounded-md pl-10 pr-4 block appearance-none focus:outline-none focus:shadow-outline"
                   @input="search = $event.target.value"
                   @keydown="search = $event.target.value"
                   class="h-10 pr-8 text-gray-800 bg-transparent bg-white border rounded-md focus:shadow-outline">
        </div>
        <ul x-show="search.trim()" class="mt-1 max-h-60 overflow-y-auto bg-white border border-gray-300 rounded-md shadow-lg">
            <template x-for="item in items" :key="item">
                <li x-show="search.trim() === '' || item.toLowerCase().includes(search.trim())"
                    :class="search.trim() === '' || item.toLowerCase().includes(search.trim()) ? 'bg-blue-50' : ''"
                    class="px-4 py-2 text-sm text-gray-800 hover:bg-blue-100 cursor-pointer"
                    @click="search = '', visible = false, @dispatch('submit', item), @dispatch('item:selected', item)">
                    {{ item }}
                </li>
            </template>
        </ul>
    </div>

    <input type="text"
           x-model="search"
           :placeholder="placeholder"
           class="w-full text-sm text-gray-700 border border-gray-300 rounded-md pl-10 pr-4 block appearance-none focus:outline-none focus:shadow-outline"
           @input="search = $event.target.value"
           class="h-10 pr-8 text-gray-800 bg-transparent bg-white rounded-md focus:shadow-outline"
           @keydown="search = $event.target.value"
           class="h-10 pr-8 text-gray-800 bg-transparent bg-white rounded-md focus:shadow-outline">
</div>

<script>
document.addEventListener('keydown', e => {
    if (document.querySelector('[x-data*="command-palette"]')) {
        if (e.key === 'Enter' && !e.target.matches('input, textarea')) {
            e.preventDefault();
            e.target.closest('[x-data]')?.dispatch('submit', e.target.value.trim());
        }
        if (e.key === 'Escape' && document.querySelector('[x-data*="command-palette"]')) {
            document.querySelector('[x-data*="command-palette"]')?.dispatch('close');
        }
    }
});
</script>