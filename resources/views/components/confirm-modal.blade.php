@props([
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
])

<div x-data="{
         open: false,
         modalTitle: @js($title),
         modalMessage: @js($message),
         onConfirm: null,
         show(detail = {}) {
             this.modalTitle = detail.title ?? @js($title);
             this.modalMessage = detail.message ?? @js($message);
             this.onConfirm = detail.onConfirm ?? null;
             this.open = true;
         },
         confirm() {
             if (typeof this.onConfirm === 'function') {
                 this.onConfirm();
             } else {
                 $dispatch('confirm-action');
             }
             this.open = false;
         }
     }"
     @open-confirm-modal.window="show($event.detail ?? {})"
     @keydown.escape.window="open = false"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true">

    <div @click="open = false"
         x-show="open"
         x-transition.opacity.duration.180ms
         class="fixed inset-0 bg-[#171C26]/55 backdrop-blur-xs"></div>

    <div x-show="open"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="studify-card relative z-10 w-full max-w-md p-6 shadow-2xl">
        <div class="flex items-start gap-3.5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#f8eaeb] text-[#632024] dark:bg-[#632024]/40 dark:text-[#e28b8f]">
                <x-icon name="alert-triangle" class="h-5 w-5" />
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-base font-semibold text-text-primary dark:text-[#F0EEF3]" x-text="modalTitle"></h3>
                <p class="mt-1.5 text-sm leading-relaxed text-text-muted dark:text-[#C7CED8]" x-text="modalMessage"></p>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2.5">
            <button type="button" @click="open = false" class="studify-btn-secondary">
                {{ $cancelText }}
            </button>
            <button type="button" @click="confirm()" class="studify-btn-danger">
                {{ $confirmText }}
            </button>
        </div>
    </div>
</div>
