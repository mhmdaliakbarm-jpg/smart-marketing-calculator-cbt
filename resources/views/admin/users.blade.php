@extends('layouts.app')
@section('title', 'Pengguna')

@push('head')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
@endpush
@push('boot')
  @include('partials.datatables')
@endpush

@section('content')
<section class="pg on">
  <h2>Pengguna terdaftar</h2>
  <p class="hint" style="font-size:14px">Halaman ini hanya bisa dibuka admin. Ubah peran atau hapus akun di kolom aksi.</p>

  <div class="card grid">
    <div class="bar-actions">
      <a class="btn" href="{{ route('riwayat.excel', ['semua' => 1]) }}"><span class="ms">table</span>Excel semua riwayat</a>
      <a class="btn o" href="{{ route('riwayat.pdf', ['semua' => 1]) }}"><span class="ms">picture_as_pdf</span>PDF semua riwayat</a>
    </div>
    <div class="tw">
      <table class="dt">
        <thead>
          <tr><th>Nama</th><th>WhatsApp / email</th><th>Peran</th><th>Perhitungan</th><th>Terdaftar</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($users as $u)
            <tr>
              <td>{{ $u->name }}</td>
              <td>{{ $u->email }}</td>
              <td>{{ $u->role === 'admin' ? 'Admin' : 'Pengguna' }}</td>
              <td>{{ $u->calculations_count }}</td>
              <td>{{ $u->created_at?->format('d/m/Y') }}</td>
              <td class="act">
                @if ($u->id !== auth()->id())
                  <form class="inline-form" method="POST" action="{{ route('admin.users.role', $u) }}">
                    @csrf @method('PATCH')
                    <select name="role" aria-label="Peran {{ $u->name }}">
                      <option value="user" @selected($u->role === 'user')>Pengguna</option>
                      <option value="admin" @selected($u->role === 'admin')>Admin</option>
                    </select>
                    <button class="btn o">Simpan</button>
                  </form>
                  <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun {{ $u->name }} beserta semua perhitungannya?')">
                    @csrf @method('DELETE')
                    <button class="btn o">Hapus</button>
                  </form>
                @else
                  <small>Akun kamu</small>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</section>
@endsection
