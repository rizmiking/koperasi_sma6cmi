@extends('layouts.app')

@section('title', 'Daftar Transaksi Simpanan')

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Daftar Transaksi Simpanan
            </h2>
            <a href="{{ route('simpanan.create') }}"
                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-gray-900 bg-koperasi-yellow hover:bg-koperasi-dark hover:text-white transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                <i class="fas fa-plus mr-2"></i>
                Tambah Transaksi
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
                                    Tanggal
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Anggota
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider hidden sm:table-cell">
                                    Jenis Simpanan
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">
                                    Tipe
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">
                                    Nominal
                                </th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider rounded-tr-lg">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($simpanans as $simpanan)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($simpanan->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $simpanan->anggota->nama ?? 'Anggota Dihapus' }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 hidden sm:table-cell">
                                        {{ $simpanan->jenisSimpanan->nama ?? 'Jenis Dihapus' }}
                                        ({{ $simpanan->bulan_periode }})
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center">
                                        @php
                                            $type = $simpanan->tipe_transaksi;
                                            $typeClasses =
                                                $type == 'setor'
                                                    ? 'bg-indigo-100 text-indigo-800'
                                                    : 'bg-pink-100 text-pink-800';
                                        @endphp
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $typeClasses }}">
                                            {{ ucfirst($type) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                                        {{ 'Rp ' . number_format($simpanan->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            {{-- Tombol Detail --}}
                                            @if ($simpanan->id)
                                                <a href="{{ route('simpanan.show', $simpanan->id) }}" title="Detail"
                                                    class="text-koperasi-dark hover:text-koperasi-dark/80 p-1 rounded-full hover:bg-yellow-100 transition">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endif

                                            {{-- Tombol Edit --}}
                                            @if ($simpanan->id)
                                                <a href="{{ route('simpanan.edit', $simpanan->id) }}" title="Edit"
                                                    class="text-blue-600 hover:text-blue-900 p-1 rounded-full hover:bg-blue-100 transition">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif

                                            {{-- Tombol Hapus (Gunakan form untuk request DELETE) --}}
                                            @if ($simpanan->id)
                                                <form action="{{ route('simpanan.destroy', $simpanan->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? (Rp {{ number_format($simpanan->nominal, 0, ',', '.') }} oleh {{ $simpanan->anggota->nama ?? 'Anggota Dihapus' }})');"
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
                                    <td colspan="6" class="px-4 py-10 text-center text-gray-500 text-lg">
                                        <i class="fas fa-exclamation-circle mr-2"></i> Belum ada transaksi simpanan yang
                                        tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $simpanans->links() }}
                </div>
            </div>
        </div>


    </div>
@endsection
