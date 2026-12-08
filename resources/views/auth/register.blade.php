@extends('layouts.guest')
@section('title', 'Daftar')

@section('form')
  <h2>Daftar akun baru</h2>
  <p class="card-copy">Mulai hitung biaya dan rencanakan harga jual produkmu.</p>

  <form class="auth-form" method="POST" action="{{ route('register') }}">
    @csrf
    <label for="name">Nama</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Nama lengkap" required autofocus>

    <label for="email">WhatsApp atau email</label>
    <input type="text" id="email" name="email" value="{{ old('email') }}" autocomplete="username" autocapitalize="off" spellcheck="false" placeholder="08xx atau nama@email.com" required>

    <label for="password">Kata sandi</label>
    <div class="password-field">
      <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter" aria-label="Kata sandi" required>
      <button class="password-toggle" type="button" aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
        <span class="ms" aria-hidden="true">visibility</span><span class="toggle-label">Show</span>
      </button>
    </div>

    @if ($errors->any())
      <div class="auth-alert auth-alert--error" role="alert">{{ $errors->first() }}</div>
    @endif
    <button class="auth-button auth-button--primary" type="submit">Daftar</button>
  </form>
  <p class="auth-link-row">Sudah punya akun? <a href="{{ route('login') }}" class="text-link">Masuk</a></p>
@endsection
