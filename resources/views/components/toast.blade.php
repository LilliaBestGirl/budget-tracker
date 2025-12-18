<div
    x-data="{
        show: {{ session()->has("success") ? "true" : "false" }},
        init() {
            if (this.show) {
                setTimeout(() => (this.show = false), 5000)
            }
        },
    }"
    x-show="show"
    x-cloak
    class="toast-transition fixed top-6 left-1/2 z-50 w-full max-w-xs -translate-x-1/2 px-4 md:max-w-sm"
    x-transition:enter-start="toast-hidden"
    x-transition:enter-end="toast-visible"
    x-transition:leave-start="toast-visible"
    x-transition:leave-end="toast-hidden"
>
    <div
        class="flex items-center justify-between gap-4 rounded-xl border border-green-500/50 bg-green-600 p-4 font-medium text-white shadow-2xl"
    >
        <div class="flex items-center gap-2">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7"
                />
            </svg>
            <span>{{ session("success") }}</span>
        </div>

        <button
            @click="show = false"
            class="text-xl leading-none opacity-70 transition-opacity hover:opacity-100"
        >
            &times;
        </button>
    </div>
</div>
