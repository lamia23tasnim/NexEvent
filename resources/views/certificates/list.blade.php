<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900">Certificates - {{ $event->title }}</h2>
                <p class="text-sm text-gray-600 mt-1">Total Issued: {{ $certificates->total() }}</p>
            </div>
            <a href="{{ route('events.show', $event) }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">← Back to Event</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if($certificates->count() > 0)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <!-- Stats Header -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6 border-b border-gray-200 bg-gray-50">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Total Certificates</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1">{{ $certificates->total() }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Check-in Rate</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-1">
                                @php
                                    $event->load('registrations', 'checkins');
                                    $registered = $event->registrations->where('status', 'confirmed')->count();
                                    $checkedIn = $event->checkins->count();
                                    $rate = $registered > 0 ? round(($checkedIn / $registered) * 100, 1) : 0;
                                @endphp
                                {{ $rate }}%
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Certificate Completion</p>
                            <p class="text-3xl font-bold text-yellow-600 mt-1">
                                @php
                                    $completionRate = $checkedIn > 0 ? round(($certificates->total() / $checkedIn) * 100, 1) : 0;
                                @endphp
                                {{ $completionRate }}%
                            </p>
                        </div>
                    </div>

                    <!-- Eligible checked-in attendees without certificates -->
                    @if(!empty($eligibleAttendees) && $eligibleAttendees->count() > 0)
                        <div class="p-6 border-b border-gray-200 bg-white">
                            <h4 class="text-sm font-semibold text-gray-900 mb-4">Generate Certificates</h4>
                            <div class="overflow-x-auto">
                                <table class="w-full mb-4">
                                    <thead class="bg-gray-50 border-b border-gray-200">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Attendee</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Email</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($eligibleAttendees as $att)
                                            <tr>
                                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $att->name }}</td>
                                                <td class="px-6 py-4 text-sm text-gray-600">{{ $att->email }}</td>
                                                <td class="px-6 py-4">
                                                    <form method="POST" action="{{ route('certificates.generateForUser', [$event, $att->id]) }}">
                                                        @csrf
                                                        <button type="submit" class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded text-sm">Generate</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Certificates Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Attendee</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Certificate #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Issued Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($certificates as $cert)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <img src="{{ $cert->user->profile_photo_url }}" alt="{{ $cert->user->name }}" class="h-10 w-10 rounded-full object-cover mr-3">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">{{ $cert->user->name }}</p>
                                                    <p class="text-xs text-gray-500">{{ $cert->user->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <code class="text-sm bg-gray-100 px-2 py-1 rounded">{{ $cert->certificate_number }}</code>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            {{ $cert->issued_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">
                                                ✓ Issued
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="{{ route('certificates.show', $cert) }}" class="text-indigo-600 hover:text-indigo-700">View</a>
                                            <a href="{{ route('certificates.download', $cert) }}" class="text-green-600 hover:text-green-700">Download</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $certificates->links() }}
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">No Certificates Yet</h3>
                    <p class="text-gray-600 mb-6">Certificates will appear here once attendees check in and generate them.</p>
                    <a href="{{ route('events.show', $event) }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition">
                        Go to Event
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
