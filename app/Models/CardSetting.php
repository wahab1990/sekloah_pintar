<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardSetting extends Model
{
    protected $fillable = ['type', 'template_id', 'kop_kartu', 'barcode', 'qrcode'];

    public function template()
    {
        return $this->belongsTo(CardTemplate::class, 'template_id');
    }
}
