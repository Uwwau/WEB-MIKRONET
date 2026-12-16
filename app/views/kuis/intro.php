<?php meta('judul', $k['judul']);
$status = match (true) { $p && $p['selesai_pada'] !== null => 'selesai', (bool) $p => 'berjalan', $k['status'] === 'dibuka' => 'siap', $k['status'] === 'ditutup' => 'ditutup', default => 'belum' };
$nomor = array_values(array_filter(array_map(fn($m) => (int) $m['nomor'], $modul), fn($n) => $n <= 4)); ?>
<?= View::bagian('partials/kepala', ['judul' => $k['judul'], 'kembali' => ['/siswa', 'Beranda']]) ?>
<div class="isi"><div class="kolom">
  <section class="card" data-muncul>
    <h2>Sebelum mulai</h2>
    <ul class="kuis-aturan">
      <li><b><?= (int) $jumlah ?> soal</b> pilihan ganda</li>
      <li><b><?= (int) $k['durasi_menit'] ?> menit</b>, tetap berjalan walau halaman ditutup</li>
      <li>Jawaban tersimpan otomatis</li>
      <li>Hanya <b>satu kali</b> kesempatan</li>
      <li><?= $k['jenis'] === 'pretest' ? 'Tidak masuk nilai' : 'Dibandingkan dengan pretest' ?></li>
    </ul>
    <p class="mini" style="margin-bottom:0">Materi: Modul 1 sampai 4 dan materi umum jaringan</p>
  </section>
  <section class="card kuis-aksi" data-muncul>
    <?php if ($status === 'selesai'): ?>
      <span class="label-kecil">Sudah selesai</span><p class="skor-besar"><b class="mono"><?= (int) $p['skor'] ?></b><small>dari 100</small></p>
      <a class="btn btn--utama btn--penuh" href="<?= e(url('/kuis/' . $k['jenis'] . '/hasil')) ?>">Lihat hasil</a>
    <?php elseif ($status === 'berjalan'): ?>
      <span class="label-kecil">Sedang berjalan</span><p class="mini">Sisa waktumu <b class="mono"><?= (int) floor(Kuis::sisaDetik($p) / 60) ?> menit</b>. Lanjutkan sekarang.</p>
      <a class="btn btn--kuning btn--penuh" href="<?= e(url('/kuis/' . $k['jenis'] . '/kerjakan')) ?>">Lanjutkan mengerjakan</a>
    <?php elseif ($status === 'siap' && $jumlah > 0): ?>
      <span class="label-kecil">Siap dikerjakan</span>
      <form method="post" action="<?= e(url('/kuis/' . $k['jenis'] . '/mulai')) ?>" data-konfirmasi="Waktu <?= (int) $k['durasi_menit'] ?> menit langsung berjalan begitu kamu mulai. Siap?" data-ya="Mulai sekarang"><?= csrf_field() ?><button class="btn btn--kuning btn--penuh" type="submit">Mulai kuis</button></form>
    <?php elseif ($status === 'ditutup'): ?>
      <span class="label-kecil">Ditutup</span><p class="mini" style="margin:0">Belum mengerjakan? Hubungi gurumu.</p>
    <?php else: ?>
      <span class="label-kecil">Belum dibuka</span><p class="mini" style="margin:0">Menunggu dibuka gurumu.</p>
    <?php endif; ?>
  </section>
</div></div>
