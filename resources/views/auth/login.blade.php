<x-layout>
    <x-slot name="heading">
        Log In
    </x-slot>

    <form method="POST" action="/login" class="max-w-2xl">
        @csrf

        <div class="space-y-8">

            <!-- Email -->
            <div class="space-y-8">

                <div>
                    <x-form-label for="email">Email</x-form-label>
                    <x-form-input id="email" name="email" type="email" :value="old('email')" required />
                    <x-form-error name="email" />
                </div>

                <!-- Password -->
                <div class="space-y-8">

                    <div>
                        <x-form-label for="password">Password</x-form-label>
                        <x-form-input id="password" name="password" type="password" />
                        <x-form-error name="password" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-4 items-center">
                        <a href="/" class="text-sm font-semibold text-gray-900">Cancel</a>
                        <x-form-button>
                            Log In
                        </x-form-button>
                    </div>

                </div>
    </form>
</x-layout>
