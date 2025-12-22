<?php

namespace App\Imports;

use App\Models\Guru;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GuruImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Guru([
            
            'nama'           => $row['nama'],
            'email'          => $row['email'],
            'nip'            => $row['nip'],
            'nuptk'          => $row['nuptk'],            
            'telepon'        => $row['telepon'],
            'alamat'         => $row['alamat'],
            'status'         => $row['status'],
            'password'       => Hash::make('123456'), // default password
        ]);
    }
}
