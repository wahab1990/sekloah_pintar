<?php

// app/Models/IzinLog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IzinLog extends Model
{
    protected $fillable = ['izin_id', 'event', 'actor_id', 'actor_role', 'note'];
}
