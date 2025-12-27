<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoice', function (Blueprint $table) {
    $table->id();
    $table->string('nomor')->unique();
    $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();

    $table->enum('status', ['draft','menunggu','lunas','batal'])
          ->default('menunggu');

    $table->unsignedBigInteger('jumlah');
    $table->unsignedBigInteger('fee')->default(0);
    $table->unsignedBigInteger('total_bayar');

    $table->timestamp('jatuh_tempo')->nullable();
    $table->string('payment_url')->nullable();
    $table->text('catatan')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice');
    }
};
