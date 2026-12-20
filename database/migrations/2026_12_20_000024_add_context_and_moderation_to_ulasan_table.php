<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->string('jenis_kunjungan', 20)->nullable()->after('komentar');
            $table->string('menu_favorit', 100)->nullable()->after('jenis_kunjungan');
            $table->string('status_moderasi', 20)->default('tampil')->after('menu_favorit');
        });
    }

    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->dropColumn(['jenis_kunjungan', 'menu_favorit', 'status_moderasi']);
        });
    }
};
