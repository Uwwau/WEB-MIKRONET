-- MIKRO-NET migrasi 023: tombol Balas di ruang diskusi (satu balasan bisa membalas balasan lain).
-- Jalankan sekali di phpMyAdmin (tab SQL) pada database hosting, setelah 022 dan SEBELUM mengunggah berkas web yang baru.
-- Diskusi dan balasan yang sudah ada tidak berubah.
ALTER TABLE diskusi_balasan ADD COLUMN balas_ke INT UNSIGNED NULL AFTER topik_id;
ALTER TABLE diskusi_balasan ADD CONSTRAINT fk_diskusi_balas_ke FOREIGN KEY (balas_ke) REFERENCES diskusi_balasan (id) ON DELETE SET NULL;
