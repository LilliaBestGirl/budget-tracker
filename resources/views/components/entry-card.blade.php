@props([
    "name",
    "amount",
    "type",
    "category",
    "date",
    "note",
    "id",
])

<div
    @class([
        "dark:bg-gray relative space-y-2 rounded-lg border bg-white p-4 shadow-sm transition-colors duration-300",
        "border-green-400/60" => strtolower($type) === "income",
        "border-red-400/60" => strtolower($type) === "expense",
    ])
    x-data="{ showNote: false }"
>
    <!-- Header -->
    <div class="flex items-center justify-between">
        <p class="font-medium text-gray-900 dark:text-gray-100">{{ $name }}</p>
        <span class="text-xs text-gray-500 dark:text-gray-400">
            {{ $date }}
        </span>
    </div>

    <!-- Amount + Category -->
    <div class="flex items-center justify-between">
        <p
            @class([
                "text-lg font-semibold",
                "text-green-600 dark:text-green-400" => strtolower($type) === "income",
                "text-red-600 dark:text-red-400" => strtolower($type) === "expense",
            ])
        >
            {{ $amount }}
        </p>
        <span class="text-sm text-gray-600 dark:text-gray-300">
            {{ $category ?? "N/A" }}
        </span>
    </div>

    <!-- Notes -->

    @if ($note)
        <div class="relative">
            <button
                @click="showNote = !showNote"
                class="mt-1 text-xs text-blue-500 underline hover:text-blue-700 dark:text-blue-400"
                x-text="showNote ? 'Hide note' : 'View note'"
            ></button>

            <div
                x-show="showNote"
                x-transition.opacity
                @click.outside="showNote = false"
                class="absolute z-10"
            >
                <div
                    class="relative top-2 rounded-md bg-gray-100 px-5 py-3 text-sm shadow-md dark:bg-gray-700"
                >
                    <button
                        @click="showNote = false"
                        class="absolute top-1 right-1 cursor-pointer text-xs text-gray-500 dark:text-gray-300"
                    >
                        ✕
                    </button>
                    <p class="text-gray-700 dark:text-gray-200">{{ $note }}</p>
                </div>
            </div>
        </div>
    @else
        <p class="text-xs text-gray-400 italic">No additional notes</p>
    @endif

    <!-- Buttons -->
    <div class="flex space-x-2 pt-2">
        <a
            href="{{ route("transaction.edit", $id) }}"
            class="rounded border border-blue-500 px-3 py-1 text-sm text-blue-600 transition hover:bg-blue-500 hover:text-white"
        >
            Edit
        </a>
        <x-forms.form-base
            :action="'/transaction/' . $id"
            :method="'POST'"
            :class="''"
        >
            @method("DELETE")
            <input
                type="submit"
                value="Delete"
                class="rounded border border-red-500 px-3 py-1 text-sm text-red-600 transition hover:bg-red-500 hover:text-white"
                onclick="return confirm('Are you sure you want to delete this transaction?')"
            />
        </x-forms.form-base>
    </div>
</div>
