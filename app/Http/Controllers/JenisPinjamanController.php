<?php

namespace App\Http\Controllers;

use App\Models\JenisPinjaman;
use Illuminate\Http\Request;

class JenisPinjamanController extends Controller
{
    /**
     * Tampilkan daftar jenis pinjaman.
     */
    public function index()
    {
        $jenisPinjamans = JenisPinjaman::orderBy('kode')->paginate(10);

        return view('jenis_pinjaman.index', compact('jenisPinjamans'));
    }

    /**
     * Tampilkan form tambah jenis pinjaman.
     */
    public function create()
    {
        return view('jenis_pinjaman.create');
    }

    /**
     * Simpan jenis pinjaman baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'       => 'required|string|max:10|unique:jenis_pinjamans,kode',
            'nama'       => 'required|string|max:100',
            'bunga_flat' => 'required|numeric|min:0',
            'lama_max'   => 'required|integer|min:1',
        ]);

        JenisPinjaman::create($validated);

        return redirect()->route('jenis_pinjaman.index')
            ->with('success', 'Jenis pinjaman berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail jenis pinjaman.
     */
    public function show(JenisPinjaman $jenis_pinjaman)
    {
        return view('jenis_pinjaman.detail', compact('jenis_pinjaman'));
    }

    /**
     * Tampilkan form edit jenis pinjaman.
     */
    public function edit(JenisPinjaman $jenis_pinjaman)
    {
        return view('jenis_pinjaman.edit', compact('jenis_pinjaman'));
    }

    /**
     * Update data jenis pinjaman.
     */
    public function update(Request $request, JenisPinjaman $jenisPinjaman)
    {
        $validated = $request->validate([
            'kode'       => 'required|string|max:10|unique:jenis_pinjamans,kode,' . $jenisPinjaman->id,
            'nama'       => 'required|string|max:100',
            'bunga_flat' => 'required|numeric|min:0',
            'lama_max'   => 'required|integer|min:1',
        ]);

        $jenisPinjaman->update($validated);

        return redirect()->route('jenis_pinjaman.index')
            ->with('success', 'Jenis pinjaman berhasil diperbarui.');
    }

    /**
     * Hapus data jenis pinjaman.
     */
    public function destroy(JenisPinjaman $jenis_pinjaman)
    {
        $jenis_pinjaman->delete();

        return redirect()->route('jenis_pinjaman.index')
            ->with('success', 'Jenis pinjaman berhasil dihapus.');
    }
}
