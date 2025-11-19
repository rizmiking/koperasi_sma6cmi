<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapSimpananController extends Controller
{
    /**
     * Rekap total simpanan per anggota.
     */
    public function index(Request $request)
    {
        // (opsional) filter periode
        $bulanPeriode = $request->input('bulan_periode'); // format: YYYY-MM atau null

        $query = DB::table('anggotas as a')
            ->leftJoin('simpanans as s', 's.anggota_id', '=', 'a.id');

        // kalau mau filter per bulan
        if ($bulanPeriode) {
            $query->where('s.bulan_periode', $bulanPeriode);
        }

        $rekap = $query
            ->select(
                'a.id',
                'a.no_anggota',
                'a.nama',
                DB::raw("
                    COALESCE(SUM(
                        CASE
                            WHEN s.tipe_transaksi = 'setor' THEN s.nominal
                            WHEN s.tipe_transaksi = 'tarik' THEN -s.nominal
                            ELSE 0
                        END
                    ), 0) as total_simpanan
                ")
            )
            ->groupBy('a.id', 'a.no_anggota', 'a.nama')
            ->orderBy('a.nama')
            ->paginate(20); // bisa kamu ganti jadi ->get() kalau nggak mau paginate

        return view('rekap_simpanan.index', [
            'rekap'        => $rekap,
            'bulanPeriode' => $bulanPeriode,
        ]);
    }
}
