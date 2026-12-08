@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<section class="pg on">

  {{-- Panduan awal: bisa ditutup, tidak muncul lagi di browser yang sama --}}
  <div class="card onb" id="onb" style="display:none">
    <button type="button" class="onb-x" id="onb-x" aria-label="Tutup panduan">×</button>
    <h3>Baru pertama kali? Mulai dari 3 langkah ini</h3>
    <ol class="onb-steps">
      <li><b>Isi biaya produksi</b><span>Bahan baku, kemasan, upah, dan overhead di Kalkulator HPP.</span></li>
      <li><b>Tentukan harga jual</b><span>Pilih target margin, lihat harga rekomendasi dan titik balik modal (BEP).</span></li>
      <li><b>Simpan &amp; bagikan</b><span>Simpan ke riwayat, lalu unduh PDF/Excel atau bagikan tautannya.</span></li>
    </ol>
    <div class="act">
      <a class="btn" href="{{ route('hpp') }}"><span class="ms">play_arrow</span>Mulai hitung</a>
      <a class="btn o" href="{{ route('panduan') }}">Apa itu HPP &amp; BEP?</a>
    </div>
  </div>
  <h2>Ringkasan eksekutif</h2>
  <p class="hint" style="font-size:14px">
    Ini hasil hitung produkmu saat ini. Mau ubah angkanya?
    <a href="{{ route('hpp') }}" class="lnk">Buka Kalkulator HPP</a>
  </p>

  <p class="hint" style="font-size:13px">Angka di bawah adalah contoh perhitungan terakhir di browser ini. Ubah di Kalkulator HPP.</p>
  <div class="dashboard-marquee" aria-hidden="true">
    <div class="scroll-marquee" data-scroll-marquee data-scroll-direction="1">
      <div class="scroll-marquee__track">
        <div class="scroll-marquee__set">
          <span class="scroll-marquee__item">Hitung HPP</span><span class="scroll-marquee__item">Harga rekomendasi</span><span class="scroll-marquee__item">Analisis BEP</span><span class="scroll-marquee__item">Proyeksi laba</span><span class="scroll-marquee__item">Komposisi biaya</span>
        </div>
        <div class="scroll-marquee__set">
          <span class="scroll-marquee__item">Hitung HPP</span><span class="scroll-marquee__item">Harga rekomendasi</span><span class="scroll-marquee__item">Analisis BEP</span><span class="scroll-marquee__item">Proyeksi laba</span><span class="scroll-marquee__item">Komposisi biaya</span>
        </div>
      </div>
    </div>
    <div class="scroll-marquee" data-scroll-marquee data-scroll-direction="-1">
      <div class="scroll-marquee__track">
        <div class="scroll-marquee__set">
          <span class="scroll-marquee__item">Simpan riwayat</span><span class="scroll-marquee__item">Ekspor PDF &amp; Excel</span><span class="scroll-marquee__item">Saluran distribusi</span><span class="scroll-marquee__item">Hitung real-time</span><span class="scroll-marquee__item">Laporan bisnis</span>
        </div>
        <div class="scroll-marquee__set">
          <span class="scroll-marquee__item">Simpan riwayat</span><span class="scroll-marquee__item">Ekspor PDF &amp; Excel</span><span class="scroll-marquee__item">Saluran distribusi</span><span class="scroll-marquee__item">Hitung real-time</span><span class="scroll-marquee__item">Laporan bisnis</span>
        </div>
      </div>
    </div>
  </div>

  <div class="kpi grid">
    <div class="card"><small>HPP (modal per unit)</small><b data-k="hpp"></b></div>
    <div class="card"><small>Rekomendasi harga</small><b class="g" data-k="price"></b></div>
    <div class="card"><small>BEP (balik modal di)</small><b class="b" data-k="bepu"></b></div>
    <div class="card"><small>Proyeksi laba bersih</small><b class="g" data-k="laba"></b></div>
  </div>

  <div class="grid split">
    <div class="card bep-card">
      <h3>Grafik BEP</h3>
      <svg id="bep" class="bep-chart" viewBox="0 0 420 270" role="img" aria-label="Grafik titik impas berdasarkan jumlah produk terjual"></svg>
      <div class="lg">
        <span><i style="background:#94a3b8"></i>Fixed cost</span>
        <span><i style="background:#f59e0b"></i>Total biaya</span>
        <span><i style="background:var(--pb)"></i>Omzet</span>
        <span><i style="background:var(--pg)"></i>Zona laba bersih</span>
      </div>
    </div>
    <div class="card cost-composition-card">
      <h3>Komposisi biaya</h3>
      <div class="donut" id="dn"><div>HPP</div></div>
      <div class="lg cost-legend" id="dl"></div>
    </div>
  </div>

  <div class="card grid tw">
    <h3>Saluran distribusi</h3>
    <table>
      <tr><th>Saluran</th><th>Harga</th><th>Margin/unit</th></tr>
      <tbody id="ch"></tbody>
    </table>
  </div>
</section>
@endsection

@push('boot')
<script>
  (function () {
    var box = document.getElementById('onb');
    try { if (!localStorage.getItem('smc_onb_closed')) box.style.display = 'block'; } catch (e) { box.style.display = 'block'; }
    document.getElementById('onb-x').onclick = function () {
      box.style.display = 'none';
      try { localStorage.setItem('smc_onb_closed', '1'); } catch (e) {}
    };
  })();
</script>
@endpush
