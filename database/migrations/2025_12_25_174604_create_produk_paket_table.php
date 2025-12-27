<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk_paket', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produk_id')
                  ->constrained('produk')
                  ->cascadeOnDelete();

            $table->string('kode')->unique();
            $table->string('nama');

            // konsep SIATA
            $table->enum('jenis', ['langganan', 'sewa', 'lepas']);
            $table->enum('periode', ['bulanan', 'tahunan'])->nullable();

            $table->unsignedBigInteger('harga');
            $table->unsignedBigInteger('biaya_setup')->default(0);

            $table->text('deskripsi')->nullable();

            $table->unsignedInteger('masa_aktif')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_paket');
    }
};
