<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckinViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_view_checkin_page()
    {
        $organizer = User::factory()->organizer()->create();
        $event = Event::factory()->create(['organizer_id' => $organizer->id]);

        $resp = $this->actingAs($organizer)->get(route('checkin.show', $event));

        $resp->assertStatus(200);
        $resp->assertSeeText('Manual Check-in');
    }
}
