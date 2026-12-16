<?php meta('judul', 'Selamat datang'); ?>
<a class="lompat" href="#isi">Langsung ke isi halaman</a>
<div class="land">
  <div class="jar"><?= jaringan() ?></div>
  <header class="land-nav">
    <a class="merek" href="<?= e(url('/')) ?>"><img src="<?= e(asset('img/logo.png')) ?>" alt=""><span><b>MIKRO-NET</b><small>TKJ SMKN 1 Sawit</small></span></a>
    <nav aria-label="Menu halaman">
      <a href="#tentang">Tentang</a>
      <a href="#guru">Daftar</a>
      <?= tombol_tema() ?>
      <a class="btn btn--kuning btn--kecil" href="<?= e(url('/masuk')) ?>">Masuk</a>
    </nav>
  </header>
  <main class="land-hero" id="isi">
    <div>
      <h1>Belajar jaringan dengan cara yang lebih <em>PRAKTIS</em>.</h1>
      <p class="lead">Media belajar untuk siswa TKJ SMK Negeri 1 Sawit.</p>
      <div class="tombol-baris">
        <a class="btn btn--kuning" href="<?= e(url('/daftar')) ?>">Daftar dengan kode kelas</a>
        <a class="btn btn--kaca" href="<?= e(url('/masuk')) ?>">Sudah punya akun</a>
        <?php if ($apk): ?><a class="btn btn--kaca" href="#aplikasi"><?= icon('phone', 18) ?> Aplikasi Android</a><?php endif; ?>
      </div>
    </div>
    <div class="logo-besar">
      <div class="lingkar"><img src="<?= e(asset('img/logo.png')) ?>" alt="Logo MIKRO-NET"></div>
    </div>
  </main>
</div>

<section class="land-bagian tentang" id="tentang" aria-labelledby="tentang-judul">
  <div class="tentang-kepala" data-muncul>
    <div>
      <h2 id="tentang-judul">Tentang</h2>
    </div>
  </div>
  <ol class="tentang-poin" data-muncul>
    <li><h3>Materi</h3><p>IP address, subnetting, topologi, MikroTik, dan nirkabel.</p></li>
    <li><h3>Praktik</h3><p>Simulasi dan tugas praktikum.</p></li>
    <li><h3>Penilaian</h3><p>Pengumpulan, nilai, dan catatan guru.</p></li>
  </ol>
</section>

<section class="land-bagian dua-peran" id="guru">
  <div data-muncul>
    <h3>Untuk siswa</h3>
    <ul>
      <li>Daftar dengan kode kelas dari gurumu.</li>
      <li>Lihat nilai dan catatan guru.</li>
    </ul>
    <a class="btn btn--kuning" href="<?= e(url('/daftar')) ?>">Daftar dengan kode kelas</a>
  </div>
  <div class="peran-guru" data-muncul>
    <div class="jar"><?= jaringan() ?></div>
    <h3>Untuk guru</h3>
    <ul>
      <li>Buat kelas dan bagikan kodenya.</li>
      <li>Nilai LKPD siswa dengan rubrik.</li>
    </ul>
    <p class="mini">Akun guru dibuat oleh admin sekolah.</p>
    <a class="btn btn--kaca" href="<?= e(url('/masuk')) ?>">Masuk sebagai guru</a>
  </div>
</section>
<?php if ($apk): ?>
<section class="land-bagian unduh-app" id="aplikasi" aria-labelledby="aplikasi-judul">
  <div class="unduh-app__kartu" data-muncul>
    <div class="jar"><?= jaringan() ?></div>
    <div class="unduh-app__isi">
      <h2 id="aplikasi-judul">Aplikasi Android</h2>
      <ul>
        <li>Baca materi offline.</li>
        <li>13 alat TKJ tanpa internet.</li>
        <li>Kirim foto bukti praktikum.</li>
        <li>Notifikasi balasan dan nilai.</li>
      </ul>
      <div class="tombol-baris">
        <a class="btn btn--kuning" href="<?= e(url('/unduh/android')) ?>" download><?= icon('down', 18) ?> Unduh APK</a>
        <span class="unduh-app__ket">Versi <?= e($apk['versi']) ?> · <?= (int) $apk['mb'] ?> MB · Android 7 ke atas</span>
      </div>
      <p class="mini">Izinkan pemasangan dari luar Play Store. Masuk dengan akun yang sama.</p>
    </div>
    <div class="unduh-app__hp" aria-hidden="true">
      <div class="hp-layar">
        <div class="hp-logo"><img src="<?= e(asset('img/logo.png')) ?>" alt=""></div>
        <b>MIKRO-NET</b>
        <span class="hp-baris"></span><span class="hp-baris hp-baris--pendek"></span>
        <span class="hp-kartu"></span><span class="hp-kartu"></span>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

