<?php
namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Siswa([
            'nis'                   => $row['nis'],            
            'nisn'                  => $row['nisn'],
            'nik'                   => $row['nik'],
            'nama'                  => $row['nama'],
            'jenjang'               => $row['jenjang'],
            'jk'                    => $row['jk'],
            'tempat_lahir'          => $row['tempat_lahir'],
            'tanggal_lahir'         => $row['tanggal_lahir'],
            'jenis_kelamin'         => $row['jenis_kelamin'],
            'golongan_darah'        => $row['golongan_darah'],
            'tinggi_badan'          => $row['tinggi_badan'],
            'berat_badan'           => $row['berat_badan'],
            'alamat'                => $row['alamat'],
            'desa'                  => $row['desa'],
            'kecamatan'             => $row['kecamatan'],
            'kabupaten'             => $row['kabupaten'],
            'provinsi'              => $row['provinsi'],
            'kode_pos'              => $row['kode_pos'],
            'no_hp'                 => $row['no_hp'],
            'nama_ayah'             => $row['nama_ayah'],
            'pekerjaan_ayah'        => $row['pekerjaan_ayah'],
            'nama_ibu'              => $row['nama_ibu'],
            'pekerjaan_ibu'         => $row['pekerjaan_ibu'],            
            'tahun_masuk'           => $row['tahun_masuk'],            
            'catatan_kesehatan'     => $row['catatan_kesehatan'],
        ]);
    }
}
