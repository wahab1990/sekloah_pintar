<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa_ppdb', function (Blueprint $table) {

            // =========================
            // AKADEMIK
            // =========================
            $table->enum('jenjang', ['PAUD','TK','SD','SMP','SMA','SMK','MA'])
                  ->nullable()
                  ->after('kelas_tujuan');

            $table->year('tahun_masuk')
                  ->nullable()
                  ->after('jenjang');

            // =========================
            // DATA ORANG TUA
            // =========================
            $table->string('nama_ayah')->nullable()->after('tahun_masuk');
            $table->string('nik_ayah')->nullable()->after('nama_ayah');
            $table->string('pekerjaan_ayah')->nullable()->after('nik_ayah');
            $table->string('pendidikan_ayah')->nullable()->after('pekerjaan_ayah');
            $table->string('penghasilan_ayah')->nullable()->after('pendidikan_ayah');
            $table->string('no_hp_ayah')->nullable()->after('penghasilan_ayah');
            $table->enum('status_ayah', ['hidup','meninggal'])->nullable()->after('no_hp_ayah');

            $table->string('nama_ibu')->nullable()->after('status_ayah');
            $table->string('nik_ibu')->nullable()->after('nama_ibu');
            $table->string('pekerjaan_ibu')->nullable()->after('nik_ibu');
            $table->string('pendidikan_ibu')->nullable()->after('pekerjaan_ibu');
            $table->string('penghasilan_ibu')->nullable()->after('pendidikan_ibu');
            $table->string('no_hp_ibu')->nullable()->after('penghasilan_ibu');
            $table->enum('status_ibu', ['hidup','meninggal'])->nullable()->after('no_hp_ibu');

            $table->string('no_kk')->nullable()->after('status_ibu');

            // =========================
            // KESEHATAN
            // =========================
            $table->enum('golongan_darah', ['A','B','AB','O'])->nullable()->after('no_kk');
            $table->integer('tinggi_badan')->nullable()->after('golongan_darah');
            $table->integer('berat_badan')->nullable()->after('tinggi_badan');
            $table->text('catatan_kesehatan')->nullable()->after('berat_badan');

            // =========================
            // DOKUMEN TAMBAHAN
            // =========================
            $table->string('scan_kis')->nullable()->after('scan_kip');
        });
    }

    public function down(): void
    {
        Schema::table('siswa_ppdb', function (Blueprint $table) {
            $table->dropColumn([
                'jenjang',
                'tahun_masuk',
                'nama_ayah',
                'nik_ayah',
                'pekerjaan_ayah',
                'pendidikan_ayah',
                'penghasilan_ayah',
                'no_hp_ayah',
                'status_ayah',
                'nama_ibu',
                'nik_ibu',
                'pekerjaan_ibu',
                'pendidikan_ibu',
                'penghasilan_ibu',
                'no_hp_ibu',
                'status_ibu',
                'no_kk',
                'golongan_darah',
                'tinggi_badan',
                'berat_badan',
                'catatan_kesehatan',
                'scan_kis',
            ]);
        });
    }
};
