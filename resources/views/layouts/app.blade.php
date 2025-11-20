<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi SMA 6 Cimahi - @yield('title', 'Dashboard')</title>
    <!-- Load Tailwind CSS via CDN untuk kemudahan pengembangan -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Konfigurasi Tailwind untuk menggunakan font Inter dan warna custom -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'koperasi-yellow': '#FFC300', // Kuning utama yang cerah
                        'koperasi-dark': '#B8860B', // Kuning gelap untuk hover/aksen
                        'koperasi-bg': '#FFF8E1', // Background yang lebih soft
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <!-- Icon library (misalnya: Font Awesome) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Alpine.js untuk interaktivitas sederhana -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-koperasi-bg font-sans antialiased">

    <!-- Wrapper utama menggunakan Alpine.js untuk mengelola state sidebar -->
    <div x-data="{ sidebarOpen: window.innerWidth >= 1024 ? true : false }" class="flex h-screen overflow-hidden">

        <!-- Sidebar / Menu Samping -->
        <div x-show="sidebarOpen" @click.outside="sidebarOpen = window.innerWidth >= 1024 ? true : false"
            class="flex flex-col absolute z-40 left-0 top-0 lg:static lg:left-auto lg:top-auto lg:translate-x-0
                    h-full overflow-y-auto w-64 md:w-72 bg-koperasi-yellow shadow-xl transition-all duration-300 ease-in-out"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <!-- Logo dan Nama Aplikasi -->
            <div class="flex items-center justify-center h-20 bg-koperasi-dark p-4 rounded-br-lg shadow-md">
                <i class="fas fa-handshake text-white text-3xl mr-2"></i>
                <span class="text-white text-xl font-extrabold tracking-wider">Koperasi SMA 6</span>
            </div>

            <!-- Navigasi Sidebar -->
            <nav class="flex-grow p-4 space-y-6">
                @php
                    // Struktur navigasi disederhanakan menggunakan path URL ('route')
                    // Diatur dalam grup untuk tampilan yang terstruktur di sidebar
                    $menuGroups = [
                        'Utama' => [['icon' => 'fas fa-tachometer-alt', 'name' => 'Dashboard', 'route' => '/']],
                        'Data Master' => [
                            ['icon' => 'fas fa-users', 'name' => 'Anggota', 'route' => '/anggota'],
                            ['icon' => 'fas fa-piggy-bank', 'name' => 'Jenis Simpanan', 'route' => '/jenis_simpanan'],
                            [
                                'icon' => 'fas fa-clipboard-list',
                                'name' => 'Jenis Pinjaman',
                                'route' => '/jenis_pinjaman',
                            ],
                        ],
                        'Transaksi & Laporan' => [
                            ['icon' => 'fas fa-wallet', 'name' => 'Simpanan', 'route' => '/simpanan'],
                            ['icon' => 'fas fa-hand-holding-usd', 'name' => 'Pinjaman', 'route' => '/pinjaman'],
                            ['icon' => 'fas fa-receipt', 'name' => 'Angsuran', 'route' => '/angsuran'],
                            ['icon' => 'fas fa-chart-bar', 'name' => 'Rekap Simpanan', 'route' => '/rekap_simpanan'],
                        ],
                    ];
                @endphp

                @foreach ($menuGroups as $groupName => $items)
                    <!-- Judul Kelompok Menu -->
                    <div class="space-y-2">
                        <h3 class="text-sm font-bold uppercase text-gray-700 tracking-wider mt-4 px-3">
                            {{ $groupName }}</h3>

                        @foreach ($items as $item)
                            @php
                                // Mendapatkan path URL saat ini (contoh: 'anggota' atau 'anggota/create')
                                $currentPath = trim(request()->path(), '/');
                                // Mendapatkan path untuk item menu (contoh: 'anggota' atau '')
                                $itemRoute = trim($item['route'], '/');

                                // Logika penentuan menu aktif
                                if ($item['route'] === '/') {
                                    // Untuk Dashboard ('/') aktif jika path kosong atau '/'
                                    $isActive = $currentPath === '' || $currentPath === '/';
                                } else {
                                    // Aktif jika path saat ini sama persis dengan route item,
                                    // atau path saat ini dimulai dengan route item diikuti '/' (untuk sub-halaman)
                                    $isActive =
                                        $currentPath === $itemRoute || str_starts_with($currentPath, $itemRoute . '/');
                                }

                                $baseClasses =
                                    'flex items-center p-3 rounded-lg font-medium transition-colors duration-200';
                                $activeClasses = 'bg-koperasi-dark text-white shadow-md';
                                $inactiveClasses = 'text-gray-800 hover:bg-yellow-400 hover:shadow-sm';
                                $classes = $baseClasses . ' ' . ($isActive ? $activeClasses : $inactiveClasses);
                                $iconClasses = 'mr-3 text-lg ' . ($isActive ? 'text-white' : 'text-gray-700');
                            @endphp

                            <!-- Menggunakan $item['route'] langsung sebagai href -->
                            <a href="{{ url($item['route']) }}" class="{{ $classes }}">
                                <i class="{{ $item['icon'] }} {{ $iconClasses }}"></i>
                                {{ $item['name'] }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

        </div>

        <!-- Main Content Wrapper -->
        <div class="flex flex-col flex-1 overflow-y-auto overflow-x-hidden">

            <!-- Header / Navbar Top -->
            <header class="sticky top-0 bg-white border-b border-yellow-200 shadow-sm z-30 p-4">
                <div class="flex items-center justify-between h-16">
                    <!-- Tombol Toggle Sidebar (Hanya terlihat di mobile/tablet) -->
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="lg:hidden text-gray-600 hover:text-koperasi-dark focus:outline-none focus:ring focus:ring-koperasi-dark p-2 rounded-full transition-colors">
                        <i class="fas fa-bars text-xl"></i>
                    </button>

                    <!-- Nama Halaman (Tergantung dari view) -->
                    <h1 class="text-2xl font-bold text-gray-800">@yield('title', 'Dashboard')</h1>

                    <!-- User Profile/Settings -->
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600 hidden sm:block">Admin Koperasi</span>
                        <div
                            class="w-10 h-10 rounded-full bg-yellow-500 flex items-center justify-center text-white font-bold text-lg cursor-pointer transition-transform hover:scale-105">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="p-4 sm:p-6 lg:p-8 flex-1">
                <!-- Message Flash (Success/Error) -->
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 mb-4 rounded relative"
                        role="alert">
                        <strong class="font-bold">Sukses!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 mb-4 rounded relative"
                        role="alert">
                        <strong class="font-bold">Error!</strong>
                        <ul class="mt-2 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Konten spesifik halaman akan di-inject di sini -->
                @yield('content')
            </main>

            <!-- Footer (Opsional) -->
            <footer class="p-4 border-t border-yellow-200 text-center text-sm text-gray-500 bg-white">
                &copy; {{ date('Y') }} Koperasi SMA 6 Cimahi. Dibuat dengan Tailwind CSS & Laravel.
            </footer>

        </div>
    </div>

    @yield('scripts')

</body>

</html>
