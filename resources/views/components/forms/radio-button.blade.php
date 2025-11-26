@props([
    "id",
    "value",
])

<div class="flex items-center">
    <input
        x-model="type"
        id="{{ $id }}"
        type="radio"
        value="{{ $value }}"
        name="transaction_type"
        class="h-4 w-4 border-gray-300 bg-gray-100 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-blue-600"
    />
    <label
        for="{{ $id }}"
        class="ms-2 text-sm font-medium text-gray-900 transition-colors dark:text-gray-300"
    >
        {{ $slot }}
    </label>
</div>
