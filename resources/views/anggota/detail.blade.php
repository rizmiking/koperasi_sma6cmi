@extends('layouts.app')

@section('title', 'Detail Anggota: ' . $anggota->nama)

@section('content')

    <div class="space-y-6">
        <!-- Judul dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Detail Anggota
            </h2>
            <div class="flex space-x-3">
                <!-- Tombol Edit -->
                <a href="{{ route('anggota.edit', $anggota->id) }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Data
                </a>

                <!-- Tombol Kembali -->
                <a href="{{ route('anggota.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Card Detail Anggota -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">

            <!-- Header Card: Nama dan Status -->
            <div class="p-6 sm:p-8 border-b border-gray-200 bg-koperasi-yellow/30 flex justify-between items-center">
                <h3 class="text-2xl font-bold text-gray-900">
                    {{ $anggota->nama }}
                </h3>
                @php
                    $statusText = ucfirst($anggota->status);
                    $statusClass = $anggota->status == 'aktif' ? 'bg-green-600 text-white' : 'bg-red-600 text-white';
                @endphp
                <span class="px-4 py-1 inline-flex text-sm leading-5 font-semibold rounded-full shadow {{ $statusClass }}">
                    {{ $statusText }}
                </span>
            </div>

            <!-- Detail Data dalam Grid -->
            <div class="p-6 sm:p-8 space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">

                    <!-- Baris 1: Nomor Anggota & NIK -->
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Nomor Anggota</p>
                        <p class="text-lg font-semibold text-koperasi-dark">{{ $anggota->no_anggota }}</p>
                    </div>
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">NIK</p>
                        <p class="text-lg text-gray-800">{{ $anggota->nik ?? '-' }}</p>
                    </div>

                    <!-- Baris 2: Tempat & Tanggal Lahir -->
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Tempat, Tanggal Lahir</p>
                        <p class="text-lg text-gray-800">
                            {{ $anggota->tempat_lahir ?? '-' }},
                            {{ $anggota->tanggal_lahir ? \Carbon\Carbon::parse($anggota->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Pekerjaan</p>
                        <p class="text-lg text-gray-800">{{ $anggota->pekerjaan ?? '-' }}</p>
                    </div>

                    <!-- Baris 3: Nomor Telepon & Tanggal Masuk -->
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Nomor Telepon</p>
                        <p class="text-lg text-gray-800">{{ $anggota->no_telp ?? '-' }}</p>
                    </div>
                    <div class="border-b pb-4 border-gray-100">
                        <p class="text-xs font-medium uppercase text-gray-500 mb-1">Tanggal Masuk</p>
                        <p class="text-lg text-gray-800">
                            {{ $anggota->tgl_masuk ? \Carbon\Carbon::parse($anggota->tgl_masuk)->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                </div>

                <!-- Alamat (Full Width) -->
                <div class="pt-4">
                    <p class="text-xs font-medium uppercase text-gray-500 mb-2">Alamat Lengkap</p>
                    <div class="p-4 bg-koperasi-bg border border-yellow-200 rounded-lg">
                        <p class="text-base text-gray-700 leading-relaxed">
                            {{ $anggota->alamat ?? 'Belum ada data alamat.' }}</p>
                    </div>
                </div>

            </div>

            <!-- Footer Info -->
            <div class="p-4 sm:p-6 text-right border-t border-gray-100 bg-gray-50 rounded-b-xl">
                <p class="text-xs text-gray-500">
                    Terakhir Diperbarui:
                    {{ $anggota->updated_at ? \Carbon\Carbon::parse($anggota->updated_at)->translatedFormat('d M Y, H:i') : '-' }}
                </p>
            </div>

        </div>


    </div>
@endsection
