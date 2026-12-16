<?php meta('judul', 'Alat bantu'); ?>
<?= View::bagian('partials/kepala', ['judul' => 'Alat bantu']) ?>
<div class="isi"><div class="card segera-hadir">
  <div class="segera-ikon"><?= icon('wrench', 34) ?></div>
  <h2>Segera hadir</h2>
  <a class="btn btn--utama" href="<?= e(url('/modul')) ?>">Ke daftar modul</a>
</div></div>
