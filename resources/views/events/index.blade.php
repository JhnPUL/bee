<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Elections
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-4">
                <div class="flex justify-between mb-4">
                    <h3 class="text-lg font-semibold">Election Events</h3>
                    <a href="{{ route('events.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white text-sm rounded">
                        New Election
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
                            <th class="text-left py-2">Title</th>
                            <th class="text-left py-2">Organization</th>
                            <th class="text-left py-2">Status</th>
                            <th class="text-left py-2">Voting Period</th>
                            <th class="text-right py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($events as $event)
                        <tr class="border-b">
                            <td class="py-2">{{ $event->event_title }}</td>
                            <td class="py-2">{{ $event->organization?->name }}</td>
                            <td class="py-2">
                                <span class="px-2 py-1 text-xs rounded bg-gray-100">
                                    {{ $event->event_status }}
                                </span>
                            </td>
                            <td class="py-2 text-xs">
                                {{ $event->voting_start_time }} – {{ $event->voting_end_time }}
                            </td>
                            <td class="py-2 text-right text-xs">
                                <a href="{{ route('events.show', $event) }}" class="text-blue-600 mr-2">View</a>
                                <a href="{{ route('events.edit', $event) }}" class="text-yellow-600 mr-2">Edit</a>
                                <form action="{{ route('events.destroy', $event) }}"
                                      method="POST" class="inline"
                                      onsubmit="return confirm('Delete this event?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">
                                No election events yet.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $events->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
