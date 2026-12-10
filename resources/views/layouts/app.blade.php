<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') | Smart Marketing Calculator</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
  <link href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}" rel="stylesheet">
  @stack('head')
</head>
<body class="{{ request()->routeIs('dashboard') ? 'dashboard-light' : (request()->routeIs('hpp', 'simulasi', 'riwayat', 'panduan') ? 'app-light' : '') }}">
  @php $isAdmin = auth()->user()->isAdmin(); @endphp

  {{-- Sidebar desktop --}}
  <aside class="side">
    <div class="logo"><i class="ms">calculate</i>Smart Calc</div>
    <nav class="nav">
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}"><span class="ms">dashboard</span>Dashboard</a>
      <a href="{{ route('hpp') }}" class="{{ request()->routeIs('hpp') ? 'on' : '' }}"><span class="ms">inventory_2</span>Kalkulator HPP</a>
      <a href="{{ route('simulasi') }}" class="{{ request()->routeIs('simulasi') ? 'on' : '' }}"><span class="ms">monitoring</span>Harga, BEP &amp; Laporan</a>
      <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'on' : '' }}"><span class="ms">history</span>Riwayat</a>
      <a href="{{ route('panduan') }}" class="{{ request()->routeIs('panduan') ? 'on' : '' }}"><span class="ms">menu_book</span>Panduan pemakaian</a>
      @if ($isAdmin)
        <small class="nav-label">Menu admin</small>
        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'on' : '' }}"><span class="ms">group</span>Pengguna (admin)</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'on' : '' }}"><span class="ms">category</span>Kategori produk</a>
        <a href="{{ route('admin.channels.index') }}" class="{{ request()->routeIs('admin.channels.*') ? 'on' : '' }}"><span class="ms">local_shipping</span>Saluran distribusi</a>
        <a href="{{ route('admin.logs') }}" class="{{ request()->routeIs('admin.logs') ? 'on' : '' }}"><span class="ms">receipt_long</span>Log aktivitas</a>
      @endif
    </nav>
  </aside>

  {{-- Header desktop --}}
  <header class="top">
    <b style="color:var(--h)">Smart Marketing Calculator</b>
    <span>/ @yield('title')</span>
    <a href="{{ route('panduan') }}" class="lnk" style="margin-left:auto">Butuh bantuan?</a>
    <span style="font-weight:600;color:var(--h)">{{ $isAdmin ? 'Admin' : auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="btn o" style="padding:6px 12px">Keluar</button>
    </form>
  </header>

  <main>
    @if (session('status'))
      <div class="flash">{{ session('status') }}</div>
    @endif
    @if ($errors->any() && ! request()->routeIs('login'))
      <p class="err" role="alert">{{ $errors->first() }}</p>
    @endif
    @yield('content')
  </main>

  <footer class="app-footer">
    <p class="app-footer__copyright">© {{ now()->year }} Smart Marketing Calculator <span>·</span> Dibuat untuk ide bisnismu.</p>
    <div class="app-wordmark" aria-hidden="true">smartcalc</div>
  </footer>

  {{-- Navigasi bawah (HP) --}}
  <nav class="bnav mo">
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}"><span class="ms">home</span>Home</a>
    <a href="{{ route('hpp') }}" class="{{ request()->routeIs('hpp') ? 'on' : '' }}"><span class="ms">inventory_2</span>HPP</a>
    <a href="{{ route('simulasi') }}" class="{{ request()->routeIs('simulasi') ? 'on' : '' }}"><span class="ms">monitoring</span>Harga &amp; BEP</a>
    <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'on' : '' }}"><span class="ms">history</span>Riwayat</a>
    <form method="POST" action="{{ route('logout') }}" style="flex:1;text-align:center">
      @csrf
      <button class="bnav-logout"><span class="ms">logout</span>Keluar</button>
    </form>
  </nav>

  <a class="fab" href="{{ route('panduan') }}" aria-label="Bantuan dan panduan" title="Bantuan">?</a>
  <div class="toast" id="ts" role="status" aria-live="polite"></div>

  @stack('boot')
  <script src="{{ asset('js/calculator.js') }}?v={{ filemtime(public_path('js/calculator.js')) }}"></script>
</body>
</html>
