<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();

            $table->string('kode')->unique();

            $table->unsignedBigInteger('pelanggan_id');

            $table->enum('status', [
                'draft',
                'menunggu',
                'lunas',
                'batal'
            ])->default('draft');

            $table->unsignedBigInteger('total')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
