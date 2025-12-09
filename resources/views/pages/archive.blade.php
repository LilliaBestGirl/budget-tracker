<x-layout>
    <!-- prettier-ignore-start -->
    <x-slot:title>Archive</x-slot>
    <!-- prettier-ignore-end -->

    <section
        class="flex min-h-screen flex-col bg-blue-400 text-gray-800 dark:bg-black dark:text-white"
    >
        <x-navbar />

        @php
            $currentYear = date("Y");
            $startYear = 2020;
            $selectedYear = request("year", $currentYear);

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
            $currentMonth = date("F");
            $selectedMonth = request("month", $months[date("n") - 2]);
        @endphp

        <h1
            class="my-4 text-center text-2xl font-bold dark:bg-black dark:text-white"
        >
            Stats for {{ $selectedMonth }} {{ $selectedYear }}
        </h1>

        <div class="mx-auto mb-4 flex items-center justify-center gap-3">
            <form action="" method="GET" class="flex items-center gap-2">
                <select
                    name="month"
                    class="dark:bg-gray rounded bg-gray-200 px-2 py-1"
                >
                    @foreach ($months as $month)
                        <option
                            value="{{ $month }}"
                            {{ $month == $selectedMonth ? "selected" : "" }}
                        >
                            {{ $month }}
                        </option>
                    @endforeach
                </select>

                <select
                    name="year"
                    class="dark:bg-gray rounded bg-gray-200 px-2 py-1"
                >
                    {{-- Loop from the current year down to the start year --}}
                    @for ($year = $currentYear; $year >= $startYear; $year--)
                        <option
                            value="{{ $year }}"
                            {{ $year == $selectedYear ? "selected" : "" }}
                        >
                            {{ $year }}
                        </option>
                    @endfor
                </select>

                <button class="rounded bg-blue-500 px-2 py-1 text-white">
                    Go
                </button>
            </form>
        </div>
        {{-- Add once backend is set up --}}
        {{-- Throw this if no data --}}
        {{--
            <div class="mt-12">
            <h1 class="text-center text-2xl">No data for this month</h1>
            <p class="mt-4 text-center text-xl">
            Please enter a different date
            </p>
            </div>
        --}}

        {{-- Throw this if there is data --}}
        <div
            class="grid h-full grid-cols-1 gap-4 bg-blue-400 p-4 transition-colors duration-300 md:grid-cols-3 dark:bg-black"
        >
            <x-panel class="order-1">
                <x-panel-label>Expense Breakdown</x-panel-label>
                <div id="pie-chart"></div>
            </x-panel>

            <x-panel class="order-2 sm:order-2">
                <div class="mt-4 flex flex-col justify-around gap-4">
                    <h3 class="mb-3 text-lg font-semibold dark:text-white">
                        Category Totals
                    </h3>

                    <ul class="space-y-2">
                        <li
                            class="flex items-center justify-between text-gray-700 dark:text-gray-300"
                        >
                            <span class="font-medium">Bills</span>
                            <span
                                class="text-base font-bold text-red-600 dark:text-red-400"
                            >
                                $1000.00
                            </span>
                        </li>
                        <li
                            class="flex items-center justify-between text-gray-700 dark:text-gray-300"
                        >
                            <span class="font-medium">Groceries</span>
                            <span
                                class="text-base font-bold text-red-600 dark:text-red-400"
                            >
                                $350.00
                            </span>
                        </li>
                        <li
                            class="flex items-center justify-between text-gray-700 dark:text-gray-300"
                        >
                            <span class="font-medium">Leisure</span>
                            <span
                                class="text-base font-bold text-red-600 dark:text-red-400"
                            >
                                $85.00
                            </span>
                        </li>
                        <li
                            class="flex items-center justify-between text-gray-700 dark:text-gray-300"
                        >
                            <span class="font-medium">Furniture</span>
                            <span
                                class="text-base font-bold text-red-600 dark:text-red-400"
                            >
                                $85.00
                            </span>
                        </li>
                        <li
                            class="flex items-center justify-between text-gray-700 dark:text-gray-300"
                        >
                            <span class="font-medium">Transportation</span>
                            <span
                                class="text-base font-bold text-red-600 dark:text-red-400"
                            >
                                $85.00
                            </span>
                        </li>
                    </ul>

                    <hr class="my-4 border-gray-200 dark:border-gray-700" />

                    <div class="space-y-2">
                        <p
                            class="flex justify-between font-bold text-gray-800 dark:text-white"
                        >
                            <span>Total Expenses:</span>
                            <span class="text-xl">$1435.00</span>
                        </p>
                        <p
                            class="flex justify-between text-sm text-gray-500 dark:text-gray-400"
                        >
                            <span>Set Monthly Budget:</span>
                            <span>$2000.00</span>
                        </p>
                    </div>
                </div>
            </x-panel>

            <x-panel class="order-4 sm:order-2 md:row-span-2">
                <x-panel-label>Transactions</x-panel-label>
                <div class="mt-8 space-y-4">
                    @foreach ($transactions as $transaction)
                        <x-entry-card-archive
                            :name="$transaction->name"
                            :amount="$transaction->amount"
                            :type="$transaction->transaction_type"
                            :category="$transaction->category"
                            :date="$transaction->date"
                            :note="$transaction->note"
                            :id="$transaction->id"
                        />
                    @endforeach
                </div>
            </x-panel>

            <x-panel class="order-3 sm:order-4 sm:col-span-2">
                <x-panel-label>Expense History</x-panel-label>
                <div id="line-chart"></div>
            </x-panel>
        </div>
    </section>
</x-layout>
