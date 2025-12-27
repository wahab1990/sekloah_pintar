<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_channels', function (Blueprint $table) {
            $table->id();
            $table->enum('gateway', ['midtrans','tripay']);
            $table->string('kode');
            $table->string('nama');
            $table->enum('tipe', ['va','qris','ewallet','cstore']);
            $table->integer('biaya_admin')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['gateway','kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_channels');
    }
};
