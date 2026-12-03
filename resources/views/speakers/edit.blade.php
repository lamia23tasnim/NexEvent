<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900">Edit Speaker</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <form method="POST" action="{{ route('speakers.update', $speaker) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <!-- Name -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input name="name" value="{{ old('name', $speaker->name) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror" />
                        @error('name')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <!-- Title -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Job Title</label>
                        <input name="title" value="{{ old('title', $speaker->title) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('title') border-red-500 @enderror" />
                        @error('title')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <!-- Company -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Company</label>
                        <input name="company" value="{{ old('company', $speaker->company) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('company') border-red-500 @enderror" />
                        @error('company')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <!-- Bio -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                        <textarea name="bio" rows="5" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('bio') border-red-500 @enderror">{{ old('bio', $speaker->bio) }}</textarea>
                        <p class="text-sm text-gray-500 mt-1">Share a brief biography about this speaker</p>
                        @error('bio')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <!-- Photo Upload -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Photo</label>
                        <input name="photo" type="file" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('photo') border-red-500 @enderror" />
                        <p class="text-sm text-gray-500 mt-1">Upload a new speaker photo to replace the current one (max 10MB)</p>
                        @if($speaker->photo_url)
                            <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                <p class="text-sm text-gray-600 mb-2">Current photo:</p>
                                <img src="{{ $speaker->photo_url }}" alt="{{ $speaker->name }}" class="h-24 rounded">
                            </div>
                        @endif
                        @error('photo')<span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-4 pt-6 border-t">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition">
                            Update Speaker
                        </button>
                        <a href="{{ route('speakers.index') }}" class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
