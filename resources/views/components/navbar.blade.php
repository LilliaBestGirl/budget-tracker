@props([
    "month",
    "year",
])

<div
    class="flex h-12 w-full items-center justify-between bg-blue-400 px-6 py-2 transition-colors duration-300 dark:bg-black"
>
    <div class="space-x-4">
        <a href="/">Dashboard</a>
        <a href="/archive/{{ $year }}/{{ $month }}">Archive</a>
    </div>

    <div class="flex gap-4">
        <x-dark-mode-button />
        <form action="/logout" method="POST">
            @csrf
            <input type="submit" value="Log Out" />
        </form>
    </div>
</div>
