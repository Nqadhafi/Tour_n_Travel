<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedSmallInteger('max_quota')->comment('Max pax for this package on this date');
            $table->unsignedSmallInteger('booked_quota')->default(0)->comment('Confirmed pax count');
            $table->boolean('is_blocked')->default(false)->comment('Admin manually blocks date');
            $table->string('notes')->nullable()->comment('Admin note e.g. "Private event"');
            $table->timestamps();

            $table->unique(['package_id', 'date']);
            $table->index(['package_id', 'date', 'is_blocked']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_quotas');
    }
};
