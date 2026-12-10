@extends('layouts.app')
@section('title', 'Panduan Pemakaian')

@section('content')
<section class="pg on">
  <div class="guide-hero card">
    <div class="guide-hero__body">
      <span class="guide-eyebrow">Pusat Bantuan &amp; Tutorial</span>
      <h2>Panduan Pemakaian Smart Marketing Calculator</h2>
      <p class="hint" style="font-size:14px">
        Ikuti panduan langkah demi langkah di bawah ini untuk menghitung modal produksi (HPP), menentukan harga jual &amp; titik balik modal (BEP), mengecek realisasi untung/rugi, hingga mengunduh laporan PDF &amp; Excel.
      </p>
      <div class="steps" style="margin-top:14px">
        <a class="on" href="#alur">1. Alur 5 Langkah</a>
        <a href="#menu">2. Fungsi Tiap Menu</a>
        <a href="#rumus">3. Rumus &amp; Istilah</a>
        <a href="#faq">4. Tanya Jawab (FAQ)</a>
      </div>
    </div>
    <div class="guide-hero__cta">
      <a class="btn" href="{{ route('hpp') }}"><span class="ms">play_arrow</span>Mulai Hitung Sekarang</a>
      <a class="btn o" href="{{ route('riwayat') }}"><span class="ms">history</span>Buka Riwayat</a>
    </div>
  </div>

  {{-- 1. ALUR PEMAKAIAN 5 LANGKAH --}}
  <div class="card grid" id="alur">
    <div>
      <h3>1. Cara memakai aplikasi dalam 5 langkah</h3>
      <p class="hint">Urutan paling mudah dari awal memasukkan biaya sampai mengecek keuntungan nyata.</p>
    </div>

    <div class="guide-steps">
      <div class="guide-step">
        <div class="guide-step__num">1</div>
        <div class="guide-step__content">
          <b>Isi biaya produksi 1 batch di Kalkulator HPP</b>
          <p>Buka menu <a class="lnk" href="{{ route('hpp') }}">Kalkulator HPP</a>. Isi <b>Nama produk</b>, pilih <b>Kategori</b>, lalu masukkan biaya untuk satu kali produksi (1 batch): <b>Bahan baku</b>, <b>Kemasan &amp; label</b>, <b>Upah tenaga kerja</b>, dan <b>Overhead tetap</b> (listrik, gas, sewa, alat). Terakhir isi <b>Target volume batch</b> (jumlah unit yang dihasilkan). Nilai <b>HPP per unit</b> langsung dihitung otomatis.</p>
        </div>
      </div>

      <div class="guide-step">
        <div class="guide-step__num">2</div>
        <div class="guide-step__content">
          <b>Tentukan margin harga jual &amp; target penjualan</b>
          <p>Lanjut ke menu <a class="lnk" href="{{ route('simulasi') }}">Harga, BEP &amp; Laporan</a>. Geser slider <b>Target margin profit (10%–80%)</b> untuk menentukan persentase keuntungan yang diinginkan dan geser <b>Target penjualan (unit)</b>. Aplikasi langsung menampilkan <b>Harga jual rekomendasi</b>, <b>BEP (jumlah unit minimal agar balik modal)</b>, <b>Omzet</b>, serta <b>Laba bersih</b>.</p>
        </div>
      </div>

      <div class="guide-step">
        <div class="guide-step__num">3</div>
        <div class="guide-step__content">
          <b>Simpan perhitungan ke Riwayat akun</b>
          <p>Klik tombol <b>Simpan ke riwayat</b> (tersedia di halaman Kalkulator HPP maupun halaman Simulasi). Data yang disimpan masuk ke database akunmu sehingga tidak akan hilang walau ganti browser atau perangkat.</p>
        </div>
      </div>

      <div class="guide-step">
        <div class="guide-step__num">4</div>
        <div class="guide-step__content">
          <b>Cek untung atau rugi dari jumlah unit yang baru terjual</b>
          <p>Buka menu <a class="lnk" href="{{ route('riwayat') }}">Riwayat</a>, lalu pada baris produk klik tombol <b>Cek laba/rugi</b> tepat di sebelah tombol <i>Hapus</i>. Masukkan angka <b>Target terjual</b> (misal <code>19</code> unit) dan <b>Baru terjual</b> (misal <code>10</code> unit) — aplikasi langsung menampilkan apakah posisimu saat ini <b>UNTUNG</b>, <b>MASIH RUGI</b> (lengkap dengan kekurangan unit menuju BEP), atau <b>IMPAS</b>.</p>
        </div>
      </div>

      <div class="guide-step">
        <div class="guide-step__num">5</div>
        <div class="guide-step__content">
          <b>Unduh laporan resmi (PDF / Excel / Word) &amp; bagikan tautan</b>
          <p>Unduh laporan satuan lewat tombol <b>PDF / Excel / Word / Print</b> di halaman <a class="lnk" href="{{ route('simulasi') }}">Harga, BEP &amp; Laporan</a>, atau export seluruh riwayat sekaligus dari menu <a class="lnk" href="{{ route('riwayat') }}">Riwayat</a>. Kamu juga bisa klik <b>Salin tautan</b> untuk membagikan halaman hasil perhitungan yang bisa dibuka siapa saja tanpa login.</p>
        </div>
      </div>
    </div>
  </div>

  {{-- 2. PENJELASAN TIAP MENU --}}
  <div class="card grid" id="menu">
    <div>
      <h3>2. Mengenal fungsi setiap menu</h3>
      <p class="hint">Ringkasan fitur yang tersedia di sidebar kiri (desktop) atau navigasi bawah (HP).</p>
    </div>

    <div class="guide-cards">
      <div class="guide-item">
        <div class="guide-item__head">
          <span class="ms">dashboard</span>
          <b>Dashboard</b>
        </div>
        <p>Menampilkan 4 kartu ringkasan eksekutif (HPP, Harga rekomendasi, Titik BEP, Proyeksi laba), <b>Grafik garis BEP</b> (perbandingan biaya tetap, total biaya, dan omzet), <b>Donut komposisi biaya</b>, serta perbandingan margin di tiap saluran distribusi.</p>
      </div>

      <div class="guide-item">
        <div class="guide-item__head">
          <span class="ms">inventory_2</span>
          <b>Kalkulator HPP</b>
        </div>
        <p>Tempat mengisi seluruh komponen modal produksi dalam 1 batch. Dilengkapi penanda validasi otomatis bila ada angka yang tidak valid (misalnya volume kurang dari 1 atau angka minus) serta panel ringkasan HPP yang selalu mengikuti layar.</p>
      </div>

      <div class="guide-item">
        <div class="guide-item__head">
          <span class="ms">monitoring</span>
          <b>Harga, BEP &amp; Laporan</b>
        </div>
        <p>Simulasi strategi harga jual dengan slider interaktif, pembagian otomatis <b>Anggaran Marketing</b> (50% Social Media Ads, 30% Micro Influencer, 20% Konten TikTok + estimasi pelanggan dari CAC Rp 15.000), pratinjau laporan siap cetak, dan panel berbagi ke WhatsApp/LinkedIn/sosmed.</p>
      </div>

      <div class="guide-item">
        <div class="guide-item__head">
          <span class="ms">history</span>
          <b>Riwayat Perhitungan</b>
        </div>
        <p>Arsip semua perhitungan yang pernah kamu simpan. Bisa dicari berdasarkan nama produk, difilter per kategori, diurutkan, di-export ke Excel/PDF, dimuat ulang ke kalkulator (<b>Buka lagi</b>), dicek realisasi penjualannya (<b>Cek laba/rugi</b>), dan dibandingkan lewat <b>Grafik HPP vs Harga Jual</b> di bawah tabel.</p>
      </div>

      @if (auth()->user()->isAdmin())
        <div class="guide-item guide-item--wide">
          <div class="guide-item__head">
            <span class="ms">admin_panel_settings</span>
            <b>Menu Khusus Admin</b>
          </div>
          <p>Sebagai <b>Admin</b>, kamu memiliki akses tambahan ke: <b>Pengguna</b> (ubah role user/admin, hapus pengguna, dan export seluruh riwayat lintas pengguna), <b>Kategori Produk</b> (tambah/ubah/hapus pilihan kategori), <b>Saluran Distribusi</b> (kelola persentase potongan/fee channel), serta <b>Log Aktivitas</b> (catatan otomatis dari trigger database saat perhitungan dibuat atau dihapus).</p>
        </div>
      @endif
    </div>
  </div>

  {{-- 3. RUMUS & ISTILAH BISNIS --}}
  <div class="card grid" id="rumus">
    <div>
      <h3>3. Rumus perhitungan &amp; arti istilah</h3>
      <p class="hint">Semua angka di aplikasi dihitung secara konsisten menggunakan rumus akuntansi biaya berikut.</p>
    </div>

    <div class="guide-formulas">
      <div class="guide-formula">
        <small>Total Biaya 1 Batch</small>
        <b>Bahan Baku + Kemasan + Upah + Overhead</b>
        <span>Seluruh modal yang keluar dalam satu kali produksi.</span>
      </div>
      <div class="guide-formula">
        <small>HPP per Unit</small>
        <b>Total Biaya Batch &divide; Volume Batch</b>
        <span>Modal rata-rata untuk menghasilkan 1 unit produk.</span>
      </div>
      <div class="guide-formula">
        <small>Harga Jual Rekomendasi</small>
        <b>HPP per Unit &divide; (1 &minus; Margin%)</b>
        <span>Contoh: HPP Rp 12.500 dengan margin 50% &rarr; Rp 12.500 &divide; 0,5 = Rp 25.000.</span>
      </div>
      <div class="guide-formula">
        <small>Biaya Variabel per Unit</small>
        <b>(Bahan Baku + Kemasan + Upah) &divide; Volume</b>
        <span>Biaya langsung per produk di luar biaya tetap (overhead).</span>
      </div>
      <div class="guide-formula">
        <small>Titik Impas / BEP (Unit)</small>
        <b>Overhead &divide; (Harga Jual &minus; Biaya Variabel/Unit)</b>
        <span>Dibulatkan ke atas. Minimal unit yang wajib terjual agar tidak rugi.</span>
      </div>
      <div class="guide-formula">
        <small>Untung / Rugi Realisasi</small>
        <b>(Unit Terjual &times; Harga Jual) &minus; (Overhead + Unit Terjual &times; Biaya Variabel)</b>
        <span>Positif berarti <b>Untung (Laba)</b>, negatif berarti <b>Masih Rugi</b>, nol berarti <b>Impas</b>.</span>
      </div>
    </div>

    <div>
      <details class="help" open>
        <summary>Apa bedanya Biaya Variabel dengan Overhead (Biaya Tetap)?</summary>
        <p><b>Biaya variabel</b> (bahan baku, kemasan, upah produksi) ikut naik-turun mengikuti banyaknya produk yang dibuat. Sedangkan <b>overhead / biaya tetap</b> (sewa tempat, listrik bulanan, penyusutan alat) tetap harus dibayar penuh walaupun produk yang terjual baru sedikit.</p>
      </details>
      <details class="help">
        <summary>Apa yang dimaksud dengan 1 Batch?</summary>
        <p><b>Batch</b> adalah satu kali siklus/adonan produksi. Pastikan semua biaya dan jumlah unit yang kamu masukkan mengacu pada ukuran yang sama (misalnya sama-sama untuk 1 kali produksi 300 botol, atau sama-sama untuk produksi 1 bulan).</p>
      </details>
    </div>
  </div>

  {{-- 4. PERTANYAAN UMUM (FAQ) --}}
  <div class="card grid" id="faq">
    <div>
      <h3>4. Pertanyaan yang sering muncul (FAQ)</h3>
      <p class="hint">Solusi cepat bila menemukan kendala saat memakai aplikasi.</p>
    </div>

    <div>
      <details class="help" open>
        <summary>Kenapa di fitur "Cek laba/rugi" statusnya masih RUGI padahal harga jual sudah lebih tinggi dari HPP?</summary>
        <p>Karena penjualanmu belum melewati angka <b>BEP (Break Even Point)</b>. Sebelum mencapai unit BEP, keuntungan per unit masih dipakai untuk menutupi <b>biaya tetap (overhead)</b>. Contoh: jika BEP produkmu <b>19 unit</b> dan baru terjual <b>10 unit</b>, maka pendapatan 10 unit tersebut belum cukup menutup overhead sehingga statusnya masih rugi. Begitu terjual minimal 19 unit, status otomatis berubah menjadi <b>UNTUNG</b>.</p>
      </details>
      <details class="help">
        <summary>Bagaimana cara mengedit perhitungan lama yang sudah tersimpan?</summary>
        <p>Buka menu <a class="lnk" href="{{ route('riwayat') }}">Riwayat</a>, klik tombol <b>Buka lagi</b> pada produk tersebut. Seluruh angkanya akan otomatis dimuat kembali ke <a class="lnk" href="{{ route('hpp') }}">Kalkulator HPP</a> untuk kamu ubah dan simpan kembali.</p>
      </details>
      <details class="help">
        <summary>Apakah hasil perhitungan otomatis tersimpan kalau saya belum klik "Simpan ke riwayat"?</summary>
        <p>Angka yang sedang kamu ketik disimpan sementara di memori browser perangkat ini (<i>localStorage</i>) agar tidak hilang saat berpindah halaman Dashboard, HPP, dan Simulasi. Namun agar tercatat permanen di database akun dan muncul di tabel Riwayat/Grafik/Export, pastikan klik tombol <b>Simpan ke riwayat</b>.</p>
      </details>
      <details class="help">
        <summary>Bagaimana cara export Excel atau PDF untuk kategori atau pencarian tertentu saja?</summary>
        <p>Di halaman <a class="lnk" href="{{ route('riwayat') }}">Riwayat</a>, isi kolom pencarian atau pilih kategori lalu klik <b>Terapkan</b>. Setelah tabel tersaring, klik <b>Export Excel</b> atau <b>Export PDF</b> — file yang diunduh otomatis hanya berisi data sesuai filter yang sedang aktif.</p>
      </details>
      <details class="help">
        <summary>Apakah orang yang menerima link "Salin tautan" harus punya akun untuk membukanya?</summary>
        <p>Tidak perlu. Tautan publik hasil perhitungan (<code>/hasil/...</code>) dapat dibuka langsung oleh klien, rekan tim, atau dosen/penguji tanpa login, namun mereka tidak bisa mengubah atau menghapus datamu.</p>
      </details>
    </div>
  </div>
</section>
@endsection
