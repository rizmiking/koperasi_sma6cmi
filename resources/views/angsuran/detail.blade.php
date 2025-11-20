@extends('layouts.app')

@section('title', 'Detail Angsuran ke-' . $angsuran->cicilan_ke)

@section('content')

    <div class="space-y-6">
        <!-- Judul dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Detail Angsuran ke-{{ $angsuran->cicilan_ke }}
            </h2>
            <div class="flex space-x-3">
                <!-- Tombol Edit -->
                <a href="{{ route('angsuran.edit', $angsuran->id) }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Angsuran
                </a>

                <!-- Tombol Kembali -->
                <a href="{{ route('angsuran.index', ['pinjaman_id' => $angsuran->pinjaman_id]) }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Card Detail Angsuran -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">

            <!-- Header Card: Total Bayar -->
            <div class="p-6 sm:p-8 border-b border-gray-200 bg-red-600/90 flex justify-between items-center text-white">
                <h3 class="text-3xl font-bold">
                    TOTAL BAYAR: {{ 'Rp ' . number_format($angsuran->total_bayar, 0, ',', '.') }}
                </h3>
                <div class="text-right">
                    <span class="text-sm font-medium opacity-80 block">Tanggal Pembayaran:</span>
                    <span
                        class="px-3 py-1 inline-flex text-md leading-5 font-semibold rounded-full shadow bg-white text-red-600 mt-1">
                        {{ \Carbon\Carbon::parse($angsuran->tanggal_bayar)->translatedFormat('d F Y') }}
                    </span>
                </div>
            </div>

            <!-- Detail Data dalam Grid -->
            <div class="p-6 sm:p-8 space-y-6">

                <h4 class="text-xl font-semibold text-gray-700 border-b pb-2 mb-4">Informasi Pinjaman & Anggota</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">

                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Nomor Pinjaman</p>
                        <p class="text-lg font-semibold text-koperasi-dark">
                            {{ $angsuran->pinjaman->no_pinjaman ?? 'Pinjaman Dihapus' }}
                        </p>
                    </div>
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Anggota</p>
                        <p class="text-lg text-gray-800">
                            {{ $angsuran->pinjaman->anggota->nama ?? 'Anggota Dihapus' }}
                        </p>
                    </div>
                </div>

                <h4 class="text-xl font-semibold text-gray-700 border-b pb-2 pt-4 mb-4">Rincian Pembayaran</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="pb-4 border-gray-100 bg-koperasi-bg p-4 rounded-lg">
                        <p class="text-xs font-medium uppercase text-gray-600 mb-1">Angsuran Pokok</p>
                        <p class="text-xl font-bold text-gray-900">
                            {{ 'Rp ' . number_format($angsuran->angsuran_pokok, 0, ',', '.') }}</p>
                    </div>
                    <div class="pb-4 border-gray-100 bg-koperasi-bg p-4 rounded-lg">
                        <p class="text-xs font-medium uppercase text-gray-600 mb-1">Angsuran Jasa/Bunga</p>
                        <p class="text-xl font-bold text-gray-900">
                            {{ 'Rp ' . number_format($angsuran->angsuran_jasa, 0, ',', '.') }}</p>
                    </div>
                    <div class="pb-4 border-gray-100 bg-koperasi-bg p-4 rounded-lg">
                        <p class="text-xs font-medium uppercase text-gray-600 mb-1">Denda</p>
                        <p class="text-xl font-bold text-red-500">{{ 'Rp ' . number_format($angsuran->denda, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="pt-4">
                    <p class="text-xs font-medium uppercase text-gray-500 mb-2">Keterangan</p>
                    <div class="p-4 bg-koperasi-bg border border-yellow-200 rounded-lg">
                        <p class="text-base text-gray-700 leading-relaxed">
                            {{ $angsuran->keterangan ?? 'Tidak ada keterangan.' }}</p>
                    </div>
                </div>

            </div>

            <!-- Footer Info -->
            <div class="p-4 sm:p-6 text-right border-t border-gray-100 bg-gray-50 rounded-b-xl">
                <p class="text-xs text-gray-500">
                    Dicatat oleh: {{ $angsuran->creator->name ?? 'Sistem/Tidak Diketahui' }} |
                    Waktu Dicatat:
                    {{ $angsuran->created_at ? \Carbon\Carbon::parse($angsuran->created_at)->translatedFormat('d M Y, H:i') : '-' }}
                </p>
            </div>

        </div>


    </div>
@endsection
