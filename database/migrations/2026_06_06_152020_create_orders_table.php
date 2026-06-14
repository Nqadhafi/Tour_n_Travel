<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Unique booking reference
            $table->string('order_code', 20)->unique()->comment('e.g. PTO-20240101-A3B2');
            $table->string('tracking_pin', 8)->unique()->comment('6–8 char PIN sent to customer WA');

            // Customer link (nullable for cases before OTP verified)
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();

            // ─── Guest Information (from form) ────────────────────
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->string('nationality')->nullable();

            // ─── Arrival Details ──────────────────────────────────
            $table->date('arrival_date')->nullable()->comment('Arrival / tour start date');
            $table->string('flight_number')->nullable();
            $table->time('arrival_time')->nullable();
            $table->string('hotel_name')->nullable()->comment('Hotel/villa for pickup/dropoff');

            // ─── Tour Preferences ─────────────────────────────────
            $table->string('preferred_language', 10)->default('en')->comment('en or id');
            $table->text('special_request')->nullable();
            $table->string('special_occasion')->nullable()->comment('Honeymoon, Birthday, Anniversary, etc.');

            // ─── Service Addons (charged outside web) ─────────────
            /**
             * service_addons: JSON array of selected extra services
             * These are flagged but NOT priced via web — staff will follow up
             * e.g. ["spa", "dining", "yacht"]
             */
            $table->json('service_addons')->nullable();

            // ─── Pricing ──────────────────────────────────────────
            $table->unsignedBigInteger('subtotal')->comment('Sum of all order items subtotals');
            $table->unsignedTinyInteger('dp_percentage')->default(50);
            $table->unsignedBigInteger('dp_amount')->comment('Down payment amount');
            $table->unsignedBigInteger('total_amount')->comment('Full order total');
            $table->unsignedBigInteger('paid_amount')->default(0);

            // ─── Payment ──────────────────────────────────────────
            $table->enum('payment_type', ['dp', 'full'])->default('full');
            $table->enum('payment_status', ['unpaid', 'dp_paid', 'paid', 'refunded'])->default('unpaid');

            // ─── Midtrans ─────────────────────────────────────────
            $table->string('midtrans_order_id')->nullable()->unique();
            $table->text('midtrans_snap_token')->nullable();

            // ─── Status ───────────────────────────────────────────
            $table->enum('status', ['pending', 'confirmed', 'processing', 'completed', 'cancelled'])->default('pending');

            // ─── Meta ─────────────────────────────────────────────
            $table->text('notes')->nullable()->comment('Internal admin notes');
            $table->timestamp('wa_notif_sent_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'payment_status']);
            $table->index('tracking_pin');
            $table->index('customer_phone');
            $table->index('arrival_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
