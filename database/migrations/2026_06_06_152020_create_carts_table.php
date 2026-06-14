<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index()->comment('Client-generated cart session token');
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tier_id')->constrained('package_tiers')->cascadeOnDelete();
            $table->date('travel_date');
            $table->unsignedTinyInteger('pax_count');
            $table->unsignedBigInteger('unit_price')->comment('Snapshot of tier price at time of adding');
            $table->unsignedBigInteger('subtotal')->comment('unit_price × pax_count');
            $table->timestamp('expires_at')->comment('Auto-expire after 24h of inactivity');
            $table->timestamps();

            $table->index(['session_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
