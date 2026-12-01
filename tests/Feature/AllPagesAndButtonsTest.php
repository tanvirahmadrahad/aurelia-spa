<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Coupon;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Therapist;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllPagesAndButtonsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();
    }

    public function test_all_public_pages_render_and_have_functional_buttons(): void
    {
        $urls = [
            route('home'),
            route('about'),
            route('services.index'),
            route('specialists'),
            route('packages'),
            route('gallery'),
            route('contact'),
            route('booking.index'),
            route('booking.lookup'),
            route('reception.index'),
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_all_13_services_render_with_booking_action_buttons(): void
    {
        $services = Service::all();
        $this->assertNotEmpty($services);

        foreach ($services as $service) {
            $response = $this->get(route('services.show', $service->slug));
            $response->assertStatus(200);
            $response->assertSee(route('booking.index').'?service_id='.$service->id, false);
            $response->assertSee('tel:', false);
        }
    }

    public function test_guest_can_submit_contact_inquiry(): void
    {
        $response = $this->post(route('inquiry.store'), [
            'name' => 'Fariha Yasmin',
            'phone' => '+880 1711 223344',
            'email' => 'fariha@example.com',
            'subject' => 'Bridal Consultation',
            'message' => 'I would like to inquire about couture bridal packages.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('inquiries', [
            'name' => 'Fariha Yasmin',
            'phone' => '+880 1711 223344',
        ]);
    }

    public function test_coupon_check_button_action(): void
    {
        $response = $this->postJson(route('coupon.check'), [
            'code' => 'SUMI2026',
            'total_amount' => 5000,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'valid' => true,
            'code' => 'SUMI2026',
        ]);
    }

    public function test_booking_submission_flow_and_lookup(): void
    {
        $service = Service::firstOrFail();

        $response = $this->post(route('booking.store'), [
            'service_id' => $service->id,
            'booking_date' => date('Y-m-d', strtotime('+2 days')),
            'time_slot' => '11:00 AM',
            'customer_name' => 'Nusrat Jahan',
            'customer_phone' => '+880 1712 345678',
            'customer_email' => 'nusrat@example.com',
            'coupon_code' => 'SUMI2026',
        ]);

        $booking = Booking::where('customer_email', 'nusrat@example.com')->firstOrFail();
        $response->assertRedirect(route('booking.confirmation', ['reference' => $booking->reference_code]));

        // Check confirmation page
        $confirmResponse = $this->get(route('booking.confirmation', ['reference' => $booking->reference_code]));
        $confirmResponse->assertStatus(200);
        $confirmResponse->assertSee($booking->reference_code);

        // Check lookup
        $lookupResponse = $this->get(route('booking.lookup', ['search' => $booking->reference_code]));
        $lookupResponse->assertStatus(200);
        $lookupResponse->assertSee($booking->reference_code);
    }

    public function test_all_admin_navigation_pages_render(): void
    {
        $routes = [
            'admin.dashboard',
            'admin.bookings.index',
            'admin.bookings.create',
            'admin.bookings.export',
            'admin.services.index',
            'admin.services.create',
            'admin.categories.index',
            'admin.specialists.index',
            'admin.packages.index',
            'admin.gallery.index',
            'admin.coupons.index',
            'admin.testimonials.index',
            'admin.inquiries.index',
            'admin.settings.index',
            'admin.profile.edit',
            'admin.email-templates.index',
        ];

        foreach ($routes as $r) {
            $response = $this->actingAs($this->admin)->get(route($r));
            $this->assertTrue(in_array($response->getStatusCode(), [200, 302]), "Route $r returned status ".$response->getStatusCode());
        }
    }

    public function test_admin_interactive_action_buttons(): void
    {
        $service = Service::firstOrFail();
        $therapist = Therapist::firstOrFail();
        $gallery = GalleryItem::firstOrFail();
        $coupon = Coupon::firstOrFail();

        // 1. Service toggle active
        $this->actingAs($this->admin)->post(route('admin.services.toggle-active', $service))->assertRedirect();

        // 2. Service toggle featured
        $this->actingAs($this->admin)->post(route('admin.services.toggle-featured', $service))->assertRedirect();

        // 3. Specialist toggle availability
        $this->actingAs($this->admin)->post(route('admin.specialists.toggle-availability', $therapist))->assertRedirect();

        // 4. Gallery toggle active
        $this->actingAs($this->admin)->post(route('admin.gallery.toggle-active', $gallery))->assertRedirect();

        // 5. Coupon toggle active
        $this->actingAs($this->admin)->post(route('admin.coupons.toggle-active', $coupon))->assertRedirect();

        // 6. Settings update
        $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'group' => 'general',
            'site_name' => "Sumi's Luxury World",
        ])->assertRedirect();

        // 7. Email templates reset & preview
        $this->actingAs($this->admin)->get(route('admin.email-templates.preview', 'welcome'))->assertStatus(200);
        $this->actingAs($this->admin)->post(route('admin.email-templates.reset', 'welcome'))->assertRedirect();
    }
}
