<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisSimpanan;

class JenisSimpananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        JenisSimpanan::create([
            'kode'       => 'SP',
            'nama'       => 'Simpanan Pokok',
            'keterangan' => 'Setoran awal wajib saat pertama kali menjadi anggota.',
        ]);

        JenisSimpanan::create([
            'kode'       => 'SW',
            'nama'       => 'Simpanan Wajib',
            'keterangan' => 'Simpanan rutin bulanan yang harus dibayar anggota.',
        ]);

        JenisSimpanan::create([
            'kode'       => 'SS',
            'nama'       => 'Simpanan Sukarela',
            'keterangan' => 'Simpanan tambahan yang boleh disetor kapan saja.',
        ]);
    }
}
