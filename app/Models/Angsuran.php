<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Angsuran extends Model
{
    protected $fillable = [
        'pinjaman_id',
        'tanggal_bayar',
        'cicilan_ke',
        'angsuran_pokok',
        'angsuran_jasa',
        'denda',
        'total_bayar',
        'keterangan',
        'created_by',
    ];

    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
