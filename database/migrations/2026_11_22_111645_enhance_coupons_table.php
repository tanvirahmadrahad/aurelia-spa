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
        Schema::table('coupons', function (Blueprint $table): void {
            $table->dateTime('starts_at')->nullable()->after('min_spend');
            $table->decimal('max_discount_amount', 10, 2)->nullable()->after('discount_value');
            $table->integer('usage_limit_per_user')->nullable()->after('usage_limit');
            $table->boolean('first_time_only')->default(false)->after('usage_limit_per_user');
            $table->foreignId('category_id')->nullable()->after('first_time_only')->constrained('categories')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->after('category_id')->constrained('services')->nullOnDelete();
            $table->boolean('show_in_announcement')->default(false)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['service_id']);
            $table->dropColumn([
                'starts_at',
                'max_discount_amount',
                'usage_limit_per_user',
                'first_time_only',
                'category_id',
                'service_id',
                'show_in_announcement',
            ]);
        });
    }
};
