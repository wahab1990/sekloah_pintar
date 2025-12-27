<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();

            // IDENTITAS
            $table->string('nama_perusahaan');
            $table->string('nama_brand')->nullable();
            $table->string('slogan')->nullable();

            // LOGO & BRANDING
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('warna_utama')->default('#2563eb');
            $table->string('warna_sekunder')->default('#1e293b');
            $table->string('footer_text')->nullable();

            // KONTAK
            $table->string('email')->nullable();
            $table->string('no_wa')->nullable();
            $table->string('telepon')->nullable();
            $table->string('website')->nullable();

            // ALAMAT
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('negara')->default('Indonesia');

            // LEGAL
            $table->string('nama_legal')->nullable();
            $table->string('bentuk_usaha')->nullable(); // PT, CV, UMKM
            $table->string('npwp')->nullable();
            $table->boolean('pajak_aktif')->default(false);

            // INVOICE & DOKUMEN
            $table->string('prefix_invoice')->default('INV');
            $table->string('prefix_pesanan')->default('ORD');
            $table->string('nama_penanggung_jawab')->nullable();
            $table->string('jabatan_penanggung_jawab')->nullable();
            $table->string('ttd')->nullable(); // path tanda tangan

            // STATUS
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};
