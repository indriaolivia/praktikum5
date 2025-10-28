<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daftartamu', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tamu');
            $table->string('nomor_kamar');
            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->string('status_pembayaran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daftartamu');
    }
};
