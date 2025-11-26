@props([
    "action",
    "method",
    "class",
])

<form action="{{ $action }}" method="{{ $method }}" class="{{ $class }}">
    {{ $slot }}
</form>
