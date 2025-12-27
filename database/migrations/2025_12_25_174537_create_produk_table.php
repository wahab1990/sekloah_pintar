<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();

            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('kategori')->nullable();

            $table->string('stack')->nullable();
            $table->string('versi_stack')->nullable();

            $table->text('deskripsi_singkat')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->longText('fitur')->nullable();

            $table->string('link_demo')->nullable();

            $table->enum('delivery_type', ['saas', 'source_code'])
                  ->default('saas');

            // hanya penanda UI (bukan harga)
            $table->enum('tipe_penjualan', ['langganan', 'sewa', 'lepas']);

            $table->unsignedInteger('masa_aktif_default')->nullable();

            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
