@extends('layouts.app')
@section('title', 'Log aktivitas')

@push('head')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
@endpush
@push('boot')
  @include('partials.datatables')
@endpush

@section('content')
<section class="pg on">
  <h2>Log aktivitas</h2>
  <p class="hint" style="font-size:14px">Baris di sini ditulis otomatis oleh <b>trigger database</b> setiap perhitungan disimpan atau dihapus.</p>
  <div class="card grid tw">
    <table class="dt">
      <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th></tr></thead>
      <tbody>
        @foreach ($logs as $l)
          <tr>
            <td>{{ $l->created_at }}</td>
            <td>{{ $l->user?->name ?? 'Akun terhapus' }}</td>
            <td>{{ $l->action === 'created' ? 'Dibuat' : 'Dihapus' }}</td>
            <td>{{ $l->description }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>
@endsection
