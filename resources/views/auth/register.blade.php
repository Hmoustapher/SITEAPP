<x-layout>
    <x-slot name="heading">
        Register
    </x-slot>

    <form method="POST" action="/register" class="max-w-2xl">
        @csrf

        <div class="space-y-8">

            <!-- First Name -->
            <div>
                <x-form-label for="first_name">First Name</x-form-label>
                <x-form-input id="first_name" name="first_name" required />
                <x-form-error name="first_name" />
            </div>

            <!-- Last Name -->
            <div>
                <x-form-label for="last_name">Last Name</x-form-label>
                <x-form-input id="last_name" name="last_name" required />
                <x-form-error name="last_name" />
            </div>

            <!-- Email -->
            <div>
                <x-form-label for="email">Email</x-form-label>
                <x-form-input id="email" name="email" type="email" required />
                <x-form-error name="email" />
            </div>

            <!-- Password -->
            <div>
                <x-form-label for="password">Password</x-form-label>
                <x-form-input id="password" name="password" type="password" required />
                <x-form-error name="password" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-form-label for="password_confirmation">Confirm Password</x-form-label>
                <x-form-input id="password_confirmation" name="password_confirmation" type="password" required />
                <x-form-error name="password_confirmation" />
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4 items-center">
                <a href="/" class="text-sm font-semibold text-gray-900">Cancel</a>
                <x-form-button>
                    Register
                </x-form-button>
            </div>

        </div>
    </form>
</x-layout>
