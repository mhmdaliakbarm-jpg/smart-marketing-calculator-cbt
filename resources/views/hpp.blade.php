@extends('layouts.app')
@section('title', 'Kalkulator HPP')

{{-- Bila dibuka dari riwayat, isi kalkulator dengan angka yang tersimpan --}}
@if ($load)
  @push('boot')
    <script>
      window.SMC_LOAD = @json(['inputs' => $load->inputs, 'product_name' => $load->product_name, 'category_id' => $load->category_id]);
    </script>
  @endpush
@endif

@section('content')
<section class="pg on">
  <h2>Kalkulator HPP &amp; biaya produksi</h2>
  <div class="steps">
    <a class="on" href="{{ route('hpp') }}">1 Isi biaya produksi</a>
    <a href="{{ route('simulasi') }}">2 Tentukan harga</a>
    <a href="{{ route('simulasi') }}#bagikan">3 Simpan &amp; bagikan</a>
  </div>

  <details class="help">
    <summary>Bingung istilahnya? Lihat penjelasan singkat</summary>
    <ul>
      <li><b>HPP</b> (Harga Pokok Produksi): modal untuk membuat <i>satu</i> produk. Dihitung dari total biaya dibagi jumlah produk.</li>
      <li><b>Bahan baku</b>: bahan yang habis dipakai, misalnya kopi, gula, kain.</li>
      <li><b>Overhead</b>: biaya tetap yang tetap ada berapa pun hasil produksinya, misalnya sewa dan listrik.</li>
      <li><b>Batch</b>: satu kali proses produksi. Isi semua biaya untuk satu batch yang sama.</li>
    </ul>
  </details>

  <div class="grid split2">
    <div class="card">
      <label for="pname">Nama produk</label>
      <input type="text" id="pname" maxlength="80" placeholder="Contoh: Kopi susu botol 250 ml">
      <p class="hint">Nama ini muncul di riwayat supaya mudah dicari lagi.</p>

      <label for="cat">Kategori produk</label>
      <select id="cat">
        <option value="">Tanpa kategori</option>
        @foreach ($categories as $c)
          <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
      </select>

      <h3 style="margin-top:20px">Bahan baku</h3>
      <label for="bb">Total bahan baku per batch (Rp)</label>
      <input type="number" id="bb" min="0" inputmode="numeric">
      <p class="hint">Contoh: gula, kopi, susu untuk satu kali produksi.</p>

      <h3 style="margin-top:20px">Kemasan &amp; label</h3>
      <label for="kem">Total kemasan per batch (Rp)</label>
      <input type="number" id="kem" min="0" inputmode="numeric">

      <h3 style="margin-top:20px">Upah tenaga kerja</h3>
      <label for="tk">Total upah per batch (Rp)</label>
      <input type="number" id="tk" min="0" inputmode="numeric">

      <h3 style="margin-top:20px">Operasional / overhead</h3>
      <label for="ovh">Overhead tetap per batch (Rp)</label>
      <input type="number" id="ovh" min="0" inputmode="numeric">
      <p class="hint">Biaya yang tetap ada berapa pun hasilnya: sewa, listrik, penyusutan alat.</p>

      <label for="vol">Target volume batch (unit)</label>
      <input type="number" id="vol" min="1" inputmode="numeric">
      <p class="hint">Jumlah unit yang kamu produksi dalam satu batch. Minimal 1.</p>
      <p class="err" id="verr" role="alert" style="display:none"></p>
    </div>

    <div class="card" style="align-self:start;position:sticky;top:80px">
      <small>HPP per unit</small>
      <b style="font-size:28px;color:var(--pg);display:block" data-k="hpp"></b><br>
      <small>Biaya total per batch</small>
      <b style="font-size:22px;color:var(--h);display:block" data-k="tot"></b>
      <p>Biaya variabel/unit: <b data-k="vc"></b></p>
      <button class="btn w save-calc"><span class="ms">bookmark_add</span><span class="lbl">Simpan ke riwayat</span></button>
      <p class="saved-note" id="saved" style="display:none">
        <b>Tersimpan.</b> <a href="{{ route('riwayat') }}" class="lnk">Lihat riwayat</a>
      </p><br>
      <a class="btn o w" href="{{ route('simulasi') }}">Langkah 2: tentukan harga <span class="ms">arrow_forward</span></a>
    </div>
  </div>
</section>
@endsection
