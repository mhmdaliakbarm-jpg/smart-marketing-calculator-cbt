@extends('layouts.app')
@section('title', 'Riwayat')

@push('boot')
  {{-- Chart.js: grafik HPP vs harga jual + Modal simulasi untung/rugi --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>
    (function () {
      const data = @json($chart);
      const el = document.getElementById('hist-chart');
      if (el && data.labels.length && typeof Chart !== 'undefined') {
        const rpTick = (v) => 'Rp ' + Number(v).toLocaleString('id-ID');
        new Chart(el, {
          type: 'bar',
          data: {
            labels: data.labels,
            datasets: [
              {
                label: 'HPP per unit',
                data: data.hpp,
                backgroundColor: '#94a3b8',
                borderRadius: 8,
                maxBarThickness: 44
              },
              {
                label: 'Harga jual',
                data: data.price,
                backgroundColor: '#059669',
                borderRadius: 8,
                maxBarThickness: 44
              }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                position: 'top',
                labels: { usePointStyle: true, boxWidth: 8, padding: 16 }
              },
              tooltip: {
                callbacks: {
                  label: (ctx) => ' ' + ctx.dataset.label + ': ' + rpTick(ctx.parsed.y)
                }
              }
            },
            scales: {
              x: { grid: { display: false } },
              y: {
                beginAtZero: true,
                ticks: { callback: rpTick }
              }
            }
          }
        });
      }

      // Modal cek untung / rugi per baris riwayat
      const modal = document.getElementById('profit-modal');
      if (!modal) return;

      const elTitle      = document.getElementById('pm-title');
      const elKpiHpp     = document.getElementById('pm-kpi-hpp');
      const elKpiPrice   = document.getElementById('pm-kpi-price');
      const elKpiBep     = document.getElementById('pm-kpi-bep');
      const elTarget     = document.getElementById('pm-target');
      const elSold       = document.getElementById('pm-sold');
      const elPresets    = document.getElementById('pm-presets');
      const elBar        = document.getElementById('pm-bar');
      const elProgressTx = document.getElementById('pm-progress-text');
      const elProgressPc = document.getElementById('pm-progress-pct');
      const elBadge      = document.getElementById('pm-badge');
      const elIcon       = document.getElementById('pm-icon');
      const elStatus     = document.getElementById('pm-status');
      const elAmount     = document.getElementById('pm-amount');
      const elSummary    = document.getElementById('pm-summary');
      const elRows       = document.getElementById('pm-rows');

      const fmtRp = (n) => 'Rp ' + Math.round(Math.abs(n)).toLocaleString('id-ID');
      const signedRp = (n) => (n > 0 ? '+ ' : (n < 0 ? '- ' : '')) + fmtRp(n);
      let current = null;

      function syncPresetActive(targetVal) {
        elPresets.querySelectorAll('.pm-chip').forEach((chip) => {
          chip.classList.toggle('on', Number(chip.dataset.target) === targetVal);
        });
      }

      function renderProfitModal() {
        if (!current) return;

        const target = Math.max(0, Math.floor(+elTarget.value || 0));
        const sold   = Math.max(0, Math.floor(+elSold.value || 0));
        syncPresetActive(target);

        const omzet     = sold * current.price;
        const varCost   = sold * current.vc;
        const totalCost = current.fixed + varCost;
        const net       = Math.round(omzet - totalCost);

        const targetOmzet = target * current.price;
        const targetCost  = current.fixed + (target * current.vc);
        const targetNet   = Math.round(targetOmzet - targetCost);

        const rawPct = target > 0 ? Math.round((sold / target) * 100) : (sold > 0 ? 100 : 0);
        const barPct = Math.min(100, Math.max(0, rawPct));
        elBar.style.width = barPct + '%';
        elProgressPc.textContent = target > 0 ? rawPct + '%' : '—';

        const diffTarget = sold - target;
        if (target > 0) {
          elProgressTx.textContent = diffTarget < 0
            ? `${sold} / ${target} unit terjual (kurang ${Math.abs(diffTarget)} unit)`
            : (diffTarget === 0
              ? `Target ${target} unit tercapai pas`
              : `${sold} / ${target} unit (+${diffTarget} unit di atas target)`);
        } else {
          elProgressTx.textContent = `${sold} unit terjual`;
        }

        elBadge.className = 'pm-banner ' + (net > 0 ? 'is-profit' : (net < 0 ? 'is-loss' : 'is-even'));
        elBar.className   = net < 0 ? 'is-loss' : '';

        if (net > 0) {
          elIcon.textContent    = 'trending_up';
          elStatus.textContent  = 'UNTUNG (LABA)';
          elAmount.textContent  = '+ ' + fmtRp(net);
          elSummary.textContent = current.bep > 0
            ? `Sudah melewati titik balik modal / BEP (${current.bep} unit).`
            : `Penjualan ${sold} unit sudah menghasilkan laba bersih.`;
        } else if (net < 0) {
          elIcon.textContent    = 'trending_down';
          elStatus.textContent  = 'MASIH RUGI';
          elAmount.textContent  = '- ' + fmtRp(net);
          const needBep = Math.max(0, current.bep - sold);
          elSummary.textContent = current.bep > 0 && needBep > 0
            ? `Belum mencapai BEP (${current.bep} unit) — butuh ${needBep} unit lagi untuk balik modal.`
            : `Omzet ${sold} unit belum menutupi total biaya produksi & overhead.`;
        } else {
          elIcon.textContent    = 'balance';
          elStatus.textContent  = 'IMPAS (BALIK MODAL)';
          elAmount.textContent  = 'Rp 0';
          elSummary.textContent = `Omzet pas menutupi biaya pada ${sold} unit (tidak untung & tidak rugi).`;
        }

        const rows = [
          [`Omzet realisasi (${sold} × ${fmtRp(current.price)})`, fmtRp(omzet), ''],
          ['Biaya tetap (overhead)', fmtRp(current.fixed), ''],
          [`Biaya variabel (${sold} × ${fmtRp(current.vc)})`, fmtRp(varCost), ''],
          ['Total biaya', fmtRp(totalCost), ''],
          [
            net >= 0 ? 'Keuntungan saat ini' : 'Kerugian saat ini',
            signedRp(net),
            net > 0 ? 'is-profit' : (net < 0 ? 'is-loss' : 'is-even')
          ],
          [
            `Jika target (${target} unit) tercapai`,
            signedRp(targetNet) + (targetNet >= 0 ? ' (Untung)' : ' (Rugi)'),
            'is-muted'
          ]
        ];

        elRows.innerHTML = rows.map(([label, val, cls]) =>
          `<div class="pm-row ${cls}"><span>${label}</span><b>${val}</b></div>`
        ).join('');
      }

      function openModal(calc) {
        current = calc;
        elTitle.textContent    = calc.product_name;
        elKpiHpp.textContent   = fmtRp(calc.hpp);
        elKpiPrice.textContent = fmtRp(calc.price);
        elKpiBep.textContent   = calc.bep > 0 ? calc.bep + ' unit' : '0 unit';

        const defaultTarget = calc.bep > 0 ? calc.bep : (calc.target > 0 ? calc.target : calc.vol);
        elTarget.value = defaultTarget;
        elSold.value   = Math.max(0, Math.round(defaultTarget / 2));

        const presets = [];
        if (calc.bep > 0) presets.push(['BEP (' + calc.bep + ' unit)', calc.bep]);
        if (calc.target > 0 && calc.target !== calc.bep) presets.push(['Target awal (' + calc.target + ' unit)', calc.target]);
        if (calc.vol > 0 && calc.vol !== calc.bep && calc.vol !== calc.target) presets.push(['1 Batch (' + calc.vol + ' unit)', calc.vol]);

        elPresets.innerHTML = presets.map(([label, val]) =>
          `<button type="button" class="pm-chip" data-target="${val}">${label}</button>`
        ).join('');
        elPresets.querySelectorAll('.pm-chip').forEach((chip) => {
          chip.onclick = () => {
            elTarget.value = chip.dataset.target;
            renderProfitModal();
          };
        });

        renderProfitModal();
        modal.classList.add('on');
        document.body.style.overflow = 'hidden';
        setTimeout(() => { elSold.focus(); elSold.select(); }, 30);
      }

      function closeModal() {
        modal.classList.remove('on');
        document.body.style.overflow = '';
      }

      document.querySelectorAll('.check-profit').forEach((btn) => {
        btn.addEventListener('click', () => {
          try { openModal(JSON.parse(btn.dataset.calc)); } catch (e) { /* diabaikan */ }
        });
      });

      elTarget.addEventListener('input', renderProfitModal);
      elSold.addEventListener('input', renderProfitModal);

      modal.addEventListener('click', (e) => {
        if (e.target === modal || e.target.closest('[data-close-profit]')) closeModal();
      });
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('on')) closeModal();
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

  @if ($items->isEmpty())
    <div class="card grid">
      @if (! empty(array_filter($filters)))
        <p>Tidak ada perhitungan yang cocok dengan pencarian ini. <a href="{{ route('riwayat') }}" class="lnk">Reset filter</a></p>
      @else
        <p><b>Belum ada riwayat.</b> Isi biaya di <a href="{{ route('hpp') }}" class="lnk">Kalkulator HPP</a>, lalu klik <b>Simpan ke riwayat</b>. Semua hasil yang kamu simpan akan muncul di sini.</p>
      @endif
    </div>
  @else
    {{-- Kartu 1: Tabel daftar riwayat (di atas) --}}
    <div class="card grid">
      <div class="riwayat-head">
        <div>
          <h3>Daftar perhitungan tersimpan</h3>
          <p class="hint">Menampilkan {{ $items->count() }} dari {{ $items->total() }} data perhitungan.</p>
        </div>
        <div class="bar-actions">
          <a class="btn" href="{{ route('riwayat.excel', request()->query()) }}"><span class="ms">table</span>Export Excel</a>
          <a class="btn o" href="{{ route('riwayat.pdf', request()->query()) }}"><span class="ms">picture_as_pdf</span>Export PDF</a>
        </div>
      </div>

      <div class="tw">
        <table class="riwayat-table">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Produk</th>
              <th>Kategori</th>
              <th>HPP</th>
              <th>Harga jual</th>
              <th>BEP</th>
              <th>Laba bersih</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($items as $c)
              @php
                $simData = [
                    'product_name' => $c->product_name,
                    'hpp'          => (float) ($c->results['hpp'] ?? 0),
                    'price'        => (float) ($c->results['price'] ?? 0),
                    'vc'           => (float) ($c->results['vc'] ?? 0),
                    'fixed'        => (float) ($c->inputs['ovh'] ?? 0),
                    'vol'          => (int) ($c->inputs['vol'] ?? 1),
                    'target'       => (int) ($c->inputs['tv'] ?? 0),
                    'bep'          => ($c->results['cm'] ?? 0) > 0 ? (int) ceil($c->results['bep']) : 0,
                ];
              @endphp
              <tr>
                <td class="nw">{{ $c->created_at->format('d/m/Y') }}</td>
                <td><b style="color:var(--h)">{{ $c->product_name }}</b></td>
                <td>{{ $c->category?->name ?? '—' }}</td>
                <td class="nw">{{ $rp($c->results['hpp']) }}</td>
                <td class="nw">{{ $rp($c->results['price']) }}</td>
                <td class="nw">{{ $c->results['cm'] > 0 ? ceil($c->results['bep']) . ' unit' : '—' }}</td>
                <td class="nw"><b class="g">{{ $rp($c->results['laba']) }}</b></td>
                <td class="act-cell">
                  <div class="act act-inline">
                    <a class="btn o" href="{{ route('hpp', ['load' => $c->id]) }}">Buka lagi</a>
                    <a class="btn o" href="{{ route('riwayat.pdf.one', $c->id) }}">PDF</a>
                    <button type="button" class="btn o copy-link" data-url="{{ route('share', $c->share_token) }}">Salin tautan</button>
                    <form method="POST" action="{{ route('riwayat.destroy', $c->id) }}" onsubmit="return confirm('Hapus riwayat ini?')">
                      @csrf @method('DELETE')
                      <button class="btn o btn-del">Hapus</button>
                    </form>
                    <button type="button" class="btn o btn-profit check-profit" data-calc="{{ json_encode($simData) }}">
                      <span class="ms">calculate</span>Cek laba/rugi
                    </button>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if ($items->hasPages())
        <div class="riwayat-pager">
          @if ($items->previousPageUrl()) <a class="btn o" href="{{ $items->previousPageUrl() }}">Sebelumnya</a> @endif
          @if ($items->nextPageUrl()) <a class="btn o" href="{{ $items->nextPageUrl() }}">Berikutnya</a> @endif
        </div>
      @endif
    </div>

    {{-- Kartu 2: Grafik perbandingan di bawah tabel --}}
    <div class="card grid">
      <div class="riwayat-head">
        <div>
          <h3>Grafik perbandingan HPP &amp; harga jual</h3>
          <p class="hint">Perbandingan modal per unit (HPP) terhadap harga jual rekomendasi pada halaman ini.</p>
        </div>
      </div>
      <div class="chart-box"><canvas id="hist-chart" aria-label="Grafik HPP dan harga jual"></canvas></div>
    </div>
  @endif

  {{-- Modal simulasi untung / rugi berdasarkan target & unit yang baru terjual --}}
  <div class="mb pm-backdrop" id="profit-modal" role="dialog" aria-modal="true" aria-labelledby="pm-title">
    <div class="mc pm-card">
      <div class="pm-head">
        <div>
          <span class="pm-eyebrow">Simulasi Realisasi Penjualan</span>
          <h3 id="pm-title">Produk</h3>
        </div>
        <button type="button" class="pm-close" data-close-profit aria-label="Tutup">&times;</button>
      </div>

      <div class="pm-kpis">
        <div class="pm-kpi">
          <small>HPP / unit</small>
          <b id="pm-kpi-hpp">Rp 0</b>
        </div>
        <div class="pm-kpi">
          <small>Harga jual</small>
          <b class="g" id="pm-kpi-price">Rp 0</b>
        </div>
        <div class="pm-kpi">
          <small>Titik BEP</small>
          <b class="b" id="pm-kpi-bep">0 unit</b>
        </div>
      </div>

      <div class="pm-form">
        <div class="pm-inputs">
          <div>
            <label for="pm-target">Target terjual (unit)</label>
            <input type="number" id="pm-target" min="0" inputmode="numeric">
          </div>
          <div>
            <label for="pm-sold">Baru terjual (unit)</label>
            <input type="number" id="pm-sold" min="0" inputmode="numeric">
          </div>
        </div>
        <div class="pm-presets-row">
          <small>Patokan cepat:</small>
          <div class="pm-presets" id="pm-presets"></div>
        </div>
      </div>

      <div class="pm-progress">
        <div class="pm-progress-meta">
          <span id="pm-progress-text">0 unit terjual</span>
          <b id="pm-progress-pct">0%</b>
        </div>
        <div class="bar"><i id="pm-bar"></i></div>
      </div>

      <div class="pm-banner is-even" id="pm-badge" role="status" aria-live="polite">
        <div class="pm-banner-icon"><span class="ms" id="pm-icon">balance</span></div>
        <div class="pm-banner-body">
          <small id="pm-status">STATUS</small>
          <b id="pm-amount">Rp 0</b>
          <p id="pm-summary"></p>
        </div>
      </div>

      <div class="pm-list" id="pm-rows"></div>

      <div class="pm-foot">
        <button type="button" class="btn o" data-close-profit>Tutup</button>
      </div>
    </div>
  </div>
</section>
@endsection
