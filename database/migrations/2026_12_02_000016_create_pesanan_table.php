<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meja_id')->constrained('meja')->restrictOnDelete();
            $table->string('nama_pelanggan', 100)->nullable();
            $table->string('status_pesanan', 20)->default('menunggu'); // menunggu | diproses | disajikan | selesai | dibatalkan
            $table->decimal('total', 12, 2)->default(0);
            $table->dateTime('waktu_pesan')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
