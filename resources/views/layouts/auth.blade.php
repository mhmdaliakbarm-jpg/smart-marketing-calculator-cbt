<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>@yield('title') | Smart Marketing Calculator</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
  {{-- Layar terbagi dua: kiri pesan singkat, kanan isi (form / loading) --}}
  <div id="auth">
    <div class="hero">
      <div class="logo" style="color:#fff"><i class="ms">calculate</i>Smart Marketing Calculator</div>
      @section('hero')
        <h1>Tahu HPP, harga jual, dan titik balik modal produkmu dalam satu layar.</h1>
        <p>Untuk pelaku UMKM dan mahasiswa pemasaran. Ubah angka, hasil langsung berubah.</p>
        <div class="pv">
          HPP per botol<br><b>Rp 14.250</b> → harga rekomendasi <b>Rp 28.500</b>
        </div>
      @show
    </div>
    <div class="form">
      @yield('form')
    </div>
  </div>
  @stack('scripts')
</body>
</html>
