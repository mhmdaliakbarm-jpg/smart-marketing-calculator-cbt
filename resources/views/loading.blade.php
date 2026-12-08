@extends('layouts.guest')
@section('title', 'Memuat')
@section('head')
  <meta name="color-scheme" content="light">
@endsection
@section('body-class', 'gx gx-light')

@section('form')
  <div class="loading-panel">
    <div class="loading-orb" aria-hidden="true">
      <span class="loading-ring loading-ring--outer"></span>
      <span class="loading-ring loading-ring--inner"></span>
      <span class="loading-logo ms">calculate</span>
    </div>

    <div class="loading-heading">
      <p class="loading-eyebrow">SMART MARKETING CALCULATOR</p>
      <h1>Sebentar, perhitunganmu sedang disiapkan</h1>
      <p class="loading-status" id="ls" aria-live="polite">Memuat data produk…</p>
    </div>

    <div class="loading-progress">
      <div class="loading-progress-label">
        <span>Menyiapkan ruang kerjamu</span>
        <strong id="pp">0%</strong>
      </div>
      <div class="loading-track" role="progressbar" aria-label="Progres persiapan perhitungan" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
        <span id="pb"></span>
      </div>
    </div>

    <ol class="loading-steps ck" aria-label="Tahapan persiapan">
      <li><span class="step-icon ms" aria-hidden="true">inventory_2</span><span>Memuat data produk</span></li>
      <li><span class="step-icon ms" aria-hidden="true">functions</span><span>Menyiapkan rumus HPP</span></li>
      <li><span class="step-icon ms" aria-hidden="true">monitoring</span><span>Menghitung BEP</span></li>
      <li><span class="step-icon ms" aria-hidden="true">dashboard</span><span>Menyusun dashboard</span></li>
    </ol>

    <aside class="loading-tip">
      <span class="loading-tip-icon ms" aria-hidden="true">lightbulb</span>
      <div>
        <strong>Business tip</strong>
        <p id="tip">Hitung biaya kemasan, jangan hanya bahan baku.</p>
      </div>
    </aside>
  </div>
@endsection

@push('scripts')
<script>
  // Animasi 0-100%, lalu masuk ke dashboard
  const tips = [
    'Hitung biaya kemasan, jangan hanya bahan baku.',
    'Harga murah bukan strategi bila margin tipis.',
    'Catat biaya tetap tiap bulan.',
    'Uji harga di satu saluran dulu.'
  ];
  let progress = 0, tipIndex = 0;
  const items = [...document.querySelectorAll('.ck li')];
  const statuses = [
    'Memuat data produk…',
    'Menyiapkan rumus HPP…',
    'Menghitung titik impas…',
    'Menyusun dashboard…'
  ];
  const progressBar = document.querySelector('[role="progressbar"]');
  const tip = document.getElementById('tip');

  const timer = setInterval(() => {
    progress = Math.min(100, progress + 2);
    document.getElementById('pb').style.width = progress + '%';
    document.getElementById('pp').textContent = progress + '%';
    progressBar.setAttribute('aria-valuenow', progress);
    const activeStep = Math.min(3, Math.floor(progress / 25));
    document.getElementById('ls').textContent = progress >= 100 ? 'Siap!' : statuses[activeStep];
    items.forEach((li, i) => {
      const done = progress >= (i + 1) * 25;
      li.classList.toggle('d', done);
      li.classList.toggle('is-current', !done && i === activeStep);
      if (done) li.querySelector('.step-icon').textContent = 'check';
    });
    if (progress % 20 === 0 && progress < 100) {
      tip.classList.add('is-changing');
      setTimeout(() => {
        tip.textContent = tips[tipIndex++ % tips.length];
        tip.classList.remove('is-changing');
      }, 180);
    }
    if (progress >= 100) { clearInterval(timer); location.href = @json(route('dashboard')); }
  }, 60);
</script>
@endpush
