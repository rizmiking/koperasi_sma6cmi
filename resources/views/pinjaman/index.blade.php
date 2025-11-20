@extends('layouts.app')

@section('title', 'Daftar Pinjaman Anggota')

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman dan Tombol Aksi -->
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Daftar Pinjaman Anggota
            </h2>
            <a href="{{ route('pinjaman.create') }}"
                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-gray-900 bg-koperasi-yellow hover:bg-koperasi-dark hover:text-white transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                <i class="fas fa-plus mr-2"></i>
                Tambah Pinjaman Baru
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
                                    No. Pinjaman
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Anggota
                                </th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider hidden sm:table-cell">
                                    Pokok Pinjaman
                                </th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider hidden md:table-cell">
                                    Lama Cicilan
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
                            @forelse ($pinjamans as $pinjaman)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $pinjaman->no_pinjaman }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $pinjaman->anggota->nama ?? 'Anggota Dihapus' }}
                                    </td>
                                    <td
                                        class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 hidden sm:table-cell text-right font-semibold">
                                        {{ 'Rp ' . number_format($pinjaman->pokok_pinjaman, 0, ',', '.') }}
                                    </td>
                                    <td
                                        class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 hidden md:table-cell text-center">
                                        {{ $pinjaman->lama_cicilan }} Bulan
                                        ({{ number_format($pinjaman->bunga_persen, 1) }}%)
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center">
                                        @php
                                            $status = $pinjaman->status;
                                            $statusText = ucfirst($status);
                                            $statusClass =
                                                [
                                                    'aktif' => 'bg-indigo-100 text-indigo-800',
                                                    'lunas' => 'bg-green-100 text-green-800',
                                                    'menunggak' => 'bg-red-100 text-red-800',
                                                ][$status] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            {{-- Tombol Detail --}}
                                            @if ($pinjaman->id)
                                                <a href="{{ route('pinjaman.show', $pinjaman->id) }}" title="Detail"
                                                    class="text-koperasi-dark hover:text-koperasi-dark/80 p-1 rounded-full hover:bg-yellow-100 transition">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endif

                                            {{-- Tombol Edit --}}
                                            @if ($pinjaman->id)
                                                <a href="{{ route('pinjaman.edit', $pinjaman->id) }}" title="Edit"
                                                    class="text-blue-600 hover:text-blue-900 p-1 rounded-full hover:bg-blue-100 transition">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif

                                            {{-- Tombol Hapus (Gunakan form untuk request DELETE) --}}
                                            @if ($pinjaman->id)
                                                <form action="{{ route('pinjaman.destroy', $pinjaman->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pinjaman {{ $pinjaman->no_pinjaman }}?');"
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
                                        <i class="fas fa-exclamation-circle mr-2"></i> Belum ada data pinjaman yang
                                        tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $pinjamans->links() }}
                </div>
            </div>
        </div>


    </div>
@endsection
