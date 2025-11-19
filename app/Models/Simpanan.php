<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Simpanan extends Model
{
     protected $fillable = [
        'anggota_id',
        'jenis_simpanan_id',
        'tanggal',
        'bulan_periode',
        'tipe_transaksi',
        'nominal',
        'keterangan',
        'created_by',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function jenisSimpanan()
    {
        return $this->belongsTo(JenisSimpanan::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}