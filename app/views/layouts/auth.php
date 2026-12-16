<!doctype html>
<html lang="id">
<head><?= View::bagian('partials/head') ?><title><?= e(meta('judul') ?? 'Masuk') ?> · MIKRO-NET</title></head>
<body>
<div class="auth">
  <aside class="auth-kiri">
    <div class="jar"><?= jaringan() ?></div>
    <a class="merek" href="<?= e(url('/')) ?>"><img src="<?= e(asset('img/logo.png')) ?>" alt=""><span><b>MIKRO-NET</b><small>TKJ SMK Negeri 1 Sawit</small></span></a>
    <h1>Media Interaktif dan Rancang Operasi Jaringan</h1>
  </aside>
  <main class="auth-kanan">
    <div class="atas">
      <a class="auth-mobile-merek" href="<?= e(url('/')) ?>"><img src="<?= e(asset('img/logo.png')) ?>" alt=""><b>MIKRO-NET</b></a>
      <?= tombol_tema() ?>
    </div>
    <div class="auth-form">
      <?= View::bagian('partials/flash') ?>
      <?= $isi ?>
    </div>
  </main>
</div>
<?= View::bagian('partials/kaki') ?>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
