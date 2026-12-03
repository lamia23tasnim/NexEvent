<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use App\Models\EventRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendee_can_cancel_registration_and_sees_it_in_list()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();

        // Register the user
        $this->actingAs($user)
            ->post(route('registrations.store', $event));

        $registration = EventRegistration::first();
        $this->assertNotNull($registration);
        $this->assertEquals('confirmed', $registration->status);

        // Cancel the registration
        $this->actingAs($user)
            ->post(route('registrations.cancel', $registration), ['reason' => "Can't attend"]);

        $registration->refresh();
        $this->assertEquals('cancelled', $registration->status);
        $this->assertNotNull($registration->cancelled_at);
        $this->assertEquals("Can't attend", $registration->notes);

        // The my registrations page should show the cancelled registration
        $resp = $this->actingAs($user)->get(route('registrations.myRegistrations'));
        $resp->assertStatus(200);
        $resp->assertSeeText('Cancelled');
    }
}
