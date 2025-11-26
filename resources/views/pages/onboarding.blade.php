<x-layout>
    <!-- prettier-ignore-start -->
    <x-slot:title>Onboarding</x-slot>
    <!-- prettier-ignore-end -->

    <div
        class="flex justify-end bg-blue-400 px-2 py-4 dark:bg-black dark:text-white"
    >
        <x-dark-mode-button />
    </div>

    <div
        class="flex min-h-[calc(100vh-56px)] items-center justify-center bg-blue-400 px-4 dark:bg-black"
    >
        <div
            class="dark:bg-gray mx-auto w-full max-w-sm rounded-2xl bg-white p-6 shadow-lg dark:text-white"
        >
            <h1 class="mb-4 text-center text-2xl">Onboarding</h1>

            <x-forms.form-base
                :method="'POST'"
                :action="'/onboarding'"
                class="flex flex-col gap-4"
            >
                @csrf

                <label for="currency" class="text-bold -mb-2 text-sm">
                    Select your currency
                </label>
                <x-forms.select-field
                    :id="'currency'"
                    :model="'currency'"
                    :class="'dark:bg-gray block rounded-xl border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500'"
                    required
                >
                    <option value="" selected disabled>
                        Choose a currency
                    </option>
                    <option value="PHP">Philippine Peso</option>
                    <option value="USD">US Dollar</option>
                    <option value="CAD">Canadian Dollar</option>
                    <option value="EUR">Euro</option>
                    <option value="JPY">Japanese Yen</option>
                </x-forms.select-field>

                <x-forms.input-field
                    :type="'number'"
                    :name="'limit'"
                    :label="'Set your budget limit'"
                    :placeholder="'Limit'"
                />

                <button class="w-full rounded bg-blue-600 py-2 text-white">
                    Confirm
                </button>
            </x-forms.form-base>
        </div>
    </div>
    {{-- <div class="bg-blue-400 px-2 py-4 dark:bg-black dark:text-white"></div> --}}
</x-layout>
