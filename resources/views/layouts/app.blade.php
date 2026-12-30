<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Stokita') }}</title>
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
    <link rel="stylesheet" href="{{ asset('css/supplier-addon.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <x-brand-logo />
        <div class="sidebar-label">MENU UTAMA</div>
        <nav class="navigation" aria-label="Navigasi utama">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span class="nav-icon">⌂</span> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                <span class="nav-icon">▦</span> Daftar produk
            </a>
            <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                <span class="nav-icon">◈</span> Data supplier
            </a>
            <a class="nav-link {{ request()->routeIs('movements.create') && request()->route('type') === 'masuk' ? 'active' : '' }}" href="{{ route('movements.create', 'masuk') }}">
                <span class="nav-icon">↓</span> Stok masuk
            </a>
            <a class="nav-link {{ request()->routeIs('movements.create') && request()->route('type') === 'keluar' ? 'active' : '' }}" href="{{ route('movements.create', 'keluar') }}">
                <span class="nav-icon">↑</span> Stok keluar
            </a>
            <a class="nav-link {{ request()->routeIs('movements.index') ? 'active' : '' }}" href="{{ route('movements.index') }}">
                <span class="nav-icon">≡</span> Riwayat transaksi
            </a>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <span class="nav-icon">▤</span> Laporan
            </a>
        </nav>
        <div class="sidebar-footer">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="user-summary"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Petugas gudang / kasir' }}</small></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit" title="Keluar" aria-label="Keluar">↪</button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <span class="topbar-label">MANAJEMEN PERSEDIAAN</span>
                <h1>@yield('heading', 'Dashboard')</h1>
            </div>
            <span class="today">{{ now()->translatedFormat('l, d F Y') }}</span>
        </header>

        <section class="page-content">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Mohon periksa kembali data berikut:</strong>
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </section>
    </main>
</div>
</body>
</html>
