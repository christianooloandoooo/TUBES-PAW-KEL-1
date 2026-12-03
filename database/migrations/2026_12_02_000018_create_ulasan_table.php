<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengunjung', 100);
            $table->unsignedTinyInteger('rating'); // 1-5, divalidasi di controller
            $table->text('komentar')->nullable();
            $table->date('tanggal_ulasan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
