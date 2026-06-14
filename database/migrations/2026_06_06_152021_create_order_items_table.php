<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->foreignId('tier_id')->constrained('package_tiers')->restrictOnDelete();

            // Snapshots at time of booking (immutable price history)
            $table->json('package_name_snapshot')->comment('Package name in both languages at booking time');
            $table->json('tier_name_snapshot')->comment('Tier name in both languages at booking time');
            $table->unsignedTinyInteger('duration_days_snapshot')->comment('Actual duration for this item');
            $table->unsignedTinyInteger('duration_nights_snapshot');

            $table->date('travel_date');
            $table->unsignedTinyInteger('pax_count');
            $table->unsignedBigInteger('unit_price')->comment('Price per pax at booking time');
            $table->unsignedBigInteger('subtotal')->comment('unit_price × pax_count');

            $table->timestamps();

            $table->index('order_id');
            $table->index(['package_id', 'travel_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
