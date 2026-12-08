@extends('layouts.app')
@section('title', $meta['title'])

@section('content')
<section class="pg on">
  <h2>{{ $row->exists ? 'Ubah' : 'Tambah' }} {{ strtolower($meta['title']) }}</h2>
  <div class="card" style="max-width:520px">
    <form method="POST" action="{{ $row->exists ? route($meta['route'] . '.update', $row) : route($meta['route'] . '.store') }}">
      @csrf
      @if ($row->exists) @method('PUT') @endif

      @foreach ($meta['fields'] as $f)
        <label for="{{ $f['name'] }}">{{ $f['label'] }}</label>
        <input type="{{ $f['type'] }}" id="{{ $f['name'] }}" name="{{ $f['name'] }}"
               @if (isset($f['step'])) step="{{ $f['step'] }}" @endif
               value="{{ old($f['name'], $row->{$f['name']}) }}">
      @endforeach

      <br>
      <div class="act">
        <button class="btn">Simpan</button>
        <a class="btn o" href="{{ route($meta['route'] . '.index') }}">Batal</a>
      </div>
    </form>
  </div>
</section>
@endsection
