@extends('layouts.app')

@section('title', 'Edit Transaksi Simpanan')

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman -->
        <h2 class="text-3xl font-extrabold text-gray-900">
            Edit Transaksi Simpanan: <span
                class="text-koperasi-dark">{{ $simpanan->anggota->nama ?? 'ID:' . $simpanan->id }}</span>
        </h2>

        <!-- Card Form -->
        <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10">
            <form action="{{ route('simpanan.update', $simpanan->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT') {{-- Metode HTTP PUT/PATCH untuk update --}}

                <!-- Anggota & Jenis Simpanan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="anggota_id" class="block text-sm font-medium text-gray-700 mb-1">Anggota <span
                                class="text-red-500">*</span></label>
                        <select name="anggota_id" id="anggota_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('anggota_id') border-red-500 @enderror">
                            <option value="">-- Pilih Anggota --</option>
                            @foreach ($anggotas as $anggota)
                                <option value="{{ $anggota->id }}"
                                    {{ old('anggota_id', $simpanan->anggota_id) == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->nama }} ({{ $anggota->no_anggota }})
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jenis_simpanan_id" class="block text-sm font-medium text-gray-700 mb-1">Jenis Simpanan
                            <span class="text-red-500">*</span></label>
                        <select name="jenis_simpanan_id" id="jenis_simpanan_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('jenis_simpanan_id') border-red-500 @enderror">
                            <option value="">-- Pilih Jenis Simpanan --</option>
                            @foreach ($jenisSimpanans as $jenis)
                                <option value="{{ $jenis->id }}"
                                    {{ old('jenis_simpanan_id', $simpanan->jenis_simpanan_id) == $jenis->id ? 'selected' : '' }}>
                                    {{ $jenis->nama }} ({{ $jenis->kode }})
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_simpanan_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Tanggal & Nominal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transaksi <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="tanggal" id="tanggal"
                            value="{{ old('tanggal', \Carbon\Carbon::parse($simpanan->tanggal)->format('Y-m-d')) }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('tanggal') border-red-500 @enderror">
                        @error('tanggal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nominal" class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp) <span
                                class="text-red-500">*</span></label>
                        <input type="number" name="nominal" id="nominal"
                            value="{{ old('nominal', $simpanan->nominal) }}" required min="1000" step="any"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('nominal') border-red-500 @enderror"
                            placeholder="Contoh: 50000">
                        @error('nominal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Tipe Transaksi & Periode -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Transaksi <span
                                class="text-red-500">*</span></label>
                        <div class="flex items-center space-x-6 mt-2">
                            <label class="inline-flex items-center">
                                <input type="radio" name="tipe_transaksi" value="setor"
                                    {{ old('tipe_transaksi', $simpanan->tipe_transaksi) == 'setor' ? 'checked' : '' }}
                                    class="form-radio text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                <span class="ml-2 text-gray-700">Setor (Deposit)</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="tipe_transaksi" value="tarik"
                                    {{ old('tipe_transaksi', $simpanan->tipe_transaksi) == 'tarik' ? 'checked' : '' }}
                                    class="form-radio text-pink-600 focus:ring-pink-500 border-gray-300">
                                <span class="ml-2 text-gray-700">Tarik (Withdrawal)</span>
                            </label>
                        </div>
                        @error('tipe_transaksi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bulan_periode" class="block text-sm font-medium text-gray-700 mb-1">Bulan Periode
                            (YYYY-MM) <span class="text-red-500">*</span></label>
                        <input type="month" name="bulan_periode" id="bulan_periode"
                            value="{{ old('bulan_periode', $simpanan->bulan_periode) }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('bulan_periode') border-red-500 @enderror">
                        @error('bulan_periode')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Keterangan -->
                <div>
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Maks 150
                        Karakter)</label>
                    <textarea name="keterangan" id="keterangan" rows="3" maxlength="150"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('keterangan') border-red-500 @enderror"
                        placeholder="Contoh: Pembayaran simpanan wajib bulan April 2024.">{{ old('keterangan', $simpanan->keterangan) }}</textarea>
                    @error('keterangan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('simpanan.index') }}"
                        class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-upload mr-2"></i>
                        Perbarui Transaksi
                    </button>
                </div>
            </form>
        </div>


    </div>
@endsection
