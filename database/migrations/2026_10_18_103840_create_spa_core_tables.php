<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->default('spa');
            $table->text('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        // 2. Therapists
        Schema::create('therapists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->text('bio');
            $table->string('photo_url')->nullable();
            $table->unsignedInteger('experience_years')->default(5);
            $table->decimal('rating', 3, 1)->default(4.9);
            $table->unsignedInteger('reviews_count')->default(48);
            $table->json('specialties')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        // 3. Services
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description');
            $table->unsignedInteger('duration_minutes')->default(60);
            $table->decimal('price', 10, 2);
            $table->string('image_url')->nullable();
            $table->json('benefits')->nullable();
            $table->json('aroma_pairings')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Bookings
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 32)->unique();
            $table->string('customer_name');
            $table->string('customer_phone', 30);
            $table->string('customer_email')->nullable();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('therapist_id')->nullable()->constrained()->nullOnDelete();
            $table->date('booking_date');
            $table->string('time_slot', 20);
            $table->string('aroma_preference')->nullable();
            $table->string('pressure_preference')->nullable();
            $table->text('special_notes')->nullable();
            $table->decimal('total_price', 10, 2);
            $table->string('status', 20)->default('pending'); // pending, confirmed, completed, cancelled
            $table->text('status_note')->nullable();
            $table->timestamps();
        });

        // 5. Membership Plans
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->decimal('monthly_price', 10, 2);
            $table->string('billing_period')->default('per month');
            $table->json('perks');
            $table->boolean('is_popular')->default(false);
            $table->string('badge')->nullable();
            $table->timestamps();
        });

        // 6. Testimonials
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('client_city')->nullable();
            $table->string('treatment_name');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('review_text');
            $table->string('avatar_url')->nullable();
            $table->string('date_label')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });

        // 7. Inquiries
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->default('contact');
            $table->string('name');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status', 20)->default('new');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('membership_plans');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('services');
        Schema::dropIfExists('therapists');
        Schema::dropIfExists('categories');
    }
};
