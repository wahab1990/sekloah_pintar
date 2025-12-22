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
    Schema::create('card_settings', function (Blueprint $table) {
        $table->id();
        $table->enum('type', ['siswa', 'pegawai']);
        $table->foreignId('template_id')->constrained('card_templates')->onDelete('cascade');
        $table->boolean('kop_kartu')->default(false);
        $table->boolean('barcode')->default(false);
        $table->boolean('qrcode')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_settings');
    }
};
