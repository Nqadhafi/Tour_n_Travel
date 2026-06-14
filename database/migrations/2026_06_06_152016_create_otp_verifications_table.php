<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('otp_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('phone');
            $table->string('otp_code', 6);
            $table->string('tracking_pin', 8)->nullable()->unique()->comment('Unique PIN sent after successful booking');
            /**
             * Purpose:
             * - 'checkout' → verify WA before creating an order (temporary, no persistent token)
             * - 'login'    → authenticate for booking history access (returns Sanctum token)
             */
            $table->enum('purpose', ['checkout', 'login'])->default('checkout');
            $table->timestamp('expires_at');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['phone', 'purpose']);
            $table->index('tracking_pin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_verifications');
    }
};
