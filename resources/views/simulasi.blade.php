@extends('layouts.app')
@section('title', 'Harga, BEP & Laporan')

@section('content')
<section class="pg on">
  <h2>Strategi harga, BEP &amp; laporan</h2>
  <div class="steps">
    <a href="{{ route('hpp') }}">1 Isi biaya produksi</a>
    <a class="on" href="{{ route('simulasi') }}">2 Tentukan harga</a>
    <a href="#bagikan">3 Simpan &amp; bagikan</a>
  </div>

  <details class="help">
    <summary>Apa arti angka-angka ini?</summary>
    <ul>
      <li><b>Target margin</b>: persen keuntungan dari harga jual. Makin tinggi, makin mahal harga yang disarankan.</li>
      <li><b>Harga jual rekomendasi</b>: harga minimum agar margin yang kamu pilih tercapai.</li>
      <li><b>BEP</b> (Break Even Point): jumlah produk yang harus terjual supaya modal kembali. Di atas angka ini kamu mulai untung.</li>
      <li><b>Laba bersih</b>: omzet dikurangi semua biaya pada target penjualan yang kamu pilih.</li>
    </ul>
  </details>

  <div class="grid split2">
    <div class="card">
      <label for="mg">Target margin profit: <b data-k="mg"></b></label>
      <input type="range" id="mg" min="10" max="80">

      <label for="tv">Target penjualan: <b data-k="tv"></b> unit</label>
      <input type="range" id="tv" min="0" max="1000">

      <p>
        Harga jual <b class="g" data-k="price"></b> ·
        Margin kontribusi <b data-k="cm"></b> ·
        BEP <b data-k="bepu"></b> ·
        Omzet <b data-k="om"></b> ·
        Laba bersih <b class="g" data-k="laba"></b>
      </p>
      <button class="btn save-calc"><span class="ms">bookmark_add</span><span class="lbl">Simpan ke riwayat</span></button>
      <p class="hint" id="saved" style="display:none">
        Tersimpan. <a href="{{ route('riwayat') }}" class="lnk">Lihat riwayat</a>
      </p>
    </div>

    <div class="card">
      <h3>Anggaran marketing</h3>
      <label for="ad">Total anggaran (Rp)</label>
      <input type="number" id="ad">
      <div class="tw"><table style="min-width:0"><tbody id="ads"></tbody></table></div>
      <p>CAC Rp 15.000 · ROI 3,5x · ± <b data-k="cust"></b> pelanggan</p>
    </div>
  </div>

  <div class="card grid">
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <button class="btn" id="e-pdf" title="Unduh laporan PDF"><span class="ms">picture_as_pdf</span>PDF</button>
      <button class="btn o" id="e-xls"><span class="ms">table</span>Excel</button>
      <button class="btn o" id="e-doc"><span class="ms">description</span>Word</button>
      <button class="btn o" id="e-pr"><span class="ms">print</span>Print</button>
    </div>
    <div id="report">
      <div class="lh">
        <h3>Laporan Analisis HPP &amp; BEP</h3>
        <small>Smart Marketing Calculator</small>
      </div>
      <table style="min-width:0"><tbody id="rp"></tbody></table>
    </div>
  </div>

  <div class="card grid" id="bagikan">
    <h3>Bagikan hasil</h3>
    <p class="hint" style="font-size:14px">
      Simpan ke riwayat dulu supaya tautannya membuka hasil yang sama. Di LinkedIn, teks ringkasan otomatis disalin: tempel di kotak postingan.
    </p>
    <div class="sp" id="sp"></div>
    <div class="sg">
      <a class="sb li" id="s-li" target="_blank" rel="noopener"><span class="ms">work</span>LinkedIn</a>
      <a class="sb" id="s-wa" target="_blank" rel="noopener"><span class="ms">chat</span>WhatsApp</a>
      <a class="sb" id="s-tw" target="_blank" rel="noopener"><span class="ms">alternate_email</span>Twitter</a>
      <a class="sb" id="s-fb" target="_blank" rel="noopener"><span class="ms">thumb_up</span>Facebook</a>
      <button class="sb" id="s-cp"><span class="ms">content_copy</span>Salin teks</button>
      <button class="sb" id="s-ln"><span class="ms">link</span>Salin tautan</button>
      <button class="sb" id="s-pdf"><span class="ms">download</span>Unduh PDF</button>
      <button class="sb" id="s-em"><span class="ms">code</span>Menanamkan</button>
    </div>
  </div>
</section>
@endsection
