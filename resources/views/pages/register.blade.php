<x-layout>
    <!-- prettier-ignore-start -->
    <x-slot:title>Register</x-slot>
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
            <h1 class="mb-4 text-center text-2xl">Register</h1>

            <x-forms.form-base
                :method="'POST'"
                :action="'/register'"
                class="flex flex-col gap-4"
            >
                @csrf

                <x-forms.input-field
                    type="text"
                    name="name"
                    label="Name"
                    placeholder="Enter your name"
                />

                <x-forms.input-field
                    type="email"
                    name="email"
                    label="Email"
                    placeholder="Enter your email"
                />

                <x-forms.input-field
                    type="password"
                    name="password"
                    label="Password"
                    placeholder="Enter your password"
                />
                <x-forms.input-field
                    type="password"
                    name="confirm-password"
                    label="Confirm Password"
                    placeholder="Confirm password"
                />

                <button class="w-full rounded bg-blue-600 py-2 text-white">
                    Register
                </button>

                <a
                    href="/login"
                    class="text-center text-xs underline transition-colors duration-300 hover:text-blue-500 dark:text-white"
                >
                    Already have an account? Log in here
                </a>
            </x-forms.form-base>
        </div>
    </div>
    <div class="bg-blue-400 px-2 py-4 dark:bg-black dark:text-white"></div>
</x-layout>
