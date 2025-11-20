@extends('layouts.app')

@section('title', 'Manajemen Jenis Pinjaman')

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Daftar Jenis Pinjaman
            </h2>
            <a href="{{ route('jenis_pinjaman.create') }}"
                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-gray-900 bg-koperasi-yellow hover:bg-koperasi-dark hover:text-white transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                <i class="fas fa-plus mr-2"></i>
                Tambah Jenis Pinjaman
            </a>
        </div>

        <!-- Card/Container untuk Tabel -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            <div class="p-4 sm:p-6 lg:p-8">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-koperasi-dark text-white">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider rounded-tl-lg w-4/12">
                                    Kode
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider rounded-tl-lg w-4/12">
                                    Nama Pinjaman
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider w-3/12">
                                    Bunga Flat (%)
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider w-3/12">
                                    Maks. Lama (Bulan)
                                </th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider rounded-tr-lg w-2/12">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($jenisPinjamans as $jenisPinjaman)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $jenisPinjaman->kode }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $jenisPinjaman->nama }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm text-gray-800">
                                        {{ number_format($jenisPinjaman->bunga_flat, 2, ',', '.') }}%
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm text-gray-800">
                                        {{ $jenisPinjaman->lama_max }} Bulan
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            {{-- Tombol Detail --}}
                                            @if ($jenisPinjaman->id)
                                                <a href="{{ route('jenis_pinjaman.show', $jenisPinjaman->id) }}"
                                                    title="Detail"
                                                    class="text-koperasi-dark hover:text-koperasi-dark/80 p-1 rounded-full hover:bg-yellow-100 transition">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endif

                                            {{-- Tombol Edit --}}
                                            @if ($jenisPinjaman->id)
                                                <a href="{{ route('jenis_pinjaman.edit', $jenisPinjaman->id) }}"
                                                    title="Edit"
                                                    class="text-blue-600 hover:text-blue-900 p-1 rounded-full hover:bg-blue-100 transition">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif

                                            {{-- Tombol Hapus (Gunakan form untuk request DELETE) --}}
                                            @if ($jenisPinjaman->id)
                                                <form action="{{ route('jenis_pinjaman.destroy', $jenisPinjaman->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus Jenis Pinjaman {{ $jenisPinjaman->nama }}?');"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus"
                                                        class="text-red-600 hover:text-red-900 p-1 rounded-full hover:bg-red-100 transition">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-gray-500 text-lg">
                                        <i class="fas fa-exclamation-circle mr-2"></i> Belum ada jenis pinjaman yang
                                        terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $jenisPinjamans->links() }}
                </div>
            </div>
        </div>


    </div>
@endsection
