<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifikasis', function (Blueprint $table) {
            $table->foreignId('laporan_id')->nullable()->after('user_id');
            $table->string('judul')->after('laporan_id');
            $table->text('pesan')->after('judul');
            $table->string('tipe')->nullable()->after('pesan');
        });
    }

    public function down(): void
    {
        Schema::table('notifikasis', function (Blueprint $table) {
            $table->dropColumn(['laporan_id', 'judul', 'pesan', 'tipe']);
        });
    }
};
