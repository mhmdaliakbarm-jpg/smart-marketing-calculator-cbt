<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
    h1 { font-size: 16px; margin: 0; color: #059669; }
    .sub { margin: 2px 0 12px; color: #555; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #059669; color: #fff; text-align: left; padding: 6px; }
    td { padding: 5px 6px; border-bottom: 1px solid #ddd; }
    .r { text-align: right; }
  </style>
</head>
<body>
  @php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
  <h1>Laporan Riwayat Perhitungan</h1>
  <p class="sub">Smart Marketing Calculator · {{ $owner }} · dicetak {{ now()->format('d/m/Y H:i') }}</p>
  <table>
    <tr>
      <th>Tanggal</th><th>Produk</th><th>Kategori</th><th class="r">HPP</th>
      <th class="r">Harga jual</th><th class="r">BEP</th><th class="r">Omzet</th><th class="r">Laba bersih</th>
    </tr>
    @foreach ($items as $c)
      <tr>
        <td>{{ $c->created_at->format('d/m/Y') }}</td>
        <td>{{ $c->product_name }}</td>
        <td>{{ $c->category?->name ?? '-' }}</td>
        <td class="r">{{ $rp($c->results['hpp']) }}</td>
        <td class="r">{{ $rp($c->results['price']) }}</td>
        <td class="r">{{ $c->results['cm'] > 0 ? ceil($c->results['bep']) . ' unit' : '-' }}</td>
        <td class="r">{{ $rp($c->results['omzet']) }}</td>
        <td class="r">{{ $rp($c->results['laba']) }}</td>
      </tr>
    @endforeach
  </table>
</body>
</html>
