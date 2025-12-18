<x-layout>
    <!-- prettier-ignore-start -->
    <x-slot:title>Dashboard</x-slot>
    <!-- prettier-ignore-end -->

    <section
        class="flex flex-col text-gray-800 dark:text-white"
        x-data="getPresentData()"
    >
        <x-navbar :month="$previousMonth" :year="$previousYear" />

        <div
            class="grid h-full grid-cols-1 gap-4 bg-blue-400 p-4 transition-colors duration-300 md:grid-cols-2 xl:grid-cols-3 dark:bg-black"
        >
            <x-panel class="order-1 md:col-span-2">
                <x-panel-label>Enter a transaction</x-panel-label>
                <x-forms.form-base
                    :action="'/transaction'"
                    method="POST"
                    :class="'flex flex-col flex-wrap justify-between'"
                >
                    <div class="flex flex-col md:flex-row md:gap-8">
                        <div class="flex gap-2">
                            <x-forms.input-field
                                :type="'text'"
                                :name="'name'"
                                :label="'Name'"
                                :placeholder="'Groceries'"
                            />
                            <x-forms.input-field
                                :type="'number'"
                                :name="'amount'"
                                :label="'Amount'"
                                :placeholder="'1000'"
                                step="0.01"
                            />
                        </div>

                        <div
                            x-data="{
                                type: 'Expense',
                                category: '',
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
                                :id="'default-radio-1'"
                                :value="'Income'"
                            >
                                Income
                            </x-forms.radio-button>
                            <x-forms.radio-button
                                :id="'default-radio-2'"
                                :value="'Expense'"
                            >
                                Expense
                            </x-forms.radio-button>

                            <div
                                x-bind:class="type === 'Expense' ? 'opacity-100' : 'opacity-0'"
                                class="relative flex min-h-[48px] flex-col justify-center transition-opacity duration-300"
                            >
                                <x-forms.select-field
                                    :id="'category'"
                                    :model="'category'"
                                    :class="'dark:bg-gray mt-4 block rounded-xl border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500'"
                                    x-bind:required="type === 'Expense'"
                                    x-bind:disabled="type === 'Income'"
                                >
                                    <option value="" selected disabled>
                                        Choose a category
                                    </option>
                                    <option value="Bills">Bills</option>
                                    <option value="Groceries">Groceries</option>
                                    <option value="Leisure">Leisure</option>
                                    <option value="Furniture">Furniture</option>
                                    <option value="Transportation">
                                        Transportation
                                    </option>
                                </x-forms.select-field>

                                <p
                                    class="min-h-[1.25rem] text-xs text-red-600 transition-opacity duration-300 dark:text-red-500"
                                    x-data
                                    x-bind:class="@error('category') 'opacity-100' @else 'opacity-0' @enderror"
                                >
                                    @error("category")
                                        {{ $message }}
                                    @enderror
                                </p>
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
                        ></textarea>
                    </div>
                    <div class="flex justify-end md:col-span-2">
                        <input
                            type="submit"
                            value="Submit"
                            class="rounded-lg bg-blue-600 px-5 py-2 font-semibold text-white transition-colors duration-300 hover:bg-blue-700 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        />
                    </div>
                </x-forms.form-base>
            </x-panel>
            <x-panel
                class="order-2 rounded-xl bg-gray-800 p-5 shadow xl:order-3"
            >
                <div class="flex h-full flex-col justify-around">
                    <div class="flex items-center justify-between">
                        <p
                            class="text-2xl font-bold text-gray-900 dark:text-white"
                        >
                            John Doe
                        </p>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            {{ now()->format("j F, Y") }}
                        </span>
                    </div>

                    <div class="flex flex-col justify-between gap-12">
                        <div class="mt-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <p
                                    class="text-sm text-green-700 dark:text-green-300"
                                >
                                    Total income this month
                                </p>
                                <p
                                    class="truncate text-lg font-semibold text-green-800 dark:text-green-100"
                                >
                                    {{ '$' . number_format($incomeTotal, 2) }}
                                </p>
                            </div>
                            <div class="flex items-center justify-between">
                                <p
                                    class="text-sm text-red-700 dark:text-red-300"
                                >
                                    Total expense this month
                                </p>
                                <p
                                    class="truncate text-lg font-semibold text-red-800 dark:text-red-100"
                                >
                                    {{ '$' . number_format($expenseTotal, 2) }}
                                </p>
                            </div>
                            <div
                                class="mt-2 flex items-center justify-between border-t border-gray-300/30 pt-3 dark:border-gray-600/30"
                            >
                                <p
                                    class="{{ $netFlow >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm"
                                >
                                    Monthly Net Flow
                                </p>
                                <p
                                    class="truncate text-lg font-semibold text-blue-800 dark:text-blue-100"
                                >
                                    {{ '$' . number_format($netFlow, 2) }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="relative mt-8 space-y-1 text-sm text-gray-600 dark:text-gray-300"
                        >
                            <div
                                x-data="{ showTip: false, x: 0, y: 0 }"
                                class="absolute top-[-1.2rem] right-0"
                            >
                                <a
                                    @mouseenter="showTip = true"
                                    @mousemove="x = $event.offsetX + 10; y = $event.offsetY + 10"
                                    @mouseleave="showTip = false"
                                    href="/edit-preferences"
                                    class="text-gray-500 transition-colors hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-400"
                                >
                                    <x-icons.edit-button></x-icons.edit-button>
                                </a>

                                <template x-if="showTip">
                                    <div
                                        x-transition.opacity
                                        :style="`left: ${x}px; top: ${y}px`"
                                        class="dark:bg-gray absolute z-10 rounded px-2 py-1 text-xs whitespace-nowrap shadow-lg dark:text-white"
                                    >
                                        <p class="text-[16px]">
                                            Edit preferences
                                        </p>
                                    </div>
                                </template>
                            </div>

                            <p>
                                Currency:
                                <span
                                    class="font-medium text-gray-900 dark:text-white"
                                >
                                    USD
                                </span>
                            </p>
                            <p>
                                Budget limit:
                                <span
                                    class="font-medium text-gray-900 dark:text-white"
                                >
                                    $2,000/month
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </x-panel>
            <x-panel class="order-3 xl:order-4">
                <x-panel-label>Expense Breakdown</x-panel-label>
                <div class="mt-4" id="present-pie-chart"></div>
            </x-panel>
            <x-panel
                class="order-5 flex flex-col md:col-span-2 xl:order-2 xl:col-span-1 xl:row-span-3"
            >
                <x-panel-label class="text-2xl font-bold">
                    Latest Transactions
                </x-panel-label>

                <div class="mt-8 space-y-4">
                    @foreach ($transactions as $transaction)
                        <x-entry-card
                            :name="$transaction->name"
                            :amount="$transaction->amount"
                            :type="$transaction->transaction_type"
                            :category="$transaction->category"
                            :date="$transaction->created_at->toDateString()"
                            :note="$transaction->note"
                            :id="$transaction->id"
                        />
                    @endforeach
                </div>

                <div class="mt-4 xl:mt-auto">
                    {{ $transactions->links() }}
                </div>
            </x-panel>
            <x-panel class="order-4 md:col-span-2 xl:order-5 xl:col-span-2">
                <x-panel-label>Monthly Expense History</x-panel-label>
                <div class="text-black" id="present-area-chart"></div>
            </x-panel>
        </div>
    </section>
</x-layout>
