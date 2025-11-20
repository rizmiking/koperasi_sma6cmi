<?php

namespace Database\Seeders;

use App\Models\JenisPinjaman;
use Illuminate\Database\Seeder;

class JenisPinjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Contoh 1: Pinjaman Reguler
        JenisPinjaman::create([
            'kode'        => 'PR',
            'nama'        => 'Pinjaman Reguler',
            'bunga_flat'  => 1.50,     // 1.5% per bulan (misal)
            'lama_max'    => 24,       // maksimal 24 bulan
    
        ]);

        // Contoh 2: Pinjaman Barang / Konsumtif
        JenisPinjaman::create([
            'kode'        => 'PB',
            'nama'        => 'Pinjaman Barang',
            'bunga_flat'  => 1.20,
            'lama_max'    => 12,
        ]);

        // Contoh 3: Pinjaman Darurat
        JenisPinjaman::create([
            'kode'        => 'PD',
            'nama'        => 'Pinjaman Darurat',
            'bunga_flat'  => 0.80,
            'lama_max'    => 6,
        ]);
    }
}
