<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $calc->product_name }} | Smart Marketing Calculator</title>
  <meta property="og:title" content="Hasil hitung HPP & BEP: {{ $calc->product_name }}">
  <meta property="og:description" content="Harga jual Rp {{ number_format($calc->results['price'], 0, ',', '.') }}, laba bersih Rp {{ number_format($calc->results['laba'], 0, ',', '.') }}.">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Material+Symbols+Outlined" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
  @php
    $r  = $calc->results;
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
  @endphp
  <main style="max-width:640px;margin:0 auto;padding:32px 16px">
    <div class="logo"><i class="ms">calculate</i>Smart Marketing Calculator</div>
    <div id="report">
      <div class="lh">
        <h3>{{ $calc->product_name }}</h3>
        <small>Dihitung pada {{ $calc->created_at->format('d/m/Y') }}</small>
      </div>
      <table style="min-width:0">
        <tr><th>HPP per unit</th><td>{{ $rp($r['hpp']) }}</td></tr>
        <tr><th>Biaya total batch</th><td>{{ $rp($r['total']) }}</td></tr>
        <tr><th>Target margin</th><td>{{ $calc->inputs['mg'] }}%</td></tr>
        <tr><th>Harga jual rekomendasi</th><td>{{ $rp($r['price']) }}</td></tr>
        <tr><th>Margin kontribusi</th><td>{{ $rp($r['cm']) }}</td></tr>
        <tr><th>BEP</th><td>{{ $r['cm'] > 0 ? ceil($r['bep']) . ' unit' : '—' }}</td></tr>
        <tr><th>Target penjualan</th><td>{{ $calc->inputs['tv'] }} unit</td></tr>
        <tr><th>Total omzet</th><td>{{ $rp($r['omzet']) }}</td></tr>
        <tr><th>Laba bersih</th><td>{{ $rp($r['laba']) }}</td></tr>
      </table>
    </div>
    <p><a class="btn w" href="{{ route('login') }}">Hitung punyamu sendiri</a></p>
  </main>
</body>
</html>
