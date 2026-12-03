<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">Organizer Workspace</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl space-y-8 px-4 sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="rounded-3xl border border-emerald-100 bg-white p-8 shadow-xl">
                <h3 class="text-2xl font-semibold text-emerald-600">Plan and orchestrate</h3>
                <p class="mt-3 text-base text-gray-600">Welcome to your planning hub. Create new experiences, monitor pipeline progress, and coordinate vendors from one place.</p>

                <ul class="mt-6 space-y-3 text-sm text-gray-600">
                    <li class="flex items-start gap-2"><span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>Launch events with detailed schedules, speaker profiles, and resource uploads.</li>
                    <li class="flex items-start gap-2"><span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>Track registrations in real time and export attendee manifests for on-site check-ins.</li>
                    <li class="flex items-start gap-2"><span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>Collaborate with your team through shared tasks, reminders, and vendor handoffs.</li>
                </ul>
            </div>

            <!-- Quick Actions Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Create Event Card -->
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-indigo-600">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-gray-800">Events</h4>
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Create and manage your events, sessions, and registrations</p>
                    <div class="space-y-2">
                        <a href="{{ route('events.create') }}" class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded transition font-medium">
                            Create New Event
                        </a>
                        <a href="{{ route('events.index') }}" class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded transition">
                            View All Events
                        </a>
                    </div>
                </div>

                <!-- Speakers Card -->
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-purple-600">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-gray-800">Speakers</h4>
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Add and manage your speaker profiles</p>
                    <div class="space-y-2">
                        <a href="{{ route('speakers.create') }}" class="block w-full text-center bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded transition font-medium">
                            Add Speaker
                        </a>
                        <a href="{{ route('speakers.index') }}" class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded transition">
                            View All Speakers
                        </a>
                    </div>
                </div>

                <!-- Analytics Card -->
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-emerald-600">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-gray-800">Analytics</h4>
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Track your event metrics and registrations</p>
                    <div class="space-y-2">
                        <a href="{{ route('analytics.dashboard') }}" class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded transition font-medium">
                            View Analytics
                        </a>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="bg-blue-50 rounded-lg p-8 border border-blue-200">
                <h3 class="text-lg font-semibold text-blue-900 mb-6">Available Features</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-blue-900 mb-3">Event Management</h4>
                        <ul class="space-y-2 text-sm text-blue-800">
                            <li class="flex items-center gap-2">
                                <span class="text-blue-600">✓</span>
                                Create and publish events
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-600">✓</span>
                                Set visibility (public/private/invite-only)
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-600">✓</span>
                                Manage event sessions and schedule
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-600">✓</span>
                                Upload event resources and materials
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-blue-900 mb-3">Attendee Management</h4>
                        <ul class="space-y-2 text-sm text-blue-800">
                            <li class="flex items-center gap-2">
                                <span class="text-blue-600">✓</span>
                                Track registrations
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-600">✓</span>
                                Check-in attendees
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-600">✓</span>
                                Export attendee lists
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-600">✓</span>
                                Send announcements
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

