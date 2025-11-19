<?php

namespace App\Http\Controllers;

use App\Models\JenisSimpanan;
use Illuminate\Http\Request;

class JenisSimpananController extends Controller
{
    /**
     * Tampilkan daftar jenis simpanan.
     */
    public function index()
    {
        $jenisSimpanans = JenisSimpanan::orderBy('kode')->get();

        return view('jenis_simpanan.index', compact('jenisSimpanans'));
    }

    /**
     * Tampilkan form tambah jenis simpanan.
     */
    public function create()
    {
        return view('jenis_simpanan.create');
    }

    /**
     * Simpan jenis simpanan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'       => 'required|string|max:10|unique:jenis_simpanans,kode',
            'nama'       => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:100',
        ]);

        JenisSimpanan::create($validated);

        return redirect()->route('jenis_simpanan.index')
                         ->with('success', 'Jenis simpanan berhasil ditambahkan.');
    }

    /**
     * (Opsional) Tampilkan detail satu jenis simpanan.
     */
    public function show(JenisSimpanan $jenisSimpanan)
    {
        return view('jenis_simpanan.show', compact('jenisSimpanan'));
    }

    /**
     * Tampilkan form edit jenis simpanan.
     */
    public function edit(JenisSimpanan $jenisSimpanan)
    {
        return view('jenis_simpanan.edit', compact('jenisSimpanan'));
    }

    /**
     * Update jenis simpanan.
     */
    public function update(Request $request, JenisSimpanan $jenisSimpanan)
    {
        $validated = $request->validate([
            'kode'       => 'required|string|max:10|unique:jenis_simpanans,kode,' . $jenisSimpanan->id,
            'nama'       => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:100',
        ]);

        $jenisSimpanan->update($validated);

        return redirect()->route('jenis_simpanan.index')
                         ->with('success', 'Jenis simpanan berhasil diperbarui.');
    }

    /**
     * Hapus jenis simpanan.
     */
    public function destroy(JenisSimpanan $jenisSimpanan)
    {
        // Catatan bisnis:
        // Kalau sudah dipakai di tabel simpanans, idealnya dicek dulu sebelum hapus.
        $jenisSimpanan->delete();

        return redirect()->route('jenis_simpanan.index')
                         ->with('success', 'Jenis simpanan berhasil dihapus.');
    }
}
