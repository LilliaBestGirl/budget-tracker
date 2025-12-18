<x-layout>
    <!-- prettier-ignore-start -->
    <x-slot:title>Archive</x-slot>
    <!-- prettier-ignore-end -->

    <section
        class="flex min-h-screen flex-col bg-blue-400 text-gray-800 dark:bg-black dark:text-white"
        x-data="getArchiveData({ initialYear: {{ $year }}, initialMonth: {{ $month }} })"
    >
        <x-navbar :month="$month" :year="$year" />

        @php
            $currentYear = date("Y");
            $startYear = 2020;

            $selectedYear = $year;
            $selectedMonth = $month;

            $months = [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December",
            ];

            $selectedMonth = $months[$selectedMonth - 1];
        @endphp

        <h1
            class="my-4 text-center text-2xl font-bold dark:bg-black dark:text-white"
        >
            Stats for {{ $selectedMonth }} {{ $currentYear }}
        </h1>

        <div class="mx-auto mb-4 flex items-center justify-center gap-3">
            <x-forms.form-base
                :action="''"
                :method="'GET'"
                :class="'flex items-center gap-2'"
                @submit.prevent="handleFormSubmit"
            >
                <select
                    name="month"
                    class="dark:bg-gray rounded bg-gray-200 px-2 py-1"
                    x-model.number="newMonth"
                >
                    @foreach ($months as $month)
                        <option
                            value="{{ array_search($month, $months) + 1 }}"
                        >
                            {{ $month }}
                        </option>
                    @endforeach
                </select>

                <select
                    name="year"
                    class="dark:bg-gray rounded bg-gray-200 px-2 py-1"
                    x-model.number="newYear"
                >
                    @for ($year = $currentYear; $year >= $startYear; $year--)
                        <option value="{{ $year }}">
                            {{ $year }}
                        </option>
                    @endfor
                </select>

                <button class="rounded bg-green-500 px-2 py-1 text-white">
                    Go
                </button>
            </x-forms.form-base>
        </div>

        <div class="mt-12" x-show="isLoading">
            <h1 class="text-center text-3xl">Loading...</h1>
        </div>

        {{-- Throw this if no data --}}
        <template x-if="!isLoading && data.transactionCount === 0">
            <div class="mt-12 h-full">
                <h1 class="text-center text-2xl">No data for this month</h1>
                <p class="mt-4 text-center text-xl dark:text-white">
                    Please enter a different date
                </p>
            </div>
        </template>

        <div
            class="grid h-full grid-cols-1 gap-4 bg-blue-400 p-4 transition-colors duration-300 md:grid-cols-2 xl:grid-cols-3 dark:bg-black"
            x-show="! isLoading && data.transactionCount > 0"
        >
            <x-panel class="order-1">
                <x-panel-label>Expense Breakdown</x-panel-label>
                <div id="archive-pie-chart"></div>
            </x-panel>

            <x-panel class="order-2 sm:order-2">
                <div class="flex h-full flex-col justify-around gap-4">
                    <div>
                        <h3 class="mb-3 text-lg font-semibold dark:text-white">
                            Category Totals
                        </h3>

                        <ul class="space-y-2">
                            @foreach ($expenseTotals as $expense)
                                <li
                                    class="flex items-center justify-between text-gray-700 dark:text-gray-300"
                                >
                                    <span class="font-medium">
                                        {{ $expense->category }}
                                    </span>
                                    <span
                                        class="text-base font-bold text-red-600 dark:text-red-400"
                                    >
                                        {{ '$' . $expense->total_amount }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <hr class="my-4 border-gray-200 dark:border-gray-700" />
                        <div class="space-y-2">
                            <p
                                class="flex justify-between font-bold text-gray-800 dark:text-white"
                            >
                                <span>Total Expenses:</span>
                                <span class="text-xl">
                                    {{ '$' . number_format($grandTotal, 2) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </x-panel>

            <x-panel
                class="order-4 md:col-span-2 md:row-span-2 xl:order-2 xl:col-span-1"
            >
                <x-panel-label>Transactions</x-panel-label>

                <div class="mt-8 space-y-4">
                    @foreach ($transactions as $transaction)
                        <x-entry-card-archive
                            :name="$transaction->name"
                            :amount="$transaction->amount"
                            :type="$transaction->transaction_type"
                            :category="$transaction->category"
                            :date="$transaction->created_at->toDateString()"
                            :note="$transaction->note"
                            :id="$transaction->id"
                        />
                    @endforeach

                    <div class="mt-4">{{ $transactions->links() }}</div>
                </div>
            </x-panel>

            <x-panel class="order-3 sm:col-span-2 xl:order-4">
                <x-panel-label>Expense History</x-panel-label>
                <div id="archive-area-chart"></div>
            </x-panel>
        </div>
    </section>
</x-layout>
