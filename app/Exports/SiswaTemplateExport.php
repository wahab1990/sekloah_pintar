<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class SiswaTemplateExport implements FromArray
{
    public function array(): array
    {
        return [
            [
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
                'tahun_masuk',
                'catatan_kesehatan',
            ],
            // contoh baris input kosong
            [
                '',                
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',                
                '',
                '',                
            ],
        ];
    }
}
