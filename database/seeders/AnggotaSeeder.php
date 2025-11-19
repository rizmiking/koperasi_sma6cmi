<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Anggota::create([
            'no_anggota'    => 'AGT-001',
            'nama'          => 'Budi Santoso',
            'nik'           => '3201010101010001',
            'tempat_lahir'  => 'Bandung',
            'tanggal_lahir' => '1990-01-10',
            'alamat'        => 'Jl. Sukajadi No. 1, Bandung',
            'no_telp'       => '081234567001',
            'pekerjaan'     => 'Karyawan Swasta',
            'tgl_masuk'     => '2024-01-01',
            'status'        => 'aktif',
        ]);

        Anggota::create([
            'no_anggota'    => 'AGT-002',
            'nama'          => 'Siti Aminah',
            'nik'           => '3201010101010002',
            'tempat_lahir'  => 'Cimahi',
            'tanggal_lahir' => '1992-05-20',
            'alamat'        => 'Jl. Melati No. 2, Cimahi',
            'no_telp'       => '081234567002',
            'pekerjaan'     => 'Guru',
            'tgl_masuk'     => '2024-02-15',
            'status'        => 'aktif',
        ]);

        Anggota::create([
            'no_anggota'    => 'AGT-003',
            'nama'          => 'Andi Setiawan',
            'nik'           => '3201010101010003',
            'tempat_lahir'  => 'Garut',
            'tanggal_lahir' => '1988-09-12',
            'alamat'        => 'Jl. Mawar No. 3, Garut',
            'no_telp'       => '081234567003',
            'pekerjaan'     => 'Wiraswasta',
            'tgl_masuk'     => '2024-03-10',
            'status'        => 'nonaktif',
        ]);
    }
}
