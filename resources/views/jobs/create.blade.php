<x-layout>
    <x-slot name="heading">
        Create Job
    </x-slot>

    <form method="POST" action="/jobs" class="max-w-2xl">
        @csrf

        <div class="space-y-8">

            <!-- Job Title -->
            <div>
                <x-form-label for="title">Job Title</x-form-label>
                <x-form-input id="title" name="title" placeholder="CEO" required />
                <x-form-error name="title" />
            </div>

            <!-- Salary -->
            <div>
                <x-form-label for="salary">Salary</x-form-label>
                <x-form-input id="salary" name="salary" type="number" placeholder="50000" required />
                <x-form-error name="salary" />
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4 items-center">
                <a href="/jobs" class="text-sm font-semibold text-gray-900">Cancel</a>
                <x-form-button>
                    Save
                </x-form-button>
            </div>

        </div>
    </form>
</x-layout>
