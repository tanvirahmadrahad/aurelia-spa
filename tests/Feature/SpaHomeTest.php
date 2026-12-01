<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpaHomeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_spa_home_page_is_accessible(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('AURELIA');
        $response->assertSee('The 6-Pool Thermal Circuit');
        $response->assertSee('Nordic Contrast Lounge');
    }

    public function test_thermal_circuit_page_is_accessible(): void
    {
        $response = $this->get(route('thermal-circuit'));

        $response->assertStatus(200);
        $response->assertSee('The 6-Pool Thermal Circuit');
        $response->assertSee('Caldarium');
        $response->assertSee('Frigidarium');
    }

    public function test_contrast_lounge_page_is_accessible(): void
    {
        $response = $this->get(route('contrast-lounge'));

        $response->assertStatus(200);
        $response->assertSee('Nordic Contrast Suite');
        $response->assertSee('Finnish Cedar Sauna');
    }

    public function test_about_page_is_accessible(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('Crafting Timeless Elegance');
        $response->assertSee('The Architecture of Silence');
    }

    public function test_specialists_page_is_accessible(): void
    {
        $response = $this->get(route('specialists'));

        $response->assertStatus(200);
        $response->assertSee('Our Master Healers');
        $response->assertSee('Astrid Lindqvist');
    }

    public function test_gallery_page_is_accessible(): void
    {
        $response = $this->get(route('gallery'));

        $response->assertStatus(200);
        $response->assertSee('Sanctuary Portfolio');
    }

    public function test_packages_page_is_accessible(): void
    {
        $response = $this->get(route('packages'));

        $response->assertStatus(200);
        $response->assertSee('Sanctuary Passes &amp; VIP Memberships', false);
    }

    public function test_contact_page_is_accessible(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('Connect with Our Concierge');
        $response->assertSee('Submit Confidential Inquiry');
    }

    public function test_spa_services_catalog_page_is_accessible(): void
    {
        $response = $this->get(route('services.index'));

        $response->assertStatus(200);
        $response->assertSee('Our Bespoke Thermal &amp; Wellness Rituals', false);
        $response->assertSee('Roman Thermal Bath Circuit');
    }

    public function test_spa_services_catalog_can_filter_by_category(): void
    {
        $response = $this->get(route('services.index', ['category' => 'thermal-waters']));

        $response->assertStatus(200);
        $response->assertSee('The Roman Thermal Bath Circuit');
    }

    public function test_spa_service_detail_page_is_accessible(): void
    {
        $service = Service::firstOrFail();

        $response = $this->get(route('services.show', $service->slug));

        $response->assertStatus(200);
        $response->assertSee($service->name);
        $response->assertSee('Ritual Overview');
    }

    public function test_wellness_quiz_returns_recommended_service(): void
    {
        $response = $this->postJson(route('recommend'), [
            'stress' => 'high',
            'focus' => 'contrast',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'service' => ['id', 'name', 'price', 'duration_minutes'],
            'message',
        ]);
    }

    public function test_gift_cards_page_is_accessible(): void
    {
        $response = $this->get(route('gift-cards'));

        $response->assertStatus(200);
        $response->assertSee('Gift Vouchers');
        $response->assertSee('Thermal Contrast Pass');
    }
}
