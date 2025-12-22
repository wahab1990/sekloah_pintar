<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = ['kode', 'nama', 'kategori'];

    public function lines()
    {
        return $this->hasMany(JournalEntryLine::class);
    }
    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (Account::where('kode', $model->kode)->where('id', '!=', $model->id)->exists()) {
                throw new \Exception("Kode akun {$model->kode} sudah digunakan!");
            }
        });
        static::deleting(function ($account) {
            $default = [
                '1101',
                '1102',
                '1103',
                '1201',
                '1202',
                '2101',
                '2102',
                '2103',
                '3101',
                '3201',
                '4101',
                '4102',
                '4201',
                '4301',
                '5101',
                '5102',
                '5103',
                '5104',
                '5105',
            ];

            if (in_array($account->kode, $default)) {
                throw new \Exception("Akun bawaan tidak boleh dihapus.");
            }
        });
    }
}
