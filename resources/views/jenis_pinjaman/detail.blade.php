@extends('layouts.app')

@section('title', 'Detail Jenis Pinjaman: ' . $jenis_pinjaman->nama)

@section('content')

    <div class="space-y-6">
        <!-- Judul dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Detail Jenis Pinjaman
            </h2>
            <div class="flex space-x-3">
                <!-- Tombol Edit -->
                <a href="{{ route('jenis_pinjaman.edit', $jenis_pinjaman->id) }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Jenis
                </a>

                <!-- Tombol Kembali -->
                <a href="{{ route('jenis_pinjaman.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Card Detail Jenis Pinjaman -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">

            <!-- Header Card: Nama Pinjaman -->
            <div class="p-6 sm:p-8 border-b border-gray-200 bg-koperasi-yellow/30 flex justify-between items-center">
                <h3 class="text-2xl font-bold text-gray-900">
                    {{ $jenis_pinjaman->nama }}
                </h3>
            </div>

            <!-- Detail Data dalam Grid -->
            <div class="p-6 sm:p-8 space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">

                    <!-- Baris 1: Nama Pinjaman & Bunga -->
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Nama Jenis Pinjaman</p>
                        <p class="text-lg font-semibold text-koperasi-dark">{{ $jenis_pinjaman->nama }}</p>
                    </div>
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Kode</p>
                        <p class="text-lg font-semibold text-koperasi-dark">{{ $jenis_pinjaman->kode }}</p>
                    </div>
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Bunga Flat</p>
                        <p class="text-2xl font-bold text-red-600">
                            {{ number_format($jenis_pinjaman->bunga_flat, 2, ',', '.') }} %</p>
                        <p class="text-sm text-gray-500 mt-1">Per Bulan dari Pokok Pinjaman</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">

                    <!-- Baris 2: Maksimal Lama Pinjaman -->
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Maksimal Lama Pinjaman</p>
                        <p class="text-xl font-bold text-gray-800">{{ $jenis_pinjaman->lama_max }} Bulan</p>
                    </div>
                    <!-- Baris 3: Status (dibuat & diperbarui) -->
                    <div class="pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Waktu Pendaftaran</p>
                        <p class="text-sm text-gray-800">
                            Dibuat:
                            {{ $jenis_pinjaman->created_at ? \Carbon\Carbon::parse($jenis_pinjaman->created_at)->translatedFormat('d F Y') : '-' }}
                            <br>
                            Diperbarui:
                            {{ $jenis_pinjaman->updated_at ? \Carbon\Carbon::parse($jenis_pinjaman->updated_at)->translatedFormat('d F Y, H:i') : '-' }}
                        </p>
                    </div>
                </div>

            </div>

            <!-- Footer Info -->
            <div class="p-4 sm:p-6 text-right border-t border-gray-100 bg-gray-50 rounded-b-xl">
                <p class="text-sm text-gray-600">
                    Informasi ini digunakan untuk menghitung angsuran pinjaman.
                </p>
            </div>

        </div>


    </div>
@endsection
