<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
    h1 { font-size: 20px; margin: 0; }
    h2 { font-size: 13px; margin: 18px 0 6px; color: #059669; }
    .sub { margin: 2px 0 14px; color: #555; border-bottom: 3px solid #059669; padding-bottom: 8px; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; width: 45%; padding: 6px; background: #f1f5f9; }
    td { padding: 6px; border-bottom: 1px solid #ddd; }
  </style>
</head>
<body>
  @php
    $r  = $calc->results;
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
  @endphp
  <h1>{{ $calc->product_name }}</h1>
  <p class="sub">Laporan Analisis HPP &amp; BEP · Smart Marketing Calculator · {{ $calc->created_at->format('d/m/Y') }}
    @if ($calc->category) · Kategori {{ $calc->category->name }} @endif</p>

  <h2>Rincian biaya produksi per batch</h2>
  <table>
    @foreach ($calc->items as $item)
      <tr><th>{{ $item->label }}</th><td>{{ $rp($item->amount) }}</td></tr>
    @endforeach
    <tr><th>Total biaya batch</th><td><b>{{ $rp($r['total']) }}</b></td></tr>
  </table>

  <h2>Hasil analisis</h2>
  <table>
    <tr><th>HPP per unit</th><td>{{ $rp($r['hpp']) }}</td></tr>
    <tr><th>Target margin</th><td>{{ $calc->inputs['mg'] }}%</td></tr>
    <tr><th>Harga jual rekomendasi</th><td>{{ $rp($r['price']) }}</td></tr>
    <tr><th>Margin kontribusi</th><td>{{ $rp($r['cm']) }}</td></tr>
    <tr><th>BEP</th><td>{{ $r['cm'] > 0 ? ceil($r['bep']) . ' unit' : '-' }}</td></tr>
    <tr><th>Target penjualan</th><td>{{ $calc->inputs['tv'] }} unit</td></tr>
    <tr><th>Total omzet</th><td>{{ $rp($r['omzet']) }}</td></tr>
    <tr><th>Laba bersih</th><td><b>{{ $rp($r['laba']) }}</b></td></tr>
  </table>
</body>
</html>
