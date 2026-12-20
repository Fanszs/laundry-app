<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        {{ config('app.name') }} - @yield('title', 'Dashboard')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .app-sidebar {
            width: 220px;
            min-width: 220px;
            max-width: 220px;
            flex: 0 0 220px;
            background-color: #1e293b;
        }

        .app-sidebar nav a,
        .app-sidebar nav div {
            overflow-wrap: break-word;
        }

        .app-main {
            flex: 1 1 0%;
            min-width: 0;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

    @php
        $user = auth()->user();
        $role = $user->role->name ?? '';
        $isManager = in_array($role, ['owner', 'admin_cabang']);
        $canAccessProduction = in_array($role, [
            'owner',
            'admin_cabang',
            'kasir',
            'operator'
        ]);
    @endphp

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="app-sidebar text-white flex flex-col shrink-0">

            <!-- Logo / Nama Aplikasi -->
            <div class="p-4 text-lg font-bold border-b border-slate-700">
                {{ config('app.name') }}
            </div>

            <!-- Navigasi -->
            <nav class="flex-1 p-3 space-y-1 text-sm overflow-y-auto">

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="block px-3 py-2 rounded transition
                   {{ request()->routeIs('dashboard')
                        ? 'bg-slate-700 text-white'
                        : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                    🏠 Dashboard
                </a>

                <!-- Kasir -->
                <div class="px-3 pt-4 pb-1 text-xs uppercase tracking-wide text-slate-400">
                    Kasir
                </div>

                <a href="{{ route('orders.index') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-700
                   {{ request()->routeIs('orders.*') && !request()->routeIs('orders.create') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
                    Daftar Order
                </a>

                <a href="{{ route('orders.create') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-700
                   {{ request()->routeIs('orders.create') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
                    Buat Order Baru
                </a>

                <!-- Produksi -->
                @if ($canAccessProduction)
                    <div class="px-3 pt-4 pb-1 text-xs uppercase tracking-wide text-slate-400">
                        Produksi
                    </div>

                    <a href="{{ route('production.index') }}"
                       class="block px-3 py-2 rounded transition
                       {{ request()->routeIs('production.*')
                            ? 'bg-slate-700 text-white'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        🏭 Papan Produksi
                    </a>
                @endif

                <!-- Master Data -->
                <div class="px-3 pt-5 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Master Data
                </div>

                @if ($isManager)

                    <!-- Kategori Layanan -->
                    <a href="{{ route('service-categories.index') }}"
                       class="block px-3 py-2 rounded transition
                       {{ request()->routeIs('service-categories.*')
                            ? 'bg-slate-700 text-white'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        📂 Kategori Layanan
                    </a>

                    <!-- Layanan -->
                    <a href="{{ route('services.index') }}"
                       class="block px-3 py-2 rounded transition
                       {{ request()->routeIs('services.*')
                            ? 'bg-slate-700 text-white'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        🧺 Layanan
                    </a>

                    <!-- Harga Cabang -->
                    <a href="{{ route('branch-prices.index') }}"
                       class="block px-3 py-2 rounded transition
                       {{ request()->routeIs('branch-prices.*')
                            ? 'bg-slate-700 text-white'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        💰 Harga Cabang
                    </a>

                    <!-- Metode Pembayaran -->
                    <a href="{{ route('payment-methods.index') }}"
                       class="block px-3 py-2 rounded transition
                       {{ request()->routeIs('payment-methods.*')
                            ? 'bg-slate-700 text-white'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                        💳 Metode Pembayaran
                    </a>

                @endif

                <!-- Pelanggan -->
                <a href="{{ route('customers.index') }}"
                   class="block px-3 py-2 rounded transition
                   {{ request()->routeIs('customers.*')
                        ? 'bg-slate-700 text-white'
                        : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                    👥 Pelanggan
                </a>

            </nav>
        </aside>

        <!-- Main Content -->
        <div class="app-main flex flex-col">

            <!-- Header -->
            <header class="bg-white shadow px-6 py-3 flex items-center justify-between gap-4">

                <!-- Cabang Aktif -->
                <div class="flex items-center gap-3 min-w-0">
                    <span class="text-sm text-gray-500 whitespace-nowrap">
                        Cabang aktif:
                    </span>

                    @include('partials.branch-selector')
                </div>

                <!-- Informasi Pengguna -->
                <div class="flex items-center gap-3 shrink-0">

                    <span class="text-sm text-gray-700">
                        {{ $user->name }}
                    </span>

                    <span class="text-xs bg-slate-200 px-2 py-1 rounded">
                        {{ $role ?: '-' }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="text-sm text-red-600 hover:underline">
                            Logout
                        </button>
                    </form>

                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-6 min-w-0">

                @if (session('success'))
                    <div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded mb-4 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded mb-4 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>