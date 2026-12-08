@extends('layouts.app')
@section('title', $meta['title'])

@push('head')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
@endpush
@push('boot')
  @include('partials.datatables')
@endpush

@section('content')
<section class="pg on">
  <h2>{{ $meta['title'] }}</h2>
  <div class="card grid">
    <div><a class="btn" href="{{ route($meta['route'] . '.create') }}"><span class="ms">add</span>Tambah data</a></div>
    <div class="tw">
      <table class="dt">
        <thead>
          <tr>
            @foreach ($meta['columns'] as $label)<th>{{ $label }}</th>@endforeach
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($rows as $row)
            <tr>
              @foreach ($meta['columns'] as $field => $label)<td>{{ $row->$field ?? '—' }}</td>@endforeach
              <td class="act">
                <a class="btn o" href="{{ route($meta['route'] . '.edit', $row) }}">Ubah</a>
                <form method="POST" action="{{ route($meta['route'] . '.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">
                  @csrf @method('DELETE')
                  <button class="btn o">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</section>
@endsection
