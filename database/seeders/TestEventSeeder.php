<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TestEventSeeder extends Seeder
{
    public function run(): void
    {
        $e = \App\Models\Event::first();
        if (!$e) {
            $this->command->info('No events found to seed.');
            return;
        }

        $u = \App\Models\User::where('role', 'organizer')->first() ?? \App\Models\User::first();
        if (!$u) {
            $this->command->info('No users found to seed.');
            return;
        }

        // Create a resource if not exists
        if (!\App\Models\EventResource::where('event_id', $e->id)->where('title', 'Sample Resource')->exists()) {
            \App\Models\EventResource::create([
                'event_id' => $e->id,
                'user_id' => $u->id,
                'title' => 'Sample Resource',
                'description' => 'Test resource created by seeder',
                'file_path' => 'event-resources/sample.txt',
                'file_type' => 'text/plain',
                'file_size' => file_exists(storage_path('app/public/event-resources/sample.txt')) ? filesize(storage_path('app/public/event-resources/sample.txt')) : null,
                'original_filename' => 'sample.txt',
            ]);
            $this->command->info('Created sample resource.');
        } else {
            $this->command->info('Sample resource already exists.');
        }

        // Create a session
        if (!\App\Models\Session::where('event_id', $e->id)->where('title', 'Opening Session')->exists()) {
            $start = Carbon::now()->addDays(1)->setTime(9,0,0);
            $end = (clone $start)->addHour();
            $e->sessions()->create([
                'title' => 'Opening Session',
                'description' => 'Kickoff session',
                'start_time' => $start,
                'end_time' => $end,
                'location' => 'Main Hall',
            ]);
            $this->command->info('Created sample session.');
        } else {
            $this->command->info('Sample session already exists.');
        }

        // Create an announcement
        if (!\App\Models\Announcement::where('event_id', $e->id)->where('title', 'Welcome Announcement')->exists()) {
            $e->announcements()->create([
                'user_id' => $u->id,
                'title' => 'Welcome Announcement',
                'content' => 'Welcome to the event! Details to follow.',
                'is_important' => true,
            ]);
            $this->command->info('Created sample announcement.');
        } else {
            $this->command->info('Sample announcement already exists.');
        }
    }
}
