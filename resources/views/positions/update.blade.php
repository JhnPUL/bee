<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Position
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('positions.update', $position) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Event</label>
                        <select name="event_id" class="w-full border rounded px-3 py-2 text-sm">
                            @foreach($events as $event)
                                <option value="{{ $event->event_id }}"
                                    @selected(old('event_id', $position->event_id) == $event->event_id)>
                                    {{ $event->event_title }}
                                </option>
                            @endforeach
                        </select>
                        @error('event_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Position name</label>
                        <input type="text" name="position_name"
                               value="{{ old('position_name', $position->position_name) }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                        @error('position_name')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Description</label>
                        <textarea name="position_description"
                                  class="w-full border rounded px-3 py-2 text-sm"
                                  rows="2">{{ old('position_description', $position->position_description) }}</textarea>
                        @error('position_description')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4 grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Max vote allowed</label>
                            <input type="number" name="max_vote_allowed" min="1"
                                   value="{{ old('max_vote_allowed', $position->max_vote_allowed) }}"
                                   class="w-full border rounded px-3 py-2 text-sm">
                            @error('max_vote_allowed')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Display order</label>
                            <input type="number" name="display_order" min="0"
                                   value="{{ old('display_order', $position->display_order) }}"
                                   class="w-full border rounded px-3 py-2 text-sm">
                            @error('display_order')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Active</label>
                        <select name="is_active" class="w-full border rounded px-3 py-2 text-sm">
                            <option value="1" @selected(old('is_active', $position->is_active) == 1)>Yes</option>
                            <option value="0" @selected(old('is_active', $position->is_active) == 0)>No</option>
                        </select>
                        @error('is_active')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('positions.index') }}"
                           class="px-4 py-2 text-sm border rounded mr-2">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white text-sm rounded">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
