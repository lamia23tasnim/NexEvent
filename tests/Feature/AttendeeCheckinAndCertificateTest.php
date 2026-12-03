<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use App\Models\EventRegistration;
use App\Models\EventCheckin;
use App\Models\Certificate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendeeCheckinAndCertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendee_can_self_checkin_and_generate_and_view_certificate()
    {
        $organizer = User::factory()->organizer()->create();
        $attendee = User::factory()->create();
        $event = Event::factory()->create(['organizer_id' => $organizer->id]);

        // Register the attendee
        $this->actingAs($attendee)
            ->post(route('registrations.store', $event));

        $registration = EventRegistration::first();
        $this->assertNotNull($registration);

        // The event show should NOT present a Check In (Self) button for attendees
        $resp = $this->actingAs($attendee)->get(route('events.show', $event));
        $resp->assertDontSeeText('Check In (Self)');

        // Attempt to generate certificate before checking in should fail
        $resp = $this->actingAs($attendee)->post(route('certificates.generate', $event));
        $resp->assertSessionHas('error');

        // Perform self check-in via backend (route exists but no button)
        $resp = $this->actingAs($attendee)->post(route('checkin.self', $event));
        $resp->assertSessionHas('success');

        // After check-in the event page should show Attendee Actions with Get Certificate
        $resp = $this->actingAs($attendee)->get(route('events.show', $event));
        $resp->assertSeeText('Attendee Actions');
        $resp->assertSeeText('Get Certificate');

        $this->assertDatabaseHas('event_checkins', [
            'event_id' => $event->id,
            'attendee_id' => $attendee->id,
            'check_in_method' => 'self',
        ]);

        // Generate certificate
        $resp = $this->actingAs($attendee)->post(route('certificates.generate', $event));
        $resp->assertRedirect();

        $certificate = Certificate::first();
        $this->assertNotNull($certificate);
        $this->assertEquals($attendee->id, $certificate->user_id);

        // Visit my certificate route which should redirect to show
        $resp = $this->actingAs($attendee)->get(route('certificates.my', $event));
        $resp->assertRedirect();
    }
}
