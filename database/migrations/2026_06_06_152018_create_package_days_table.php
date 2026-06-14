<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_number');
            $table->json('title')->comment('{"en": "Day 1 – Lovina Experience", "id": "Hari 1 – Pengalaman Lovina"}');
            $table->json('description')->nullable()->comment('Optional intro paragraph for the day');

            /**
             * activities: JSON array of activity objects
             * Structure:
             * [
             *   { "time": "08.00", "activity": "Pick up hotel/airport", "note": "(optional)" },
             *   { "time": null,    "activity": "Weekuri Lagoon",         "note": null }
             * ]
             * time is null for destination-based itineraries (Sumba style)
             */
            $table->json('activities')->nullable();

            /**
             * meals: JSON object
             * { "breakfast": true, "lunch": false, "dinner": true }
             */
            $table->json('meals_included')->nullable();

            $table->string('accommodation')->nullable()->comment('Hotel name or type for this night');
            $table->string('image')->nullable()->comment('Day cover image');

            $table->timestamps();

            $table->unique(['package_id', 'day_number']);
            $table->index('package_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_days');
    }
};
