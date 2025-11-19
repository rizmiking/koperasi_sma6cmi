@extends('layouts.app')

@section('title', 'Rekap Total Simpanan')

@section('content')

    <div class="space-y-6">
        <!-- Judul Halaman -->
        <h2 class="text-3xl font-extrabold text-gray-900">
            Rekap Total Simpanan Per Anggota
        </h2>

        <!-- Filter Periode -->
        <div class="bg-white shadow-md rounded-xl p-6">
            <form action="{{ route('rekap_simpanan.index') }}" method="GET"
                class="space-y-4 md:space-y-0 md:flex md:items-end md:space-x-4">

                <div class="flex-grow max-w-xs">
                    <label for="bulan_periode" class="block text-sm font-medium text-gray-700 mb-1">Periode (Bulan)</label>
                    <input type="month" name="bulan_periode" id="bulan_periode"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-koperasi-yellow focus:border-koperasi-yellow"
                        value="{{ $bulanPeriode }}">
                </div>

                <div class="flex space-x-3">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-gray-900 bg-koperasi-yellow hover:bg-koperasi-dark hover:text-white transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-koperasi-yellow">
                        <i class="fas fa-filter mr-2"></i>
                        Filter Data
                    </button>
                    <a href="{{ route('rekap_simpanan.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition duration-300">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Card/Container untuk Tabel Rekap -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            <div class="p-4 sm:p-6 lg:p-8">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-koperasi-dark text-white">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider rounded-tl-lg w-1/12">
                                    #
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider w-2/12">
                                    No Anggota
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider w-5/12">
                                    Nama
                                </th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider rounded-tr-lg w-4/12">
                                    Total Simpanan @if ($bulanPeriode)
                                        ({{ \Carbon\Carbon::createFromFormat('Y-m', $bulanPeriode)->translatedFormat('F Y') }})
                                    @endif
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($rekap as $index => $row)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $rekap->firstItem() + $index }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $row->no_anggota }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $row->nama }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                                        Rp {{ number_format($row->total_simpanan, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-gray-500 text-lg">
                                        <i class="fas fa-exclamation-circle mr-2"></i> Belum ada data anggota / simpanan
                                        yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $rekap->withQueryString()->links() }}
                </div>
            </div>
        </div>


    </div>
@endsection
