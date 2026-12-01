<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Therapist;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_booking_page_is_accessible(): void
    {
        $response = $this->get(route('booking.index'));

        $response->assertStatus(200);
        $response->assertSee('Book Your Restorative Session');
        $response->assertSee('Select Your Treatment Ritual');
    }

    public function test_can_submit_appointment_booking_with_valid_data(): void
    {
        $service = Service::firstOrFail();
        $therapist = Therapist::firstOrFail();

        $payload = [
            'customer_name' => 'Tanvir Rahman',
            'customer_phone' => '01712345678',
            'customer_email' => 'tanvir@test.com',
            'service_id' => $service->id,
            'therapist_id' => $therapist->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'time_slot' => '11:00 AM',
            'aroma_preference' => 'Lavender Relaxation',
            'pressure_preference' => 'Medium Balanced',
            'special_notes' => 'Focus on upper shoulder and neck tension.',
        ];

        $response = $this->post(route('booking.store'), $payload);

        $this->assertDatabaseHas('bookings', [
            'customer_name' => 'Tanvir Rahman',
            'customer_phone' => '01712345678',
            'service_id' => $service->id,
            'therapist_id' => $therapist->id,
            'status' => 'pending',
        ]);

        $createdBooking = Booking::where('customer_phone', '01712345678')->first();
        $this->assertNotNull($createdBooking);
        $this->assertStringStartsWith('SBW-'.date('Y'), $createdBooking->reference_code);

        $response->assertRedirect(route('booking.confirmation', ['reference' => $createdBooking->reference_code]));
    }

    public function test_booking_validation_fails_for_missing_required_fields(): void
    {
        $response = $this->post(route('booking.store'), []);

        $response->assertSessionHasErrors(['customer_name', 'customer_phone', 'service_id', 'booking_date', 'time_slot']);
        $this->assertEquals(3, Booking::count()); // Initial seeded count remains unchanged
    }

    public function test_booking_confirmation_page_displays_slip_and_barcode(): void
    {
        $booking = Booking::firstOrFail();

        $response = $this->get(route('booking.confirmation', ['reference' => $booking->reference_code]));

        $response->assertStatus(200);
        $response->assertSee($booking->reference_code);
        $response->assertSee($booking->customer_name);
        $response->assertSee($booking->service->name);
        $response->assertSee('Digital Appointment Pass');
    }

    public function test_can_lookup_booking_by_reference_code(): void
    {
        $booking = Booking::firstOrFail();

        $response = $this->get(route('booking.lookup', ['search' => $booking->reference_code]));

        $response->assertStatus(200);
        $response->assertSee($booking->reference_code);
        $response->assertSee($booking->customer_name);
    }

    public function test_can_lookup_booking_by_customer_phone(): void
    {
        $booking = Booking::firstOrFail();

        $response = $this->get(route('booking.lookup', ['search' => $booking->customer_phone]));

        $response->assertStatus(200);
        $response->assertSee($booking->reference_code);
    }

    public function test_can_cancel_an_appointment(): void
    {
        $booking = Booking::where('status', 'pending')->firstOrFail();

        $response = $this->post(route('booking.cancel', ['reference' => $booking->reference_code]));

        $response->assertRedirect();
        $booking->refresh();
        $this->assertEquals('cancelled', $booking->status);
    }

    public function test_booking_preserves_old_inputs_on_validation_failure(): void
    {
        $services = Service::all();
        $service = $services->get(1) ?? $services->first();
        $therapist = Therapist::first();

        // Submit form with invalid phone (less than 10 digits) but all other fields filled
        $payload = [
            'customer_name' => 'Eleanor Vance',
            'customer_phone' => '123', // Invalid!
            'customer_email' => 'eleanor@example.com',
            'service_id' => $service->id,
            'therapist_id' => $therapist ? $therapist->id : null,
            'booking_date' => now()->addDays(3)->toDateString(),
            'time_slot' => '02:00 PM',
            'aroma_preference' => 'Eucalyptus Mint',
            'pressure_preference' => 'Deep Pressure',
            'enhancements' => ['24K Gold Collagen Eye Recovery Mask', 'Infrared Sauna Pre-Immersion (30 Mins)'],
            'special_notes' => 'Please focus on shoulder area.',
            'coupon_code' => 'SUMI2026',
        ];

        // Using followingRedirects simulates exact browser behavior after validation failure redirect
        $response = $this->from(route('booking.index'))
            ->followingRedirects()
            ->post(route('booking.store'), $payload);

        $response->assertStatus(200);
        $response->assertSee('Please enter a valid phone number.');
        $response->assertSee('value="Eleanor Vance"', false);
        $response->assertSee('value="eleanor@example.com"', false);
        $response->assertSee('value="SUMI2026"', false);
        $response->assertSee('Please focus on shoulder area.');
        $response->assertSee('value="Eucalyptus Mint" selected', false);
        $response->assertSee('value="Deep Pressure" selected', false);
        $response->assertSee('24K Gold Collagen Eye Recovery Mask');
        $response->assertSee('Infrared Sauna (30m)');
        $response->assertSee('value="'.$service->id.'"', false);
    }
}
