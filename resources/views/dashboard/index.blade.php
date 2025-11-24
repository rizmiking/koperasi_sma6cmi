@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')

    <div class="space-y-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Ringkasan Koperasi</h1>

        <!-- ========================= -->
        <!-- 1. RINGKASAN KARTU UTAMA -->
        <!-- ========================= -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

            <!-- Total Anggota -->
            <div class="bg-white shadow-lg rounded-xl p-6 border-l-4 border-koperasi-dark flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Anggota</p>
                    <p class="text-4xl font-extrabold text-koperasi-dark mt-1">
                        {{ number_format($totalAnggota, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-users text-4xl text-koperasi-dark/30"></i>
            </div>

            <!-- Total Outstanding -->
            <div class="bg-white shadow-lg rounded-xl p-6 border-l-4 border-red-500 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Outstanding</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">
                        {{ 'Rp ' . number_format($totalOutstanding, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-hand-holding-usd text-4xl text-red-500/30"></i>
            </div>

            <!-- Total Angsuran Bulan Ini -->
            <div class="bg-white shadow-lg rounded-xl p-6 border-l-4 border-indigo-500 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Angsuran Bulan Ini</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-1">
                        {{ 'Rp ' . number_format($totalAngsuranBulanIni, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-receipt text-4xl text-indigo-500/30"></i>
            </div>

            <!-- Pinjaman Aktif -->
            <div class="bg-white shadow-lg rounded-xl p-6 border-l-4 border-blue-500 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Pinjaman Aktif</p>
                    <p class="text-4xl font-extrabold text-blue-600 mt-1">
                        {{ number_format($totalPinjamanAktif, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-chart-line text-4xl text-blue-500/30"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
            <!-- Pinjaman Lunas -->
            <div class="bg-white shadow-md rounded-xl p-4 border-l-4 border-green-500">
                <p class="text-xs font-medium text-gray-500 uppercase">Pinjaman Lunas</p>
                <p class="text-2xl font-bold text-green-600">{{ number_format($totalPinjamanLunas) }}</p>
            </div>
            <!-- Pinjaman Menunggak -->
            <div class="bg-white shadow-md rounded-xl p-4 border-l-4 border-red-700">
                <p class="text-xs font-medium text-gray-500 uppercase">Pinjaman Menunggak</p>
                <p class="text-2xl font-bold text-red-700">{{ number_format($totalPinjamanMenunggak) }}</p>
            </div>
            <!-- Placeholder / Jenis Pinjaman Terbanyak -->
            <div class="bg-white shadow-md rounded-xl p-4 border-l-4 border-koperasi-yellow">
                <p class="text-xs font-medium text-gray-500 uppercase">Jenis Pinjaman Terbanyak</p>
                <p class="text-base font-bold text-koperasi-dark mt-1">
                    {{ $ringkasanJenisPinjaman->sortByDesc('jumlah_pinjaman')->first()->nama ?? 'N/A' }}
                    ({{ number_format($ringkasanJenisPinjaman->sortByDesc('jumlah_pinjaman')->first()->jumlah_pinjaman ?? 0) }})
                </p>
            </div>
        </div>


        <!-- ========================= -->
        <!-- 2. VISUALISASI GRAFIK -->
        <!-- ========================= -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Grafik Angsuran Bulanan -->
            <div class="lg:col-span-2 bg-white shadow-xl rounded-xl p-6">
                <h4 class="text-xl font-semibold text-gray-800 mb-4">Tren Angsuran Masuk (12 Bulan Terakhir)</h4>
                <div style="height: 350px;">
                    <canvas id="angsuranChart"></canvas>
                </div>
            </div>

            <!-- Pie Chart Jenis Pinjaman -->
            <div class="bg-white shadow-xl rounded-xl p-6 flex flex-col items-center justify-center">
                <h4 class="text-xl font-semibold text-gray-800 mb-4 text-center">Proporsi Pokok Pinjaman per Jenis</h4>
                <div style="width: 80%; max-height: 350px;">
                    <canvas id="pinjamanJenisChart"></canvas>
                </div>
            </div>

        </div>

        <!-- ========================= -->
        <!-- 3. TABEL AKTIVITAS TERBARU -->
        <!-- ========================= -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Angsuran Terbaru -->
            <div class="bg-white shadow-xl rounded-xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-xl font-semibold text-gray-800">5 Angsuran Terbaru</h4>
                    <a href="{{ url('/angsuran') }}"
                        class="text-sm text-blue-600 hover:text-koperasi-dark font-medium">Lihat Semua <i
                            class="fas fa-arrow-right ml-1"></i></a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Tgl Bayar</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Anggota</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($angsuranTerbaru as $angsuran)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                        {{ \Carbon\Carbon::parse($angsuran->tanggal_bayar)->format('d M y') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                        {{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-right text-red-600">
                                        {{ 'Rp ' . number_format($angsuran->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-center text-sm text-gray-500">Tidak ada data
                                        angsuran terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pinjaman Aktif Terbaru -->
            <div class="bg-white shadow-xl rounded-xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-xl font-semibold text-gray-800">5 Pinjaman Aktif Terbaru</h4>
                    <a href="{{ url('/pinjaman') }}"
                        class="text-sm text-blue-600 hover:text-koperasi-dark font-medium">Lihat Semua <i
                            class="fas fa-arrow-right ml-1"></i></a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">No. Pinjaman</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Anggota</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Pokok</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($pinjamanAktifTerbaru as $pinjaman)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-gray-900">
                                        {{ $pinjaman->no_pinjaman }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                        {{ $pinjaman->anggota->nama ?? '-' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-right text-blue-600">
                                        {{ 'Rp ' . number_format($pinjaman->pokok_pinjaman, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-center text-sm text-gray-500">Tidak ada data
                                        pinjaman aktif terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>

@endsection

@section('scripts')

    <script src="https://www.google.com/search?q=https://cdn.jsdelivr.net/npm/chart.js%403.7.1/dist/chart.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data dari Controller PHP
            const angsuranLabels = @json($labelsAngsuran);
            const angsuranData = @json($dataAngsuran);
            const pieLabels = @json($pieLabelsJenis);
            const pieData = @json($pieDataJenis);

            // --- 1. Grafik Angsuran Bulanan (Bar Chart) ---
            const angsuranCtx = document.getElementById( & #39;angsuranChart&# 39;).getContext( & #39;2d&# 39;);
            const angsuranChart = new Chart(angsuranCtx, {
                type: & #39;bar&# 39;,
                data: {
                    labels: angsuranLabels,
                    datasets: [{
                        label: & #39;Total Angsuran (Rp)&# 39;,
                        data: angsuranData,
                        backgroundColor: & #39;rgba(59, 130, 246, 0.7)&# 39;, // Blue-500
                        borderColor: & #39;rgba(59, 130, 246, 1)&# 39;,
                        borderWidth: 1,
                        borderRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: & #39;Total (Rp)&# 39;
                            },
                            ticks: {
                                callback: function(value) {
                                    // Format angka menjadi mata uang
                                    return & #39;Rp &# 39; + value.toLocaleString( & #39;id-ID&# 39;);
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || & #39;&# 39;;
                                    if (label) {
                                        label += & #39;: &# 39;;
                                    }
                                    if (context.parsed.y !== null) {
                                        label += & #39;Rp &# 39; + context.parsed.y.toLocaleString( &
                                            #39;id-ID&# 39;);
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });


            // --- 2. Grafik Proporsi Jenis Pinjaman (Doughnut Chart) ---
            const pieCtx = document.getElementById( & #39;pinjamanJenisChart&# 39;).getContext( & #39;2d&# 39;);
            const pieChart = new Chart(pieCtx, {
                    type: & #39;doughnut&# 39;,
                    data: {
                        labels: pieLabels,
                        datasets: [{
                                label: & #39;Total Pokok Pinjaman&# 39;,
                                data: pieData,
                                backgroundColor: [ &
                                    #39;# FFC300 & #39;, // Yellow
                        &# 39;#B8860B & #39;, // Dark Yellow
                        &# 39;#3b82f6&# 39;, // Blue
                                    &
                                    #39;# ef4444 & #39;, // Red
                        &# 39;#10b981&# 39;, // Green
                                    &
                                    #39;# 6366 f1 & #39;, // Indigo
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: &# 39;bottom & #39;,
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || & #39;&# 39;;
                                    if (label) {
                                        label += & #39;: &# 39;;
                                    }
                                    if (context.parsed !== null) {
                                        // Hitung persentase
                                        let total = context.dataset.data.reduce((a, b) = & gt; a + b,
                                        0);
                                        let percentage = ((context.parsed / total) * 100).toFixed(1) + &
                                            #39;%&# 39;;

                                        label += & #39;Rp &# 39; + context.parsed.toLocaleString( &
                                            #39;id-ID&# 39;) + & #39; (&# 39; + percentage + &
                                            #39;)&# 39;;
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });

        });
    </script>

@endsection
