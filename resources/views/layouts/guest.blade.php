<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="{{ request()->routeIs('loading', 'login') ? '#F5F7FF' : '#07110f' }}">
  @yield('head')
  <title>@yield('title') | Smart Marketing Calculator</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined" rel="stylesheet">
  <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body class="guest-page @yield('body-class')">
  <div class="auth-stage">
    <div class="auth-ambient" aria-hidden="true"></div>

    <header class="auth-topbar">
      <a class="brand" href="{{ route('login') }}" aria-label="Smart Marketing Calculator">
        <span class="brand-icon ms" aria-hidden="true">calculate</span>
        <span>Smart Marketing Calculator</span>
      </a>
      <span class="topbar-note">Kalkulator cerdas untuk bisnismu</span>
    </header>

    <main class="auth-main">
      <section class="auth-intro" aria-labelledby="auth-headline">
        <p class="eyebrow"><span class="eyebrow-dot"></span> SMART MARKETING TOOLS</p>
        <h1 id="auth-headline">Hitung lebih pasti.<br><span>Bisnis makin berarti.</span></h1>
        <p class="intro-copy">Cari tahu HPP, harga jual, dan titik balik modal produkmu—semua dalam satu tempat.</p>

        <ul class="benefits" aria-label="Manfaat Smart Marketing Calculator">
          <li>
            <span class="benefit-icon ms" aria-hidden="true">calculate</span>
            <span><strong>HPP otomatis</strong><small>Rincikan biaya produksi dengan mudah.</small></span>
          </li>
          <li>
            <span class="benefit-icon ms" aria-hidden="true">monitoring</span>
            <span><strong>Harga &amp; titik BEP</strong><small>Lihat rekomendasi harga dan target impas.</small></span>
          </li>
          <li>
            <span class="benefit-icon ms" aria-hidden="true">share</span>
            <span><strong>Simpan &amp; bagikan</strong><small>Akses lagi perhitungan kapan saja.</small></span>
          </li>
        </ul>
      </section>

      <section class="auth-card" aria-label="@yield('title') akun">
        @yield('form')
      </section>
    </main>

    <footer class="auth-footer">
      <p class="copyright">© {{ now()->year }} Smart Marketing Calculator <span>·</span> Dibuat untuk ide bisnismu.</p>
      <div class="wordmark" aria-hidden="true">
        <span class="wordmark-base">smartcalc</span>
        <span class="wordmark-glow">smartcalc</span>
      </div>
    </footer>
  </div>

  @stack('scripts')
  <script>
    (() => {
      const root = document.documentElement;
      const wordmark = document.querySelector('.wordmark');
      const updatePointer = (event) => {
        root.style.setProperty('--gx', `${event.clientX}px`);
        root.style.setProperty('--gy', `${event.clientY}px`);
        if (!wordmark || !wordmark.contains(event.target)) return;
        const bounds = wordmark.getBoundingClientRect();
        wordmark.style.setProperty('--mx', `${event.clientX - bounds.left}px`);
        wordmark.style.setProperty('--my', `${event.clientY - bounds.top}px`);
        wordmark.classList.add('is-lit');
      };
      document.addEventListener('pointermove', updatePointer, { passive: true });
      if (wordmark) {
        wordmark.addEventListener('pointerleave', () => wordmark.classList.remove('is-lit'));
        wordmark.addEventListener('pointerdown', updatePointer, { passive: true });
      }

      document.querySelectorAll('.password-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
          const input = document.getElementById(toggle.getAttribute('aria-controls'));
          const showing = input.type === 'password';
          input.type = showing ? 'text' : 'password';
          toggle.setAttribute('aria-pressed', String(showing));
          toggle.setAttribute('aria-label', showing ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
          toggle.querySelector('.toggle-label').textContent = showing ? 'Hide' : 'Show';
          toggle.querySelector('.ms').textContent = showing ? 'visibility_off' : 'visibility';
        });
      });

      const modal = document.getElementById('md');
      if (modal) {
        modal.querySelector('[data-modal-close]').addEventListener('click', () => modal.classList.remove('is-open'));
        document.addEventListener('keydown', (event) => {
          if (event.key === 'Escape') modal.classList.remove('is-open');
        });
        modal.querySelector('a').focus();
      }
    })();
  </script>
</body>
</html>
