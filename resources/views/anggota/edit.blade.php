@extends('layouts.app')

@section('title', 'Edit Anggota: ' . $anggota->nama)

@section('content')

<!-- Card Form -->
<div class="max-w-4xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow-xl rounded-xl">
    <div class="flex items-center mb-6 border-b pb-4 border-yellow-100">
        <a href="{{ route('anggota.index') }}" class="text-gray-500 hover:text-koperasi-dark mr-3 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-2xl font-semibold text-gray-700">Form Edit Anggota: <span class="text-koperasi-dark">{{ $anggota->nama }}</span></h2>
    </div>

    <!-- Form Edit Anggota -->
    <form method="POST" action="{{ route('anggota.update', $anggota->id) }}">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- No Anggota -->
            <div>
                <label for="no_anggota" class="block text-sm font-medium text-gray-700">No. Anggota <span class="text-red-500">*</span></label>
                <input type="text" name="no_anggota" id="no_anggota" required
                       value="{{ old('no_anggota', $anggota->no_anggota) }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('no_anggota') border-red-500 @enderror">
                @error('no_anggota')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama -->
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" required
                       value="{{ old('nama', $anggota->nama) }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('nama') border-red-500 @enderror">
                @error('nama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- NIK -->
            <div>
                <label for="nik" class="block text-sm font-medium text-gray-700">NIK</label>
                <input type="text" name="nik" id="nik"
                       value="{{ old('nik', $anggota->nik) }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('nik') border-red-500 @enderror">
                @error('nik')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Tempat Lahir -->
            <div>
                <label for="tempat_lahir" class="block text-sm font-medium text-gray-700">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" id="tempat_lahir"
                       value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('tempat_lahir') border-red-500 @enderror">
                @error('tempat_lahir')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Tanggal Lahir -->
            <div>
                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                       value="{{ old('tanggal_lahir', $anggota->tanggal_lahir ? date('Y-m-d', strtotime($anggota->tanggal_lahir)) : null) }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('tanggal_lahir') border-red-500 @enderror">
                @error('tanggal_lahir')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- No Telepon -->
            <div>
                <label for="no_telp" class="block text-sm font-medium text-gray-700">No. Telepon</label>
                <input type="text" name="no_telp" id="no_telp"
                       value="{{ old('no_telp', $anggota->no_telp) }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('no_telp') border-red-500 @enderror">
                @error('no_telp')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pekerjaan -->
            <div>
                <label for="pekerjaan" class="block text-sm font-medium text-gray-700">Pekerjaan</label>
                <input type="text" name="pekerjaan" id="pekerjaan"
                       value="{{ old('pekerjaan', $anggota->pekerjaan) }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('pekerjaan') border-red-500 @enderror">
                @error('pekerjaan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Masuk -->
            <div>
                <label for="tgl_masuk" class="block text-sm font-medium text-gray-700">Tanggal Masuk</label>
                <input type="date" name="tgl_masuk" id="tgl_masuk"
                       value="{{ old('tgl_masuk', $anggota->tgl_masuk ? date('Y-m-d', strtotime($anggota->tgl_masuk)) : null) }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('tgl_masuk') border-red-500 @enderror">
                @error('tgl_masuk')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
                @php $currentStatus = old('status', $anggota->status); @endphp
                <select name="status" id="status" required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('status') border-red-500 @enderror">
                    <option value="aktif" {{ $currentStatus == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $currentStatus == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Alamat -->
            <div class="md:col-span-2">
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2"
                          class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-koperasi-dark focus:ring-koperasi-dark transition @error('alamat') border-red-500 @enderror">{{ old('alamat', $anggota->alamat) }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Tombol Submit -->
        <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end">
            <button type="submit"
                    class="bg-koperasi-dark hover:bg-yellow-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-[1.02] inline-flex items-center">
                <i class="fas fa-edit mr-2"></i> Perbarui Data
            </button>
        </div>
    </form>
</div>

@endsection