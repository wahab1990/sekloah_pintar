<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SiswaExport implements FromQuery, WithHeadings
{
    public function query()
    {
        return Siswa::query()->select([
            'nis',

            'nisn',
            'nik',
            'nama',
            'jenjang',
            'jk',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'golongan_darah',
            'tinggi_badan',
            'berat_badan',
            'alamat',
            'desa',
            'kecamatan',
            'kabupaten',
            'provinsi',
            'kode_pos',
            'no_hp',
            'nama_ayah',
            'pekerjaan_ayah',
            'nama_ibu',
            'pekerjaan_ibu',
            'status',
            'tahun_masuk',
            'catatan_kesehatan',
        ]);
    }

    public function headings(): array
    {
        return [
            'nis',
            'nisn',
            'nik',
            'nama',
            'jenjang',
            'jk',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'golongan_darah',
            'tinggi_badan',
            'berat_badan',
            'alamat',
            'desa',
            'kecamatan',
            'kabupaten',
            'provinsi',
            'kode_pos',
            'no_hp',
            'nama_ayah',
            'pekerjaan_ayah',
            'nama_ibu',
            'pekerjaan_ibu',
            'status',
            'tahun_masuk',
            'catatan_kesehatan',
        ];
    }
}
