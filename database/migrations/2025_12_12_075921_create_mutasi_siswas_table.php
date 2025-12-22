<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mutasi_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->foreignId('dari_kelas_id')->nullable()->constrained('kelas');
            $table->foreignId('ke_kelas_id')->nullable()->constrained('kelas');
            $table->foreignId('dari_lembaga_id')->nullable()->constrained('lembagas');
            $table->foreignId('ke_lembaga_id')->nullable()->constrained('lembagas');
            $table->enum('jenis_mutasi', ['naik', 'lulus', 'pindah']);
            $table->date('tanggal_mutasi')->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_siswas');
    }
};