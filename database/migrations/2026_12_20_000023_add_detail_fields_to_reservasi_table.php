<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->unsignedSmallInteger('durasi_menit')->default(120)->after('jumlah_orang');
            $table->text('catatan')->nullable()->after('durasi_menit');
        });
    }

    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->dropColumn(['durasi_menit', 'catatan']);
        });
    }
};
