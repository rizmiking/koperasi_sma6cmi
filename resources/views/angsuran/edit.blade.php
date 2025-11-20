@extends('layouts.app')

@section('title', 'Edit Angsuran ke-' . $angsuran->cicilan_ke)

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman -->
        <h2 class="text-3xl font-extrabold text-gray-900">
            Edit Angsuran: <span class="text-koperasi-dark">Cicilan ke-{{ $angsuran->cicilan_ke }}</span>
        </h2>

        <!-- Card Form -->
        <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10">
            <form action="{{ route('angsuran.update', $angsuran->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Pinjaman ID -->
                <div>
                    <label for="pinjaman_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Pinjaman <span
                            class="text-red-500">*</span></label>
                    <select name="pinjaman_id" id="pinjaman_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('pinjaman_id') border-red-500 @enderror">
                        <option value="">-- Pilih Nomor Pinjaman Anggota --</option>
                        @foreach ($pinjamans as $pinjaman)
                            <option value="{{ $pinjaman->id }}"
                                {{ old('pinjaman_id', $angsuran->pinjaman_id) == $pinjaman->id ? 'selected' : '' }}>
                                {{ $pinjaman->no_pinjaman }} - {{ $pinjaman->anggota->nama ?? 'Anggota Dihapus' }} (Rp
                                {{ number_format($pinjaman->pokok_pinjaman) }})
                            </option>
                        @endforeach
                    </select>
                    @error('pinjaman_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Bayar & Cicilan Ke -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tanggal_bayar" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bayar <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_bayar" id="tanggal_bayar"
                            value="{{ old('tanggal_bayar', \Carbon\Carbon::parse($angsuran->tanggal_bayar)->format('Y-m-d')) }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('tanggal_bayar') border-red-500 @enderror">
                        @error('tanggal_bayar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="cicilan_ke" class="block text-sm font-medium text-gray-700 mb-1">Cicilan Ke- <span
                                class="text-red-500">*</span></label>
                        <input type="number" name="cicilan_ke" id="cicilan_ke"
                            value="{{ old('cicilan_ke', $angsuran->cicilan_ke) }}" required min="1" step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('cicilan_ke') border-red-500 @enderror"
                            placeholder="Contoh: 3">
                        @error('cicilan_ke')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <h4 class="text-xl font-semibold text-gray-700 border-b pb-2 pt-4 mb-4">Rincian Nominal</h4>

                <!-- Angsuran Pokok, Jasa, & Denda -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="angsuran_pokok" class="block text-sm font-medium text-gray-700 mb-1">Angsuran Pokok (Rp)
                            <span class="text-red-500">*</span></label>
                        <input type="number" name="angsuran_pokok" id="angsuran_pokok"
                            value="{{ old('angsuran_pokok', $angsuran->angsuran_pokok) }}" required min="0"
                            step="100"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('angsuran_pokok') border-red-500 @enderror"
                            placeholder="Contoh: 500000">
                        @error('angsuran_pokok')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="angsuran_jasa" class="block text-sm font-medium text-gray-700 mb-1">Angsuran Jasa/Bunga
                            (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="angsuran_jasa" id="angsuran_jasa"
                            value="{{ old('angsuran_jasa', $angsuran->angsuran_jasa) }}" required min="0"
                            step="100"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('angsuran_jasa') border-red-500 @enderror"
                            placeholder="Contoh: 50000">
                        @error('angsuran_jasa')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="denda" class="block text-sm font-medium text-gray-700 mb-1">Denda (Rp)</label>
                        <input type="number" name="denda" id="denda"
                            value="{{ old('denda', $angsuran->denda ?? 0) }}" min="0" step="100"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('denda') border-red-500 @enderror"
                            placeholder="Contoh: 10000">
                        @error('denda')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Total Bayar & Keterangan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="total_bayar" class="block text-sm font-medium text-gray-700 mb-1">Total Bayar (Otomatis
                            jika kosong)</label>
                        <input type="number" name="total_bayar" id="total_bayar"
                            value="{{ old('total_bayar', $angsuran->total_bayar) }}" min="0" step="100"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('total_bayar') border-red-500 @enderror"
                            placeholder="Diisi otomatis (Pokok + Jasa + Denda)">
                        @error('total_bayar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan
                            (Opsional)</label>
                        <input type="text" name="keterangan" id="keterangan"
                            value="{{ old('keterangan', $angsuran->keterangan) }}" maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('keterangan') border-red-500 @enderror"
                            placeholder="Catatan tambahan pembayaran.">
                        @error('keterangan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('angsuran.index', ['pinjaman_id' => $angsuran->pinjaman_id]) }}"
                        class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-upload mr-2"></i>
                        Perbarui Angsuran
                    </button>
                </div>
            </form>
        </div>


    </div>
@endsection
