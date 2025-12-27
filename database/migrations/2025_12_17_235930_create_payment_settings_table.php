<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('gateway', ['midtrans','tripay']);
            $table->enum('environment', ['sandbox','production'])->default('sandbox');

            $table->text('server_key')->nullable();
            $table->text('client_key')->nullable();
            $table->string('merchant_id')->nullable();

            $table->text('api_key')->nullable();
            $table->text('private_key')->nullable();

            $table->string('callback_url')->nullable();
            $table->string('return_url')->nullable();

            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique('gateway');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
