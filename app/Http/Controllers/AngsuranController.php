<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Http\Request;

class AngsuranController extends Controller
{
    /**
     * Tampilkan daftar angsuran.
     * Opsional: bisa difilter per pinjaman_id (?pinjaman_id=...)
     */
    public function index(Request $request)
    {
        $query = Angsuran::with(['Pinjaman', 'creator'])
            ->orderBy('tanggal_bayar', 'desc')
            ->orderBy('id', 'desc');

        if ($request->has('pinjaman_id') && $request->pinjaman_id) {
            $query->where('pinjaman_id', $request->pinjaman_id);
        }

        $pinjamanTerfilter = null;

        if ($request->filled('pinjaman_id')) {
            $query->where('pinjaman_id', $request->pinjaman_id);
            $pinjamanTerfilter = Pinjaman::with('anggota')->find($request->pinjaman_id);
        }


        $angsurans = $query->paginate(10);

        $daftarPinjaman = Pinjaman::with('anggota')
            ->orderBy('no_pinjaman')
            ->get();

        return view('angsuran.index', compact('angsurans', 'pinjamanTerfilter', 'daftarPinjaman'));
    }

    /**
     * Tampilkan form tambah angsuran.
     * Bisa untuk semua pinjaman, atau langsung untuk satu pinjaman tertentu.
     */
    public function create(Request $request)
    {
        $pinjamans = Pinjaman::orderBy('tanggal', 'desc')
            ->orderBy('no_pinjaman')
            ->get();

        // Kalau form dibuka dari detail pinjaman, kita bisa auto-select
        $pinjamanTerpilih = null;
        if ($request->has('pinjaman_id')) {
            $pinjamanTerpilih = Pinjaman::find($request->pinjaman_id);
        }

        return view('angsuran.create', compact('pinjamans', 'pinjamanTerpilih'));
    }

    /**
     * Simpan angsuran baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pinjaman_id'     => 'required|exists:pinjamans,id',
            'tanggal_bayar'   => 'required|date',
            'cicilan_ke'      => 'required|integer|min:1',
            'angsuran_pokok'  => 'required|numeric|min:0',
            'angsuran_jasa'   => 'required|numeric|min:0',
            'denda'           => 'nullable|numeric|min:0',
            'total_bayar'     => 'nullable|numeric|min:0', // bisa kita hitung ulang
            'keterangan'      => 'nullable|string|max:255',
        ]);

        // Hitung total_bayar kalau tidak diisi atau 0
        $angsuranPokok = $validated['angsuran_pokok'];
        $angsuranJasa  = $validated['angsuran_jasa'];
        $denda         = $validated['denda'] ?? 0;

        if (empty($validated['total_bayar']) || $validated['total_bayar'] == 0) {
            $validated['total_bayar'] = $angsuranPokok + $angsuranJasa + $denda;
        }



        Angsuran::create($validated);

        return redirect()
            ->route('angsuran.index', ['pinjaman_id' => $validated['pinjaman_id']])
            ->with('success', 'Data angsuran berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail satu angsuran.
     */
    public function show(Angsuran $angsuran)
    {
        $angsuran->load(['pinjaman.anggota', 'creator']);

        return view('angsuran.detail', compact('angsuran'));
    }

    /**
     * Tampilkan form edit angsuran.
     */
    public function edit(Angsuran $angsuran)
    {
        $pinjamans = Pinjaman::orderBy('tanggal', 'desc')
            ->orderBy('no_pinjaman')
            ->get();

        return view('angsuran.edit', compact('angsuran', 'pinjamans'));
    }

    /**
     * Update data angsuran.
     */
    public function update(Request $request, Angsuran $angsuran)
    {
        $validated = $request->validate([
            'pinjaman_id'     => 'required|exists:pinjamans,id',
            'tanggal_bayar'   => 'required|date',
            'cicilan_ke'      => 'required|integer|min:1',
            'angsuran_pokok'  => 'required|numeric|min:0',
            'angsuran_jasa'   => 'required|numeric|min:0',
            'denda'           => 'nullable|numeric|min:0',
            'total_bayar'     => 'nullable|numeric|min:0',
            'keterangan'      => 'nullable|string|max:255',
        ]);

        $angsuranPokok = $validated['angsuran_pokok'];
        $angsuranJasa  = $validated['angsuran_jasa'];
        $denda         = $validated['denda'] ?? 0;

        if (empty($validated['total_bayar']) || $validated['total_bayar'] == 0) {
            $validated['total_bayar'] = $angsuranPokok + $angsuranJasa + $denda;
        }

        // created_by biasanya tidak diubah saat update, jadi kita biarkan nilai lama.
        $angsuran->update($validated);

        return redirect()
            ->route('angsuran.index', ['pinjaman_id' => $validated['pinjaman_id']])
            ->with('success', 'Data angsuran berhasil diperbarui.');
    }

    public function struk(Angsuran $angsuran)
    {
        $angsuran->load(['pinjaman.anggota']);

        // mapping ke “$transaksi” & “$pinjaman” biar sesuai dengan Blade
        $transaksi = (object) [
            'tanggal'           => $angsuran->tanggal_bayar,
            'cicilan_ke'        => $angsuran->cicilan_ke,
            'angsuran_pinjaman' => $angsuran->angsuran_pokok,
            'jasa'              => $angsuran->angsuran_jasa,
            'simpanan_lalu'     => 0,               // isi dari logikamu
            'simpanan_sekarang' => 0,               // isi dari logikamu
            'simpanan_pokok'    => 0,
            'simpanan_wajib'    => 0,
            'simpanan_sukarela' => 0,
            'total_bayar'       => $angsuran->total_bayar,
        ];

        $pinjaman = (object) [
            'pokok_pinjaman' => $angsuran->pinjaman->pokok_pinjaman ?? 0,
            'sisa_pinjaman'  => $angsuran->pinjaman->sisa_pinjaman ?? 0, // kalau ada field
        ];

        $anggota = $angsuran->pinjaman->anggota;

        return view('angsuran.struk', compact('transaksi', 'pinjaman', 'anggota'));
    }


    /**
     * Hapus angsuran.
     */
    public function destroy(Angsuran $angsuran)
    {
        $pinjamanId = $angsuran->pinjaman_id;
        $angsuran->delete();

        return redirect()
            ->route('angsuran.index', ['pinjaman_id' => $pinjamanId])
            ->with('success', 'Data angsuran berhasil dihapus.');
    }
}
