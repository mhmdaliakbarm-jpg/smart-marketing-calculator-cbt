/* ==========================================================
   Smart Marketing Calculator - public/js/calculator.js
   Hitungan berjalan di browser (real-time). Laravel dipakai untuk
   akun, penyimpanan riwayat, dan link hasil yang bisa dibagikan.
   Daftar isi: 1 Helper, 2 State, 3 Rumus, 4 Render,
               5 Export & share, 6 Simpan riwayat, 7 Start
   ========================================================== */

/* ---------- 1. HELPER ---------- */
const $  = (sel) => document.querySelector(sel);
const $$ = (sel) => [...document.querySelectorAll(sel)];
const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

function toast(text) {
  const el = $('#ts');
  el.textContent = text;
  el.style.display = 'block';
  setTimeout(() => { el.style.display = 'none'; }, 2600);
}

/* ---------- 2. STATE (angka input, disimpan di browser) ---------- */
const DEFAULTS = {
  bb: 4132500, kem: 1282500, tk: 997500, ovh: 712500,
  vol: 500, mg: 50, tv: 500, ad: 3000000, pname: '', cat: ''
};
const STORAGE_KEY = 'smc_inputs';

function readState() {
  try { return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {}; }
  catch (e) { return {}; }
}

function writeState() {
  try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) { /* diabaikan */ }
}

let state = { ...DEFAULTS, ...readState() };

// Dibuka dari halaman Riwayat: pakai angka yang tersimpan
if (window.SMC_LOAD) {
  state = { ...DEFAULTS, ...window.SMC_LOAD.inputs, pname: window.SMC_LOAD.product_name, cat: window.SMC_LOAD.category_id || '' };
  writeState();
}

/* ---------- 3. RUMUS BISNIS ---------- */
let D = {};

function calc() {
  const vol    = Math.max(1, +state.vol || 0);
  const bahan  = Math.max(0, +state.bb || 0);
  const kemas  = Math.max(0, +state.kem || 0);
  const tenaga = Math.max(0, +state.tk || 0);
  const fixed  = Math.max(0, +state.ovh || 0);   // overhead = biaya tetap
  const margin = (+state.mg || 0) / 100;
  const target = Math.max(0, +state.tv || 0);

  const total = bahan + kemas + tenaga + fixed;       // biaya total batch
  const hpp   = total / vol;                          // HPP per unit
  const price = hpp / (1 - margin);                   // harga jual rekomendasi
  const vc    = (bahan + kemas + tenaga) / vol;       // biaya variabel per unit
  const cm    = price - vc;                           // margin kontribusi
  const bep   = cm > 0 ? fixed / cm : 0;              // BEP (unit)
  const omzet = target * price;                       // total omzet
  const laba  = omzet - (fixed + target * vc);        // laba bersih

  D = { vol, bahan, kemas, tenaga, fixed, margin, target, total, hpp, price, vc, cm, bep, omzet, laba };
  return D;
}

/* ---------- 4. RENDER TAMPILAN ---------- */
function update() {
  const d = calc();

  const text = {
    hpp:   rupiah(d.hpp),
    price: rupiah(d.price),
    bepu:  d.cm > 0 ? Math.ceil(d.bep) + ' unit' : '—',
    laba:  rupiah(d.laba),
    tot:   rupiah(d.total),
    vc:    rupiah(d.vc),
    mg:    Math.round(d.margin * 100) + '%',
    tv:    d.target,
    cm:    rupiah(d.cm),
    om:    rupiah(d.omzet),
    cust:  Math.floor((+state.ad || 0) / 15000)   // CAC Rp 15.000
  };
  $$('[data-k]').forEach((el) => { el.textContent = text[el.dataset.k]; });

  // Setiap bagian hanya digambar bila ada di halaman yang sedang dibuka
  if ($('#dn'))  renderDonut(d);
  if ($('#ch'))  renderChannels(d);
  if ($('#ads')) renderAds();
  if ($('#bep')) renderBepChart(d);
  if ($('#rp'))  renderReport(text, d);
  if ($('#sp'))  updateShare();
}

function renderDonut(d) {
  const parts = [
    ['Bahan baku',   d.bahan,  'var(--aurora-emerald)'],
    ['Kemasan',      d.kemas,  'var(--aurora-indigo)'],
    ['Tenaga kerja', d.tenaga, 'var(--aurora-amber)'],
    ['Overhead',     d.fixed,  'var(--aurora-rose)']
  ];
  let start = 0;
  const stops = [];

  $('#dl').innerHTML = parts.map(([name, value, color]) => {
    const pct = value / d.total * 100;
    stops.push(`${color} ${start}% ${start + pct}%`);
    start += pct;
    return `<span><i style="background:${color}"></i>${name} ${Math.round(pct)}%</span>`;
  }).join('');

  $('#dn').style.background = `conic-gradient(${stops})`;
}

function renderChannels(d) {
  const rows = [['Grosir', 22000], ['Retail', d.price], ['Hampers', 35000]];
  $('#ch').innerHTML = rows.map(([name, price]) =>
    `<tr><td>${name}</td><td>${rupiah(price)}</td><td>${rupiah(price - d.hpp)}</td></tr>`
  ).join('');
}

function renderAds() {
  const rows = [['Social Media Ads', 0.5], ['Micro Influencer', 0.3], ['Konten TikTok', 0.2]];
  $('#ads').innerHTML = rows.map(([name, share]) =>
    `<tr><td>${name}</td><td>${rupiah((+state.ad || 0) * share)}</td></tr>`
  ).join('');
}

function renderBepChart(d) {
  const MAX_UNIT = 1000;
  const plot = { left: 54, right: 398, top: 20, bottom: 210 };
  const totalCost = (unit) => d.fixed + unit * d.vc;
  const revenue   = (unit) => unit * d.price;
  const maxAmount = Math.max(revenue(MAX_UNIT), totalCost(MAX_UNIT), 1) * 1.08;
  const x = (unit) => plot.left + unit / MAX_UNIT * (plot.right - plot.left);
  const y = (money) => plot.bottom - money / maxAmount * (plot.bottom - plot.top);
  const moneyLabel = (money) => 'Rp ' + new Intl.NumberFormat('id-ID', {
    notation: 'compact',
    maximumFractionDigits: 1
  }).format(money);
  const grid = [0, 0.25, 0.5, 0.75, 1].map((ratio) => {
    const yy = plot.bottom - ratio * (plot.bottom - plot.top);
    return `
      <line x1="${plot.left}" x2="${plot.right}" y1="${yy}" y2="${yy}" stroke="var(--ln)" stroke-width="1"/>
      <text x="${plot.left - 8}" y="${yy + 3}" text-anchor="end" fill="var(--t)" font-size="9">${moneyLabel(maxAmount * ratio)}</text>`;
  }).join('');
  const xTicks = [0, 250, 500, 750, 1000].map((unit) => `
    <line x1="${x(unit)}" x2="${x(unit)}" y1="${plot.bottom}" y2="${plot.bottom + 4}" stroke="var(--aurora-chart-muted)"/>
    <text x="${x(unit)}" y="${plot.bottom + 18}" text-anchor="middle" fill="var(--t)" font-size="9">${unit}</text>`).join('');
  const hasVisibleBep = d.cm > 0 && Number.isFinite(d.bep) && d.bep <= MAX_UNIT;
  const profitArea = hasVisibleBep
    ? `<polygon fill="var(--aurora-emerald-fill)" points="${x(d.bep)},${y(revenue(d.bep))} ${x(MAX_UNIT)},${y(revenue(MAX_UNIT))} ${x(MAX_UNIT)},${y(totalCost(MAX_UNIT))}"/>`
    : '';
  const markerOnRight = d.bep > MAX_UNIT * 0.78;
  const bepMarker = hasVisibleBep
    ? `<circle cx="${x(d.bep)}" cy="${y(revenue(d.bep))}" r="5" fill="var(--aurora-emerald)"/>
      <text x="${x(d.bep) + (markerOnRight ? -8 : 8)}" y="${Math.max(plot.top + 12, y(revenue(d.bep)) - 9)}" text-anchor="${markerOnRight ? 'end' : 'start'}" fill="var(--h)" font-size="10">BEP ${Math.ceil(d.bep)}</text>`
    : '';

  $('#bep').innerHTML = `
    ${grid}
    ${profitArea}
    <line x1="${plot.left}" x2="${plot.right}" y1="${y(d.fixed)}" y2="${y(d.fixed)}" stroke="var(--aurora-chart-muted)" stroke-width="1.5" stroke-dasharray="5 4"/>
    <line x1="${plot.left}" x2="${plot.right}" y1="${y(totalCost(0))}" y2="${y(totalCost(MAX_UNIT))}" stroke="var(--aurora-amber)" stroke-width="3" stroke-linecap="round"/>
    <line x1="${plot.left}" x2="${plot.right}" y1="${y(revenue(0))}" y2="${y(revenue(MAX_UNIT))}" stroke="var(--aurora-indigo)" stroke-width="3" stroke-linecap="round"/>
    <line x1="${plot.left}" x2="${plot.left}" y1="${plot.top}" y2="${plot.bottom}" stroke="var(--aurora-chart-muted)" stroke-width="1.5"/>
    <line x1="${plot.left}" x2="${plot.right}" y1="${plot.bottom}" y2="${plot.bottom}" stroke="var(--aurora-chart-muted)" stroke-width="1.5"/>
    ${xTicks}
    ${bepMarker}
    <text x="14" y="${(plot.top + plot.bottom) / 2}" text-anchor="middle" transform="rotate(-90 14 ${(plot.top + plot.bottom) / 2})" fill="var(--t)" font-size="9">Omzet / biaya</text>
    <text x="${(plot.left + plot.right) / 2}" y="260" text-anchor="middle" fill="var(--t)" font-size="10">Unit terjual</text>`;
}

function bindDashboardMarquee() {
  const rows = $$('[data-scroll-marquee]');
  if (!rows.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  let frame = 0;
  const render = () => {
    frame = 0;
    rows.forEach((row) => {
      const set = row.querySelector('.scroll-marquee__set');
      const track = row.querySelector('.scroll-marquee__track');
      if (!set || !track) return;
      const loopWidth = set.offsetWidth;
      if (!loopWidth) return;
      const distance = (window.scrollY * 0.18) % loopWidth;
      const direction = row.dataset.scrollDirection === '-1' ? -1 : 1;
      track.style.transform = `translate3d(${direction * distance}px, 0, 0)`;
    });
  };
  const scheduleRender = () => {
    if (frame) return;
    frame = window.requestAnimationFrame(render);
  };

  window.addEventListener('scroll', scheduleRender, { passive: true });
  window.addEventListener('resize', scheduleRender);
  render();
}

function renderReport(text, d) {
  const rows = [
    ['Produk',                 state.pname || 'Produk tanpa nama'],
    ['HPP per unit',           text.hpp],
    ['Biaya total batch',      text.tot],
    ['Target margin',          text.mg],
    ['Harga jual rekomendasi', text.price],
    ['Margin kontribusi',      text.cm],
    ['BEP',                    text.bepu],
    ['Target penjualan',       d.target + ' unit'],
    ['Total omzet',            text.om],
    ['Laba bersih',            text.laba]
  ];
  $('#rp').innerHTML = rows.map(([label, value]) =>
    `<tr><th>${label}</th><td>${String(value).replace(/</g, '&lt;')}</td></tr>`
  ).join('');
}

/* ---------- 5. EXPORT & SHARE ---------- */
function download(name, mime, content) {
  try {
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([content], { type: mime }));
    a.download = name;
    a.click();
  } catch (e) { /* diabaikan */ }
  toast('Mengunduh ' + name);
}

const reportHtml = () => '<html><meta charset="utf-8"><body>' + $('#report').innerHTML + '</body></html>';
const printPage  = () => print();

function copyText(text, okMessage) {
  const fail = () => toast('Browser menolak akses salin. Salin manual.');
  try { navigator.clipboard.writeText(text).then(() => toast(okMessage), fail); }
  catch (e) { fail(); }
}

// Tautan yang dibagikan: link hasil tersimpan bila sudah disimpan, kalau belum halaman utama
let shareUrl = location.origin;
let saved = null;   // hasil simpan terakhir (berisi pdf_url, excel_url)

const shareText = () =>
  `Hasil hitung produkku di Smart Marketing Calculator:\n` +
  `• HPP per unit: ${rupiah(D.hpp)}\n` +
  `• Harga jual: ${rupiah(D.price)} (margin ${Math.round(D.margin * 100)}%)\n` +
  `• BEP: ${Math.ceil(D.bep)} unit\n` +
  `• Laba bersih di ${D.target} unit: ${rupiah(D.laba)}\n` +
  `Lihat hasilnya: ${shareUrl}`;

function updateShare() {
  const text = shareText();
  const url  = encodeURIComponent(shareUrl);

  $('#sp').textContent = text;
  $('#s-li').href = 'https://www.linkedin.com/sharing/share-offsite/?url=' + url;
  $('#s-wa').href = 'https://wa.me/?text=' + encodeURIComponent(text);
  $('#s-tw').href = 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(text.split('\nLihat')[0]) + '&url=' + url;
  $('#s-fb').href = 'https://www.facebook.com/sharer/sharer.php?u=' + url;
}

// Export PDF / Excel dibuat server dari perhitungan yang tersimpan.
// Bila belum disimpan, simpan dulu otomatis.
async function exportServer(key) {
  if (!saved) await saveCalculation();
  if (saved) location.href = saved[key];
}

function bindExportAndShare() {
  if ($('#e-pdf')) {
    $('#e-pdf').onclick = () => exportServer('pdf_url');     // PDF asli dari DomPDF
    $('#e-pr').onclick  = printPage;
    $('#e-xls').onclick = () => exportServer('excel_url');   // .xlsx asli dari Maatwebsite Excel
    $('#e-doc').onclick = () => download('laporan-hpp-bep.doc', 'application/msword', reportHtml());
  }
  if ($('#sp')) {
    $('#s-pdf').onclick = () => exportServer('pdf_url');
    $('#s-li').onclick  = () => copyText(shareText(), 'Teks postingan disalin. Tempel di LinkedIn.');
    $('#s-cp').onclick  = () => copyText(shareText(), 'Teks ringkasan disalin.');
    $('#s-ln').onclick  = () => copyText(shareUrl, 'Tautan disalin.');
    $('#s-em').onclick  = () => copyText(
      `<iframe src="${shareUrl}" width="100%" height="720" style="border:0"></iframe>`,
      'Kode sematan disalin.'
    );
  }
}

/* ---------- 5b. VALIDASI ISIAN ---------- */
// Tandai kolom yang salah dan jelaskan dengan bahasa sederhana
let lastValidationError = '';
function validateInputs() {
  const rules = [
    ['bb',  (v) => v >= 0, 'Bahan baku tidak boleh minus.'],
    ['kem', (v) => v >= 0, 'Kemasan tidak boleh minus.'],
    ['tk',  (v) => v >= 0, 'Upah tidak boleh minus.'],
    ['ovh', (v) => v >= 0, 'Overhead tidak boleh minus.'],
    ['vol', (v) => v >= 1, 'Jumlah unit per batch minimal 1.']
  ];
  let firstError = '';
  rules.forEach(([id, ok, msg]) => {
    const el = $('#' + id);
    if (!el) return;
    const bad = !ok(+state[id] || 0);
    el.classList.toggle('invalid', bad);
    if (bad && !firstError) firstError = msg;
  });
  lastValidationError = firstError;
  const box = $('#verr');
  if (box) { box.textContent = firstError; box.style.display = firstError ? 'block' : 'none'; }
  return !firstError;
}

/* ---------- 6. SIMPAN RIWAYAT ---------- */
async function saveCalculation() {
  if (!validateInputs()) { toast(lastValidationError || 'Periksa isian yang bertanda merah dulu.'); return; }

  const btns = $$('.save-calc');
  const setBusy = (busy) => btns.forEach((b) => {
    b.disabled = busy;
    const lbl = b.querySelector('.lbl');
    if (lbl) lbl.textContent = busy ? 'Menyimpan...' : 'Simpan ke riwayat';
  });
  setBusy(true);

  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const inputs = {};
  ['bb', 'kem', 'tk', 'ovh', 'vol', 'mg', 'tv', 'ad'].forEach((k) => { inputs[k] = +state[k] || 0; });

  try {
    const res = await fetch('/riwayat', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ product_name: state.pname, category_id: state.cat || null, inputs })
    });
    if (!res.ok) throw new Error('gagal');

    const data = await res.json();
    shareUrl = data.share_url;                 // link hasil yang bisa dibuka siapa saja
    saved = data;                              // simpan alamat export PDF/Excel dari server
    if ($('#sp')) updateShare();
    if ($('#saved')) $('#saved').style.display = 'block';
    toast('Tersimpan di riwayat');
  } catch (e) {
    toast('Gagal menyimpan. Cek isian angka dan koneksi, lalu coba lagi.');
  } finally {
    setBusy(false);
  }
}

/* ---------- 7. START ---------- */
// Isi input dari state dan simpan setiap perubahan
['bb', 'kem', 'tk', 'ovh', 'vol', 'mg', 'tv', 'ad', 'pname', 'cat'].forEach((id) => {
  const el = $('#' + id);
  if (!el) return;
  el.value = state[id];
  el.addEventListener('input', () => {
    state[id] = (el.type === 'text' || el.tagName === 'SELECT') ? el.value : (+el.value || 0);
    writeState();
    validateInputs();
    update();
  });
});

$$('.save-calc').forEach((btn) => { btn.onclick = saveCalculation; });
$$('.copy-link').forEach((btn) => { btn.onclick = () => copyText(btn.dataset.url, 'Tautan hasil disalin.'); });

bindExportAndShare();
update();
bindDashboardMarquee();
