<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('card_templates', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('type', ['siswa', 'pegawai']);
        $table->string('front_image')->nullable();
        $table->string('back_image')->nullable();
        $table->longText('custom_html')->nullable(); // Bisa diisi kode HTML
        $table->json('default_settings')->nullable(); // Simpan setting default
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_templates');
    }
};
