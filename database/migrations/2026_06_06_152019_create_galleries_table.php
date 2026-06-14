<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('image_path')->comment('Original optimized image path');
            $table->string('thumbnail_path')->nullable()->comment('Smaller thumbnail for listings');
            $table->json('caption')->nullable()->comment('{"en": "...", "id": "..."}');
            $table->unsignedSmallInteger('order')->default(0);
            $table->boolean('is_cover')->default(false)->comment('Used as package thumbnail');
            $table->timestamps();

            $table->index(['package_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
