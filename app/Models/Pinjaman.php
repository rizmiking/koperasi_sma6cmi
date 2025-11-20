<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    protected $table = 'pinjamans';

    protected $fillable = [
        'no_pinjaman',
        'anggota_id',
        'jenis_pinjaman_id',
        'tanggal',
        'pokok_pinjaman',
        'bunga_persen',
        'lama_cicilan',
        'angsuran_per_bulan',
        'status',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function jenisPinjaman()
    {
        return $this->belongsTo(JenisPinjaman::class, 'jenis_pinjaman_id');
    }

    public function angsurans()
    {
        return $this->hasMany(Angsuran::class);
    }
}
