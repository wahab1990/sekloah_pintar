<?php

namespace App\Exports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GuruExport implements FromQuery, WithHeadings
{
    public function query()
    {
        return Guru::query()->select([
            'jenis_tugas',
            'jabatan',
            'nama',
            'email',
            'nip',
            'nuptk',            
            'telepon',
            'alamat',
            'status'
        ]);
    }

    public function headings(): array
    {
        return [
            
            'jenis_tugas',
            'jabatan',            
            'nama',
            'email',
            'nip',
            'nuptk',            
            'telepon',
            'alamat',
            'status'
        ];
    }
}
