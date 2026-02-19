<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Candidates
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-4">
                <div class="flex justify-between mb-4">
                    <h3 class="text-lg font-semibold">Candidate List</h3>
                    <a href="{{ route('candidates.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white text-sm rounded">
                        New Candidate
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-4 text-green-700 bg-green-100 px-3 py-2 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="min-w-full text-sm">
                    <thead class="border-b">
                        <tr>
                            <th class="text-left py-2">Name</th>
                            <th class="text-left py-2">Position</th>
                            <th class="text-left py-2">Event</th>
                            <th class="text-left py-2">Partylist</th>
                            <th class="text-left py-2">Status</th>
                            <th class="text-right py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($candidates as $candidate)
                        <tr class="border-b">
                            <td class="py-2">{{ $candidate->candidate_name }}</td>
                            <td class="py-2">{{ $candidate->position?->position_name }}</td>
                            <td class="py-2">{{ $candidate->event?->event_title }}</td>
                            <td class="py-2">{{ $candidate->candidate_partylist }}</td>
                            <td class="py-2">
                                <span class="px-2 py-1 text-xs rounded bg-gray-100">
                                    {{ $candidate->candidate_status }}
                                </span>
                            </td>
                            <td class="py-2 text-right text-xs">
                                <a href="{{ route('candidates.show', $candidate) }}" class="text-blue-600 mr-2">View</a>
                                <a href="{{ route('candidates.edit', $candidate) }}" class="text-yellow-600 mr-2">Edit</a>
                                <form action="{{ route('candidates.destroy', $candidate) }}"
                                      method="POST" class="inline"
                                      onsubmit="return confirm('Delete this candidate?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-gray-500">
                                No candidates yet.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $candidates->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
