<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Str;

class TestReminderSeeder extends Seeder
{
    public function run()
    {
        // find or create an attendee user
        $user = User::where('role', User::ROLE_ATTENDEE)->first();
        if (! $user) {
            $user = User::create([
                'name' => 'Reminder Test',
                'email' => 'reminder-test@example.com',
                'password' => bcrypt('password'),
                'role' => User::ROLE_ATTENDEE,
                'email_verified_at' => now(),
            ]);
        }

        // create an event starting in ~24 hours
        $event = Event::create([
            'title' => 'Test Reminder Event',
            'description' => 'Automatically created test event for reminders',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDay()->addHours(2),
            'location' => 'Virtual',
            'status' => 'published',
            'organizer_id' => $user->id, // use attendee as organizer if needed
        ]);

        // ensure registration exists
        $exists = EventRegistration::where('event_id', $event->id)
            ->where('attendee_id', $user->id)
            ->exists();

        if (! $exists) {
            EventRegistration::create([
                'event_id' => $event->id,
                'attendee_id' => $user->id,
                'status' => 'confirmed',
                'registered_at' => now(),
            ]);
        }

        $this->command->info('Test reminder event and registration created. User: ' . $user->email . ' Event ID: ' . $event->id);
    }
}
