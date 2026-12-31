<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - PPIQ Raudlatul Jannah</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/logo/logopondok.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F5F6FA;
            color: #252536;
        }

        .sidebar {
            background: #FFFFFF;
            border-right: 1px solid #ECECF2;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 10px;
            color: #686879;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-link:hover {
            background: #FFF1F1;
            color: #8B2635;
        }

        .sidebar-link.active {
            background: #8B2635;
            color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(139, 38, 53, .15);
        }

        .sidebar-heading {
            font-size: 10px;
            font-weight: 800;
            color: #A0A0AE;
            letter-spacing: 1px;
            padding: 20px 15px 8px;
            text-transform: uppercase;
        }

        .main-header {
            background: #FFFFFF;
            border-bottom: 1px solid #ECECF2;
        }

        .card-tema {
            background: #FFFFFF;
            border: 1px solid #ECECF2;
            border-radius: 14px;
        }

        .teks-utama { color: #8B2635; }
        .teks-lembut { color: #777788; }

        .btn-utama {
            background: #8B2635;
            color: #FFFFFF;
            border-radius: 9px;
        }

        .btn-utama:hover { background: #701C29; }

        .badge-emas {
            background: #FFF4D6;
            color: #946B13;
        }

        #drawer-overlay { display: none; }

        @media (max-width: 1023px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            #sidebar.open { transform: translateX(0); }
            #drawer-overlay.show { display: block; }
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen">

@php
    $role = session('role');
@endphp

<div id="drawer-overlay"
     onclick="toggleSidebar(false)"
     class="fixed inset-0 bg-black/40 z-40">
</div>

<div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside id="sidebar"
           class="sidebar fixed lg:sticky top-0 left-0 z-50 h-screen w-64 flex flex-col shrink-0">

        {{-- LOGO --}}
        <div class="h-[76px] px-5 flex items-center gap-3 border-b border-gray-100">

            <div class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('assets/logopondok.png') }}"
                     alt="Logo Pondok"
                     class="w-full h-full object-contain p-1"
                     onerror="this.style.display='none'">
            </div>

            <div class="leading-tight">
                <p class="font-extrabold text-sm text-gray-800">
                    PPIQ Raudlatul Jannah
                </p>
                <p class="text-[10px] text-gray-400 mt-1">
                    Sistem Pembayaran Santri
                </p>
            </div>

            <button onclick="toggleSidebar(false)"
                    class="lg:hidden ml-auto text-gray-400 text-xl">
                ×
            </button>
        </div>

        {{-- NAVIGASI --}}
        <nav class="flex-1 overflow-y-auto px-4 py-3">

            <p class="sidebar-heading">Menu Utama</p>

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span>▦</span>
                <span>Dashboard</span>
            </a>

            {{-- MENU PENGURUS --}}
            @if ($role === 'pengurus')

                <p class="sidebar-heading">Administrasi Santri</p>

                <a href="{{ route('santri.index') }}"
                   class="sidebar-link {{ request()->routeIs('santri.*') ? 'active' : '' }}">
                    <span>♙</span>
                    <span>Data Santri</span>
                </a>

                <a href="{{ route('tagihan.index') }}"
                   class="sidebar-link {{ request()->routeIs('tagihan.*') ? 'active' : '' }}">
                    <span>▤</span>
                    <span>Pengelolaan Tagihan</span>
                </a>

                @if (\Illuminate\Support\Facades\Route::has('pembayaran.pengurus'))
                    <a href="{{ route('pembayaran.pengurus') }}"
                       class="sidebar-link {{ request()->routeIs('pembayaran.pengurus') ? 'active' : '' }}">
                        <span>✓</span>
                        <span>Pembayaran Santri</span>
                    </a>
                @endif

                <p class="sidebar-heading">Keuangan</p>

                <a href="{{ route('laporan-keuangan.index') }}"
                   class="sidebar-link {{ request()->routeIs('laporan-keuangan.*') ? 'active' : '' }}">
                    <span>▧</span>
                    <span>Laporan Keuangan</span>
                </a>

                <a href="{{ route('pengeluaran.index') }}"
                   class="sidebar-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}">
                    <span>↘</span>
                    <span>Pengelolaan Pengeluaran</span>
                </a>

            {{-- MENU WALI SANTRI --}}
            @elseif ($role === 'wali_santri')

                <p class="sidebar-heading">Pembayaran</p>

                <a href="{{ route('tagihan.wali') }}"
                   class="sidebar-link {{ request()->routeIs('tagihan.wali') ? 'active' : '' }}">
                    <span>▤</span>
                    <span>Tagihan Santri</span>
                </a>

                <a href="{{ route('pembayaran.metode') }}"
                   class="sidebar-link {{ request()->routeIs('pembayaran.metode') ? 'active' : '' }}">
                    <span>▣</span>
                    <span>Pembayaran</span>
                </a>

            {{-- MENU PENGASUH --}}
            @elseif ($role === 'pengasuh')

                <p class="sidebar-heading">Laporan</p>

                <a href="{{ route('laporan-keuangan.index') }}"
                   class="sidebar-link {{ request()->routeIs('laporan-keuangan.*') ? 'active' : '' }}">
                    <span>▧</span>
                    <span>Laporan Keuangan</span>
                </a>

            @endif

        </nav>

        {{-- PROFIL PENGGUNA --}}
        <div class="p-4 border-t border-gray-100">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-[#F9E8EA] text-[#8B2635] flex items-center justify-center font-extrabold">
                    {{ strtoupper(substr(session('nama', 'U'), 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-xs font-extrabold text-gray-800 truncate">
                        {{ session('nama') }}
                    </p>

                    <p class="text-[10px] text-gray-400 capitalize mt-1">
                        {{ str_replace('_', ' ', $role ?? 'pengguna') }}
                    </p>
                </div>

            </div>
        </div>

    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="flex-1 min-w-0 flex flex-col">

        {{-- HEADER --}}
        <header class="main-header h-[76px] sticky top-0 z-30 px-5 sm:px-8 flex items-center justify-between">

            <div class="flex items-center gap-4">

                <button onclick="toggleSidebar(true)"
                        class="lg:hidden w-10 h-10 rounded-lg border border-gray-200 text-gray-600">
                    ☰
                </button>

                <div>
                    <h1 class="font-extrabold text-gray-800 text-base sm:text-lg">
                        @yield('header-badge', 'Dashboard')
                    </h1>

                    <p class="text-[10px] sm:text-xs text-gray-400 mt-1">
                        PPIQ Raudlatul Jannah
                    </p>
                </div>

            </div>

            {{-- PROFIL DAN LOGOUT --}}
            <div class="flex items-center gap-3">

                <div class="hidden sm:block text-right">
                    <p class="text-xs font-bold text-gray-700">
                        {{ session('nama') }}
                    </p>

                    <p class="text-[10px] text-gray-400 capitalize">
                        {{ str_replace('_', ' ', $role ?? 'pengguna') }}
                    </p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="px-4 py-2.5 text-xs font-bold border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                        Logout
                    </button>
                </form>

            </div>
        </header>

        {{-- ISI HALAMAN --}}
        <main class="flex-1 p-5 sm:p-7 lg:p-8">
            @yield('content')
        </main>

        {{-- FOOTER --}}
        <footer class="px-5 py-5 text-center text-[11px] text-gray-400 border-t border-gray-200 bg-white">
            © {{ date('Y') }} Sistem Pembayaran Santri
            · PPIQ Raudlatul Jannah
        </footer>

    </div>
</div>

{{-- JAVASCRIPT SIDEBAR --}}
<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('drawer-overlay');

        if (window.innerWidth >= 1024) return;

        if (open) {
            sidebar.classList.add('open');
            overlay.classList.add('show');
        } else {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        }
    }
</script>

@stack('scripts')

</body>
</html>
