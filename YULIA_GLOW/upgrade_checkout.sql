-- ================================================
-- UPGRADE SCRIPT
-- Jalankan file ini HANYA jika database "yulia_glow"
-- sudah pernah dibuat sebelumnya dari versi database.sql lama
-- (yang belum punya kolom alamat/no_telp/metode_pembayaran).
--
-- Jika kamu baru pertama kali import, ABAIKAN file ini -
-- cukup import database.sql saja.
-- ================================================

USE yulia_glow;

ALTER TABLE pesanan
    ADD COLUMN nama_penerima VARCHAR(100) NOT NULL DEFAULT '' AFTER status,
    ADD COLUMN alamat TEXT NOT NULL AFTER nama_penerima,
    ADD COLUMN no_telp VARCHAR(20) NOT NULL DEFAULT '' AFTER alamat,
    ADD COLUMN metode_pembayaran ENUM('COD','Transfer Bank','QRIS','ShopeePay','GoPay') NOT NULL DEFAULT 'COD' AFTER no_telp;
