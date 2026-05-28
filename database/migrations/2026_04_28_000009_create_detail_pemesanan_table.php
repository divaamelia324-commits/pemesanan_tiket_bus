<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('pemesanan')->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained('jadwal_keberangkatan')->cascadeOnDelete();
            $table->foreignId('seat_id')->constrained('kursi')->cascadeOnDelete();
            $table->string('passenger_name');
            $table->enum('status', ['reserved', 'booked'])->default('reserved');
            $table->timestamps();

            $table->unique(['schedule_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pemesanan');
    }
};
