@props(["transaction" => null])

<div class="flex flex-col md:flex-row md:gap-8">
    <div class="flex gap-2">
        <x-forms.input-field
            :type="'text'"
            :name="'name'"
            :label="'Name'"
            :placeholder="'Groceries'"
            value="{{ old('name', $transaction?->name) }}"
        />
        <x-forms.input-field
            :type="'number'"
            :name="'amount'"
            :label="'Amount'"
            :placeholder="'1000'"
            step="0.01"
            value="{{ old('amount', $transaction?->amount) }}"
        />
    </div>

    <div
        x-data="{
            type: '{{ old("type", $transaction?->transaction_type ?? "Expense") }}',
            category: '{{ old("category", $transaction?->category ?? "") }}',
            init() {
                this.$watch('type', (value) => {
                    if (value === 'Income') {
                        this.category = ''
                    }
                })
            },
        }"
        class="mb-4 flex flex-1 justify-between gap-1 md:mb-0"
    >
        <x-forms.radio-button
            id="default-radio-1"
            value="Income"
            name="type"
            x-model="type"
            :checked="old('type', $transaction?->type) === 'Income'"
        >
            Income
        </x-forms.radio-button>

        <x-forms.radio-button
            id="default-radio-2"
            value="Expense"
            name="type"
            x-model="type"
            :checked="old('type', $transaction?->type ?? 'Expense') === 'Expense'"
        >
            Expense
        </x-forms.radio-button>

        <div
            x-bind:class="type === 'Expense' ? 'opacity-100' : 'opacity-0 pointer-events-none'"
            class="relative flex min-h-[48px] flex-col justify-center transition-opacity duration-300"
        >
            <x-forms.select-field
                :id="'category'"
                :model="'category'"
                :class="'dark:bg-gray mt-4 block rounded-xl border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500'"
                x-model="category"
                x-bind:required="type === 'Expense'"
                x-bind:disabled="type === 'Income'"
            >
                <option value="" selected disabled>Choose a category</option>
                <option value="Bills">Bills</option>
                <option value="Groceries">Groceries</option>
                <option value="Leisure">Leisure</option>
                <option value="Furniture">Furniture</option>
                <option value="Transportation">Transportation</option>
            </x-forms.select-field>
        </div>
    </div>
</div>
<div class="mb-4">
    <textarea
        id="message"
        name="note"
        rows="4"
        class="dark:bg-gray mt-2 block h-16 w-full resize-none rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 transition-colors duration-300 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500"
        placeholder="Additional Notes (optional)"
        maxlength="150"
    >
{{ old("note", $transaction?->note ?? "") }}</textarea
    >
</div>
<div class="flex justify-end md:col-span-2">
    <input
        type="submit"
        value="Submit"
        class="rounded-lg bg-blue-600 px-5 py-2 font-semibold text-white transition-colors duration-300 hover:bg-blue-700 focus:ring-2 focus:ring-blue-400 focus:outline-none"
    />
</div>
