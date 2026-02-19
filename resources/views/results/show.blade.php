<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Results – {{ $event->event_title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @foreach($positions as $position)
                    <div class="mb-6 border-b pb-4">
                        <h3 class="font-semibold text-sm mb-2">
                            {{ $position->position_name }}
                        </h3>

                        <table class="min-w-full text-sm">
                            <thead class="border-b">
                                <tr>
                                    <th class="text-left py-1">Candidate</th>
                                    <th class="text-left py-1">Partylist</th>
                                    <th class="text-right py-1">Votes</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($position->candidates->sortByDesc('vote_count') as $candidate)
                                <tr class="border-b">
                                    <td class="py-1">{{ $candidate->candidate_name }}</td>
                                    <td class="py-1">{{ $candidate->candidate_partylist }}</td>
                                    <td class="py-1 text-right">{{ $candidate->vote_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-2 text-center text-gray-500 text-xs">
                                        No candidates for this position.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
