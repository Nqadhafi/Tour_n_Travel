<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_inclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();

            /**
             * tier_id is nullable:
             * - NULL  → inclusion applies to ALL tiers (e.g. Rinjani shared include list)
             * - SET   → inclusion is tier-specific (e.g. Honeymoon Basic vs Luxury)
             */
            $table->foreignId('tier_id')
                  ->nullable()
                  ->constrained('package_tiers')
                  ->nullOnDelete();

            $table->enum('type', ['include', 'exclude']);
            $table->json('content')->comment('{"en": "Private car + driver", "id": "Mobil + driver privat"}');
            $table->string('icon')->nullable()->comment('Emoji or icon identifier');
            $table->unsignedTinyInteger('order')->default(0);
            $table->timestamps();

            $table->index(['package_id', 'type']);
            $table->index(['tier_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_inclusions');
    }
};
