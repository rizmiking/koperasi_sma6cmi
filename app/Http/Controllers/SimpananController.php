<?php

namespace App\Http\Controllers;

use App\Models\Simpanan;
use App\Models\Anggota;
use App\Models\JenisSimpanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpananController extends Controller
{
    /**
     * Tampilkan daftar transaksi simpanan.
     */
    public function index()
    {
        // eager load relasi supaya tidak N+1
        $simpanans = Simpanan::with(['anggota', 'jenisSimpanan'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('simpanan.index', compact('simpanans'));
    }

    /**
     * Tampilkan form tambah transaksi simpanan (setor/tarik).
     */
    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $jenisSimpanans = JenisSimpanan::orderBy('kode')->get();

        return view('simpanan.create', compact('anggotas', 'jenisSimpanans'));
    }

    /**
     * Simpan transaksi simpanan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id'         => 'required|exists:anggotas,id',
            'jenis_simpanan_id'  => 'required|exists:jenis_simpanans,id',
            'tanggal'            => 'required|date',
            'bulan_periode'      => 'required|string|size:7', // format YYYY-MM, bisa kamu custom lagi
            'tipe_transaksi'     => 'required|in:setor,tarik',
            'nominal'            => 'required|numeric|min:0',
            'keterangan'         => 'nullable|string|max:150',
        ]);

        $validated['created_by'] = Auth::id();

        Simpanan::create($validated);

        return redirect()->route('simpanan.index')
            ->with('success', 'Transaksi simpanan berhasil ditambahkan.');
    }

    /**
     * (Opsional) detail 1 transaksi simpanan.
     */
    public function show(Simpanan $simpanan)
    {
        $simpanan->load(['anggota', 'jenisSimpanan', 'creator']);

        return view('simpanan.detail', compact('simpanan'));
    }

    /**
     * Tampilkan form edit transaksi simpanan.
     * (kalau secara bisnis kamu mengizinkan transaksi di-edit)
     */
    public function edit(Simpanan $simpanan)
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $jenisSimpanans = JenisSimpanan::orderBy('kode')->get();

        return view('simpanan.edit', compact('simpanan', 'anggotas', 'jenisSimpanans'));
    }

    /**
     * Update transaksi simpanan.
     */
    public function update(Request $request, Simpanan $simpanan)
    {
        $validated = $request->validate([
            'anggota_id'         => 'required|exists:anggotas,id',
            'jenis_simpanan_id'  => 'required|exists:jenis_simpanans,id',
            'tanggal'            => 'required|date',
            'bulan_periode'      => 'required|string|size:7',
            'tipe_transaksi'     => 'required|in:setor,tarik',
            'nominal'            => 'required|numeric|min:0',
            'keterangan'         => 'nullable|string|max:150',
        ]);

        $simpanan->update($validated);

        return redirect()->route('simpanan.index')
            ->with('success', 'Transaksi simpanan berhasil diperbarui.');
    }

    public function struk(Simpanan $simpanan)
    {
        // ambil relasi anggota + jenis_simpanan
        $simpanan->load(['anggota', 'jenisSimpanan']);

        $anggota = $simpanan->anggota;

        // contoh hitung saldo sebelumnya (opsional, boleh dihapus kalau belum perlu)
        // di sini: total nominal simpanan anggota sebelum tanggal transaksi ini
        $saldoLalu = Simpanan::where('anggota_id', $simpanan->anggota_id)
            ->where('tanggal', '<', $simpanan->tanggal)
            ->sum('nominal');

        $saldoSekarang = $saldoLalu + $simpanan->nominal;

        return view('simpanan.struk', compact(
            'simpanan',
            'anggota',
            'saldoLalu',
            'saldoSekarang'
        ));
    }

    /**
     * Hapus transaksi simpanan.
     */
    public function destroy(Simpanan $simpanan)
    {
        $simpanan->delete();

        return redirect()->route('simpanan.index')
            ->with('success', 'Transaksi simpanan berhasil dihapus.');
    }
}
