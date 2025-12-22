<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tagihans', function (Blueprint $table) {
            $table->unsignedBigInteger('siswa_ppdb_id')
                ->nullable()
                ->after('siswa_id');

            // Optional FK (jika mau aman)
            $table->foreign('siswa_ppdb_id')
                ->references('id')
                ->on('siswa_ppdb')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tagihans', function (Blueprint $table) {
            $table->dropForeign(['siswa_ppdb_id']);
            $table->dropColumn('siswa_ppdb_id');
        });
    }
};
