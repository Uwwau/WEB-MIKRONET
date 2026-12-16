<?php meta('judul', 'Diskusi');
$guru = Diskusi::guru($u);
$qs = function (array $ubah) use ($f): string {
    $x = array_filter(array_merge($f, $ubah), fn($v) => $v !== null && $v !== '');
    return '/diskusi' . ($x ? '?' . http_build_query($x) : '');
};
$sebutan = $guru ? 'Tulis pengumuman' : 'Tulis pertanyaan';
$bukaForm = $tulis || $lama;
$modulPilih = $lama['modul'] ?? (ctype_digit((string) ($f['modul'] ?? '')) ? $f['modul'] : '');
$ruangPilih = $lama['ruang'] ?? (isset($f['ruang']) && isset($ruang[$f['ruang']]) ? $f['ruang'] : 'umum');
$jmlHal = (int) ceil($hasil['total'] / Diskusi::PER_HALAMAN); ?>
<?= View::bagian('partials/kepala', ['judul' => 'Diskusi', 'naik' => true]) ?>
<div class="isi isi--naik">
  <details class="card tulis-diskusi" id="tulis" <?= $bukaForm ? 'open' : '' ?>>
    <summary><span class="ikon-kotak ikon-kotak--kuning" aria-hidden="true"><?= icon('chat', 22) ?></span><span><b><?= $sebutan ?></b></span><span class="btn btn--kuning btn--kecil" aria-hidden="true">Tulis</span></summary>
    <form method="post" action="<?= e(url('/diskusi')) ?>" class="form-diskusi"><?= csrf_field() ?>
      <div class="field"><label for="judul">Judul</label><input class="input" id="judul" name="judul" maxlength="160" required minlength="5" value="<?= e($lama['judul'] ?? '') ?>" placeholder="Contoh: <?= $guru ? 'Kumpulkan praktikum Modul 5 hari Jumat' : 'Kenapa PC tidak mendapat IP dari DHCP?' ?>"></div>
      <div class="field"><label for="isi-tanya"><?= $guru ? 'Isi' : 'Penjelasan' ?></label><textarea class="input" id="isi-tanya" name="isi" maxlength="3000" required minlength="5" rows="4" placeholder="<?= $guru ? '' : 'Apa yang sudah dicoba? Sertakan IP atau pesan error.' ?>"><?= e($lama['isi'] ?? '') ?></textarea></div>
      <div class="baris2">
        <fieldset class="field pilih-ruang"><legend class="label">Siapa yang bisa melihat</legend>
          <?php foreach ($ruang as $k => $label): ?><label class="pil"><input type="radio" name="ruang" value="<?= e((string) $k) ?>" <?= (string) $ruangPilih === (string) $k ? 'checked' : '' ?>><span><?= e($label) ?></span></label><?php endforeach; ?>
        </fieldset>
        <div class="field"><label for="modul-d">Tentang</label><select class="input" id="modul-d" name="modul"><option value="">Umum (bukan modul tertentu)</option><?php foreach ($modul as $x): ?><option value="<?= (int) $x['id'] ?>" <?= (string) $modulPilih === (string) $x['id'] ? 'selected' : '' ?>>Modul <?= (int) $x['nomor'] ?> · <?= e($x['judul']) ?></option><?php endforeach; ?></select></div>
      </div>
      <p class="mini" style="margin:0 0 12px">Jangan membagikan password atau data pribadi.</p>
      <button class="btn btn--utama" type="submit"><?= $guru ? 'Kirim pengumuman' : 'Kirim pertanyaan' ?></button>
    </form>
  </details>

  <div class="dk-saring">
    <nav class="tab tab--atas" aria-label="Status">
      <?php foreach (['' => 'Semua', 'belum' => 'Belum dijawab', 'selesai' => 'Selesai', 'saya' => $guru ? 'Tulisanku' : 'Pertanyaanku'] as $k => $v): ?><a href="<?= e(url($qs(['status' => $k]))) ?>" <?= ($f['status'] ?? '') === $k ? 'aria-current="page"' : '' ?>><?= e($v) ?></a><?php endforeach; ?>
    </nav>
    <form class="dk-saring-kanan" method="get" action="<?= e(url('/diskusi')) ?>">
      <?php if (isset($f['status'])): ?><input type="hidden" name="status" value="<?= e($f['status']) ?>"><?php endif; ?>
      <select class="input" name="ruang" aria-label="Ruang" onchange="this.form.submit()"><option value="">Semua ruang</option><?php foreach ($ruang as $k => $label): ?><option value="<?= e((string) $k) ?>" <?= ($f['ruang'] ?? '') === (string) $k ? 'selected' : '' ?>><?= e($k === 'umum' ? 'Lintas kelas' : ($guru ? $label : 'Kelasku')) ?></option><?php endforeach; ?></select>
      <select class="input" name="modul" aria-label="Modul" onchange="this.form.submit()"><option value="">Semua modul</option><option value="umum" <?= ($f['modul'] ?? '') === 'umum' ? 'selected' : '' ?>>Umum</option><?php foreach ($modul as $x): ?><option value="<?= (int) $x['id'] ?>" <?= ($f['modul'] ?? '') === (string) $x['id'] ? 'selected' : '' ?>>Modul <?= (int) $x['nomor'] ?></option><?php endforeach; ?></select>
      <input class="input" name="q" type="search" maxlength="60" value="<?= e($f['q'] ?? '') ?>" placeholder="Cari" aria-label="Cari diskusi">
    </form>
  </div>

  <?php if (!$hasil['baris']): ?>
    <section class="card kosong-besar">
      <span class="ikon-kotak ikon-kotak--navy"><?= icon('chat', 28) ?></span>
      <h2><?= $f ? 'Tidak ada diskusi yang cocok' : 'Belum ada diskusi' ?></h2>
      <?php if ($f): ?><a class="btn btn--garis" href="<?= e(url('/diskusi')) ?>">Lihat semua</a><?php else: ?><a class="btn btn--kuning" href="<?= e(url('/diskusi?tulis=1#tulis')) ?>"><?= $sebutan ?></a><?php endif; ?>
    </section>
  <?php else: $label = ['umum' => ['toa', 'Pengumuman'], 'belum' => ['tanya', 'Belum dijawab'], 'teman' => ['chat', 'Dibalas teman'], 'guru' => ['chat', 'Dijawab guru'], 'selesai' => ['check', 'Selesai']]; ?>
    <ul class="dk-daftar">
      <?php foreach ($hasil['baris'] as $t): $s = Diskusi::status($t); $c = $cuplikan[(int) $t['id']] ?? null; $cGuru = $c && in_array($c['penulis_peran'], ['guru', 'admin'], true); ?>
        <li class="card dk-item dk-item--<?= $s ?>">
          <div class="dk-status"><?= icon($label[$s][0], 22) ?><b><?= $label[$s][1] ?></b></div>
          <div class="dk-isi">
            <div class="dk-tanya"><span class="avatar dk-av--<?= $s === 'umum' ? 'guru' : 'tanya' ?>" aria-hidden="true"><?= e(inisial($t['penulis_nama'])) ?></span><div>
              <h2><a href="<?= e(url('/diskusi/' . $t['id'])) ?>"><?= e($t['judul']) ?></a></h2>
              <p class="mini"><b><?= e($t['penulis_nama']) ?></b><?= $s === 'umum' ? '' : ' bertanya' ?><?= (int) $t['disematkan'] ? ' · Disematkan' : '' ?> · <?= e(waktu_lalu((string) $t['dibuat_pada'])) ?> · <?= $t['modul_id'] ? 'Modul ' . (int) $t['modul_nomor'] : 'Umum' ?> · <?= $t['kelas_id'] === null ? 'Semua kelas' : e($t['kelas_nama']) ?></p></div></div>
            <?php if ($c && $s !== 'umum'): ?><div class="dk-cuplik"><span class="avatar dk-av--<?= $cGuru ? 'guru' : 'teman' ?>" aria-hidden="true"><?= e(inisial($c['penulis_nama'])) ?></span><p><b><?= e($c['penulis_nama']) ?></b><?= $cGuru ? '<span class="dk-tanda dk-tanda--guru">Guru</span>' : '' ?> <span><?= e(mb_strimwidth(preg_replace('/\s+/', ' ', (string) $c['isi']), 0, 160, '…')) ?></span></p></div><?php endif; ?>
          </div>
          <div class="dk-angka">
            <span title="Balasan"><?= icon('chat', 16) ?><?= (int) $t['jumlah_balasan'] ?><span class="sr"> balasan</span></span>
            <?php if ($s !== 'umum'): ?><span title="Juga ingin tahu"><?= icon('users', 16) ?><?= (int) $t['jumlah_ikut'] ?><span class="sr"> siswa juga ingin tahu</span></span><?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php if ($jmlHal > 1): ?><nav class="halaman" aria-label="Halaman">
      <?php if ($hal > 1): ?><a class="btn btn--garis btn--kecil" href="<?= e(url($qs(['hal' => (string) ($hal - 1)]))) ?>">Sebelumnya</a><?php endif; ?>
      <span class="mini">Halaman <?= $hal ?> dari <?= $jmlHal ?></span>
      <?php if ($hal < $jmlHal): ?><a class="btn btn--garis btn--kecil" href="<?= e(url($qs(['hal' => (string) ($hal + 1)]))) ?>">Berikutnya</a><?php endif; ?>
    </nav><?php endif; ?>
  <?php endif; ?>
</div>
