<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSimpanan extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'keterangan'
    ];

    public function simpanans()
    {
        return $this->hasMany(Simpanan::class);
    }
}
