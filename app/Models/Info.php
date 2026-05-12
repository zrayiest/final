<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Info extends Model
{
    protected $table = 'infos';
    protected $fillable = ['isi', 'status_aktif'];
    protected $casts = [
        'status_aktif' => 'boolean',
    ];
}
