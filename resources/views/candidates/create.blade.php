<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Candidate
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('candidates.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Student (user)</label>
                        <select name="user_id" class="w-full border rounded px-3 py-2 text-sm">
                            <option value="">Select student</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                    {{ $user->studentProfile->student_number ?? '' }} - {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Event</label>
                        <select name="event_id" class="w-full border rounded px-3 py-2 text-sm">
                            <option value="">Select event</option>
                            @foreach($events as $event)
                                <option value="{{ $event->event_id }}" @selected(old('event_id') == $event->event_id)>
                                    {{ $event->event_title }}
                                </option>
                            @endforeach
                        </select>
                        @error('event_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Position</label>
                        <select name="position_id" class="w-full border rounded px-3 py-2 text-sm">
                            <option value="">Select position</option>
                            @foreach($positions as $position)
                                <option value="{{ $position->position_id }}" @selected(old('position_id') == $position->position_id)>
                                    {{ $position->position_name }} ({{ $position->event?->event_title }})
                                </option>
                            @endforeach
                        </select>
                        @error('position_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Candidate name</label>
                        <input type="text" name="candidate_name"
                               value="{{ old('candidate_name') }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                        @error('candidate_name')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Partylist (optional)</label>
                        <input type="text" name="candidate_partylist"
                               value="{{ old('candidate_partylist') }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                        @error('candidate_partylist')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Biography</label>
                        <textarea name="candidate_biography"
                                  class="w-full border rounded px-3 py-2 text-sm"
                                  rows="3">{{ old('candidate_biography') }}</textarea>
                        @error('candidate_biography')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Platform</label>
                        <textarea name="candidate_platform"
                                  class="w-full border rounded px-3 py-2 text-sm"
                                  rows="3">{{ old('candidate_platform') }}</textarea>
                        @error('candidate_platform')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Photo (optional)</label>
                        <input type="file" name="candidate_photo"
                               class="w-full border rounded px-3 py-2 text-sm">
                        @error('candidate_photo')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('candidates.index') }}"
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
