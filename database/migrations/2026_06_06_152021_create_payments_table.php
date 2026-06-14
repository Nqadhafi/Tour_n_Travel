<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('payment_code')->unique()->comment('Internal reference e.g. PAY-PTO-XXXX');

            $table->enum('type', ['dp', 'installment', 'full'])->comment('What this payment covers');
            $table->unsignedBigInteger('amount');

            // Midtrans data
            $table->string('midtrans_transaction_id')->nullable()->unique();
            $table->string('midtrans_payment_type')->nullable()->comment('e.g. bank_transfer, credit_card, gopay');
            $table->enum('midtrans_status', [
                'pending',
                'settlement',
                'capture',
                'deny',
                'cancel',
                'expire',
                'refund',
                'partial_refund',
            ])->default('pending');
            $table->json('midtrans_raw_response')->nullable()->comment('Full webhook payload for audit');

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('order_id');
            $table->index('midtrans_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
