<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();

            /**
             * Tier name — e.g.:
             * Basic Package, Luxury Honeymoon Package,
             * All-In Package, Regular 2–4 Pax · 3D2N
             */
            $table->json('name')->comment('{"en": "Basic Package", "id": "Paket Basic"}');
            $table->json('description')->nullable();

            // Pax range for this tier
            $table->unsignedTinyInteger('min_pax')->default(1);
            $table->unsignedTinyInteger('max_pax')->default(99);

            // Pricing
            $table->unsignedBigInteger('price_per_pax')->comment('Base price per person in IDR');
            $table->unsignedBigInteger('price_max')->nullable()->comment('Upper price bound (for range display e.g. Sumba All-In 8.5M–9.5M)');

            /**
             * Duration override — only set when this tier has different duration
             * than the parent package (e.g. Rinjani 2D1N vs 3D2N vs 4D3N tiers)
             * If null → inherits package.duration_days / package.duration_nights
             */
            $table->unsignedTinyInteger('duration_days')->nullable();
            $table->unsignedTinyInteger('duration_nights')->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('order')->default(0);
            $table->timestamps();

            $table->index(['package_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_tiers');
    }
};
