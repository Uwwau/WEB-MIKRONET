<?php meta('judul', 'Kalkulator subnet'); meta('skrip', ['js/subnet.js']); ?>
<?= View::bagian('partials/kepala', ['judul' => 'Kalkulator IP dan subnetting']) ?>
<div class="isi"><div class="card" style="max-width:760px">
  <div class="baris2">
    <div class="field"><label for="sn-ip">Alamat IP</label><input class="input input--mono" id="sn-ip" value="192.168.10.37" inputmode="decimal" autocomplete="off" aria-describedby="sn-galat"></div>
    <div class="field"><label for="sn-cidr">Prefix (/CIDR)</label><input class="input input--mono" id="sn-cidr" value="26" inputmode="numeric" autocomplete="off" aria-describedby="sn-galat"></div>
  </div>
  <div class="cek-kode" id="sn-galat" aria-live="polite"></div>
  <div class="hasil-grid" id="sn-hasil" aria-live="polite"></div>
</div></div>
