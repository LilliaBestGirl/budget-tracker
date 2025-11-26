@props([
    "id",
    "model",
    "class",
])

<select
    id="{{ $id }}"
    x-model="{{ $model }}"
    class="{{ $class }}"
    name="{{ $model }}"
    required
>
    {{ $slot }}
</select>
