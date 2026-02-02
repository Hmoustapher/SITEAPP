<x-layout>
    <x-slot name="heading">
        Login Successful
    </x-slot>

    <div class="max-w-2xl mx-auto text-center py-12">
        <div class="mb-8">
            <svg class="mx-auto h-16 w-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <h2 class="text-3xl font-bold text-gray-900 mb-4">Successful Login</h2>
        <p class="text-lg text-gray-600 mb-8">You are now signed in to your account.</p>

        <div class="flex gap-4 justify-center">
            <a href="/jobs"
                class="rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                Continue to Jobs
            </a>
            <a href="/"
                class="rounded-md bg-white px-6 py-3 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Go to Home
            </a>
        </div>
    </div>
</x-layout>
