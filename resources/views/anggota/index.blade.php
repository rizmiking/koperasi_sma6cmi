@extends('layouts.app')

@section('title', 'Manajemen Data Anggota')

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Daftar Anggota Koperasi
            </h2>
            <a href="{{ route('anggota.create') }}"
                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-gray-900 bg-koperasi-yellow hover:bg-koperasi-dark hover:text-white transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                <i class="fas fa-plus mr-2"></i>
                Tambah Anggota Baru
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
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider rounded-tl-lg">
                                    No. Anggota
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Nama Lengkap
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider hidden sm:table-cell">
                                    No. Telepon
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider hidden md:table-cell">
                                    Tgl. Masuk
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">
                                    Status
                                </th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider rounded-tr-lg">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($anggotas as $anggota)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $anggota->no_anggota }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $anggota->nama }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 hidden sm:table-cell">
                                        {{ $anggota->no_telp ?? '-' }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 hidden md:table-cell">
                                        {{ $anggota->tgl_masuk ? \Carbon\Carbon::parse($anggota->tgl_masuk)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center">
                                        @php
                                            $statusClass =
                                                $anggota->status == 'aktif'
                                                    ? 'bg-green-100 text-green-800'
                                                    : 'bg-red-100 text-red-800';
                                        @endphp
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                            {{ ucfirst($anggota->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">

                                            <a href="{{ route('anggota.show', $anggota->id) }}" title="Detail"
                                                class="text-koperasi-dark hover:text-koperasi-dark/80 p-1 rounded-full hover:bg-yellow-100 transition">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <!-- Tombol Edit -->
                                            <a href="{{ route('anggota.edit', $anggota->id) }}" title="Edit"
                                                class="text-blue-600 hover:text-blue-900 p-1 rounded-full hover:bg-blue-100 transition">
                                                <i class="fas fa-edit"></i>
                                            </a>



                                            <!-- Tombol Hapus (Gunakan form untuk request DELETE) -->
                                            <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data anggota {{ $anggota->nama }}?');"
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
                                    <td colspan="6" class="px-4 py-10 text-center text-gray-500 text-lg">
                                        <i class="fas fa-exclamation-circle mr-2"></i> Data anggota belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $anggotas->links('vendor.pagination.tailwind') }}
                </div>
            </div>
        </div>


    </div>
@endsection
