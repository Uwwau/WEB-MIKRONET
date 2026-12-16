<?php meta('judul', 'Nilai'); ?>
<?= View::bagian('partials/kepala', ['judul' => 'Nilai', 'naik' => true]) ?>
<div class="isi isi--naik">
  <section class="card nl-angka" aria-label="Ringkasan nilai">
    <div><span>Rata-rata</span><p><?= $rata ?? '–' ?></p></div>
    <div><span>Tuntas</span><p><?= $jumlahModul ? $tuntas . '<small>/' . $jumlahModul . '</small>' : '–' ?></p></div>
    <?php foreach (['pretest' => 'Pretest', 'posttest' => 'Post-test'] as $jenis => $label): ?>
    <div><span><?= $label ?></span><p><?= isset($kuis[$jenis]['skor']) ? (int) $kuis[$jenis]['skor'] : '–' ?></p></div>
    <?php endforeach; ?>
  </section>
  <?php if ($baris): ?>
  <div class="nl-dua">
  <section class="card nl-t" data-per="<?= $perHalaman ?>" aria-label="Nilai modul">
    <div class="nl-isi"><table>
      <thead><tr><th scope="col">Modul</th><th scope="col">Praktik</th><th scope="col">LKPD</th><th scope="col">Simulasi</th><th scope="col">Nilai</th><th scope="col"><span>Catatan</span></th></tr></thead>
      <tbody>
      <?php foreach ($baris as $b): $alamat = '/modul/' . $b['m']['id']; ?>
        <tr<?= $b['kosong'] ? ' class="nl-nol"' : '' ?>>
          <th scope="row"><div><a href="<?= e(url($alamat)) ?>">Modul <?= (int) $b['m']['nomor'] ?></a><?php if ($b['remidi']): ?><a class="nl-rem" href="<?= e(url($alamat . '/remidi')) ?>">Remidi</a><?php elseif ($b['diperiksa']): ?><span class="nl-cek">Diperiksa</span><?php endif; ?></div></th>
          <?php foreach (['praktik', 'lkpd', 'simulasi'] as $k): $n = $b['nilai']['komponen'][$k]['nilai'] ?? null; ?><td<?= $n === null ? ' class="nl-0"' : '' ?>><?= $n ?? '–' ?></td><?php endforeach; ?>
          <td class="nl-n"><?php if ($b['nilai']['akhir'] === null): ?><span class="nl-0">–</span><?php else: ?><b class="<?= $b['nilai']['tuntas'] ? 'ok' : 'kurang' ?>"><?= (int) $b['nilai']['akhir'] ?></b><?php endif; ?></td>
          <td class="nl-c"><button type="button" class="<?= $b['catatan'] ? 'ada' : '' ?>" data-catatan="<?= (int) $b['m']['id'] ?>" aria-pressed="<?= (int) $b['m']['id'] === $pilih ? 'true' : 'false' ?>" aria-label="Catatan guru Modul <?= (int) $b['m']['nomor'] ?><?= $b['catatan'] ? '' : ', belum ada' ?>"><?= icon('chat', 19) ?></button></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>
  <dialog class="card nl-cat" open aria-labelledby="jd-catatan">
    <div class="nl-cat__atas"><h2 id="jd-catatan">Catatan guru</h2><form method="dialog"><button aria-label="Tutup"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></form></div>
    <?php foreach ($baris as $b): ?>
    <div data-isi="<?= (int) $b['m']['id'] ?>"<?= (int) $b['m']['id'] === $pilih ? '' : ' hidden' ?>>
      <p class="nl-cat__modul">Modul <?= (int) $b['m']['nomor'] ?></p>
      <?php foreach ($b['catatan'] as $label => $teks): ?><div class="nl-cat__isi"><b><?= $label ?></b><p><?= nl2br(e($teks)) ?></p></div><?php endforeach; ?>
      <?php if (!$b['catatan']): ?><p class="nl-cat__kosong">Belum ada catatan</p><?php endif; ?>
    </div>
    <?php endforeach; ?>
  </dialog>
  </div>
  <?php else: ?>
  <section class="card nl-sepi">Belum ada nilai</section>
  <?php endif; ?>
</div>
