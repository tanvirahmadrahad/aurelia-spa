<?php

namespace Tests\Feature;

use App\Mail\TestMail;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_page_renders_cleanly(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertSee('Admin Sanctuary');
        $response->assertSee('Sign in with your verified administrator credentials');
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@sumisbeautyworld.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_login_with_seeded_credentials(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@sumisbeautyworld.com',
            'password' => 'admin@sumi2026',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_authenticated_admin_can_view_dashboard(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Sanctuary Overview');
        $response->assertSee('Estimated Revenue');
        $response->assertSee('Recent Appointment Bookings');
    }

    public function test_admin_can_view_and_filter_services(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.services.index'));

        $response->assertStatus(200);
        $response->assertSee('Services & Treatments Catalog');
        $response->assertSee('Eyebrows Threading');
        $response->assertSee('Hydra Facial');
    }

    public function test_admin_can_create_new_treatment_service(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();
        $category = Category::firstOrFail();

        $payload = [
            'category_id' => $category->id,
            'name' => 'Royal Gold Facial Ritual',
            'tagline' => '24K gold foil infusion for royal luminescence',
            'description' => 'A decadent multi-step facial utilizing micro-current stimulation and 24-karat bio-gold sheets.',
            'duration_minutes' => 75,
            'price' => 8500.00,
            'benefits_raw' => "Deep tissue cellular revitalization\nInstant radiant gold sheen\nPore tightening",
            'aroma_pairings_raw' => "Saffron Nectar\nPure Rose Essential Elixir",
            'is_featured' => 1,
            'is_active' => 1,
        ];

        $response = $this->actingAs($admin)->post(route('admin.services.store'), $payload);

        $response->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', [
            'name' => 'Royal Gold Facial Ritual',
            'price' => 8500.00,
            'is_featured' => true,
        ]);
    }

    public function test_admin_can_toggle_service_status(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();
        $service = Service::firstOrFail();

        $initialFeatured = $service->is_featured;

        $response = $this->actingAs($admin)->post(route('admin.services.toggle-featured', $service));

        $response->assertRedirect();
        $service->refresh();
        $this->assertNotEquals($initialFeatured, $service->is_featured);
    }

    public function test_admin_can_update_booking_status(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();
        $booking = Booking::where('status', 'pending')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.bookings.status', $booking), [
            'status' => 'confirmed',
            'status_note' => 'Confirmed via concierge telephone call.',
        ]);

        $response->assertRedirect();
        $booking->refresh();
        $this->assertEquals('confirmed', $booking->status);
        $this->assertEquals('Confirmed via concierge telephone call.', $booking->status_note);
    }

    public function test_admin_can_update_site_settings(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.settings.update'), [
            'site_name' => "Sumi's Luxury Sanctuary",
            'site_phone' => '+880 1899 999999',
            'hero_title' => 'The Pinnacle of Haute Beauty in Dhaka',
        ]);

        $response->assertRedirect(route('admin.settings.index'));

        $this->assertEquals("Sumi's Luxury Sanctuary", SiteSetting::get('site_name'));
        $this->assertEquals('+880 1899 999999', SiteSetting::get('site_phone'));
        $this->assertEquals('The Pinnacle of Haute Beauty in Dhaka', SiteSetting::get('hero_title'));
    }

    public function test_admin_can_view_gallery_and_create_item(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.gallery.index'));
        $response->assertStatus(200);
        $response->assertSee('Sanctuary Portfolio Gallery');

        $storeResponse = $this->actingAs($admin)->post(route('admin.gallery.store'), [
            'title' => 'Signature 3D Ombre Nails',
            'category_slug' => 'nails-spa',
            'caption' => 'Sculpted gel extensions with gradient gold glitter.',
            'image_url' => '/images/services/nail-extention.jpg',
            'display_order' => 10,
            'is_active' => 1,
        ]);

        $storeResponse->assertRedirect(route('admin.gallery.index'));
        $this->assertDatabaseHas('gallery_items', [
            'title' => 'Signature 3D Ombre Nails',
            'category_slug' => 'nails-spa',
        ]);
    }

    public function test_admin_can_view_and_create_coupon(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.coupons.index'));
        $response->assertStatus(200);
        $response->assertSee('Configured Promo Vouchers');

        $storeResponse = $this->actingAs($admin)->post(route('admin.coupons.store'), [
            'code' => 'ROYAL20',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'min_spend' => 3000,
            'is_active' => 1,
        ]);

        $storeResponse->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', [
            'code' => 'ROYAL20',
            'discount_type' => 'percentage',
            'discount_value' => 20,
        ]);
    }

    public function test_coupon_validation_api_endpoint(): void
    {
        $response = $this->postJson('/coupon/check', [
            'code' => 'SUMI2026',
            'total_amount' => 5000,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'valid' => true,
            'coupon' => [
                'code' => 'SUMI2026',
            ],
        ]);
    }

    public function test_admin_can_create_walk_in_booking(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();
        $service = Service::firstOrFail();

        $createPageResponse = $this->actingAs($admin)->get(route('admin.bookings.create'));
        $createPageResponse->assertStatus(200);
        $createPageResponse->assertSee('Walk-in');

        $storeResponse = $this->actingAs($admin)->post(route('admin.bookings.store'), [
            'customer_name' => 'Sabrina Sultana',
            'customer_phone' => '01712345678',
            'customer_email' => 'sabrina@example.com',
            'service_id' => $service->id,
            'booking_date' => now()->addDays(2)->format('Y-m-d'),
            'time_slot' => '02:00 PM',
            'special_notes' => 'Walk-in guest requested window private suite',
            'status' => 'confirmed',
        ]);

        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'customer_name' => 'Sabrina Sultana',
            'customer_phone' => '01712345678',
            'status' => 'confirmed',
        ]);
    }

    public function test_admin_can_view_printable_voucher(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();
        $booking = Booking::firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.bookings.print', $booking));
        $response->assertStatus(200);
        $response->assertSee('Appointment Voucher');
        $response->assertSee($booking->reference_code);
        $response->assertSee($booking->customer_name);
    }

    public function test_admin_can_export_bookings_csv(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.bookings.export'));
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('sumis-beauty-world-bookings-', (string) $response->headers->get('content-disposition'));
    }

    public function test_admin_can_view_email_templates_studio(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.email-templates.index'));
        $response->assertStatus(200);
        $response->assertSee('Email Templates Studio');
        $response->assertSee('New Guest Sanctuary Welcome');
        $response->assertSee('Guest Appointment Confirmation Slip');
    }

    public function test_admin_can_preview_email_templates(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $welcome = $this->actingAs($admin)->get(route('admin.email-templates.preview', 'welcome'));
        $welcome->assertStatus(200);
        $welcome->assertSee('Farhana Anjum');
        $welcome->assertSee('SUMI2026');

        $slip = $this->actingAs($admin)->get(route('admin.email-templates.preview', 'booking-confirmation'));
        $slip->assertStatus(200);
        $slip->assertSee('SBW-2026-X8R4');
        $slip->assertSee('Your Sanctuary Session is Reserved');
    }

    public function test_admin_can_update_smtp_settings(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.settings.update'), [
            'mail_enabled' => '1',
            'mail_host' => 'smtp.hostinger.com',
            'mail_port' => '587',
            'mail_encryption' => 'tls',
            'mail_username' => 'info@sumisbeautyworld.com',
            'mail_password' => 'secret123',
            'mail_from_address' => 'info@sumisbeautyworld.com',
            'mail_from_name' => "Sumi's Beauty World",
            'admin_alert_email' => 'admin@sumisbeautyworld.com',
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $this->assertEquals('smtp.hostinger.com', SiteSetting::get('mail_host'));
        $this->assertEquals('1', SiteSetting::get('mail_enabled'));
    }

    public function test_admin_can_dispatch_test_email(): void
    {
        Mail::fake();

        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.settings.test-email'), [
            'test_email' => 'client@example.com',
            'mail_host' => 'smtp.hostinger.com',
        ]);

        $response->assertRedirect();
        Mail::assertSent(TestMail::class, function ($mail) {
            return $mail->hasTo('client@example.com');
        });
    }

    public function test_admin_can_view_email_template_editor(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.email-templates.edit', 'welcome'));
        $response->assertStatus(200);
        $response->assertSee('Email Template Editor Studio');
        $response->assertSee('Live Preview');
        $response->assertSee('Source Code Editor');
    }

    public function test_admin_can_logout(): void
    {
        $admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
