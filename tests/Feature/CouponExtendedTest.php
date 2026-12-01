<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Coupon;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponExtendedTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@sumisbeautyworld.com')->firstOrFail();
    }

    public function test_admin_can_view_coupons_kpi_stats_and_filters(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.coupons.index'));

        $response->assertStatus(200);
        $response->assertSee('Configured Promo Vouchers');
        $response->assertSee('Total Discount');
        $response->assertSee('Redemptions');
        $response->assertSee('SUMI2026');
    }

    public function test_admin_can_update_coupon(): void
    {
        $coupon = Coupon::where('code', 'SUMI2026')->firstOrFail();

        $response = $this->actingAs($this->admin)->put(route('admin.coupons.update', $coupon), [
            'code' => 'SUMI2026_UPDATED',
            'discount_type' => 'percentage',
            'discount_value' => 25,
            'max_discount_amount' => 1500,
            'min_spend' => 2500,
            'usage_limit_per_user' => 2,
            'first_time_only' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'code' => 'SUMI2026_UPDATED',
            'discount_value' => 25,
            'max_discount_amount' => 1500,
            'usage_limit_per_user' => 2,
            'first_time_only' => 1,
        ]);
    }

    public function test_admin_can_clone_coupon(): void
    {
        $coupon = Coupon::where('code', 'SUMI2026')->firstOrFail();

        $response = $this->actingAs($this->admin)->post(route('admin.coupons.clone', $coupon));

        $response->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', [
            'code' => 'SUMI2026_COPY',
            'discount_type' => $coupon->discount_type,
            'discount_value' => $coupon->discount_value,
        ]);
    }

    public function test_admin_can_view_redemption_logs_and_export_csv(): void
    {
        $coupon = Coupon::where('code', 'SUMI2026')->firstOrFail();

        // Check JSON logs endpoint
        $logsResponse = $this->actingAs($this->admin)->get(route('admin.coupons.logs', $coupon));
        $logsResponse->assertStatus(200);
        $logsResponse->assertJsonStructure([
            'coupon' => ['id', 'code', 'discount_type', 'discount_value', 'times_used'],
            'bookings',
            'total_discount_given',
            'total_volume',
        ]);

        // Check CSV export endpoint
        $csvResponse = $this->actingAs($this->admin)->get(route('admin.coupons.export-logs', $coupon));
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $csvResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('coupon-SUMI2026-redemptions-', $csvResponse->headers->get('Content-Disposition'));
    }

    public function test_coupon_respects_usage_limit_per_user(): void
    {
        $coupon = Coupon::create([
            'code' => 'ONCEONLY',
            'discount_type' => 'fixed_bdt',
            'discount_value' => 300,
            'min_spend' => 0,
            'usage_limit_per_user' => 1,
            'is_active' => true,
        ]);

        $service = Service::firstOrFail();

        // 1st booking for this phone with ONCEONLY coupon
        Booking::create([
            'reference_code' => 'SBW-2026-TEST1',
            'customer_name' => 'Sara Ali',
            'customer_phone' => '01799887766',
            'customer_email' => 'sara@test.com',
            'service_id' => $service->id,
            'booking_date' => now()->addDay()->toDateString(),
            'time_slot' => '11:00 AM',
            'coupon_id' => $coupon->id,
            'original_price' => 2000,
            'discount_amount' => 300,
            'total_price' => 1700,
            'status' => 'confirmed',
        ]);

        // Attempt second check for same phone should be rejected
        $checkResponse = $this->postJson(route('coupon.check'), [
            'code' => 'ONCEONLY',
            'total_amount' => 2000,
            'customer_phone' => '01799887766',
        ]);

        $checkResponse->assertStatus(422);
        $checkResponse->assertJson([
            'valid' => false,
        ]);
        $this->assertStringContainsString('maximum allowed redemption limit', $checkResponse->json('message'));
    }

    public function test_coupon_respects_first_time_only_rule(): void
    {
        $coupon = Coupon::create([
            'code' => 'NEWGUEST',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'first_time_only' => true,
            'is_active' => true,
        ]);

        $service = Service::firstOrFail();

        // Returning customer with prior booking
        Booking::create([
            'reference_code' => 'SBW-2026-RETURNING',
            'customer_name' => 'Existing Customer',
            'customer_phone' => '01811223344',
            'service_id' => $service->id,
            'booking_date' => now()->subDays(5)->toDateString(),
            'time_slot' => '02:00 PM',
            'original_price' => 2000,
            'total_price' => 2000,
            'status' => 'completed',
        ]);

        $checkResponse = $this->postJson(route('coupon.check'), [
            'code' => 'NEWGUEST',
            'total_amount' => 2000,
            'customer_phone' => '01811223344',
        ]);

        $checkResponse->assertStatus(422);
        $this->assertStringContainsString('first-time guests only', $checkResponse->json('message'));
    }

    public function test_coupon_respects_max_discount_cap(): void
    {
        $coupon = Coupon::create([
            'code' => 'BIGSALE50',
            'discount_type' => 'percentage',
            'discount_value' => 50,
            'max_discount_amount' => 800, // Capped at 800 BDT
            'is_active' => true,
        ]);

        // 50% of 10,000 would be 5,000, but capped at 800
        $discount = $coupon->calculateDiscount(10000);
        $this->assertEquals(800.0, $discount);
    }

    public function test_coupon_prefilled_via_url_query_parameter(): void
    {
        $response = $this->get(route('booking.index', ['coupon' => 'SUMI2026']));

        $response->assertStatus(200);
        $response->assertSee('value="SUMI2026"', false);
    }
}
