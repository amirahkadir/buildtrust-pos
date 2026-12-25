-- ============================================================================
-- migrasi_tahap5_gambar.sql — BuildTrust POS (Tahap 5: Upload Gambar Produk)
-- Memastikan tabel `products` memiliki kolom `gambar` VARCHAR(255) NULL
-- Aman dijalankan berulang kali (idempotent) di MySQL & MariaDB (port 3307)
-- ============================================================================

SET @col_exists := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND COLUMN_NAME = 'gambar'
);

SET @alter_sql := IF(
    @col_exists = 0,
    'ALTER TABLE `products` ADD COLUMN `gambar` VARCHAR(255) DEFAULT NULL AFTER `pilihan_warna`',
    'SELECT ''Kolom products.gambar sudah tersedia'' AS status_migrasi'
);

PREPARE stmt FROM @alter_sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
