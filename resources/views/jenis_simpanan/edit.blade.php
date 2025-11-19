@extends('layouts.app')

@section('title', 'Edit Jenis Simpanan: ' . $jenisSimpanan->nama)

@section('content')

<div class="space-y-6">
<!-- Judul Halaman -->
<h2 class="text-3xl font-extrabold text-gray-900">
Edit Jenis Simpanan: <span class="text-koperasi-dark">{{ $jenisSimpanan->nama }}</span>
</h2>

<!-- Card Form -->
<div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10">
    <form action="{{ route('jenis_simpanan.update', $jenisSimpanan->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT') {{-- Metode HTTP PUT/PATCH untuk update --}}

        <!-- Kode & Nama Simpanan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">Kode Simpanan <span class="text-red-500">*</span></label>
                <input type="text" name="kode" id="kode" 
                       value="{{ old('kode', $jenisSimpanan->kode) }}"
                       required maxlength="10"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('kode') border-red-500 @enderror"
                       placeholder="Contoh: SK, SS, SW">
                @error('kode')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Simpanan <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" 
                       value="{{ old('nama', $jenisSimpanan->nama) }}"
                       required maxlength="50"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('nama') border-red-500 @enderror"
                       placeholder="Contoh: Simpanan Wajib">
                @error('nama')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Keterangan -->
        <div>
            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Maks 100 Karakter)</label>
            <textarea name="keterangan" id="keterangan" rows="3" maxlength="100"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('keterangan') border-red-500 @enderror"
                      placeholder="Deskripsi singkat tentang jenis simpanan ini.">{{ old('keterangan', $jenisSimpanan->keterangan) }}</textarea>
            @error('keterangan')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('jenis_simpanan.index') }}" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-upload mr-2"></i>
                Perbarui Jenis Simpanan
            </button>
        </div>
    </form>
</div>


</div>
@endsection