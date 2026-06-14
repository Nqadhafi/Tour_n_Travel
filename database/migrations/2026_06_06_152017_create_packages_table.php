<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->json('name')->comment('{"en": "Honeymoon 3D2N", "id": "Honeymoon 3D2N"}');
            $table->string('slug')->unique();
            $table->json('tagline')->nullable()->comment('Short catchy line per language');
            $table->json('description')->nullable()->comment('Full rich-text description');
            $table->json('highlights')->nullable()->comment('Array of highlight strings per language: [{"en":"...","id":"..."}]');

            // Duration (default, tiers may override for multi-duration packages like Rinjani)
            $table->unsignedTinyInteger('duration_days')->default(1);
            $table->unsignedTinyInteger('duration_nights')->default(0);

            // Capacity
            $table->unsignedTinyInteger('min_pax')->default(1);
            $table->unsignedSmallInteger('max_pax_per_day')->default(20)->comment('Global daily cap across all tiers');

            // Starting price (from lowest tier, for display/sorting)
            $table->unsignedBigInteger('price_from')->default(0)->comment('Cached lowest tier price for display');

            // Media
            $table->string('thumbnail')->nullable();

            // Meta / SEO
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();

            // Flags
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'is_featured']);
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
