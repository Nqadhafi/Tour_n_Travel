<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->enum('group', [
                'general',    // App name, logo, favicon, tagline
                'contact',    // Phone, email, address, WA business number
                'social',     // Instagram, Facebook, TikTok, YouTube links
                'payment',    // DP percentage, payment notes, bank info
                'whatsapp',   // Fontee API key, sender number, templates toggle
                'mail',       // SMTP host, port, from address (for testing)
                'seo',        // Default meta title, meta description, OG image
                'appearance', // Primary color override, hero image, footer text
            ])->default('general');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->enum('type', ['text', 'textarea', 'image', 'boolean', 'json', 'color', 'number'])->default('text');
            $table->string('label')->comment('Human-readable label for admin panel');
            $table->string('description')->nullable()->comment('Helper text in admin UI');
            $table->timestamps();

            $table->index('group');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
