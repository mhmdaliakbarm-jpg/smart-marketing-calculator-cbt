@extends('layouts.app')
@section('title', 'Riwayat')

@push('boot')
  {{-- Chart.js: grafik HPP vs harga jual --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>
    (function () {
      const data = @json($chart);
      const el = document.getElementById('hist-chart');
      if (!el || !data.labels.length || typeof Chart === 'undefined') return;
      new Chart(el, {
        type: 'bar',
        data: {
          labels: data.labels,
          datasets: [
            { label: 'HPP per unit',  data: data.hpp,   backgroundColor: '#94a3b8' },
            { label: 'Harga jual',    data: data.price, backgroundColor: '#059669' }
          ]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
      });
    })();
  </script>
@endpush

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<section class="pg on">
  <h2>Riwayat perhitungan</h2>
  <p class="hint" style="font-size:14px">Semua perhitungan yang kamu simpan ada di sini. Cari, saring, urutkan, lalu export ke Excel atau PDF.</p>

  {{-- Filter & urut (diproses ORM di CalculationController::index) --}}
  <form method="GET" action="{{ route('riwayat') }}" class="card grid filter">
    <div>
      <label for="q">Cari nama produk</label>
      <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: kopi">
    </div>
    <div>
      <label for="category_id">Kategori</label>
      <select id="category_id" name="category_id">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)
          <option value="{{ $c->id }}" @selected(($filters['category_id'] ?? '') == $c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label for="sort">Urutkan</label>
      <select id="sort" name="sort">
        <option value="created_at" @selected(($filters['sort'] ?? 'created_at') === 'created_at')>Tanggal dibuat</option>
        <option value="product_name" @selected(($filters['sort'] ?? '') === 'product_name')>Nama produk</option>
        <option value="updated_at" @selected(($filters['sort'] ?? '') === 'updated_at')>Terakhir diubah</option>
      </select>
    </div>
    <div>
      <label for="dir">Arah</label>
      <select id="dir" name="dir">
        <option value="desc" @selected(($filters['dir'] ?? 'desc') === 'desc')>Terbaru / Z-A</option>
        <option value="asc" @selected(($filters['dir'] ?? '') === 'asc')>Terlama / A-Z</option>
      </select>
    </div>
    <div class="act">
      <button class="btn">Terapkan</button>
      <a class="btn o" href="{{ route('riwayat') }}">Reset</a>
    </div>
  </form>
  <br>

  <div class="card grid">
    @if ($items->isEmpty())
      @if (! empty(array_filter($filters)))
        <p>Tidak ada perhitungan yang cocok dengan pencarian ini. <a href="{{ route('riwayat') }}" class="lnk">Reset filter</a></p>
      @else
        <p><b>Belum ada riwayat.</b> Isi biaya di <a href="{{ route('hpp') }}" class="lnk">Kalkulator HPP</a>, lalu klik <b>Simpan ke riwayat</b>. Semua hasil yang kamu simpan akan muncul di sini.</p>
      @endif
    @else
      <div class="bar-actions">
        <a class="btn" href="{{ route('riwayat.excel', request()->query()) }}"><span class="ms">table</span>Export Excel</a>
        <a class="btn o" href="{{ route('riwayat.pdf', request()->query()) }}"><span class="ms">picture_as_pdf</span>Export PDF</a>
      </div>

      <div class="chart-box"><canvas id="hist-chart" aria-label="Grafik HPP dan harga jual"></canvas></div>

      <div class="tw">
        <table>
          <tr>
            <th>Tanggal</th><th>Produk</th><th>Kategori</th><th>HPP</th><th>Harga jual</th><th>BEP</th><th>Laba bersih</th><th>Aksi</th>
          </tr>
          @foreach ($items as $c)
            <tr>
              <td>{{ $c->created_at->format('d/m/Y') }}</td>
              <td><b style="color:var(--h)">{{ $c->product_name }}</b></td>
              <td>{{ $c->category?->name ?? '—' }}</td>
              <td>{{ $rp($c->results['hpp']) }}</td>
              <td>{{ $rp($c->results['price']) }}</td>
              <td>{{ $c->results['cm'] > 0 ? ceil($c->results['bep']) . ' unit' : '—' }}</td>
              <td>{{ $rp($c->results['laba']) }}</td>
              <td class="act">
                <a class="btn o" href="{{ route('hpp', ['load' => $c->id]) }}">Buka lagi</a>
                <a class="btn o" href="{{ route('riwayat.pdf.one', $c->id) }}">PDF</a>
                <button class="btn o copy-link" data-url="{{ route('share', $c->share_token) }}">Salin tautan</button>
                <form method="POST" action="{{ route('riwayat.destroy', $c->id) }}" onsubmit="return confirm('Hapus riwayat ini?')">
                  @csrf @method('DELETE')
                  <button class="btn o">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </table>
      </div>

      <div style="display:flex;gap:8px">
        @if ($items->previousPageUrl()) <a class="btn o" href="{{ $items->previousPageUrl() }}">Sebelumnya</a> @endif
        @if ($items->nextPageUrl()) <a class="btn o" href="{{ $items->nextPageUrl() }}">Berikutnya</a> @endif
      </div>
    @endif
  </div>
</section>
@endsection
