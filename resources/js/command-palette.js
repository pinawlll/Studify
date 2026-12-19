document.addEventListener('DOMContentLoaded', () => {
    let isOpen = false;
    const palette = document.createElement('div');
    palette.id = 'command-palette-modal';
    palette.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden';
    palette.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl w-full max-w-lg p-4 border border-gray-200 dark:border-gray-700">
            <input type="text" id="command-search-input" placeholder="Cari catatan, tugas, mata kuliah..." 
                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-transparent text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <ul id="command-results-list" class="mt-4 max-h-60 overflow-y-auto space-y-1"></ul>
        </div>
    `;
    document.body.appendChild(palette);

    const input = document.getElementById('command-search-input');
    const resultsList = document.getElementById('command-results-list');

    window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            isOpen = !isOpen;
            palette.classList.toggle('hidden', !isOpen);
            if (isOpen) input.focus();
        }
        if (e.key === 'Escape' && isOpen) {
            isOpen = false;
            palette.classList.add('hidden');
        }
    });

    palette.addEventListener('click', (e) => {
        if (e.target === palette) {
            isOpen = false;
            palette.classList.add('hidden');
        }
    });

    input.addEventListener('input', async (e) => {
        const query = e.target.value.trim();
        if (query.length === 0) {
            resultsList.innerHTML = '';
            return;
        }

        try {
            const res = await fetch(`/search/quick?q=${encodeURIComponent(query)}`);
            const data = await res.json();
            
            resultsList.innerHTML = '';
            if (data.results && data.results.length > 0) {
                data.results.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded cursor-pointer text-sm flex justify-between items-center';
                    li.innerHTML = `<span>${item.title}</span> <span class="text-xs uppercase bg-gray-200 dark:bg-gray-600 px-1.5 py-0.5 rounded text-gray-700 dark:text-gray-300">${item.type}</span>`;
                    li.addEventListener('click', () => {
                        window.location.href = item.url;
                    });
                    resultsList.appendChild(li);
                });
            } else {
                resultsList.innerHTML = '<li class="px-3 py-2 text-sm text-gray-500 text-center">Tidak ada hasil ditemukan</li>';
            }
        } catch (err) {
            console.error('Search error:', err);
        }
    });
});