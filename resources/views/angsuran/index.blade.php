@extends('layouts.app')

@section('title', 'Daftar Angsuran Pinjaman')

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Daftar Angsuran
                @if (!empty($pinjamanTerfilter))
                    <span class="text-xl font-medium text-koperasi-dark block md:inline-block mt-1 md:mt-0">
                        Pinjaman: {{ $pinjamanTerfilter->no_pinjaman }}
                        ({{ $pinjamanTerfilter->anggota->nama ?? 'Anggota Dihapus' }})
                    </span>
                @endif
            </h2>
            <a href="{{ route('angsuran.create') }}"
                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-gray-900 bg-koperasi-yellow hover:bg-koperasi-dark hover:text-white transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                <i class="fas fa-plus mr-2"></i>
                Catat Angsuran Baru
            </a>
        </div>

        <!-- Filter Pinjaman (Opsional) -->
        <div class="bg-white shadow-md rounded-xl p-6">
            <form action="{{ route('angsuran.index') }}" method="GET"
                class="space-y-4 md:space-y-0 md:flex md:items-end md:space-x-4">

                <div class="flex-grow max-w-sm">
                    <label for="pinjaman_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Filter Berdasarkan Pinjaman
                    </label>
                    <select name="pinjaman_id" id="pinjaman_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow">
                        <option value="">-- Tampilkan Semua Pinjaman --</option>
                        @foreach ($daftarPinjaman as $pinjaman)
                            <option value="{{ $pinjaman->id }}"
                                {{ request('pinjaman_id') == $pinjaman->id ? 'selected' : '' }}>
                                {{ $pinjaman->no_pinjaman }} -
                                {{ $pinjaman->anggota->nama ?? 'Anggota Dihapus' }}
                                (Rp {{ number_format($pinjaman->pokok_pinjaman, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex space-x-3">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-gray-900 bg-koperasi-yellow hover:bg-koperasi-dark hover:text-white transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                        <i class="fas fa-search mr-2"></i>
                        Cari
                    </button>
                    @if (request('pinjaman_id'))
                        <a href="{{ route('angsuran.index') }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300">
                            Reset Filter
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Card/Container untuk Tabel Angsuran -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            <div class="p-4 sm:p-6 lg:p-8">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-koperasi-dark text-white">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider rounded-tl-lg">
                                    Tgl Bayar
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Pinjaman/Anggota
                                </th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider hidden sm:table-cell">
                                    Cicilan Ke
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">
                                    Total Bayar
                                </th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider rounded-tr-lg">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($angsurans as $angsuran)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($angsuran->tanggal_bayar)->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-800">
                                        <span
                                            class="font-semibold">{{ $angsuran->pinjaman->no_pinjaman ?? 'Pinjaman Dihapus' }}</span>
                                        <span class="text-xs text-gray-500 block">
                                            Oleh: {{ $angsuran->pinjaman->anggota->nama ?? '-' }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-4 py-4 whitespace-nowrap text-center text-sm text-gray-500 hidden sm:table-cell">
                                        Angsuran ke-{{ $angsuran->cicilan_ke }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-bold text-red-600 text-right">
                                        {{ 'Rp ' . number_format($angsuran->total_bayar, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            {{-- Tombol Detail --}}
                                            <a href="{{ route('angsuran.show', $angsuran->id) }}" title="Detail"
                                                class="text-koperasi-dark hover:text-koperasi-dark/80 p-1 rounded-full hover:bg-yellow-100 transition">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('angsuran.edit', $angsuran->id) }}" title="Edit"
                                                class="text-blue-600 hover:text-blue-900 p-1 rounded-full hover:bg-blue-100 transition">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('angsuran.destroy', $angsuran->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus angsuran ini (No. {{ $angsuran->pinjaman->no_pinjaman ?? '' }} Angs ke-{{ $angsuran->cicilan_ke }})?');"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus"
                                                    class="text-red-600 hover:text-red-900 p-1 rounded-full hover:bg-red-100 transition">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-gray-500 text-lg">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        Belum ada angsuran yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $angsurans->appends(request()->query())->links() }}
                </div>
            </div>
        </div>

    </div>
@endsection
