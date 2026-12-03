<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900">Organizer Analytics Dashboard</h2>
        <p class="text-sm text-gray-600 mt-1">Real-time event metrics and performance tracking</p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Key Metrics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Events -->
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Events</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalEvents }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Registrations -->
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-indigo-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Registrations</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalRegistrations }}</p>
                            <p class="text-xs text-gray-500 mt-2">Attendees registered</p>
                        </div>
                        <div class="p-3 bg-indigo-100 rounded-full">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20a9 9 0 0118 0v-2a9 9 0 00-18 0v2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Check-in Rate -->
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-emerald-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Check-in Rate</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $completionRate }}%</p>
                            <p class="text-xs text-gray-500 mt-2">{{ $totalCheckedIn }} / {{ $totalRegistrations }} attended</p>
                        </div>
                        <div class="p-3 bg-emerald-100 rounded-full">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Certificates Issued -->
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Certificates Issued</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalCertificatesIssued }}</p>
                            <p class="text-xs text-gray-500 mt-2">{{ $certificateCompletionRate }}% of attendees</p>
                        </div>
                        <div class="p-3 bg-yellow-100 rounded-full">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7 12a5 5 0 1110 0 5 5 0 01-10 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Overall Performance -->
                <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Event Performance Overview</h3>
                    
                    @if($eventAnalytics->count() > 0)
                        <div class="space-y-4">
                            @foreach($eventAnalytics as $analytics)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h4 class="text-sm font-semibold text-gray-900">{{ $analytics['event']->title }}</h4>
                                            <p class="text-xs text-gray-500 mt-1">{{ $analytics['event']->start_date->format('M d, Y H:i') }}</p>
                                        </div>
                                        <a href="{{ route('events.show', $analytics['event']) }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">View</a>
                                    </div>

                                    <div class="grid grid-cols-4 gap-4 mt-3">
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">Registered</p>
                                            <p class="text-lg font-bold text-gray-900">{{ $analytics['registered'] }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">Checked In</p>
                                            <p class="text-lg font-bold text-emerald-600">{{ $analytics['checked_in'] }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">Check-in Rate</p>
                                            <p class="text-lg font-bold text-blue-600">{{ $analytics['check_in_rate'] }}%</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">Certificates</p>
                                            <p class="text-lg font-bold text-yellow-600">{{ $analytics['certificates_issued'] }}</p>
                                        </div>
                                    </div>

                                    <!-- Progress bars -->
                                    <div class="mt-3 space-y-2">
                                        <div>
                                            <p class="text-xs text-gray-600 mb-1">Check-in Progress</p>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ $analytics['check_in_rate'] }}%"></div>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-600 mb-1">Certificate Distribution</p>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-yellow-600 h-2 rounded-full" style="width: {{ $analytics['certificate_rate'] }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No events yet. <a href="{{ route('events.create') }}" class="text-indigo-600 hover:underline">Create your first event</a></p>
                    @endif
                </div>

                <!-- Upcoming Events Sidebar -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Upcoming Events</h3>

                    @if($upcomingEvents->count() > 0)
                        <div class="space-y-3">
                            @foreach($upcomingEvents as $event)
                                <div class="border-l-4 border-indigo-600 p-3 bg-indigo-50 rounded">
                                    <p class="text-sm font-semibold text-gray-900">{{ $event->title }}</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $event->start_date->diffForHumans() }}</p>
                                    <a href="{{ route('events.show', $event) }}" class="text-indigo-600 text-xs font-medium mt-2 inline-block hover:underline">View Details →</a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-sm text-center py-8">No upcoming events</p>
                    @endif
                </div>
            </div>

            <!-- Recent Check-ins -->
            @if(count($recentCheckins) > 0)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Recent Check-ins</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b border-gray-200">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Attendee</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Event</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Checked In At</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentCheckins as $checkin)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4">
                                            <span class="text-gray-900 font-medium">{{ $checkin['attendee']['name'] ?? 'Unknown' }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-gray-600">{{ $checkin['event']['title'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-4 text-gray-600">{{ \Carbon\Carbon::parse($checkin['checked_in_at'])->format('M d, H:i') }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-semibold">✓ Checked In</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Auto-refresh script for real-time updates -->
    <script>
        // Optionally auto-refresh every 30 seconds for real-time updates
        // Uncomment to enable:
        // setTimeout(() => location.reload(), 30000);
    </script>
</x-app-layout>
