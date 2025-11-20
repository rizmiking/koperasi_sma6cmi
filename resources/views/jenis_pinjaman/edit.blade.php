@extends('layouts.app')

@section('title', 'Edit Jenis Pinjaman: ' . $jenis_pinjaman->nama)

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman -->
        <h2 class="text-3xl font-extrabold text-gray-900">
            Edit Jenis Pinjaman: <span class="text-koperasi-dark">{{ $jenis_pinjaman->nama }}</span>
        </h2>

        <!-- Card Form -->
        <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10">
            <form action="{{ route('jenis_pinjaman.update', $jenis_pinjaman->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT') {{-- Metode HTTP PUT/PATCH untuk update --}}

                <!-- Nama Pinjaman -->
                <div>
                    <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">Kode <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="kode" id="kode" value="{{ old('kode', $jenis_pinjaman->kode) }}"
                        required maxlength="100"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('kode') border-red-500 @enderror"
                        placeholder="Contoh: Pinjaman Pendidikan">
                    @error('kode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Jenis Pinjaman <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $jenis_pinjaman->nama) }}"
                        required maxlength="100"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('nama') border-red-500 @enderror"
                        placeholder="Contoh: Pinjaman Pendidikan">
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bunga Flat & Maksimal Lama -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="bunga_flat" class="block text-sm font-medium text-gray-700 mb-1">Bunga Flat per Bulan
                            (%) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="bunga_flat" id="bunga_flat"
                                value="{{ old('bunga_flat', $jenis_pinjaman->bunga_flat) }}" required min="0"
                                step="0.01"
                                class="w-full pr-12 pl-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('bunga_flat') border-red-500 @enderror"
                                placeholder="Contoh: 1.5">
                            <span class="absolute right-0 top-0 mt-2 mr-3 text-lg font-bold text-gray-500">%</span>
                        </div>
                        @error('bunga_flat')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lama_max" class="block text-sm font-medium text-gray-700 mb-1">Maksimal Lama Pinjaman
                            (Bulan) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="lama_max" id="lama_max"
                                value="{{ old('lama_max', $jenis_pinjaman->lama_max) }}" required min="1"
                                step="1"
                                class="w-full pr-14 pl-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('lama_max') border-red-500 @enderror"
                                placeholder="Contoh: 36">
                            <span class="absolute right-0 top-0 mt-2 mr-3 text-sm font-bold text-gray-500">Bulan</span>
                        </div>
                        @error('lama_max')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('jenis_pinjaman.index') }}"
                        class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-upload mr-2"></i>
                        Perbarui Jenis Pinjaman
                    </button>
                </div>
            </form>
        </div>


    </div>
@endsection
