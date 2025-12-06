<!DOCTYPE html>
<html
    lang="en"
    x-data="{
        darkMode: false,

        init() {
            if (
                localStorage.theme === 'dark' ||
                (! ('theme' in localStorage) &&
                    window.matchMedia('(prefers-color-scheme: dark)').matches)
            ) {
                this.darkMode = true
            } else {
                this.darkMode = false
            }

            this.dispatchThemeUpdate()
        },

        toggleTheme() {
            this.darkMode = ! this.darkMode
            const newTheme = this.darkMode ? 'dark' : 'light'
            localStorage.theme = newTheme
            this.dispatchThemeUpdate(newTheme)
        },

        dispatchThemeUpdate(theme = null) {
            const currentTheme = theme || (this.darkMode ? 'dark' : 'light')
            window.dispatchEvent(
                new CustomEvent('theme:updated', {
                    detail: { theme: currentTheme },
                }),
            )
        },
    }"
    x-bind:class="{ 'dark': darkMode }"
    class="transition-colors duration-300"
>
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ isset($title) ? $title : "Budget Tracker" }}</title>
        <script
            defer
            src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
        ></script>
        @vite(["resources/css/app.css", "resources/js/app.js"])
    </head>
    <body>
        <main class="w-full">
            {{ $slot }}
        </main>
    </body>
</html>
