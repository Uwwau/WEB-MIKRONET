<?php meta('judul', 'Hasil ' . $k['judul']);
$skor = (int) $p['skor'];
$pesan = $skor >= 80 ? 'Baik.' : ($skor >= 60 ? 'Cukup. Ulangi materi yang masih salah.' : 'Pelajari lagi materinya.');
if ($k['jenis'] === 'pretest') { $pesan = 'Tidak masuk nilai.'; } ?>
<?= View::bagian('partials/kepala', ['judul' => 'Hasil ' . $k['judul'], 'kembali' => ['/siswa', 'Beranda']]) ?>
<div class="isi"><div class="kolom">
  <section class="card" data-muncul>
    <span class="label-kecil">Skormu</span>
    <p class="skor-besar"><b class="mono"><?= $skor ?></b><small>dari 100 · <?= (int) $p['benar'] ?> benar dari <?= (int) $p['total'] ?> soal</small></p>
    <p><?= e($pesan) ?></p>
    <h2 style="margin-top:22px">Per modul</h2>
    <ul class="per-modul">
      <?php foreach ($p['per_modul_arr'] as $m => [$bn, $tt]): $pc = $tt ? (int) round($bn / $tt * 100) : 0; ?>
        <li><span><?= e(label_modul((int) $m)) ?></span><div class="bar" aria-hidden="true"><i style="width:<?= $pc ?>%"></i></div><b class="mono"><?= (int) $bn ?>/<?= (int) $tt ?></b><span class="sr"> benar</span></li>
      <?php endforeach; ?>
    </ul>
    <p class="hint">Kunci jawaban dibahas di kelas.</p>
  </section>
  <div>
    <section class="card" data-muncul>
      <h2>Kemajuanmu</h2>
      <dl class="kuis-meta kuis-meta--besar">
        <div><dt>Pretest</dt><dd class="mono"><?= $pre !== null ? (int) $pre : '–' ?></dd></div>
        <div><dt>Post-test</dt><dd class="mono"><?= $post !== null ? (int) $post : '–' ?></dd></div>
      </dl>
      <?php if ($g !== null): ?><p class="mini" style="margin:12px 0 0">Peningkatanmu: <b><?= e(Kuis::kategoriNgain($g)) ?></b> <span class="mono">(N-gain <?= number_format($g, 2, ',', '') ?>)</span></p>
      <?php elseif ($pre !== null && $post !== null): ?><p class="mini" style="margin:12px 0 0">Tidak dihitung karena pretest sudah 100.</p>
      <?php else: ?><p class="mini" style="margin:12px 0 0">Muncul setelah pretest dan post-test selesai.</p><?php endif; ?>
    </section>
    <a class="btn btn--utama btn--penuh" href="<?= e(url('/siswa')) ?>">Kembali ke beranda</a>
  </div>
</div></div>
