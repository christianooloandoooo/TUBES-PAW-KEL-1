<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('detail_pesanan', 'note')) {
            Schema::table('detail_pesanan', function (Blueprint $table) {
                $table->string('note', 150)->nullable()->after('subtotal');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('detail_pesanan', 'note')) {
            Schema::table('detail_pesanan', function (Blueprint $table) {
                $table->dropColumn('note');
            });
        }
    }
};

