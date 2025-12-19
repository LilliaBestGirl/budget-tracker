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
                    <x-transaction-form />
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
                            {{ $username ?? "User" }}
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
                                    {{ $incomeTotal }}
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
                                    {{ $expenseTotal }}
                                </p>
                            </div>
                            <div
                                class="mt-2 flex items-center justify-between border-t border-gray-300/30 pt-3 dark:border-gray-600/30"
                            >
                                <p
                                    class="{{ $netFlow >= 0 ? "text-green-600" : "text-red-600" }} text-sm"
                                >
                                    Monthly Net Flow
                                </p>
                                <p
                                    class="truncate text-lg font-semibold text-blue-800 dark:text-blue-100"
                                >
                                    {{ $netFlow }}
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
                                    href="{{ "/preferences/" . auth()->user()->preferences->id }}"
                                    class="text-gray-500 transition-colors hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-400"
                                >
                                    <x-icons.edit-button />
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
                                    {{ $userCurrency }}
                                </span>
                            </p>
                            <p>
                                Spending limit:
                                <span
                                    class="font-medium text-gray-900 dark:text-white"
                                >
                                    {{ $userSpendingLimit }}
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
                    @if ($transactions->count() == 0)
                        <p class="text-center dark:text-white">
                            No transactions made for this month
                        </p>
                    @endif

                    @foreach ($transactions as $transaction)
                        <x-entry-card
                            :name="$transaction->name"
                            :amount="$transaction->display_amount"
                            :type="$transaction->transaction_type"
                            :category="$transaction->category"
                            :date="$transaction->created_at->toDateString()"
                            :note="$transaction->note"
                            :symbol="$userCurrencySymbol"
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
