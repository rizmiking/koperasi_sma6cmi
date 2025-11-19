<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * Tampilkan daftar semua anggota.
     */
    public function index()
    {
        // ambil data anggota terbaru, bisa pakai paginate juga
        $anggotas = Anggota::orderBy('created_at', 'desc')->paginate(10);

        // kirim ke view 'anggota.index'
        return view('anggota.index', compact('anggotas'));
    }

    /**
     * Tampilkan form tambah anggota.
     */
    public function create()
    {
        // hanya menampilkan form
        return view('anggota.create');
    }

    /**
     * Simpan data anggota baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $validated = $request->validate([
            'no_anggota'    => 'required|string|max:20|unique:anggotas,no_anggota',
            'nama'          => 'required|string|max:100',
            'nik'           => 'nullable|string|max:20',
            'tempat_lahir'  => 'nullable|string|max:50',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string',
            'no_telp'       => 'nullable|string|max:20',
            'pekerjaan'     => 'nullable|string|max:50',
            'tgl_masuk'     => 'nullable|date',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        // 2. Simpan ke database
        Anggota::create($validated);

        // 3. Redirect kembali ke index dengan pesan sukses
        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail 1 anggota (opsional).
     */
    public function show(Anggota $anggota)
    {
        // otomatis load berdasarkan route model binding
        return view('anggota.detail', compact('anggota'));
    }

    /**
     * Tampilkan form edit anggota.
     */
    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    /**
     * Update data anggota di database.
     */
    public function update(Request $request, Anggota $anggota)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'no_anggota'    => 'required|string|max:20|unique:anggotas,no_anggota,' . $anggota->id,
            'nama'          => 'required|string|max:100',
            'nik'           => 'nullable|string|max:20',
            'tempat_lahir'  => 'nullable|string|max:50',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string',
            'no_telp'       => 'nullable|string|max:20',
            'pekerjaan'     => 'nullable|string|max:50',
            'tgl_masuk'     => 'nullable|date',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        // 2. Update ke database
        $anggota->update($validated);

        // 3. Redirect ke index
        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Hapus data anggota.
     */
    public function destroy(Anggota $anggota)
    {
        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }
}
