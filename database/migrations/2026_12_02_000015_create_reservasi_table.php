<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meja_id')->constrained('meja')->restrictOnDelete();
            $table->string('nama_pelanggan', 100);
            $table->string('no_hp', 20);
            $table->date('tanggal_reservasi');
            $table->time('waktu_reservasi');
            $table->unsignedSmallInteger('jumlah_orang');
            $table->string('status_reservasi', 20)->default('menunggu'); // menunggu | dikonfirmasi | selesai | dibatalkan
            $table->timestamps();

            $table->index(['tanggal_reservasi', 'meja_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
