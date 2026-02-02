<x-layout>
    <x-slot name="heading">
        Job
    </x-slot>
    Job listing
    <div class="space-y-4">
        @foreach ($jobs as $job)
            <li>
                <a href="/jobs/{{ $job->id }}" class="block px-4 py-6 border border-gray-200 rounded-lg">
                    <div class="bold text-blue-500 text-sm">
                        {{ $job->employer?->name ?? 'Unknown Company' }}
                    </div>
                    <div>
                        <strong>{{ $job->title }}</strong> pays ${{ $job->salary }} per Year
                    </div>
                </a>
            </li>
        @endforeach

        @if ($jobs->isEmpty())
            <li>No jobs available yet.</li>
        @endif
        {{ $jobs->links() }}
    </div>
</x-layout>
