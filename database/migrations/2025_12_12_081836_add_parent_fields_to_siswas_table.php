<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {

            // DATA KK & NIK ORANG TUA
            $table->string('no_kk')->nullable()->after('scan_kis');

            $table->string('nik_ayah')->nullable()->after('no_kk');
            $table->string('nik_ibu')->nullable()->after('nik_ayah');

            // PENDIDIKAN ORANG TUA
            $table->string('pendidikan_ayah')->nullable()->after('nik_ibu');
            $table->string('pendidikan_ibu')->nullable()->after('pendidikan_ayah');

            // PENGHASILAN ORANG TUA
            $table->string('penghasilan_ayah')->nullable()->after('pendidikan_ibu');
            $table->string('penghasilan_ibu')->nullable()->after('penghasilan_ayah');

            // NOMOR HP AYAH & IBU
            $table->string('no_hp_ayah')->nullable()->after('penghasilan_ibu');
            $table->string('no_hp_ibu')->nullable()->after('no_hp_ayah');

            // STATUS HIDUP / MENINGGAL
            $table->enum('status_ayah', ['hidup', 'meninggal'])
                ->default('hidup')
                ->after('no_hp_ibu');

            $table->enum('status_ibu', ['hidup', 'meninggal'])
                ->default('hidup')
                ->after('status_ayah');
        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn([
                'no_kk',
                'nik_ayah',
                'nik_ibu',
                'pendidikan_ayah',
                'pendidikan_ibu',
                'penghasilan_ayah',
                'penghasilan_ibu',
                'no_hp_ayah',
                'no_hp_ibu',
                'status_ayah',
                'status_ibu',
            ]);
        });
    }
};
