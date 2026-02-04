<x-layout>
    <x-slot:heading>
        Edit Job {{ $job->title }}
    </x-slot:heading>

    <form method="POST" action="/jobs/{{ $job->id }}" class="max-w-2xl mx-auto">
        @csrf
        @method('PATCH')

        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <!-- Company -->
                    <div class="sm:col-span-4">
                        <label for="employer_id" class="block text-sm/6 font-medium text-gray-900">Company</label>
                        <div class="mt-2">
                            <select id="employer_id" name="employer_id" required
                                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                                @forelse ($employers as $employer)
                                    <option value="{{ $employer->id }}"
                                        {{ $job->employer_id == $employer->id ? 'selected' : '' }}>{{ $employer->name }}
                                    </option>
                                @empty
                                    <option value="">No companies available</option>
                                @endforelse
                            </select>
                        </div>
                        @error('employer_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Job Title -->
                    <div class="sm:col-span-4">
                        <label for="title" class="block text-sm/6 font-medium text-gray-900">Job Title</label>
                        <div class="mt-2">
                            <input id="title" type="text" name="title" placeholder="e.g. Software Engineer"
                                value="{{ old('title', $job->title) }}" required
                                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                        </div>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Salary -->
                    <div class="sm:col-span-4">
                        <label for="salary" class="block text-sm/6 font-medium text-gray-900">Salary (Yearly)</label>
                        <div class="mt-2">
                            <input id="salary" type="number" step="1000" name="salary" placeholder="e.g. 120000"
                                value="{{ old('salary', $job->salary) }}" required
                                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                        </div>
                        @error('salary')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <!-- Action buttons (all in same row) -->
        <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
            <!-- Left side: Delete -->
            <form method="POST" action="/jobs/{{ $job->id }}"
                onsubmit="return confirm('Delete this job listing? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                    Delete Job
                </button>
            </form>

            <!-- Right side: Update + Cancel -->
            <div class="flex gap-4">
                <button type="submit"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    Update
                </button>

                <a href="{{ url()->previous() ?? '/jobs' }}"
                    class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </div>
    </form>

</x-layout>
