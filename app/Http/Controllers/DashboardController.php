<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use App\Models\JenisPinjaman;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // 1. Kartu Ringkasan Utama
        // =========================

        // Total anggota aktif (sesuaikan kalau kamu punya field status di tabel anggota)
        $totalAnggota = Anggota::count();

        // Total pinjaman aktif
        $totalPinjamanAktif = Pinjaman::where('status', 'aktif')->count();

        // Total outstanding (sisa piutang sederhana: total pokok pinjaman aktif - total angsuran pokok yang sudah dibayar)
        $totalPokokPinjamanAktif = Pinjaman::where('status', 'aktif')->sum('pokok_pinjaman');

        $totalAngsuranPokokDibayar = Angsuran::whereHas('pinjaman', function ($q) {
            $q->where('status', 'aktif');
        })->sum('angsuran_pokok');

        $totalOutstanding = $totalPokokPinjamanAktif - $totalAngsuranPokokDibayar;

        // Total angsuran bulan ini (pokok + jasa + denda / atau pakai total_bayar)
        $awalBulanIni = Carbon::now()->startOfMonth();
        $akhirBulanIni = Carbon::now()->endOfMonth();

        $totalAngsuranBulanIni = Angsuran::whereBetween('tanggal_bayar', [$awalBulanIni, $akhirBulanIni])
            ->sum('total_bayar');

        // Total pinjaman lunas
        $totalPinjamanLunas = Pinjaman::where('status', 'lunas')->count();

        // Total pinjaman menunggak (kalau pakai status 'menunggak')
        $totalPinjamanMenunggak = Pinjaman::where('status', 'menunggak')->count();

        // =========================
        // 2. Grafik Angsuran per Bulan (12 bulan terakhir)
        // =========================

        $bulanKeBelakang = 12;

        $angsuranPerBulan = Angsuran::select(
            DB::raw('DATE_FORMAT(tanggal_bayar, "%Y-%m") as periode'),
            DB::raw('SUM(total_bayar) as total')
        )
            ->where('tanggal_bayar', '>=', Carbon::now()->subMonths($bulanKeBelakang)->startOfMonth())
            ->groupBy('periode')
            ->orderBy('periode')
            ->get();

        // Untuk mempermudah konsumsi di Blade / chart JS
        $labelsAngsuran = [];
        $dataAngsuran = [];

        // Biar bulan yang kosong tetap ada labelnya dengan nilai 0
        $periodeLoop = Carbon::now()->subMonths($bulanKeBelakang - 1)->startOfMonth();
        $now = Carbon::now()->startOfMonth();

        while ($periodeLoop <= $now) {
            $key = $periodeLoop->format('Y-m');
            $labelsAngsuran[] = $periodeLoop->isoFormat('MMM Y'); // ex: Jan 2025

            $record = $angsuranPerBulan->firstWhere('periode', $key);
            $dataAngsuran[] = $record ? (int) $record->total : 0;

            $periodeLoop->addMonth();
        }

        // =========================
        // 3. Grafik Pinjaman baru per bulan (12 bulan terakhir)
        // =========================

        $pinjamanPerBulan = Pinjaman::select(
            DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as periode'),
            DB::raw('COUNT(*) as total')
        )
            ->where('tanggal', '>=', Carbon::now()->subMonths($bulanKeBelakang)->startOfMonth())
            ->groupBy('periode')
            ->orderBy('periode')
            ->get();

        $labelsPinjaman = [];
        $dataPinjaman = [];

        $periodeLoop2 = Carbon::now()->subMonths($bulanKeBelakang - 1)->startOfMonth();

        while ($periodeLoop2 <= $now) {
            $key = $periodeLoop2->format('Y-m');
            $labelsPinjaman[] = $periodeLoop2->isoFormat('MMM Y');

            $record = $pinjamanPerBulan->firstWhere('periode', $key);
            $dataPinjaman[] = $record ? (int) $record->total : 0;

            $periodeLoop2->addMonth();
        }

        // =========================
        // 4. Ringkasan per Jenis Pinjaman
        // =========================

        $ringkasanJenisPinjaman = JenisPinjaman::select(
            'jenis_pinjamans.id',
            'jenis_pinjamans.nama',
            DB::raw('COUNT(pinjamans.id) as jumlah_pinjaman'),
            DB::raw('COALESCE(SUM(pinjamans.pokok_pinjaman),0) as total_pokok')
        )
            ->leftJoin('pinjamans', 'pinjamans.jenis_pinjaman_id', '=', 'jenis_pinjamans.id')
            ->groupBy('jenis_pinjamans.id', 'jenis_pinjamans.nama')
            ->orderBy('jenis_pinjamans.nama')
            ->get();

        // Pie chart data: nama jenis + total_pokok
        $pieLabelsJenis = $ringkasanJenisPinjaman->pluck('nama')->toArray();
        $pieDataJenis   = $ringkasanJenisPinjaman->pluck('total_pokok')->map(fn($v) => (int) $v)->toArray();

        // =========================
        // 5. Pinjaman aktif terbaru (limit 5–10)
        // =========================

        $pinjamanAktifTerbaru = Pinjaman::with('anggota')
            ->where('status', 'aktif')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // =========================
        // 6. Angsuran terbaru
        // =========================

        $angsuranTerbaru = Angsuran::with(['pinjaman.anggota'])
            ->orderBy('tanggal_bayar', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // =========================
        // 7. Pinjaman menunggak (opsional: top 5)
        // =========================

        $pinjamanMenunggak = Pinjaman::with('anggota')
            ->where('status', 'menunggak')
            ->orderBy('tanggal', 'asc')
            ->limit(5)
            ->get();

        // =========================
        // 8. Kirim ke view
        // =========================

        return view('dashboard.index', [
            // Cards
            'totalAnggota'           => $totalAnggota,
            'totalPinjamanAktif'     => $totalPinjamanAktif,
            'totalOutstanding'       => $totalOutstanding,
            'totalAngsuranBulanIni'  => $totalAngsuranBulanIni,
            'totalPinjamanLunas'     => $totalPinjamanLunas,
            'totalPinjamanMenunggak' => $totalPinjamanMenunggak,

            // Charts data
            'labelsAngsuran' => $labelsAngsuran,
            'dataAngsuran'   => $dataAngsuran,

            'labelsPinjaman' => $labelsPinjaman,
            'dataPinjaman'   => $dataPinjaman,

            'pieLabelsJenis' => $pieLabelsJenis,
            'pieDataJenis'   => $pieDataJenis,

            // Tables
            'pinjamanAktifTerbaru' => $pinjamanAktifTerbaru,
            'angsuranTerbaru'      => $angsuranTerbaru,
            'pinjamanMenunggak'    => $pinjamanMenunggak,
            'ringkasanJenisPinjaman' => $ringkasanJenisPinjaman,
        ]);
    }
}
