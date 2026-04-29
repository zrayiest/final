<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alamat extends Model
{
    protected $table = 'alamats';
    protected $fillable = ['id_user', 'detail_jalan', 'patokan', 'latitude', 'longitude'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
