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
        Schema::table('bookings', function (Blueprint $table): void {
            $table->foreignId('coupon_id')->nullable()->after('special_notes')->constrained('coupons')->nullOnDelete();
            $table->decimal('original_price', 10, 2)->nullable()->after('coupon_id');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('original_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropForeign(['coupon_id']);
            $table->dropColumn(['coupon_id', 'original_price', 'discount_amount']);
        });
    }
};
