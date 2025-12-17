@props([
    "name",
    "label",
    "type",
    "placeholder" => null,
])

<div>
    <label
        for="{{ $name }}"
        class="mb-2 block text-sm font-medium text-gray-900 transition-colors duration-300 dark:text-white"
    >
        {{ $label }}
    </label>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        id="{{ $name }}"
        class="dark:bg-gray block w-full rounded-lg border border-gray-300 bg-gray-50 p-2 text-xs text-gray-900 transition-colors duration-300 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500"
        {{ $attributes }}
    />
    <p
        class="mt-2 min-h-[1.25rem] text-xs text-red-600 transition-opacity duration-300 dark:text-red-500"
        x-data
        x-bind:class="@error($name) 'opacity-100' @else 'opacity-0' @enderror"
    >
        @error($name)
            {{ $message }}
        @enderror
    </p>
</div>
