<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Canteen extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'lokasi', 'deskripsi'];

    public function staff()
    {
        return $this->hasMany(CanteenStaff::class);
    }

    public function products()
{
    return $this->hasMany(Product::class, 'canteen_id');
}

}
