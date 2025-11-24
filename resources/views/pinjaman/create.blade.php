@extends('layouts.app')

@section('title', 'Tambah Pinjaman Baru')

@section('content')

<div class="space-y-6">
<!-- Judul Halaman -->
<h2 class="text-3xl font-extrabold text-gray-900">
Tambah Pinjaman Baru
</h2>

<!-- Card Form -->
<div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10">
    <form action="{{ route('pinjaman.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- No. Pinjaman & Tanggal -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="no_pinjaman" class="block text-sm font-medium text-gray-700 mb-1">Nomor Pinjaman <span class="text-red-500">*</span></label>
                <input type="text" name="no_pinjaman" id="no_pinjaman" 
                       value="{{ old('no_pinjaman') }}"
                       required maxlength="50"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('no_pinjaman') border-red-500 @enderror"
                       placeholder="Contoh: PJM/07/2024/001">
                @error('no_pinjaman')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengajuan <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" id="tanggal" 
                       value="{{ old('tanggal', date('Y-m-d')) }}"
                       required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('tanggal') border-red-500 @enderror">
                @error('tanggal')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Anggota & Jenis Pinjaman -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="anggota_id" class="block text-sm font-medium text-gray-700 mb-1">Anggota <span class="text-red-500">*</span></label>
                <select name="anggota_id" id="anggota_id" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('anggota_id') border-red-500 @enderror">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($anggotas as $anggota)
                        <option value="{{ $anggota->id }}" {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nama }} ({{ $anggota->no_anggota }})
                        </option>
                    @endforeach
                </select>
                @error('anggota_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jenis_pinjaman_id" class="block text-sm font-medium text-gray-700 mb-1">Jenis Pinjaman <span class="text-red-500">*</span></label>
                <select name="jenis_pinjaman_id" id="jenis_pinjaman_id" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('jenis_pinjaman_id') border-red-500 @enderror">
                    <option value="">-- Pilih Jenis Pinjaman --</option>
                    @foreach ($jenisPinjamans as $jenis)
                        <option value="{{ $jenis->id }}" data-bunga="{{ $jenis->bunga_flat }}" data-lama="{{ $jenis->lama_max }}" {{ old('jenis_pinjaman_id') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama }} ({{ number_format($jenis->bunga_flat, 1) }}% - Max {{ $jenis->lama_max }} Bln)
                        </option>
                    @endforeach
                </select>
                @error('jenis_pinjaman_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Pokok Pinjaman & Bunga Persen -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="pokok_pinjaman" class="block text-sm font-medium text-gray-700 mb-1">Pokok Pinjaman (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="pokok_pinjaman" id="pokok_pinjaman" 
                       value="{{ old('pokok_pinjaman') }}"
                       required min="1000" step="1000"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('pokok_pinjaman') border-red-500 @enderror"
                       placeholder="Contoh: 1000000">
                @error('pokok_pinjaman')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="bunga_persen" class="block text-sm font-medium text-gray-700 mb-1">Bunga Flat Per Bulan (%) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="number" name="bunga_persen" id="bunga_persen" 
                           value="{{ old('bunga_persen') }}"
                           required min="0" step="0.01"
                           {{-- DIBUAT READONLY agar tidak bisa diubah --}}
                           readonly 
                           class="w-full pr-12 pl-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-100 cursor-not-allowed focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('bunga_persen') border-red-500 @enderror"
                           placeholder="Diisi otomatis dari Jenis Pinjaman">
                    <span class="absolute right-0 top-0 mt-2 mr-3 text-lg font-bold text-gray-500">%</span>
                </div>
                @error('bunga_persen')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Lama Cicilan & Angsuran per Bulan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="lama_cicilan" class="block text-sm font-medium text-gray-700 mb-1">Lama Cicilan (Bulan) <span class="text-red-500">*</span></label>
                <input type="number" name="lama_cicilan" id="lama_cicilan" 
                       value="{{ old('lama_cicilan') }}"
                       required min="1" step="1"
                       {{-- DIBUAT READONLY agar tidak bisa diubah --}}
                       readonly 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-100 cursor-not-allowed focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('lama_cicilan') border-red-500 @enderror"
                       placeholder="Diisi otomatis dari Jenis Pinjaman">
                @error('lama_cicilan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="angsuran_per_bulan" class="block text-sm font-medium text-gray-700 mb-1">Angsuran Pokok + Bunga (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="angsuran_per_bulan" id="angsuran_per_bulan" 
                       value="{{ old('angsuran_per_bulan') }}"
                       required min="0" step="100"
                       {{-- DIBUAT READONLY DAN DISABLED. Gunakan hidden input untuk mengirim nilai. --}}
                       readonly disabled 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-100 cursor-not-allowed focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('angsuran_per_bulan') border-red-500 @enderror"
                       placeholder="Diisi otomatis">
                @error('angsuran_per_bulan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        {{-- HIDDEN INPUT: Nilai angsuran per bulan yang sebenarnya akan dikirim ke Controller --}}
        <input type="hidden" name="angsuran_per_bulan" id="angsuran_per_bulan_hidden">


        <!-- Status -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Pinjaman <span class="text-red-500">*</span></label>
            <select name="status" id="status" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow @error('status') border-red-500 @enderror">
                <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="menunggak" {{ old('status') == 'menunggak' ? 'selected' : '' }}>Menunggak</option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('pinjaman.index') }}" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-gray-900 bg-koperasi-yellow hover:bg-koperasi-dark hover:text-white transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                <i class="fas fa-save mr-2"></i>
                Simpan Pinjaman
            </button>
        </div>
    </form>
</div>


</div>

{{-- SCRIPT: Auto isi bunga, lama cicilan, dan hitung angsuran per bulan --}}

<script>
// Data jenis pinjaman dari backend → JS (pakai JSON)
const jenisPinjamans = @json($jenisPinjamans);

document.addEventListener(&#39;DOMContentLoaded&#39;, function () {
    const selectJenis   = document.getElementById(&#39;jenis_pinjaman_id&#39;);
    const inputBunga    = document.getElementById(&#39;bunga_persen&#39;);
    const inputLama     = document.getElementById(&#39;lama_cicilan&#39;);
    const inputPokok    = document.getElementById(&#39;pokok_pinjaman&#39;);
    const inputAngsuran = document.getElementById(&#39;angsuran_per_bulan&#39;);
    const inputAngsuranHidden = document.getElementById(&#39;angsuran_per_bulan_hidden&#39;); // Input hidden

    // Fungsi utama untuk menghitung angsuran
    function hitungAngsuran() {
        const pokok = parseFloat(inputPokok.value) || 0;
        const bungaPersen = parseFloat(inputBunga.value) || 0;
        const lama = parseInt(inputLama.value) || 0;

        if (pokok &gt; 0 &amp;&amp; bungaPersen &gt;= 0 &amp;&amp; lama &gt; 0) {
            // Perhitungan Bunga Flat: 
            const totalBunga = pokok * (bungaPersen / 100) * lama;
            const totalAngsuran = pokok + totalBunga;
            const angsuranPerBulan = totalAngsuran / lama;
            
            // Isi field Angsuran Per Bulan (dibulatkan ke atas/terdekat)
            const finalAngsuran = Math.round(angsuranPerBulan);

            inputAngsuran.value = finalAngsuran; 
            inputAngsuranHidden.value = finalAngsuran; // Isi nilai ke hidden input
        } else {
            inputAngsuran.value = 0;
            inputAngsuranHidden.value = 0; // Reset hidden input
        }
    }

    // Fungsi untuk mengisi Bunga dan Lama Cicilan berdasarkan Jenis Pinjaman
    function autoFillPinjamanDetails() {
        const selectedId = selectJenis.value;
        const jenis = jenisPinjamans.find(j =&gt; j.id == selectedId);

        if (jenis) {
            // Mengisi Bunga dan Lama Cicilan (READONLY)
            inputBunga.value = jenis.bunga_flat;
            inputLama.value = jenis.lama_max;
        } else {
            // Kosongkan/Reset jika tidak ada yang dipilih
            inputBunga.value = 0;
            inputLama.value = 0;
        }
        
        // Panggil hitungAngsuran setelah nilai diisi/diperbarui
        hitungAngsuran();
    }

    // --- Event Listeners ---
    selectJenis.addEventListener(&#39;change&#39;, autoFillPinjamanDetails);
    
    // Input Pokok harus memicu perhitungan
    inputPokok.addEventListener(&#39;input&#39;, hitungAngsuran);
    
    // Panggil autoFill saat load pertama kali untuk menginisialisasi Bunga/Lama
    if (selectJenis.value) {
        autoFillPinjamanDetails();
    } else {
        // Hitung jika user hanya mengisi Pokok Pinjaman tanpa memilih jenis pinjaman terlebih dahulu
         hitungAngsuran();
    }
    
    // Tambahkan event listener untuk input bunga dan lama cicilan 
    // Meskipun mereka readonly, ini memastikan perhitungan akan jalan jika form direload karena validasi gagal
    inputBunga.addEventListener(&#39;input&#39;, hitungAngsuran);
    inputLama.addEventListener(&#39;input&#39;, hitungAngsuran);
});


</script>

@endsection