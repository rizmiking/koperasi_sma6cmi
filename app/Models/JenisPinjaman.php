<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPinjaman extends Model
{
    protected $fillable = ['nama', 'bunga_flat', 'lama_max'];

    public function pinjamans()
    {
        return $this->hasMany(Pinjaman::class);
    }
}
