<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\EventCheckin;

class TestCertificateSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'attendee')->first() ?? User::where('email', '!=', null)->first();
        if (!$user) {
            $this->command->info('No user found');
            return;
        }

        $event = Event::where('status', 'published')->first();
        if (!$event) {
            $this->command->info('No event found');
            return;
        }

        // Register user if not already registered
        $reg = EventRegistration::where('event_id', $event->id)
            ->where('attendee_id', $user->id)
            ->first();

        if (!$reg) {
            $reg = EventRegistration::create([
                'event_id' => $event->id,
                'attendee_id' => $user->id,
                'status' => 'confirmed',
            ]);
            $this->command->info("Registered user {$user->id} to event {$event->id}");
        } else {
            $this->command->info("User {$user->id} already registered for event {$event->id}");
        }

        // Check in user if not already checked in
        $checkin = EventCheckin::where('event_id', $event->id)
            ->where('attendee_id', $user->id)
            ->first();

        if (!$checkin) {
            $checkin = EventCheckin::create([
                'event_id' => $event->id,
                'attendee_id' => $user->id,
                'checked_in_at' => now(),
            ]);
            $this->command->info("Checked in user {$user->id} to event {$event->id}");
        } else {
            $this->command->info("User {$user->id} already checked in for event {$event->id}");
        }

        $this->command->info("Certificate generation ready for user {$user->id}. Visit /events/{$event->id} and click 'Get Certificate'");
    }
}
