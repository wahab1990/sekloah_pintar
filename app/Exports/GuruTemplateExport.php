<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class GuruTemplateExport implements FromArray
{
    public function array(): array
    {
        return [
            [

                'nama',
                'email',
                'nip',
                'nuptk',
                'telepon',
                'alamat',
                'status'
            ],
            [

                '',
                '',
                '',
                '',
                '',
                '',
                'aktif'
            ],
        ];
    }
}
