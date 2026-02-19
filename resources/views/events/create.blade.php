<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Election
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('events.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Title</label>
                        <input type="text" name="event_title" value="{{ old('event_title') }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                        @error('event_title')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Organization</label>
                        <select name="organization_id"
                                class="w-full border rounded px-3 py-2 text-sm">
                            <option value="">Select organization</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}" @selected(old('organization_id') == $org->id)>
                                    {{ $org->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('organization_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4 grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Type</label>
                            <input type="text" name="event_type" value="{{ old('event_type') }}"
                                   class="w-full border rounded px-3 py-2 text-sm">
                            @error('event_type')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Category</label>
                            <input type="text" name="event_category" value="{{ old('event_category') }}"
                                   class="w-full border rounded px-3 py-2 text-sm">
                            @error('event_category')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4 grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Start date</label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}"
                                   class="w-full border rounded px-3 py-2 text-sm">
                            @error('start_date')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">End date</label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}"
                                   class="w-full border rounded px-3 py-2 text-sm">
                            @error('end_date')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4 grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Voting starts</label>
                            <input type="datetime-local" name="voting_start_time"
                                   value="{{ old('voting_start_time') }}"
                                   class="w-full border rounded px-3 py-2 text-sm">
                            @error('voting_start_time')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Voting ends</label>
                            <input type="datetime-local" name="voting_end_time"
                                   value="{{ old('voting_end_time') }}"
                                   class="w-full border rounded px-3 py-2 text-sm">
                            @error('voting_end_time')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('events.index') }}"
                           class="px-4 py-2 text-sm border rounded mr-2">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white text-sm rounded">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
