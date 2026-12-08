@extends('layouts.guest')
@section('title', 'Masuk')
@section('head')
  <meta name="color-scheme" content="light">
@endsection
@section('body-class', 'gx gx-light gx-login-light')

@section('form')
  <h2>Masuk akun</h2>
  <p class="card-copy">Simpan project bisnismu dengan aman.</p>

  @if (session('status'))
    <div class="auth-alert auth-alert--success" role="status">{{ session('status') }}</div>
  @endif

  <form class="auth-form" method="POST" action="{{ route('login') }}">
    @csrf
    <label for="email">WhatsApp atau email</label>
    <input type="text" id="email" name="email" value="{{ old('email') }}" autocomplete="username" autocapitalize="off" spellcheck="false" placeholder="08xx atau nama@email.com" required autofocus>

    <label for="password">Kata sandi</label>
    <div class="password-field">
      <input type="password" id="password" name="password" autocomplete="current-password" placeholder="Kata sandi kamu" aria-label="Kata sandi" required>
      <button class="password-toggle" type="button" aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
        <span class="ms" aria-hidden="true">visibility</span><span class="toggle-label">Show</span>
      </button>
    </div>

    @if ($errors->any())
      <div class="auth-alert auth-alert--error" role="alert">{{ $errors->first() }}</div>
    @endif
    <button class="auth-button auth-button--primary" type="submit">Masuk</button>
  </form>
  <p class="auth-link-row">Belum punya akun? <a href="{{ route('register') }}" class="text-link">Daftar</a></p>

  {{-- Pop up: akun belum terdaftar --}}
  @if (session('no_account'))
    <div class="modal-backdrop is-open" id="md" role="dialog" aria-modal="true" aria-labelledby="no-account-title">
      <div class="modal-card">
        <h3 id="no-account-title">Belum memiliki akun</h3>
        <p>Akun dengan data ini belum terdaftar. Daftar dulu, baru masuk.</p>
        <div class="modal-actions">
          <a class="auth-button auth-button--secondary" href="{{ route('register') }}">Daftar sekarang</a>
          <button type="button" class="auth-button auth-button--secondary" data-modal-close>Tutup</button>
        </div>
      </div>
    </div>
  @endif
@endsection
