<?php meta('judul', 'Beranda'); meta('skrip', ['js/grafik-nilai.js']);
$nama = explode(' ', trim($pengguna['nama']))[0];
$adaPretest = in_array($kuis['pretest']['status'] ?? '', ['siap', 'berjalan'], true);
$baris = 6; // tinggi kartu "Belum selesai" selalu seukuran 6 baris
$tampil = array_slice($modul, 0, max(0, $baris - count($penting)));
$sisa = count($modul) - count($tampil);
$terisi = count($penting) + count($tampil); ?>
<?= View::bagian('partials/kepala', ['konteks' => $kelas ? 'Kelas ' . $kelas['nama'] : 'Siswa', 'judul' => 'Halo, ' . $nama, 'naik' => true]) ?>
<div class="isi isi--naik">
  <?= View::bagian('partials/ingat-pretest', ['pre' => $kuis['pretest'] ?? null]) ?>
  <?php if ($lanjut): $mod = $lanjut['modul']; $berikut = $lanjut['berikut']; ?>
    <section class="berikut" aria-labelledby="judul-berikut">
      <?= cincin($lanjut['selesai'], count($lanjut['langkah']), 116) ?>
      <div>
        <span class="label-kecil">Lanjutkan belajar · Modul <?= (int) $mod['nomor'] ?></span>
        <h2 id="judul-berikut"><?= e($mod['judul']) ?></h2>
        <p class="ket">Berikutnya: <?= e($berikut['judul']) ?></p>
        <?= View::bagian('partials/jejak', ['langkah' => $lanjut['langkah'], 'berikut' => $berikut['kunci']]) ?>
        <div class="tombol-baris">
          <a class="btn btn--kuning" href="<?= e(url($berikut['href'])) ?>">Lanjut ke <?= e($berikut['judul']) ?></a>
          <a class="btn btn--garis" href="<?= e(url('/modul/' . $mod['id'])) ?>">Buka Modul <?= (int) $mod['nomor'] ?></a>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <div class="kolom kolom--beranda">
    <section class="card kartu-kerja" data-muncul aria-labelledby="judul-kerja">
      <div class="judul-bagian"><h2 id="judul-kerja">Belum selesai</h2><a href="<?= e(url('/modul')) ?>"><?= $sisa > 0 ? 'Lihat ' . $sisa . ' modul lainnya' : 'Semua modul' ?></a></div>
      <?php if ($terisi): ?>
      <ul class="daftar-kerja">
        <?php foreach ($penting as $t): ?>
          <li class="tanpa-maju"><span class="ikon-kotak ikon-kotak--kuning"><?= icon('edit', 22) ?></span>
            <div><b><?= e($t['judul']) ?></b><small><?= e($t['ket']) ?></small></div>
            <a class="btn btn--kuning btn--kecil" href="<?= e(url($t['href'])) ?>"><?= e($t['aksi']) ?><span class="sr"> <?= e($t['judul']) ?></span></a></li>
        <?php endforeach; ?>
        <?php foreach ($tampil as $x): $n = count($x['langkah']); $mulai = $x['selesai'] > 0 || $x['berikut']['status'] === 'berjalan'; ?>
          <li><span class="ikon-kotak nomor-modul"><span class="sr">Modul </span><?= (int) $x['modul']['nomor'] ?></span>
            <div><b><?= e($x['modul']['judul']) ?></b><?php if ($mulai): ?><small>Berikutnya: <?= e($x['berikut']['judul']) ?></small><?php endif; ?></div>
            <div class="maju"><div class="bar" aria-hidden="true"><i style="width:<?= (int) round($x['selesai'] / $n * 100) ?>%"></i></div><small><?= (int) $x['selesai'] ?>/<?= $n ?><span class="sr"> langkah selesai</span></small></div>
            <a class="btn btn--garis btn--kecil" href="<?= e(url($x['berikut']['href'])) ?>"><?= $mulai ? 'Lanjut' : 'Mulai' ?><span class="sr"> Modul <?= (int) $x['modul']['nomor'] ?></span></a></li>
        <?php endforeach; ?>
      </ul>
      <?php else: $usai = $adaModul && !$lanjut && !$adaPretest; ?>
      <div class="beres<?= $usai ? '' : ' beres--netral' ?>">
        <svg width="260" height="110" viewBox="0 0 260 110" aria-hidden="true">
          <path class="kabel" d="M26 28L130 55L234 28M26 84L130 55L234 84"/>
          <?php foreach ([[26, 28], [234, 28], [26, 84], [234, 84]] as [$x, $y]): ?><circle class="simpul" cx="<?= $x ?>" cy="<?= $y ?>" r="15"/><?php if ($usai): ?><path class="cek" d="M<?= $x - 6 ?> <?= $y ?>l4.5 5l8 -9.5"/><?php endif; endforeach; ?>
          <circle class="halo" cx="130" cy="55" r="38"/><circle class="pusat" cx="130" cy="55" r="28"/><?php if ($usai): ?><path class="cek cek--pusat" d="M118 56l8 8l16 -18"/><?php endif; ?>
        </svg>
        <h3><?= $usai ? 'Semua tugas selesai' : ($adaModul ? 'Tidak ada tugas lain' : 'Belum ada modul yang dibuka') ?></h3>
      </div>
      <?php endif; ?>
      <?php if ($terisi <= 3): ?>
      <?php if ($terisi): ?><h3 class="label-saran">Bisa juga</h3><?php endif; ?>
      <ul class="daftar-kerja">
        <?php foreach ($saran as $t): ?>
          <li class="tanpa-maju"><span class="ikon-kotak<?= $t['warna'] !== '' ? ' ikon-kotak--' . e($t['warna']) : '' ?>"><?= icon($t['ikon'], 22) ?></span>
            <div><b><?= e($t['judul']) ?></b><small><?= e($t['ket']) ?></small></div>
            <a class="btn btn--garis btn--kecil" href="<?= e(url($t['href'])) ?>"><?= e($t['aksi']) ?><span class="sr"> <?= e($t['judul']) ?></span></a></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>

    <div>
      <section class="card" data-muncul aria-labelledby="judul-temu">
        <div class="judul-bagian"><h2 id="judul-temu">Pertemuan berikutnya</h2></div>
        <?php if ($depan): [$tgl, $bln] = explode(' ', tgl_pendek($depan['tanggal'])); ?>
        <div class="temu"><div class="tgl"><b><?= e($tgl) ?></b><small><?= e($bln) ?></small></div>
          <div><b><?= e($depan['judul']) ?></b><small><?= e(['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][(int) date('w', strtotime($depan['tanggal']))]) ?>, Modul <?= (int) $depan['nomor'] ?></small></div></div>
        <?php else: ?><p class="mini" style="margin:0">Belum ada jadwal.</p><?php endif; ?>
      </section>
      <section class="card grafik-nilai" data-muncul aria-labelledby="judul-grafik"<?php if ($grafik): ?> data-kkm="<?= (int) $kkm ?>" data-nilai="<?= e(json_encode($grafik, JSON_UNESCAPED_UNICODE)) ?>"<?php endif; ?>>
        <div class="judul-bagian"><h2 id="judul-grafik">Grafik nilai</h2>
          <?php if ($grafik): ?><div class="pilih-bulan"><button type="button" data-geser="-1" aria-label="Bulan sebelumnya"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7l7 7"/></svg></button><b aria-live="polite"><?= e(end($grafik)['nama']) ?></b><button type="button" data-geser="1" aria-label="Bulan berikutnya"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7l-7 7"/></svg></button></div><?php endif; ?>
        </div>
        <?php if ($grafik): ?>
        <div class="bidang" tabindex="0" role="group" aria-label="Grafik nilai. Pilih minggu dengan panah kiri dan kanan."></div>
        <div class="kaki-grafik"><span class="isi-nilai" aria-live="polite"></span><span class="kkm">KKM <?= (int) $kkm ?></span></div>
        <?php else: ?><div class="grafik-kosong"><?= icon('award', 30) ?><p>Belum ada nilai</p></div><?php endif; ?>
      </section>
    </div>
  </div>

  <?php if ($kuis): ?>
  <section class="card baris-kuis" id="kuis" data-muncul aria-label="Pretest dan post-test">
    <?php foreach ($kuis as $jenis => $x): ?>
      <a href="<?= e(url('/kuis/' . $jenis)) ?>">
        <span class="ikon-kotak<?= $jenis === 'pretest' ? '' : ' ikon-kotak--kuning' ?>"><?= icon('edit', 22) ?></span>
        <span><b><?= $jenis === 'pretest' ? 'Pretest' : 'Post-test' ?></b><small><?= $x['status'] === 'selesai' ? 'Skor ' . (int) $x['skor'] . ' dari 100' : Kuis::jumlahSoal($jenis) . ' soal, ' . (int) $x['kuis']['durasi_menit'] . ' menit' ?></small></span>
        <?= $x['status'] === 'belum' ? '<span class="lencana lencana--grey">Belum dibuka</span>' : lencana($x['status']) ?>
        <svg class="panah" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7l-7 7"/></svg>
      </a>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>
</div>
