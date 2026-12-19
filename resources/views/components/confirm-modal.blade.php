@props(['title' => 'Konfirmasi', 'message' => 'Yakin ingin melanjutkan?', 'confirm_text' => 'Ya', 'cancel_text' => 'Batal'])

<div x-data="{ open: @entangle($refs['modal']) }" @open-modal.window="open = true" @close-modal.window="open = false"
     class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:min-h-screen sm:p-0">
        <div @click="open = false" class="fixed inset-0 bg-gray-400 opacity-75 transition-opacity"></div>
        
        <span class="hidden sm:inline-block sm:align-middle sm:h-5" aria-hidden="true">&#8203;</span>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:w-full sm:max-w-lg">
            <div class="bg-white px-4 py-3 sm:px-6 sm:pb-4">
                <h3 class="text-lg font-medium text-gray-900">{{ $title }}</h3>
                <p class="mt-2 text-sm text-gray-500">{{ $message }}</p>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button @click="open = false" type="button"
                        class="inline-flex justify-center w-full rounded-md border border-transparent shadow-sm px-4 py-2 text-base font-medium text-gray-700 bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:ml-3 sm:w-auto">
                    {{ $cancel_text }}
                </button>
                <button type="button" @click="$dispatch('confirm-action')"
                        class="inline-flex justify-center w-full rounded-md shadow-sm px-4 py-2 text-base font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto">
                    {{ $confirm_text }}
                </button>
            </div>
        </div>
    </div>
</div>

<div x-ref="modal" class="sr-only" aria-hidden="true"></div>