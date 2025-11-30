<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran - {{ $anggota->nama ?? 'Anggota' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            box-sizing: border-box;
        }

        body {
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 2px 4px;
            vertical-align: top;
        }

        .no-border {
            border: none !important;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .underline {
            text-decoration: underline;
        }

        .small {
            font-size: 10px;
        }

        .title {
            font-size: 14px;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

    {{-- TABEL UTAMA --}}
    <table>
        <tr>
            {{-- Logo --}}
            <td rowspan="4" style="width: 80px; text-align:center;">
                {{-- kalau ada logo, pakai asset() --}}
                {{-- <img src="{{ asset('images/logo-koperasi.png') }}" alt="Logo" style="max-width:70px;"> --}}
                LOGO
            </td>
            <td colspan="4" class="text-center title">
                KOPERASI KELUARGA DAN KARYAWAN
            </td>
        </tr>
        <tr>
            <td colspan="4" class="text-center bold">
                (KEKAR)
            </td>
        </tr>
        <tr>
            <td colspan="4" class="text-center bold">
                SMA NEGERI 6 CIMAHI
            </td>
        </tr>
        <tr>
            <td colspan="4" class="text-center bold underline">
                STRUK PEMBAYARAN
            </td>
        </tr>

        {{-- BARIS DATA ANGGOTA --}}
        <tr>
            <td class="bold">Nama</td>
            <td colspan="4">
                {{ $anggota->nama ?? '-' }}
            </td>
        </tr>
        <tr>
            <td class="bold">No. Anggota</td>
            <td style="width: 80px;">
                {{ $anggota->no_anggota ?? '-' }}
            </td>
            <td class="bold" style="width: 60px;">Bulan</td>
            <td colspan="2">
                {{-- contoh: tanggal transaksi --}}
                {{ \Carbon\Carbon::parse($transaksi->tanggal ?? now())->format('d/m/Y') }}
            </td>
        </tr>
        <tr>
            <td class="bold">Cicilan Ke</td>
            <td>
                {{-- kalau ada angsuran --}}
                {{ $transaksi->cicilan_ke ?? 0 }}
            </td>
            <td colspan="3"></td>
        </tr>

        {{-- BAGIAN JUMLAH SIMPANAN --}}
        <tr>
            <td rowspan="3" class="bold" style="vertical-align: top;">
                Jumlah Simpanan
            </td>
            <td class="small">√ Yang Lalu</td>
            <td style="width: 40px;">Rp</td>
            <td colspan="2" class="text-right">
                {{ number_format($transaksi->simpanan_lalu ?? 0, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td class="small">√ Yang Sekarang</td>
            <td>Rp</td>
            <td colspan="2" class="text-right">
                {{ number_format($transaksi->simpanan_sekarang ?? 0, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td class="bold">Pokok Pinjaman</td>
            <td>Rp</td>
            <td colspan="2" class="text-right">
                {{ number_format($pinjaman->pokok_pinjaman ?? 0, 0, ',', '.') }}
            </td>
        </tr>

        {{-- BAGIAN PEMBAYARAN --}}
        <tr>
            <td rowspan="7" class="bold" style="vertical-align: top;">
                Pembayaran
            </td>
            <td class="small">√ Angs. Pinjaman</td>
            <td>Rp</td>
            <td colspan="2" class="text-right">
                {{ number_format($transaksi->angsuran_pinjaman ?? 0, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td class="small">√ Jasa</td>
            <td>Rp</td>
            <td colspan="2" class="text-right">
                {{ number_format($transaksi->jasa ?? 0, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td class="small">√ Simp. Pokok</td>
            <td>Rp</td>
            <td colspan="2" class="text-right">
                {{ number_format($transaksi->simpanan_pokok ?? 0, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td class="small">√ Simp. Wajib</td>
            <td>Rp</td>
            <td colspan="2" class="text-right">
                {{ number_format($transaksi->simpanan_wajib ?? 0, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td class="small">√ Simp. Sukarela</td>
            <td>Rp</td>
            <td colspan="2" class="text-right">
                {{ number_format($transaksi->simpanan_sukarela ?? 0, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td class="bold small">√ Jumlah</td>
            <td>Rp</td>
            <td colspan="2" class="text-right bold">
                {{ number_format($transaksi->total_bayar ?? 0, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td class="bold small">√ Sisa Pinjaman</td>
            <td>Rp</td>
            <td colspan="2" class="text-right bold">
                {{ number_format($pinjaman->sisa_pinjaman ?? 0, 0, ',', '.') }}
            </td>
        </tr>

        {{-- TANGGAL & TTD --}}
        <tr>
            <td colspan="5" class="no-border" style="border-top:1px solid #000; padding-top:8px;">
                <table style="width:100%; border-collapse:collapse; border:none;">
                    <tr>
                        <td class="no-border"></td>
                        <td class="no-border text-right small">
                            Cimahi,
                            {{ \Carbon\Carbon::parse($transaksi->tanggal ?? now())->format('F Y') }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="no-border">
                            <table style="width:100%; border-collapse:collapse; margin-top:8px;">
                                <tr>
                                    <td class="text-center small bold" style="border:1px solid #000;">Ketua,</td>
                                    <td class="text-center small bold" style="border:1px solid #000;">Bendahara,</td>
                                    <td class="text-center small bold" style="border:1px solid #000;">Sekretaris,</td>
                                </tr>
                                <tr style="height:60px;">
                                    <td class="text-center" style="border:1px solid #000;">
                                        {{-- tanda tangan ketua (bisa pakai gambar) --}}
                                    </td>
                                    <td class="text-center" style="border:1px solid #000;">
                                        {{-- ttd bendahara --}}
                                    </td>
                                    <td class="text-center" style="border:1px solid #000;">
                                        {{-- ttd sekretaris --}}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center small" style="border:1px solid #000;">
                                        Dedi Farid S, S.Pd, M.Pd
                                    </td>
                                    <td class="text-center small" style="border:1px solid #000;">
                                        Tini Nurdina, S. M.Pd
                                    </td>
                                    <td class="text-center small" style="border:1px solid #000;">
                                        Ani Nuraini, M.Pd
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Tombol Print --}}
    <div class="no-print" style="margin-top:10px; text-align:center;">
        <button onclick="window.print()">
            Cetak Struk
        </button>
    </div>

</body>

</html>
