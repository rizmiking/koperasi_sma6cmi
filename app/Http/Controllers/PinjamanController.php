<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Anggota;
use App\Models\JenisPinjaman;
use Illuminate\Http\Request;

class PinjamanController extends Controller
{
    public function index()
    {
        $pinjamans = Pinjaman::with(['anggota', 'jenisPinjaman'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('pinjaman.index', compact('pinjamans'));
    }

    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $jenisPinjamans = JenisPinjaman::orderBy('nama')->get();

        return view('pinjaman.create', compact('anggotas', 'jenisPinjamans'));
    }

    public function store(Request $request)
    {
        // 1. Validasi basic dulu
        $validated = $request->validate([
            'no_pinjaman'       => 'required|string|max:50|unique:pinjamans,no_pinjaman',
            'anggota_id'        => 'required|exists:anggotas,id',
            'jenis_pinjaman_id' => 'required|exists:jenis_pinjamans,id',
            'tanggal'           => 'required|date',
            'pokok_pinjaman'    => 'required|numeric|min:0',
            // bunga_persen & lama_cicilan boleh kosong, nanti diisi dari jenis_pinjaman
            'bunga_persen'      => 'nullable|numeric|min:0',
            'lama_cicilan'      => 'nullable|integer|min:1',
            'angsuran_per_bulan'=> 'nullable|numeric|min:0',
            'status'            => 'required|in:aktif,lunas,menunggak',
        ]);

        // 2. Ambil JenisPinjaman terkait
        $jenis = JenisPinjaman::findOrFail($validated['jenis_pinjaman_id']);

        // 3. Tentukan bunga & lama cicilan berdasarkan jenis pinjaman
        $bungaPersen = $jenis->bunga_flat ?? 0;          // fallback 0 kalau null
        $lamaCicilan = $validated['lama_cicilan']
            ?? $jenis->lama_max                           // kalau input kosong, pakai lama_max
            ?? 1;                                         // fallback minimal 1 bulan

        // 4. Hitung angsuran per bulan (bunga flat)
        $pokok = $validated['pokok_pinjaman'];

        // total bunga = pokok * (bunga% / 100) * lama
        $totalBunga = $pokok * ($bungaPersen / 100) * $lamaCicilan;
        $totalBayar = $pokok + $totalBunga;
        $angsuranPerBulan = $lamaCicilan > 0
            ? round($totalBayar / $lamaCicilan)
            : 0;

        // 5. Simpan ke database (override field-field terkait)
        $pinjaman = Pinjaman::create([
            'no_pinjaman'        => $validated['no_pinjaman'],
            'anggota_id'         => $validated['anggota_id'],
            'jenis_pinjaman_id'  => $validated['jenis_pinjaman_id'],
            'tanggal'            => $validated['tanggal'],
            'pokok_pinjaman'     => $pokok,
            'bunga_persen'       => $bungaPersen,
            'lama_cicilan'       => $lamaCicilan,
            'angsuran_per_bulan' => $angsuranPerBulan,
            'status'             => $validated['status'],
        ]);

        return redirect()->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil ditambahkan.');
    }

    public function show(Pinjaman $pinjaman)
    {
        $pinjaman->load(['anggota', 'jenisPinjaman', 'angsurans']);

        return view('pinjaman.detail', compact('pinjaman'));
    }

    public function edit(Pinjaman $pinjaman)
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $jenisPinjamans = JenisPinjaman::orderBy('nama')->get();

        return view('pinjaman.edit', compact('pinjaman', 'anggotas', 'jenisPinjamans'));
    }

    public function update(Request $request, Pinjaman $pinjaman)
    {
        $validated = $request->validate([
            'no_pinjaman'       => 'required|string|max:50|unique:pinjamans,no_pinjaman,' . $pinjaman->id,
            'anggota_id'        => 'required|exists:anggotas,id',
            'jenis_pinjaman_id' => 'required|exists:jenis_pinjamans,id',
            'tanggal'           => 'required|date',
            'pokok_pinjaman'    => 'required|numeric|min:0',
            'bunga_persen'      => 'nullable|numeric|min:0',
            'lama_cicilan'      => 'nullable|integer|min:1',
            'angsuran_per_bulan'=> 'nullable|numeric|min:0',
            'status'            => 'required|in:aktif,lunas,menunggak',
        ]);

        $jenis = JenisPinjaman::findOrFail($validated['jenis_pinjaman_id']);

        $bungaPersen = $jenis->bunga_flat ?? 0;
        $lamaCicilan = $validated['lama_cicilan']
            ?? $jenis->lama_max
            ?? 1;

        $pokok = $validated['pokok_pinjaman'];

        $totalBunga = $pokok * ($bungaPersen / 100) * $lamaCicilan;
        $totalBayar = $pokok + $totalBunga;
        $angsuranPerBulan = $lamaCicilan > 0
            ? round($totalBayar / $lamaCicilan)
            : 0;

        $pinjaman->update([
            'no_pinjaman'        => $validated['no_pinjaman'],
            'anggota_id'         => $validated['anggota_id'],
            'jenis_pinjaman_id'  => $validated['jenis_pinjaman_id'],
            'tanggal'            => $validated['tanggal'],
            'pokok_pinjaman'     => $pokok,
            'bunga_persen'       => $bungaPersen,
            'lama_cicilan'       => $lamaCicilan,
            'angsuran_per_bulan' => $angsuranPerBulan,
            'status'             => $validated['status'],
        ]);

        return redirect()->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil diperbarui.');
    }

    public function destroy(Pinjaman $pinjaman)
    {
        $pinjaman->delete();

        return redirect()->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil dihapus.');
    }
}
