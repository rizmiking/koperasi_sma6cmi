@extends('layouts.app')

@section('title', 'Detail Pinjaman: ' . $pinjaman->no_pinjaman)

@section('content')

    <div class="space-y-6">
        <!-- Judul dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Detail Pinjaman No. {{ $pinjaman->no_pinjaman }}
            </h2>
            <div class="flex space-x-3">
                <!-- Tombol Tambah Angsuran (Contoh Aksi Terkait) -->
                <a href="{{ route('angsuran.create', ['pinjaman_id' => $pinjaman->id]) }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-green-600 hover:bg-green-700 transition duration-300">
                    <i class="fas fa-money-check-alt mr-2"></i>
                    Bayar Angsuran
                </a>
                <!-- Tombol Kembali -->
                <a href="{{ route('pinjaman.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        @php
            $status = $pinjaman->status;
            $statusText = ucfirst($status);
            $statusClasses =
                [
                    'aktif' => 'bg-indigo-600',
                    'lunas' => 'bg-green-600',
                    'menunggak' => 'bg-red-600',
                ][$status] ?? 'bg-gray-500';

            // Hitung total hutang (Pokok + Bunga)
            $totalHutang =
                $pinjaman->pokok_pinjaman +
                (($pinjaman->pokok_pinjaman * $pinjaman->bunga_persen) / 100) * $pinjaman->lama_cicilan;

            // FIX: Menggunakan 'total_bayar' sebagai argumen untuk sum()
            $angsuranTerbayar = $pinjaman->angsurans->sum('total_bayar') ?? 0;
            $sisaHutang = $totalHutang - $angsuranTerbayar;
        @endphp

        <!-- Card Detail Pinjaman Utama -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">

            <!-- Header Card: Anggota dan Status -->
            <div
                class="p-6 sm:p-8 border-b border-gray-200 {{ $statusClasses }} flex justify-between items-center text-white">
                <h3 class="text-2xl font-bold">
                    {{ $pinjaman->anggota->nama ?? 'Anggota Dihapus' }}
                </h3>
                <span
                    class="px-4 py-1 inline-flex text-md leading-5 font-semibold rounded-full shadow bg-white text-gray-900 mt-1">
                    Status: {{ $statusText }}
                </span>
            </div>

            <!-- Detail Data Keuangan -->
            <div class="p-6 sm:p-8 space-y-6">

                <h4 class="text-xl font-semibold text-gray-700 border-b pb-2 mb-4">Informasi Pinjaman</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="pb-4 border-gray-100 bg-koperasi-bg p-4 rounded-lg">
                        <p class="text-xs font-medium uppercase text-gray-600 mb-1">Pokok Pinjaman</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ 'Rp ' . number_format($pinjaman->pokok_pinjaman, 0, ',', '.') }}</p>
                    </div>
                    <div class="pb-4 border-gray-100 bg-koperasi-bg p-4 rounded-lg">
                        <p class="text-xs font-medium uppercase text-gray-600 mb-1">Total Hutang (Pokok + Bunga)</p>
                        <p class="text-2xl font-bold text-red-600">{{ 'Rp ' . number_format($totalHutang, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="pb-4 border-gray-100 bg-koperasi-bg p-4 rounded-lg">
                        <p class="text-xs font-medium uppercase text-gray-600 mb-1">Angsuran Per Bulan</p>
                        <p class="text-2xl font-bold text-blue-600">
                            {{ 'Rp ' . number_format($pinjaman->angsuran_per_bulan, 0, ',', '.') }}</p>
                    </div>
                </div>

                <h4 class="text-xl font-semibold text-gray-700 border-b pb-2 pt-4 mb-4">Detail Angsuran</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Lama Cicilan</p>
                        <p class="text-lg text-gray-800">{{ $pinjaman->lama_cicilan }} Bulan</p>
                    </div>
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Total Terbayar</p>
                        <p class="text-lg font-bold text-green-600">
                            {{ 'Rp ' . number_format($angsuranTerbayar, 0, ',', '.') }}</p>
                    </div>
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Sisa Hutang</p>
                        <p class="text-lg font-bold {{ $sisaHutang > 0 ? 'text-red-500' : 'text-gray-500' }}">
                            {{ 'Rp ' . number_format($sisaHutang, 0, ',', '.') }}</p>
                    </div>
                </div>

                <h4 class="text-xl font-semibold text-gray-700 border-b pb-2 pt-4 mb-4">Informasi Dasar</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Tanggal Pengajuan</p>
                        <p class="text-lg text-gray-800">
                            {{ \Carbon\Carbon::parse($pinjaman->tanggal)->translatedFormat('d F Y') }}</p>
                    </div>
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Jenis Pinjaman</p>
                        <p class="text-lg text-gray-800">{{ $pinjaman->jenisPinjaman->nama ?? '-' }} (Bunga:
                            {{ $pinjaman->bunga_persen }}%)</p>
                    </div>
                </div>

            </div>

            <!-- Footer Info -->
            <div class="p-4 sm:p-6 text-right border-t border-gray-100 bg-gray-50 rounded-b-xl">
                <p class="text-xs text-gray-500">
                    Data Pinjaman terakhir diperbarui:
                    {{ $pinjaman->updated_at ? \Carbon\Carbon::parse($pinjaman->updated_at)->translatedFormat('d M Y, H:i') : '-' }}
                </p>
            </div>


        </div>

        <!-- Tabel Riwayat Angsuran (Dummy) -->

        <div class="mt-8">
            <h4 class="text-2xl font-bold text-gray-800 mb-4">Riwayat Angsuran (Total {{ $pinjaman->angsurans->count() }}
                Kali)</h4>
            <div class="bg-white shadow-xl rounded-xl overflow-x-auto">
                @if ($pinjaman->angsurans->isEmpty())
                    <div class="p-6 text-center text-gray-500">Belum ada angsuran yang tercatat untuk pinjaman ini.</div>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Tgl Bayar
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">Nominal
                                    Bayar</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">Status</th>
                                {{-- ... tambahkan kolom lain seperti pokok, bunga, sisa saldo jika perlu --}}
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($pinjaman->angsurans as $angsuran)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        {{ \Carbon\Carbon::parse($angsuran->tanggal_bayar)->format('d M Y') }}</td>
                                    {{-- FIX: Menggunakan total_bayar --}}
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-right font-medium">
                                        {{ 'Rp ' . number_format($angsuran->total_bayar, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center text-sm">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $angsuran->is_lunas ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $angsuran->is_lunas ? 'Lunas' : 'Belum Lunas' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

    </div>
@endsection
