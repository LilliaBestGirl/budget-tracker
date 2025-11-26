@props([
    "id",
    "model",
    "class",
])

<select id="{{ $id }}" x-model="{{ $model }}" class="{{ $class }}" required>
    {{ $slot }}
</select>
