<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use App\Models\EventRegistration;
use App\Models\EventCheckin;
use App\Models\Certificate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizerGenerateCertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_generate_certificate_for_checked_in_attendee()
    {
        $organizer = User::factory()->organizer()->create();
        $attendee = User::factory()->create();
        $event = Event::factory()->create(['organizer_id' => $organizer->id]);

        // Register the attendee
        EventRegistration::create(['event_id' => $event->id, 'attendee_id' => $attendee->id, 'status' => 'confirmed', 'registered_at' => now()]);

        // Simulate check-in
        EventCheckin::create(['event_id' => $event->id, 'attendee_id' => $attendee->id, 'checked_in_by' => $organizer->id, 'checked_in_at' => now(), 'check_in_method' => 'manual']);

        // Organizer views certificates list -- should see the attendee as eligible
        $resp = $this->actingAs($organizer)->get(route('certificates.list', $event));
        $resp->assertStatus(200);
        $resp->assertSeeText('Generate Certificates');
        $resp->assertSeeText($attendee->name);

        // Organizer generates certificate for the attendee
        $resp = $this->actingAs($organizer)->post(route('certificates.generateForUser', [$event, $attendee->id]));
        $resp->assertRedirect();

        $this->assertDatabaseHas('certificates', [
            'event_id' => $event->id,
            'user_id' => $attendee->id,
        ]);
    }
}
