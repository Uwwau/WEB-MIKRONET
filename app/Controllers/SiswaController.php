<?php
// Semua halaman siswa: beranda, daftar modul, isi modul (materi, simulasi, praktikum, pengumpulan), nilai, alat bantu.
final class SiswaController extends Kontroler
{
    public function beranda(array $p): void
    {
        $u = Auth::pengguna();
        $uid = (int) $u['id'];
        $kelas = Kelas::dariSiswa($uid);
        $semua = Modul::semua();

        $aturan = Nilai::aturan($kelas);
        $lanjut = null;
        $modul = $remidi = $tuntas = [];
        $pengayaan = null;
        foreach ($semua as $m) {
            if ($m['status'] !== 'terbit') {
                continue;
            }
            $langkah = Modul::langkah($m, $uid);
            $selesai = count(array_filter($langkah, fn($l) => $l['status'] === 'selesai'));
            $berikut = array_values(array_filter($langkah, fn($l) => in_array($l['status'], ['belum', 'berjalan'], true)))[0] ?? null;
            if ($berikut) {
                $x = ['modul' => $m, 'langkah' => $langkah, 'selesai' => $selesai, 'berikut' => $berikut];
                // Modul pertama yang belum selesai tampil besar di atas; sisanya di daftar.
                if ($lanjut) {
                    $modul[] = $x;
                } else {
                    $lanjut = $x;
                }
            }
            $n = Nilai::modul($m, $uid, $aturan);
            if ($n['status'] === 'remidi' && $n['adaRemidi'] && !($n['remidi'] && $n['remidi']['status'] === 'dikumpulkan')) {
                $remidi[] = ['judul' => 'Remidi Modul ' . $m['nomor'], 'ket' => 'Nilai modul ' . $n['awal'] . ', KKM ' . $n['kkm'], 'href' => '/modul/' . $m['id'] . '/remidi', 'aksi' => $n['remidi'] ? 'Lanjut' : 'Mulai'];
            }
            if ($n['tuntas']) {
                $tuntas[] = ['m' => $m, 'nilai' => $n['akhir']];
                if (!$pengayaan && $n['adaPengayaan'] && !($n['pengayaan'] && $n['pengayaan']['status'] === 'dikumpulkan')) {
                    $pengayaan = $m;
                }
            }
        }
        $kuis = Kuis::ringkasanSiswa($uid);
        // Pretest sudah punya pengingat sendiri di atas halaman.
        $penting = [];
        $post = $kuis['posttest'] ?? null;
        if ($post && in_array($post['status'], ['siap', 'berjalan'], true)) {
            $jalan = $post['status'] === 'berjalan';
            $penting[] = ['judul' => $post['kuis']['judul'], 'ket' => $jalan ? 'Waktu berjalan' : (int) $post['kuis']['durasi_menit'] . ' menit', 'href' => '/kuis/posttest', 'aksi' => $jalan ? 'Lanjut' : 'Mulai'];
        }
        $penting = array_merge($penting, $remidi);

        // Pilihan saat daftar tugas (hampir) kosong.
        $saran = [];
        if ($tuntas) {
            usort($tuntas, fn($a, $b) => $a['nilai'] <=> $b['nilai']);
            $t = $tuntas[0];
            $saran[] = ['ikon' => 'grid', 'warna' => '', 'judul' => 'Ulangi Modul ' . $t['m']['nomor'], 'ket' => 'Nilai terendahmu, ' . $t['nilai'], 'href' => '/modul/' . $t['m']['id'], 'aksi' => 'Buka'];
        }
        if ($pengayaan) {
            $saran[] = ['ikon' => 'award', 'warna' => 'kuning', 'judul' => 'Pengayaan Modul ' . $pengayaan['nomor'], 'ket' => 'Soal tambahan', 'href' => '/modul/' . $pengayaan['id'] . '/pengayaan', 'aksi' => 'Buka'];
        }
        $saran[] = ['ikon' => 'chat', 'warna' => 'hijau', 'judul' => 'Diskusi kelas', 'ket' => 'Tanya atau bantu jawab', 'href' => '/diskusi', 'aksi' => 'Buka'];

        $depan = null;
        foreach ($semua as $m) {
            if ($m['tanggal'] && $m['tanggal'] >= date('Y-m-d')) {
                $depan = $m;
                break;
            }
        }
        $this->tampil('siswa/beranda', [
            'kelas' => $kelas, 'adaModul' => (bool) array_filter($semua, fn($m) => $m['status'] === 'terbit'), 'lanjut' => $lanjut, 'penting' => $penting, 'modul' => $modul,
            'saran' => $saran, 'depan' => $depan, 'kuis' => $kuis, 'grafik' => Nilai::perBulan($uid), 'kkm' => $aturan['kkm'],
        ]);
    }

    public function daftarModul(array $p): void
    {
        $uid = Auth::id();
        $baris = [];
        foreach (Modul::semua() as $m) {
            $persen = null;
            if ($m['status'] === 'terbit') {
                $persen = Modul::persen(Modul::langkah($m, $uid));
            }
            $baris[] = ['m' => $m, 'persen' => $persen];
        }
        $this->tampil('siswa/modul', ['baris' => $baris]);
    }

    public function detailModul(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $langkah = Modul::langkah($m, Auth::id());
        $defDiag = Diagnostik::definisi((int) $m['nomor']);
        $diag = $defDiag ? ['jumlah' => count($defDiag['pg']), 'hasil' => Diagnostik::ambil((int) $m['id'], Auth::id())] : null;
        $this->tampil('siswa/modul-detail', ['m' => $m, 'langkah' => $langkah, 'diag' => $diag, 'pre' => Kuis::ringkasanSiswa(Auth::id())['pretest'] ?? null, 'persen' => Modul::persen($langkah), 'tujuan' => Modul::tujuanDaftar($m),
            'nilai' => Nilai::modul($m, Auth::id(), Nilai::aturanSiswa(Auth::id())), 'jumlahDiskusi' => Diskusi::jumlahModul(Auth::pengguna(), (int) $m['id'])]);
    }

    // ---------- Materi ----------
    public function materi(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $b = Modul::berkasMateri($m);
        $langkah = Modul::langkah($m, Auth::id());
        $this->tampil('siswa/materi', ['m' => $m, 'langkah' => $langkah, 'berikut' => Modul::berikut($langkah, 'materi'), 'ada' => $b['jalan'] !== '', 'contoh' => $b['contoh'], 'p' => Modul::progres((int) $m['id'], Auth::id()), 'video' => Modul::video($m), 'bacaan' => Modul::dokumen($m, 'bacaan')]);
    }

    public function materiPdf(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $b = Modul::berkasMateri($m);
        if ($b['jalan'] === '') {
            Respon::galat(404, 'Materi belum diunggah.');
        }
        Respon::berkas($b['jalan'], 'materi-' . $m['nomor'] . '.pdf', 'application/pdf');
    }

    /** Bahan bacaan PDF untuk siswa (bukan modul ajar guru). */
    public function bacaan(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $d = Modul::dokumen($m, 'bacaan');
        if ($d['jalan'] === '') {
            Respon::galat(404, 'Bahan bacaan untuk modul ini belum tersedia.');
        }
        Respon::berkas($d['jalan'], 'Bahan-Bacaan-Pertemuan-' . $m['nomor'] . '.pdf', 'application/pdf', isset($_GET['unduh']));
    }

    public function materiProgres(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $j = input_json();
        $total = max(0, min(2000, (int) ($j['total'] ?? 0)));
        $hal = max(0, min($total, (int) ($j['halaman'] ?? 0)));
        $lama = Modul::progres((int) $m['id'], Auth::id());
        if (!empty($j['tuntas'])) {
            // Cadangan bila penampil PDF tidak bisa dimuat: tandai selesai tanpa hitung halaman.
            $total = max((int) $lama['total_halaman'], 1);
            $hal = $total;
        }
        // Materi yang sudah selesai dibaca tetap selesai walau guru mengganti PDF dengan yang lebih panjang.
        if ((int) $lama['total_halaman'] > 0 && (int) $lama['halaman_terakhir'] >= (int) $lama['total_halaman']) {
            $hal = $total = max($total, (int) $lama['total_halaman']);
        }
        // Kemajuan hanya maju, tidak mundur (halaman terjauh yang pernah dibaca).
        Modul::catat((int) $m['id'], Auth::id(), ['halaman_terakhir' => max($hal, (int) $lama['halaman_terakhir']), 'total_halaman' => $total]);
        Respon::json(['ok' => true]);
    }

    // ---------- Simulasi ----------
    public function simulasi(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $this->langkahBuka($m, 'simulasi');
        $langkah = Modul::langkah($m, Auth::id());
        $folder = (string) $m['game_folder'];
        $ada = $folder !== '' && preg_match('/^[a-z0-9_-]+$/i', $folder) && is_file(ROOT . '/public/games/' . $folder . '/index.html');
        $this->tampil('siswa/simulasi', ['m' => $m, 'langkah' => $langkah, 'berikut' => Modul::berikut($langkah, 'simulasi'), 'folder' => $ada ? $folder : '', 'p' => Modul::progres((int) $m['id'], Auth::id())]);
    }

    public function simulasiHasil(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $this->langkahBuka($m, 'simulasi', true);
        $j = input_json();
        $uid = Auth::id();
        if (!empty($j['selesai']) && !isset($j['skor'])) {
            Modul::catat((int) $m['id'], $uid, ['simulasi_selesai' => 1]);
            Respon::json(['ok' => true]);
        }
        $skor = (int) ($j['skor'] ?? -1);
        $maks = (int) ($j['skorMaks'] ?? 0);
        if ($maks < 1 || $maks > 100000 || $skor < 0 || $skor > $maks) {
            Respon::json(['ok' => false, 'pesan' => 'Skor tidak valid.'], 422);
        }
        $lama = Modul::progres((int) $m['id'], $uid);
        // Simpan skor terbaik.
        $lebihBaik = $lama['game_skor'] === null || $lama['game_skor_maks'] === null
            || ($skor / $maks) > ((int) $lama['game_skor'] / max(1, (int) $lama['game_skor_maks']));
        $kolom = ['simulasi_selesai' => 1];
        if ($lebihBaik) {
            $kolom += ['game_skor' => $skor, 'game_skor_maks' => $maks];
        }
        Modul::catat((int) $m['id'], $uid, $kolom);
        Respon::json(['ok' => true]);
    }

    /** Simpan progres game (teks JSON dari window.name game) supaya siswa bisa melanjutkan, bukan mengulang. */
    public function simulasiProgres(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $this->langkahBuka($m, 'simulasi', true);
        $data = input_json()['data'] ?? null;
        if ($data === '' || $data === null) {
            Modul::catat((int) $m['id'], Auth::id(), ['game_data' => null]);
            Respon::json(['ok' => true]);
        }
        if (!is_string($data) || strlen($data) > 60000 || !is_array(json_decode($data, true))) {
            Respon::json(['ok' => false, 'pesan' => 'Data progres tidak valid.'], 422);
        }
        Modul::catat((int) $m['id'], Auth::id(), ['game_data' => $data]);
        Respon::json(['ok' => true]);
    }

    // ---------- Praktikum ----------
    public function praktikum(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $this->langkahBuka($m, 'praktikum');
        $def = Modul::praktikum((int) $m['nomor']);
        if (!$def) {
            flash('info', 'Panduan praktikum untuk modul ini belum tersedia.');
            Respon::alihkan('/modul/' . $m['id']);
        }
        $langkah = Modul::langkah($m, Auth::id());
        $this->tampil('siswa/praktikum', [
            'm' => $m, 'def' => $def, 'langkah' => $langkah, 'berikut' => Modul::berikut($langkah, 'praktikum'),
            'p' => Modul::progres((int) $m['id'], Auth::id()), 'total' => Modul::jumlahLangkahPraktikum($def),
        ]);
    }

    /** Catat kemajuan praktikum: langkah terjauh yang dibuka (hanya maju) dan penanda selesai (hanya bila sudah sampai langkah terakhir). */
    public function praktikumProgres(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $this->langkahBuka($m, 'praktikum', true);
        $def = Modul::praktikum((int) $m['nomor']);
        if (!$def) {
            Respon::json(['ok' => false, 'pesan' => 'Panduan belum tersedia.'], 404);
        }
        $total = Modul::jumlahLangkahPraktikum($def);
        $j = input_json();
        $lama = Modul::progres((int) $m['id'], Auth::id());
        $maju = max(0, min($total, (int) ($j['langkah'] ?? 0)));
        $maju = max($maju, (int) $lama['praktikum_langkah']);
        $kolom = ['praktikum_langkah' => $maju];
        if (!empty($j['selesai'])) {
            if ($maju < $total) {
                Respon::json(['ok' => false, 'pesan' => 'Baca dulu sampai langkah terakhir.'], 422);
            }
            $kolom['praktikum_selesai'] = 1;
        }
        Modul::catat((int) $m['id'], Auth::id(), $kolom);
        Respon::json(['ok' => true, 'langkah' => $maju, 'selesai' => !empty($kolom['praktikum_selesai']) || (int) $lama['praktikum_selesai'] === 1]);
    }

    // ---------- Refleksi ----------
    public function refleksi(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $this->langkahBuka($m, 'refleksi');
        $lama = $_SESSION['lama'] ?? [];
        hapus_lama();
        $prog = Modul::progres((int) $m['id'], Auth::id());
        $this->tampil('siswa/refleksi', [
            'm' => $m, 'langkah' => Modul::langkah($m, Auth::id()), 'tujuan' => Modul::tujuanDaftar($m), 'khusus' => Modul::refleksiKhusus((int) $m['nomor']),
            'jawab' => is_array($lama) && $lama ? $lama : (Modul::refleksi($prog) ?? []), 'sudah' => Modul::refleksi($prog) !== null,
        ]);
    }

    public function simpanRefleksi(array $p): void
    {
        $m = $this->modulTerbuka($p);
        $this->langkahBuka($m, 'refleksi');
        $tujuan = Modul::tujuanDaftar($m);
        $paham = (int) ($_POST['paham'] ?? 0);
        $bisa = [];
        foreach ((array) ($_POST['bisa'] ?? []) as $i) {
            if (is_numeric($i) && isset($tujuan[(int) $i])) {
                $bisa[] = (int) $i;
            }
        }
        $d = [
            'paham' => $paham, 'bisa' => array_values(array_unique($bisa)),
            'penting' => $this->teks('penting', 2000), 'bingung' => $this->teks('bingung', 2000), 'tanya' => $this->teks('tanya', 1000),
        ];
        $khusus = Modul::refleksiKhusus((int) $m['nomor']);
        $galat = [];
        if ($khusus) {
            $d['khusus'] = [];
            $d['khusus_q'] = $khusus;
            foreach ($khusus as $i => $_) {
                $d['khusus'][$i] = mb_substr(trim((string) ($_POST['khusus'][$i] ?? '')), 0, 2000);
            }
            if (count(array_filter($d['khusus'], fn($t) => mb_strlen($t) >= 2)) < count($khusus)) {
                $galat[] = 'Jawab semua pertanyaan tentang materi hari ini.';
            }
        }
        if (!isset(Modul::SKALA_PAHAM[$paham])) {
            $galat[] = 'Pilih seberapa paham kamu sekarang.';
        }
        if (mb_strlen($d['penting']) < 5) {
            $galat[] = 'Tulis hal penting yang kamu pelajari (minimal satu kalimat pendek).';
        }
        if (mb_strlen($d['bingung']) < 2) {
            $galat[] = 'Tulis bagian yang masih membingungkan. Kalau tidak ada, tulis "tidak ada".';
        }
        if ($galat) {
            $_SESSION['lama'] = $d;
            flash('galat', implode("\n", $galat));
            Respon::alihkan('/modul/' . $m['id'] . '/refleksi');
        }
        hapus_lama();
        $d['pada'] = sekarang();
        Modul::catat((int) $m['id'], Auth::id(), ['refleksi' => json_encode($d, JSON_UNESCAPED_UNICODE)]);
        flash('sukses', 'Refleksi tersimpan. Modul ' . $m['nomor'] . ' selesai, kerja bagus!');
        Respon::alihkan('/modul/' . $m['id']);
    }

    // ---------- Nilai & alat ----------
    public function nilai(array $p): void
    {
        $uid = Auth::id();
        $aturan = Nilai::aturanSiswa($uid);
        $baris = [];
        $terakhir = 0; // banyaknya baris sampai modul terakhir yang sudah dikerjakan
        foreach (Modul::semua() as $m) {
            if ($m['status'] !== 'terbit') {
                continue;
            }
            $n = Nilai::modul($m, $uid, $aturan);
            $menunggu = array_filter($n['komponen'], fn($k) => $k['nilai'] === null && stripos($k['ket'], 'menunggu') !== false);
            $kosong = !$menunggu && !array_filter($n['komponen'], fn($k) => $k['nilai'] !== null);
            $catatan = array_filter(array_map(fn($x) => trim((string) ($x['catatan'] ?? '')), [
                'Praktik' => Lkpd::ambil((int) $m['id'], $uid), 'LKPD' => Lembar::ambil((int) $m['id'], $uid),
                'Remidi' => $n['remidi'], 'Pengayaan' => $n['pengayaan'],
            ]), fn($c) => $c !== '');
            $baris[] = [
                'm' => $m, 'nilai' => $n, 'kosong' => $kosong, 'catatan' => $catatan,
                'remidi' => $n['status'] === 'remidi' && $n['adaRemidi'], 'diperiksa' => $menunggu || $n['status'] === 'menunggu',
            ];
            if (!$kosong) {
                $terakhir = count($baris);
            }
        }
        $akhir = array_filter(array_map(fn($b) => $b['nilai']['akhir'], $baris), fn($n) => $n !== null);
        $per = self::barisPerHalaman($terakhir, count($baris));
        $berCatatan = array_filter(array_slice($baris, 0, $per), fn($b) => (bool) $b['catatan']);
        $this->tampil('siswa/nilai', [
            // Modul sesudah yang terakhir dikerjakan hanya ditampilkan untuk mengisi halaman terakhir.
            'baris' => $terakhir ? array_slice($baris, 0, (int) ceil($terakhir / $per) * $per) : [],
            // Kotak catatan langsung menampilkan modul terakhir di halaman 1 yang punya catatan.
            'pilih' => (int) (($berCatatan ? end($berCatatan) : ($baris[0] ?? ['m' => ['id' => 0]]))['m']['id']),
            'perHalaman' => $per, 'jumlahModul' => count($baris),
            'tuntas' => count(array_filter($baris, fn($b) => $b['nilai']['tuntas'])),
            'rata' => $akhir ? (int) round(array_sum($akhir) / count($akhir)) : null,
            'kuis' => Kuis::ringkasanSiswa($uid),
        ]);
    }

    /** Sampai 8 modul muat satu halaman; lebih dari itu dipilih 5-8 baris supaya halaman terakhir paling penuh. */
    private static function barisPerHalaman(int $isi, int $semua): int
    {
        if ($isi <= 8) {
            return max(1, $isi, min($semua, 6));
        }
        $pilihan = [6, 5, 7, 8];
        usort($pilihan, fn($a, $b) => ($a - $isi % $a) % $a <=> ($b - $isi % $b) % $b);
        return $pilihan[0];
    }

    public function alatSubnet(array $p): void
    {
        $this->tampil('siswa/subnet');
    }
}
