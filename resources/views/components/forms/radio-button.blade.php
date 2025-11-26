@props(['id', 'value'])

<div class="flex items-center">
    <input x-model="type" id="{{ $id }}" type="radio" value="{{ $value }}" name="type" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600">
    <label for="{{ $id }}" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300 transition-colors">{{ $slot }}</label>
</div>