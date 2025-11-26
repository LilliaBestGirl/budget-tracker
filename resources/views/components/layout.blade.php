<!DOCTYPE html>
<html
    lang="en"
    x-data
    x-init="$watch('$store.theme.darkMode', (val) => localStorage.setItem('darkMode', val))"
    x-bind:class="{ 'dark': $store.theme?.darkMode }"
    class="transition-colors duration-300"
>
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ isset($title) ? $title : "Budget Tracker" }}</title>
        @vite(["resources/css/app.css", "resources/js/app.js"])
        <script
            defer
            src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
        ></script>
    </head>
    <body>
        <main class="w-full">
            {{ $slot }}
        </main>
    </body>
</html>
