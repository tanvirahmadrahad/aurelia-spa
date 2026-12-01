<?php

namespace Tests\Feature;

use App\Models\Booking;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_reception_dashboard_is_accessible(): void
    {
        $response = $this->get(route('reception.index'));

        $response->assertStatus(200);
        $response->assertSee('Appointment & Concierge Management', false);
        $response->assertSee("Today's Appointments", false);
        $response->assertSee('Pending Review');
    }

    public function test_reception_can_update_booking_status(): void
    {
        $booking = Booking::where('status', 'pending')->firstOrFail();

        $response = $this->post(route('reception.status', $booking->id), [
            'status' => 'confirmed',
            'status_note' => 'Confirmed via phone conversation with guest.',
        ]);

        $response->assertRedirect();
        $booking->refresh();
        $this->assertEquals('confirmed', $booking->status);
        $this->assertEquals('Confirmed via phone conversation with guest.', $booking->status_note);
    }

    public function test_guest_can_submit_contact_inquiry(): void
    {
        $payload = [
            'name' => 'Mahiya Islam',
            'phone' => '01888999000',
            'email' => 'mahiya@example.com',
            'type' => 'gift_voucher',
            'subject' => 'Gift Voucher Purchase Inquiry',
            'message' => 'I would like to purchase a luxury couple spa gift voucher for my anniversary.',
        ];

        $response = $this->post(route('inquiry.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'name' => 'Mahiya Islam',
            'phone' => '01888999000',
            'type' => 'gift_voucher',
        ]);
    }

    public function test_inquiry_requires_mandatory_fields(): void
    {
        $response = $this->post(route('inquiry.store'), []);

        $response->assertSessionHasErrors(['name', 'phone', 'message']);
    }
}
