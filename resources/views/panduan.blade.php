@extends('layouts.app')
@section('title', 'Bantuan')

@section('content')
<section class="pg on">
  <h2>Panduan &amp; bantuan</h2>
  <p class="hint" style="font-size:14px">Jawaban singkat untuk pertanyaan yang paling sering muncul.</p>

  <div class="card grid">
    <h3>Cara memakai dalam 3 langkah</h3>
    <ol class="onb-steps">
      <li><b>Isi biaya produksi</b><span>Buka <a class="lnk" href="{{ route('hpp') }}">Kalkulator HPP</a>, isi bahan baku, kemasan, upah, overhead, dan jumlah produk per batch.</span></li>
      <li><b>Tentukan harga</b><span>Di <a class="lnk" href="{{ route('simulasi') }}">Harga, BEP &amp; Laporan</a>, geser target margin dan target penjualan. Hasil berubah langsung.</span></li>
      <li><b>Simpan &amp; bagikan</b><span>Klik <b>Simpan ke riwayat</b>. Setelah itu kamu bisa unduh PDF/Excel atau bagikan tautannya.</span></li>
    </ol>
  </div>

  <div class="card grid">
    <h3>Arti istilah</h3>
    <details class="help" open><summary>HPP (Harga Pokok Produksi)</summary>
      <p>Modal untuk membuat satu produk. Contoh: total biaya 1 batch Rp 1.000.000 dan hasilnya 100 produk, maka HPP Rp 10.000 per produk.</p></details>
    <details class="help"><summary>Margin</summary>
      <p>Persentase keuntungan dari harga jual. Margin 50% artinya setengah dari harga jual adalah untung.</p></details>
    <details class="help"><summary>BEP (Break Even Point)</summary>
      <p>Jumlah produk yang harus terjual supaya semua modal kembali. Setelah melewati angka ini, penjualan berikutnya sudah menjadi laba.</p></details>
    <details class="help"><summary>Overhead</summary>
      <p>Biaya tetap yang tidak berubah walau produksi sedikit atau banyak, misalnya sewa tempat, listrik, dan penyusutan alat.</p></details>
    <details class="help"><summary>Batch</summary>
      <p>Satu kali proses produksi. Semua biaya yang kamu isi harus untuk batch yang sama.</p></details>
  </div>

  <div class="card grid">
    <h3>Pertanyaan umum</h3>
    <details class="help"><summary>Hasil hitungku hilang?</summary>
      <p>Angka yang sedang diisi tersimpan di browser ini. Untuk menyimpannya di akun, klik <b>Simpan ke riwayat</b>. Riwayat bisa dibuka lagi dari menu Riwayat di perangkat mana pun.</p></details>
    <details class="help"><summary>Bagaimana membagikan hasil ke LinkedIn atau WhatsApp?</summary>
      <p>Simpan ke riwayat dulu, lalu buka <a class="lnk" href="{{ route('simulasi') }}#bagikan">bagian Bagikan hasil</a>. Tautan yang dibagikan bisa dibuka siapa saja tanpa login.</p></details>
    <details class="help"><summary>Bagaimana mengunduh laporan?</summary>
      <p>Di halaman Harga, BEP &amp; Laporan klik <b>PDF</b> atau <b>Excel</b>. Untuk banyak perhitungan sekaligus, pakai tombol Export di menu Riwayat.</p></details>
    <details class="help"><summary>Kenapa muncul halaman "403"?</summary>
      <p>Halaman itu khusus admin. Kembali ke <a class="lnk" href="{{ route('dashboard') }}">Dashboard</a>.</p></details>
  </div>
</section>
@endsection
