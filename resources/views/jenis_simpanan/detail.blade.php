@extends('layouts.app')

@section('title', 'Detail Jenis Simpanan: ' . $jenisSimpanan->nama)

@section('content')

<div class="space-y-6">
<!-- Judul dan Tombol Aksi -->
<div class="flex items-center justify-between">
<h2 class="text-3xl font-extrabold text-gray-900">
Detail Jenis Simpanan
</h2>
<div class="flex space-x-3">
<!-- Tombol Edit -->
<a href="{{ route('jenis_simpanan.edit', $jenisSimpanan->id) }}"
class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
<i class="fas fa-edit mr-2"></i>
Edit Jenis
</a>

        <!-- Tombol Kembali -->
        <a href="{{ route('jenis_simpanan.index') }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>
</div>

<!-- Card Detail Jenis Simpanan -->
<div class="bg-white shadow-xl rounded-xl overflow-hidden">
    
    <!-- Header Card: Nama dan Kode -->
    <div class="p-6 sm:p-8 border-b border-gray-200 bg-koperasi-yellow/30 flex justify-between items-center">
        <h3 class="text-2xl font-bold text-gray-900">
            {{ $jenisSimpanan->nama }}
        </h3>
        <span class="px-4 py-1 inline-flex text-sm leading-5 font-semibold rounded-full shadow bg-koperasi-dark text-white">
            Kode: {{ $jenisSimpanan->kode }}
        </span>
    </div>

    <!-- Detail Data dalam Grid -->
    <div class="p-6 sm:p-8 space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">
            
            <!-- Baris 1: Kode & Nama -->
            <div class="pb-4 border-gray-100">
                <p class="text-xs font-medium uppercase text-gray-500 mb-1">Kode Jenis Simpanan</p>
                <p class="text-lg font-semibold text-koperasi-dark">{{ $jenisSimpanan->kode }}</p>
            </div>
            <div class="pb-4 border-gray-100">
                <p class="text-xs font-medium uppercase text-gray-500 mb-1">Nama Simpanan</p>
                <p class="text-lg text-gray-800">{{ $jenisSimpanan->nama }}</p>
            </div>
        </div>

        <!-- Keterangan (Full Width) -->
        <div class="pt-4">
            <p class="text-xs font-medium uppercase text-gray-500 mb-2">Keterangan</p>
            <div class="p-4 bg-koperasi-bg border border-yellow-200 rounded-lg min-h-[100px]">
                <p class="text-base text-gray-700 leading-relaxed">{{ $jenisSimpanan->keterangan ?? 'Tidak ada keterangan tambahan.' }}</p>
            </div>
        </div>
        
    </div>
    
    <!-- Footer Info -->
    <div class="p-4 sm:p-6 text-right border-t border-gray-100 bg-gray-50 rounded-b-xl">
        <p class="text-xs text-gray-500">
            Dibuat: 
            {{ $jenisSimpanan->created_at ? \Carbon\Carbon::parse($jenisSimpanan->created_at)->translatedFormat('d M Y') : '-' }} | 
            Terakhir Diperbarui: 
            {{ $jenisSimpanan->updated_at ? \Carbon\Carbon::parse($jenisSimpanan->updated_at)->translatedFormat('d M Y, H:i') : '-' }}
        </p>
    </div>

</div>


</div>
@endsection