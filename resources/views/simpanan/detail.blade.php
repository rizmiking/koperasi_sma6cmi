@extends('layouts.app')

@section('title', 'Detail Transaksi Simpanan')

@section('content')

    <div class="space-y-6">
        <!-- Judul dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Detail Transaksi Simpanan
            </h2>
            <div class="flex space-x-3">
                {{-- Tombol Struk --}}
                @if ($simpanan->id)
                    <a href="{{ route('simpanan.struk', $simpanan->id) }}" title="Cetak Struk"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-print mr-2"></i>
                        Print Struk
                    </a>
                @endif
                <!-- Tombol Edit -->
                <a href="{{ route('simpanan.edit', $simpanan->id) }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Transaksi
                </a>

                <!-- Tombol Kembali -->
                <a href="{{ route('simpanan.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Card Detail Simpanan -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">

            <!-- Header Card: Nominal dan Tipe -->
            @php
                $type = $simpanan->tipe_transaksi;
                $typeClasses = $type == 'setor' ? 'bg-indigo-600' : 'bg-pink-600';
                $typeText = $type == 'setor' ? 'Setoran' : 'Penarikan';
            @endphp

            <div
                class="p-6 sm:p-8 border-b border-gray-200 {{ $typeClasses }} flex justify-between items-center text-white">
                <h3 class="text-3xl font-bold">
                    {{ 'Rp ' . number_format($simpanan->nominal, 0, ',', '.') }}
                </h3>
                <div class="text-right">
                    <span
                        class="text-sm font-medium opacity-80 block">{{ \Carbon\Carbon::parse($simpanan->tanggal)->translatedFormat('l, d F Y') }}</span>
                    <span
                        class="px-3 py-1 inline-flex text-md leading-5 font-semibold rounded-full shadow bg-white text-gray-900 mt-1">
                        {{ $typeText }}
                    </span>
                </div>
            </div>

            <!-- Detail Data dalam Grid -->
            <div class="p-6 sm:p-8 space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">

                    <!-- Baris 1: Anggota & Jenis Simpanan -->
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Anggota</p>
                        <p class="text-lg font-semibold text-koperasi-dark">
                            {{ $simpanan->anggota->nama ?? 'Anggota Dihapus' }}</p>
                    </div>
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Jenis Simpanan</p>
                        <p class="text-lg text-gray-800">{{ $simpanan->jenisSimpanan->nama ?? 'Jenis Dihapus' }}</p>
                    </div>

                    <!-- Baris 2: Tanggal Transaksi & Bulan Periode -->
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Tanggal Transaksi</p>
                        <p class="text-lg text-gray-800">
                            {{ \Carbon\Carbon::parse($simpanan->tanggal)->translatedFormat('d F Y') }}
                        </p>
                    </div>
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Periode Transaksi (Bulan)</p>
                        <p class="text-lg text-gray-800">
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $simpanan->bulan_periode)->translatedFormat('F Y') }}
                        </p>
                    </div>

                    <!-- Baris 3: Dibuat Oleh & Waktu Dibuat -->
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Dibuat Oleh</p>
                        <p class="text-lg text-gray-800">{{ $simpanan->creator->name ?? 'Sistem/Tidak Diketahui' }}</p>
                    </div>
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Waktu Dibuat</p>
                        <p class="text-lg text-gray-800">
                            {{ \Carbon\Carbon::parse($simpanan->created_at)->translatedFormat('d M Y, H:i') }}
                        </p>
                    </div>
                </div>

                <!-- Keterangan (Full Width) -->
                <div class="pt-4">
                    <p class="text-xs font-medium uppercase text-gray-500 mb-2">Keterangan</p>
                    <div class="p-4 bg-koperasi-bg border border-yellow-200 rounded-lg">
                        <p class="text-base text-gray-700 leading-relaxed">
                            {{ $simpanan->keterangan ?? 'Tidak ada keterangan tambahan.' }}</p>
                    </div>
                </div>

            </div>

            <!-- Footer Info -->
            <div class="p-4 sm:p-6 text-right border-t border-gray-100 bg-gray-50 rounded-b-xl">
                <p class="text-xs text-gray-500">
                    Terakhir Diperbarui:
                    {{ \Carbon\Carbon::parse($simpanan->updated_at)->translatedFormat('d M Y, H:i') }}
                </p>
            </div>

        </div>


    </div>
@endsection
