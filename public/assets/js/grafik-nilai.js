// Grafik nilai di beranda siswa: rata-rata per minggu dalam satu bulan. Data dari Nilai::perBulan().
(function () {
  var kartu = document.querySelector('.grafik-nilai[data-nilai]');
  if (!kartu) return;
  var BULAN = JSON.parse(kartu.dataset.nilai), KKM = +kartu.dataset.kkm;
  var bidang = kartu.querySelector('.bidang'), info = kartu.querySelector('.isi-nilai'), nama = kartu.querySelector('.pilih-bulan b');
  var mundur = kartu.querySelector('[data-geser="-1"]'), maju = kartu.querySelector('[data-geser="1"]');
  var bulan = BULAN.length - 1, pilih = null, titik = [];
  // Skala mulai dari 40 supaya naik-turun jelas, kecuali ada nilai atau KKM yang lebih rendah. Sama untuk semua bulan.
  var rendah = KKM < 45 || BULAN.some(function (b) { return b.minggu.some(function (v) { return v !== null && v < 45; }); });
  var MIN = rendah ? 0 : 40, GARIS = rendah ? [0, 50, 100] : [40, 60, 80, 100];

  function teks(x, y, isi, jangkar, kelas) {
    return '<text x="' + x + '" y="' + y + '" text-anchor="' + jangkar + '"' + (kelas ? ' class="' + kelas + '"' : '') + '>' + isi + '</text>';
  }
  function gambar() {
    var b = BULAN[bulan], L = bidang.clientWidth, T = bidang.clientHeight, kiri = 32, atas = 14, bawah = 28, lebar = (L - kiri) / 4;
    if (!L || !T) return;
    var y = function (v) { return atas + (100 - v) / (100 - MIN) * (T - atas - bawah); };
    titik = [];
    b.minggu.forEach(function (v, i) { if (v !== null) titik.push({ i: i, v: v, x: kiri + lebar * (i + .5), y: y(v) }); });
    if (pilih === null) pilih = titik[titik.length - 1].i;
    nama.textContent = b.nama;
    mundur.disabled = bulan === 0;
    maju.disabled = bulan === BULAN.length - 1;
    var s = '<svg width="' + L + '" height="' + T + '" aria-hidden="true">';
    GARIS.forEach(function (v) { s += '<line class="garis-skala" x1="' + kiri + '" x2="' + L + '" y1="' + y(v) + '" y2="' + y(v) + '"/>' + teks(kiri - 8, y(v) + 4, v, 'end'); });
    s += '<line class="garis-kkm" x1="' + kiri + '" x2="' + L + '" y1="' + y(KKM) + '" y2="' + y(KKM) + '"/>';
    for (var i = 0; i < 4; i++) s += teks(kiri + lebar * (i + .5), T - 5, 'Minggu ' + (i + 1), 'middle');
    s += '<polyline points="' + titik.map(function (t) { return t.x + ',' + t.y; }).join(' ') + '"/>';
    titik.forEach(function (t) {
      if (t.i === pilih) s += '<circle class="sorot" cx="' + t.x + '" cy="' + t.y + '" r="12"/>';
      s += '<circle class="simpul" cx="' + t.x + '" cy="' + t.y + '" r="6"/>' + teks(t.x, t.y < atas + 20 ? t.y + 26 : t.y - 14, t.v, 'middle', 'angka');
    });
    bidang.innerHTML = s + '</svg>';
    if (info.textContent !== b.info[pilih]) info.textContent = b.info[pilih];
  }
  function ke(i) { if (i !== pilih) { pilih = i; gambar(); } }
  function terdekat(e) {
    var x = e.clientX - bidang.getBoundingClientRect().left;
    ke(titik.reduce(function (a, t) { return Math.abs(t.x - x) < Math.abs(a.x - x) ? t : a; }).i);
  }
  bidang.addEventListener('pointermove', terdekat);
  bidang.addEventListener('click', terdekat);
  bidang.addEventListener('keydown', function (e) {
    var arah = e.key === 'ArrowLeft' ? -1 : e.key === 'ArrowRight' ? 1 : 0;
    if (!arah) return;
    e.preventDefault();
    var t = titik[titik.findIndex(function (x) { return x.i === pilih; }) + arah];
    if (t) ke(t.i);
  });
  [mundur, maju].forEach(function (b) {
    b.addEventListener('click', function () { bulan += +b.dataset.geser; pilih = null; gambar(); });
  });
  new ResizeObserver(gambar).observe(bidang);
  gambar();
})();
