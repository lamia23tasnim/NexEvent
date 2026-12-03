<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-900">Manage Speakers</h2>
            <a href="{{ route('speakers.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Speaker
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($speakers->count())
                <!-- Speakers Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($speakers as $speaker)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                            <!-- Photo -->
                            <div class="h-48 bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center overflow-hidden">
                                @if($speaker->photo_url)
                                    <img src="{{ $speaker->photo_url }}" alt="{{ $speaker->name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-800 mb-1">{{ $speaker->name }}</h3>
                                
                                @if($speaker->title)
                                    <p class="text-sm text-indigo-600 font-medium mb-1">{{ $speaker->title }}</p>
                                @endif

                                @if($speaker->company)
                                    <p class="text-sm text-gray-600 mb-3">{{ $speaker->company }}</p>
                                @endif

                                @if($speaker->bio)
                                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $speaker->bio }}</p>
                                @endif

                                <!-- Actions -->
                                <div class="flex gap-2 pt-4 border-t">
                                    <a href="{{ route('speakers.edit', $speaker) }}" class="flex-1 text-center bg-blue-50 hover:bg-blue-100 text-blue-600 px-3 py-2 rounded transition text-sm font-medium">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('speakers.destroy', $speaker) }}" class="flex-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full text-center bg-red-50 hover:bg-red-100 text-red-600 px-3 py-2 rounded transition text-sm font-medium" onclick="return confirm('Delete speaker?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $speakers->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">No Speakers Yet</h3>
                    <p class="text-gray-600 mb-6">Create your first speaker profile to get started</p>
                    <a href="{{ route('speakers.create') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition">
                        Create Speaker
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
