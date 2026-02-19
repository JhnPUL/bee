<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ballot – {{ $event->event_title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('votes.store', $event) }}">
                    @csrf

                    @foreach($positions as $position)
                        <div class="mb-6 border-b pb-4">
                            <h3 class="font-semibold text-sm mb-1">
                                {{ $position->position_name }}
                                <span class="text-xs text-gray-500">
                                    (vote up to {{ $position->max_vote_allowed }})
                                </span>
                            </h3>
                            <p class="text-xs text-gray-500 mb-2">
                                {{ $position->position_description }}
                            </p>

                            @forelse($position->candidates as $candidate)
                                <label class="flex items-center mb-1 text-sm">
                                    <input type="radio"
                                           name="position_{{ $position->position_id }}"
                                           value="{{ $candidate->candidate_id }}"
                                           class="mr-2">
                                    <span>
                                        {{ $candidate->candidate_name }}
                                        @if($candidate->candidate_partylist)
                                            <span class="text-xs text-gray-500">
                                                ({{ $candidate->candidate_partylist }})
                                            </span>
                                        @endif
                                    </span>
                                </label>
                            @empty
                                <p class="text-xs text-gray-500">No candidates for this position.</p>
                            @endforelse

                            <label class="flex items-center mt-2 text-xs text-gray-600">
                                <input type="radio"
                                       name="position_{{ $position->position_id }}"
                                       value=""
                                       class="mr-2">
                                <span>Abstain</span>
                            </label>
                        </div>
                    @endforeach

                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white text-sm rounded">
                            Submit Ballot
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
