<x-layout>
    <!-- prettier-ignore-start -->
    <x-slot:title>Edit Transaction</x-slot>
    <!-- prettier-ignore-end -->

    <div
        class="flex justify-between bg-blue-400 p-4 dark:bg-black dark:text-white"
    >
        <a href="/">Return to Dashboard</a>
        <x-dark-mode-button />
    </div>

    <div
        class="flex min-h-[calc(100vh-56px)] items-center justify-center bg-blue-400 px-4 dark:bg-black"
    >
        <div
            class="dark:bg-gray mx-auto w-full max-w-xl rounded-2xl bg-white p-6 shadow-lg dark:text-white"
        >
            <h1 class="mb-4 text-center text-2xl">Login</h1>
            <x-forms.form-base
                :action="route('transaction.update', $transaction->id)"
                :method="'POST'"
                :class="'flex flex-col gap-4'"
            >
                @method("PUT")
                <x-transaction-form :transaction="$transaction" />
            </x-forms.form-base>
        </div>
    </div>
</x-layout>
