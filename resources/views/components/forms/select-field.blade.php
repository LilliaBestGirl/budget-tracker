<div>
    <select {{ $attributes }}>
        {{ $slot }}
    </select>
    @error($model)
        <p class="mt-2 text-sm text-red-600 dark:text-red-500">
            {{ $message }}
        </p>
    @enderror
</div>
