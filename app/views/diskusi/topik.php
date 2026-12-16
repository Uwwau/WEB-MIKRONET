<?php meta('judul', $t['judul']);
$status = Diskusi::status($t);
$umum = $status === 'umum';
$bolehTandai = $pemilik || $moderator;
$peran = fn(array $b): string => in_array($b['penulis_peran'], ['guru', 'admin'], true) ? 'guru' : ((int) $b['penulis_id'] === (int) $t['penulis_id'] ? 'tanya' : 'teman');
$tanda = ['guru' => '<span class="dk-tanda dk-tanda--guru">Guru</span>', 'tanya' => '<span class="dk-tanda dk-tanda--tanya">Penanya</span>', 'teman' => ''];
$adaTerpilih = (bool) array_filter($balasan, fn($b) => (int) $b['terpilih']);
$kirim = fn(string $ke, string $isi, string $kelas = '', string $atribut = ''): string => '<form method="post" action="' . e(url($ke)) . '"' . $atribut . '>' . csrf_field() . '<button type="submit" class="' . $kelas . '">' . $isi . '</button></form>';
$menu = fn(array $isi): string => $isi ? '<details class="dk-menu"><summary aria-label="Pilihan lain">' . icon('titik', 20) . '</summary><div>' . implode('', $isi) . '</div></details>' : '';
$menuTopik = [];
if ($bolehTandai && (!$umum || (int) $t['selesai'])) {
    $menuTopik[] = $kirim('/diskusi/' . $t['id'] . '/selesai', (int) $t['selesai'] ? 'Buka lagi' : 'Tandai selesai');
}
if ($moderator) {
    $menuTopik[] = $kirim('/diskusi/' . $t['id'] . '/sematkan', (int) $t['disematkan'] ? 'Lepas sematan' : 'Sematkan');
}
if ($bolehTandai) {
    $menuTopik[] = $kirim('/diskusi/' . $t['id'] . '/hapus', 'Hapus', 'bahaya', ' data-konfirmasi="Hapus ' . ($umum ? 'pengumuman' : 'pertanyaan') . ' ini beserta semua balasannya?" data-ya="Hapus"');
}
$labelStatus = ['belum' => ['bahaya', 'Belum dijawab'], 'teman' => ['grey', 'Dibalas teman'], 'guru' => ['blue', 'Dijawab guru'], 'selesai' => ['ok', 'Selesai']][$status] ?? null;
$jumlah = count($balasan);
$kelompok = $adaTerpilih ? [array_slice($balasan, 0, 1), array_slice($balasan, 1)] : [$balasan]; ?>
<?= View::bagian('partials/kepala', ['judul' => '', 'naik' => true, 'kembali' => ['/diskusi' . ($t['modul_id'] ? '?modul=' . (int) $t['modul_id'] : ''), 'Semua diskusi']]) ?>
<div class="isi isi--naik isi--diskusi">
  <article class="card dk-soal<?= $umum ? ' dk-soal--umum' : '' ?>">
    <div class="dk-soal-atas">
      <span class="dk-cap dk-cap--<?= $umum ? 'guru' : 'tanya' ?>"><?= $umum ? 'Pengumuman' : 'Pertanyaan' ?></span>
      <span class="mini"><?php if ($t['modul_id']): ?><a href="<?= e(url(($u['peran'] === 'siswa' ? '/modul/' : '/kelola/modul/') . $t['modul_id'])) ?>" title="<?= e($t['modul_judul']) ?>">Modul <?= (int) $t['modul_nomor'] ?></a><?php else: ?>Umum<?php endif; ?> · <?= $t['kelas_id'] === null ? 'Semua kelas' : e($t['kelas_nama']) ?></span>
      <?php if ($labelStatus): ?><span class="lencana lencana--<?= $labelStatus[0] ?>"><?= $labelStatus[1] ?></span><?php endif; ?>
      <?php if ((int) $t['disematkan']): ?><span class="dk-sematan"><?= icon('pin', 16) ?>Disematkan</span><?php endif; ?>
      <?= $menu($menuTopik) ?>
    </div>
    <h1><?= e($t['judul']) ?></h1>
    <div class="dk-orang"><span class="avatar dk-av--<?= $umum ? 'guru' : 'tanya' ?>" aria-hidden="true"><?= e(inisial($t['penulis_nama'])) ?></span><div><b><?= e($t['penulis_nama']) ?></b><?= $umum ? $tanda['guru'] : '' ?><small><?= e(waktu_lalu((string) $t['dibuat_pada'])) ?></small></div></div>
    <div class="dk-soal-isi"><?= nl2br(e($t['isi'])) ?></div>
    <?php if ($pemilik): ?><?php if ((int) $t['jumlah_ikut']): ?><p class="dk-ikut"><?= icon('users', 16) ?><?= (int) $t['jumlah_ikut'] ?> teman juga ingin tahu</p><?php endif; ?>
    <?php elseif (!$umum || (int) $t['saya_ikut']): ?><form class="dk-ikut" method="post" action="<?= e(url('/diskusi/' . $t['id'] . '/ikut')) ?>"><?= csrf_field() ?><button class="btn btn--kecil <?= (int) $t['saya_ikut'] ? 'btn--utama' : 'btn--garis' ?>" type="submit" aria-pressed="<?= (int) $t['saya_ikut'] ? 'true' : 'false' ?>"><?= icon('users', 16) ?> Saya juga ingin tahu<?= (int) $t['jumlah_ikut'] ? ' · ' . (int) $t['jumlah_ikut'] : '' ?></button></form><?php endif; ?>
  </article>

  <?php if (!$jumlah): ?><div class="dk-sepi"><?= icon('chat', 26) ?><b><?= $umum ? 'Belum ada balasan' : 'Belum ada jawaban' ?></b></div><?php endif; ?>
  <?php foreach ($kelompok as $no => $isiKelompok): if (!$isiKelompok) { continue; } ?>
    <?php if ($no || !$adaTerpilih): ?><h2 class="dk-jumlah"><?= count($isiKelompok) ?> balasan<?= $no ? ' lain' : '' ?></h2><?php endif; ?>
    <ol class="dk-utas">
      <?php foreach ($isiKelompok as $b):
          $p = $peran($b);
          $milik = (int) $b['penulis_id'] === (int) $u['id'];
          $pilih = (int) $b['terpilih'] === 1;
          $bisaPilih = $bolehTandai && !$umum && (int) $b['penulis_id'] !== (int) $t['penulis_id'];
          $alamat = '/diskusi/balasan/' . $b['id'];
          $menuBalasan = [];
          if ($bolehTandai && $pilih) {
              $menuBalasan[] = $kirim($alamat . '/pilih', 'Lepas tanda jawaban');
          } elseif ($bisaPilih && $adaTerpilih) {
              $menuBalasan[] = $kirim($alamat . '/pilih', 'Jadikan jawaban');
          }
          if ($milik || $moderator) {
              $menuBalasan[] = $kirim($alamat . '/hapus', 'Hapus', 'bahaya', ' data-konfirmasi="Hapus balasan ini?" data-ya="Hapus"');
          }
          $drafSini = $draf && (int) $draf['ke'] === (int) $b['id']; ?>
        <li id="b<?= (int) $b['id'] ?>" class="dk-jwb dk-jwb--<?= $p ?><?= $pilih ? ' dk-jwb--pilih' : '' ?>">
          <span class="avatar dk-av--<?= $p ?>" aria-hidden="true"><?= e(inisial($b['penulis_nama'])) ?></span>
          <div class="card dk-kotak">
            <?php if ($pilih): ?><div class="dk-pita"><?= icon('check', 16) ?>Jawaban terpilih</div><?php endif; ?>
            <div class="dk-jwb-atas"><b><?= e($b['penulis_nama']) ?></b><?= $tanda[$p] ?><small><?= $p !== 'guru' && $t['kelas_id'] === null && $b['kelas_nama'] ? e($b['kelas_nama']) . ' · ' : '' ?><?= e(waktu_lalu((string) $b['dibuat_pada'])) ?></small></div>
            <?= $menu($menuBalasan) ?>
            <?php if ($b['balas_ke']): ?><a class="dk-ke" href="#b<?= (int) $b['balas_ke'] ?>"><?= icon('balas', 14) ?>Membalas <?= e($b['balas_nama']) ?></a><?php endif; ?>
            <div class="dk-jwb-isi"><?= nl2br(e($b['isi'])) ?></div>
            <div class="dk-aksi">
              <button type="button" class="dk-tombol" data-balas="balas-<?= (int) $b['id'] ?>" aria-expanded="<?= $drafSini ? 'true' : 'false' ?>" aria-controls="balas-<?= (int) $b['id'] ?>"><?= icon('balas', 16) ?>Balas<span class="sr"> <?= e($b['penulis_nama']) ?></span></button>
              <?php if ($bisaPilih && !$adaTerpilih): ?><?= $kirim($alamat . '/pilih', icon('check', 16) . 'Tandai jawaban', 'dk-tombol dk-tombol--ok') ?><?php endif; ?>
            </div>
            <form class="dk-balas-sini" id="balas-<?= (int) $b['id'] ?>" method="post" action="<?= e(url('/diskusi/' . $t['id'] . '/balas')) ?>"<?= $drafSini ? '' : ' hidden' ?>><?= csrf_field() ?><input type="hidden" name="balas_ke" value="<?= (int) $b['id'] ?>"><textarea class="input" name="isi" maxlength="3000" rows="1" required aria-label="Balas <?= e($b['penulis_nama']) ?>" placeholder="Balas <?= e($b['penulis_nama']) ?>"><?= $drafSini ? e($draf['isi']) : '' ?></textarea><button class="btn btn--utama btn--kecil" type="submit">Kirim</button></form>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  <?php endforeach; ?>

  <?php $ajakan = $umum || $pemilik || $jumlah ? 'Tulis balasan' : (Diskusi::guru($u) ? 'Tulis jawaban' : 'Bantu jawab'); ?>
  <form class="card dk-balas" id="balas" method="post" action="<?= e(url('/diskusi/' . $t['id'] . '/balas')) ?>"><?= csrf_field() ?>
    <span class="avatar dk-av--teman" aria-hidden="true"><?= e(inisial($u['nama'])) ?></span>
    <textarea class="input" name="isi" maxlength="3000" rows="1" required aria-label="<?= $ajakan ?>" placeholder="<?= $ajakan ?>"><?= $draf && !$draf['ke'] ? e($draf['isi']) : '' ?></textarea>
    <button class="btn btn--utama" type="submit">Kirim</button>
  </form>
</div>
