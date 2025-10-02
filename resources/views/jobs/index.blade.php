<x-layout>
    <x-slot:heading>
        Jobs
    </x-slot:heading>

    <div>
        @foreach($jobs as $job)
            <a href="/jobs/{{ $job['id'] }}" class="block p-8 border-b border-gray-200">
                <div>
                    <span class="text-sm text-gray-500">{{ $job->employer->name }}</span>
                </div>
                <div>
                    <strong>{{ $job['title'] }}</strong>: Pays {{ $job['salary'] }} per year
                </div>
            </a>
        @endforeach

        <div class="mt-4"> {{ $jobs->links() }}</div>

    </div>
</x-layout>
