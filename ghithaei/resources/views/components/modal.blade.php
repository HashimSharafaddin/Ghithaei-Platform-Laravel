@props([
    'show' => 'false',
    'close' => '',
    'title' => '',
])

<div
    x-show="{{ $show }}"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center"
    role="dialog"
    aria-modal="true"
>
    <div
        class="absolute inset-0 bg-black/40 backdrop-blur-sm"
        @click="{{ $close }}"
    ></div>

    <div class="relative w-full max-w-lg mx-4">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900/95">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white/90">
                        {{ $title }}
                    </h3>
                </div>
                <button
                    type="button"
                    class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-200"
                    @click="{{ $close }}"
                    aria-label="Close"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mt-4 text-sm text-gray-600 dark:text-gray-300">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>

