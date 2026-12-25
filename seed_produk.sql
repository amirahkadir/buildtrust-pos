-- ============================================================================
-- seed_produk.sql — BuildTrust POS
-- 30 Produk Bahan Bangunan Tambahan + Aturan Harga Grosir Bertingkat
-- Kategori: Semen (5), Besi (5), Cat (5), Pipa (5), Kayu (5), Alat Bangunan (5)
--
-- Aman dijalankan berulang kali (idempotent):
--   - TIDAK menghapus / mengubah 12 produk existing
--   - Menggunakan barcode unik (8992001001 s/d 8992006005) tanpa duplikat
--   - Harga grosir otomatis tertaut ke ID produk berdasarkan barcode
-- ============================================================================

SET NAMES utf8mb4;
START TRANSACTION;

-- ----------------------------------------------------------------------------
-- 1. KATEGORI: SEMEN (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Semen Gresik PCC 40kg', '8992001001', 'Semen Gresik', 'Semen', 52000.00, 67000, 52000.00, 2000.00, 'Sak', 120.00, 25.00, '1 Sak = 40 Kg', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992001001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Semen Padang PCC 50kg', '8992001002', 'Semen Padang', 'Semen', 63000.00, 80000, 63000.00, 2000.00, 'Sak', 95.00, 20.00, '1 Sak = 50 Kg', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992001002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Semen Putih Tiga Roda 40kg', '8992001003', 'Tiga Roda', 'Semen', 98000.00, 125000, 98000.00, 4000.00, 'Sak', 45.00, 10.00, '1 Sak = 40 Kg', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992001003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Semen Mortar MU-380 Perekat Bata Ringan 40kg', '8992001004', 'Mortar Utama', 'Semen', 88000.00, 112000, 88000.00, NULL, 'Sak', 60.00, 15.00, '1 Sak = 40 Kg', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992001004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Semen Mortar MU-200 Acian Plester 40kg', '8992001005', 'Mortar Utama', 'Semen', 118000.00, 148000, 118000.00, NULL, 'Sak', 40.00, 10.00, '1 Sak = 40 Kg', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992001005');

-- ----------------------------------------------------------------------------
-- 2. KATEGORI: BESI (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Besi Beton Polos 8mm SNI', '8992002001', 'Krakatau Steel', 'Besi', 44000.00, 56000, 44000.00, 5500.00, 'Batang', 160.00, 30.00, '1 Batang = 12 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992002001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Besi Beton Ulir 13mm SNI', '8992002002', 'Krakatau Steel', 'Besi', 112000.00, 138000, 112000.00, 13000.00, 'Batang', 90.00, 20.00, '1 Batang = 12 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992002002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Besi Hollow Galvanis 4x4 1.2mm', '8992002003', 'Spindo', 'Besi', 78000.00, 98000, 78000.00, 18000.00, 'Batang', 75.00, 15.00, '1 Batang = 6 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992002003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Baja Ringan Kanal C75 0.75mm', '8992002004', 'Taso', 'Besi', 86000.00, 108000, 86000.00, NULL, 'Batang', 110.00, 25.00, '1 Batang = 6 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992002004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kawat Bendrat Ikat Besi Beton', '8992002005', 'Lokal SNI', 'Besi', 21000.00, 28000, 21000.00, NULL, 'Kg', 85.50, 15.00, '1 Kg = 1000 Gram', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992002005');

-- ----------------------------------------------------------------------------
-- 3. KATEGORI: CAT (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Cat Tembok Nippon Vinilex 5kg', '8992003001', 'Nippon Paint', 'Cat', 132000.00, 168000, 132000.00, NULL, 'Galon', 42.00, 10.00, '1 Galon = 5 Kg', 'Putih Bersih:#FFFFFF,Krem Mutiara:#FEF3C7,Abu Muda:#CBD5E1,Biru Langit:#38BDF8,Hijau Pastel:#86EFAC'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992003001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Cat Tembok Avitex Interior 5kg', '8992003002', 'Avian Brands', 'Cat', 105000.00, 135000, 105000.00, NULL, 'Galon', 55.00, 12.00, '1 Galon = 5 Kg', 'Super White:#FFFFFF,Ivory:#FFFBEB,Silver Grey:#94A3B8,Peach:#FDBA74,Mint:#6EE7B7'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992003002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Cat Pelapis Anti Bocor No Drop 4kg', '8992003003', 'Avian Brands', 'Cat', 168000.00, 215000, 168000.00, NULL, 'Galon', 36.00, 8.00, '1 Galon = 4 Kg', 'Abu-Abu:#64748B,Putih:#FFFFFF,Transparan:#E2E8F0,Biru Cerah:#0EA5E9,Terracotta:#C2410C'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992003003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Cat Dasar Alkali Sealer Dulux 2.5L', '8992003004', 'Dulux', 'Cat', 145000.00, 185000, 145000.00, NULL, 'Galon', 28.00, 6.00, '1 Galon = 2.5 Liter', 'Putih Dasar:#F8FAFC'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992003004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Thinner A Special Impala 1 Liter', '8992003005', 'Impala', 'Cat', 29000.00, 38000, 29000.00, NULL, 'Kaleng', 64.00, 12.00, '1 Kaleng = 1 Liter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992003005');

-- ----------------------------------------------------------------------------
-- 4. KATEGORI: PIPA (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Pipa PVC Rucika AW 1/2 Inch', '8992004001', 'Rucika', 'Pipa', 22000.00, 29000, 22000.00, 8000.00, 'Batang', 140.00, 25.00, '1 Batang = 4 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992004001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Pipa PVC Rucika AW 1 Inch', '8992004002', 'Rucika', 'Pipa', 38000.00, 49000, 38000.00, 13500.00, 'Batang', 115.00, 20.00, '1 Batang = 4 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992004002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Pipa PVC Wavin D 4 Inch', '8992004003', 'Wavin', 'Pipa', 118000.00, 148000, 118000.00, 39000.00, 'Batang', 52.00, 10.00, '1 Batang = 4 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992004003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Keni / Elbow PVC Rucika AW 1/2 Inch', '8992004004', 'Rucika', 'Pipa', 2800.00, 4500, 2800.00, NULL, 'Pcs', 250.00, 50.00, '1 Pcs = 1 Unit', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992004004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Lem Pipa PVC Isarplas Kaleng 400gr', '8992004005', 'Isarplas', 'Pipa', 39000.00, 52000, 39000.00, NULL, 'Kaleng', 48.00, 10.00, '1 Kaleng = 400 Gram', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992004005');

-- ----------------------------------------------------------------------------
-- 5. KATEGORI: KAYU (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kayu Kaso Meranti 4x6x400 cm', '8992005001', 'Lokal Grade A', 'Kayu', 28000.00, 37000, 28000.00, 10000.00, 'Batang', 180.00, 35.00, '1 Batang = 4 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992005001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kayu Balok Kamper 6x12x400 cm', '8992005002', 'Kamper Samarinda', 'Kayu', 185000.00, 235000, 185000.00, 62000.00, 'Batang', 40.00, 8.00, '1 Batang = 4 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992005002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Triplek Plywood Meranti 9mm (122x244)', '8992005003', 'Tunas', 'Kayu', 98000.00, 125000, 98000.00, NULL, 'Lembar', 68.00, 15.00, '1 Lembar = 2.97 m2', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992005003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Triplek Plywood Phenolic 12mm (122x244)', '8992005004', 'Tunas', 'Kayu', 138000.00, 172000, 138000.00, NULL, 'Lembar', 50.00, 10.00, '1 Lembar = 2.97 m2', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992005004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kayu Reng Borneo 2x3x400 cm', '8992005005', 'Borneo', 'Kayu', 13500.00, 18500, 13500.00, 5000.00, 'Batang', 220.00, 40.00, '1 Batang = 4 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992005005');

-- ----------------------------------------------------------------------------
-- 6. KATEGORI: ALAT BANGUNAN (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Gergaji Kayu Tangan 18 Inch', '8992006001', 'Tekiro', 'Alat Bangunan', 58000.00, 78000, 58000.00, NULL, 'Pcs', 28.00, 6.00, 'Panjang Bilah 18 Inch', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992006001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Waterpass Aluminium Magnet 60 cm', '8992006002', 'ATS', 'Alat Bangunan', 46000.00, 62000, 46000.00, NULL, 'Pcs', 24.00, 5.00, 'Panjang 60 cm / 3 Tabung', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992006002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kuas Roll Cat Tembok 9 Inch + Gagang', '8992006003', 'Ace Oldfields', 'Alat Bangunan', 26000.00, 36000, 26000.00, NULL, 'Set', 45.00, 10.00, '1 Set = Gagang + Bulu 9 Inch', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992006003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Gerobak Sorong Pasir Artco Original', '8992006004', 'Artco', 'Alat Bangunan', 445000.00, 545000, 445000.00, NULL, 'Unit', 12.00, 3.00, 'Bak Baja + Roda Angin', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992006004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Sarung Tangan Kerja Karet Proyek', '8992006005', 'Krisbow', 'Alat Bangunan', 9500.00, 15000, 9500.00, NULL, 'Pasang', 95.00, 20.00, '1 Pasang = 2 Pcs', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992006005');

-- ----------------------------------------------------------------------------
-- 7. ATURAN HARGA GROSIR BERTINGKAT (tabel `harga_grosir`)
--    Menautkan otomatis berdasarkan barcode produk & anti-duplikat
-- ----------------------------------------------------------------------------

-- Semen
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 65000.00 FROM `products` p WHERE p.barcode = '8992001001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 63000.00 FROM `products` p WHERE p.barcode = '8992001001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 77500.00 FROM `products` p WHERE p.barcode = '8992001002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 75000.00 FROM `products` p WHERE p.barcode = '8992001002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 120000.00 FROM `products` p WHERE p.barcode = '8992001003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 15.00, 108000.00 FROM `products` p WHERE p.barcode = '8992001004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 15.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 40.00, 104000.00 FROM `products` p WHERE p.barcode = '8992001004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 40.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 143000.00 FROM `products` p WHERE p.barcode = '8992001005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);

-- Besi
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 25.00, 54000.00 FROM `products` p WHERE p.barcode = '8992002001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 25.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 100.00, 51500.00 FROM `products` p WHERE p.barcode = '8992002001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 100.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 134000.00 FROM `products` p WHERE p.barcode = '8992002002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 130000.00 FROM `products` p WHERE p.barcode = '8992002002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 15.00, 94000.00 FROM `products` p WHERE p.barcode = '8992002003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 15.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 104000.00 FROM `products` p WHERE p.barcode = '8992002004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 100000.00 FROM `products` p WHERE p.barcode = '8992002004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 25500.00 FROM `products` p WHERE p.barcode = '8992002005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);

-- Cat
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 162000.00 FROM `products` p WHERE p.barcode = '8992003001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 130000.00 FROM `products` p WHERE p.barcode = '8992003002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 125000.00 FROM `products` p WHERE p.barcode = '8992003002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 4.00, 205000.00 FROM `products` p WHERE p.barcode = '8992003003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 4.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 178000.00 FROM `products` p WHERE p.barcode = '8992003004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 35000.00 FROM `products` p WHERE p.barcode = '8992003005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);

-- Pipa
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 27000.00 FROM `products` p WHERE p.barcode = '8992004001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 25500.00 FROM `products` p WHERE p.barcode = '8992004001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 46000.00 FROM `products` p WHERE p.barcode = '8992004002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 142000.00 FROM `products` p WHERE p.barcode = '8992004003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 3800.00 FROM `products` p WHERE p.barcode = '8992004004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 48000.00 FROM `products` p WHERE p.barcode = '8992004005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);

-- Kayu
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 25.00, 35000.00 FROM `products` p WHERE p.barcode = '8992005001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 25.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 100.00, 33000.00 FROM `products` p WHERE p.barcode = '8992005001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 100.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 225000.00 FROM `products` p WHERE p.barcode = '8992005002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 120000.00 FROM `products` p WHERE p.barcode = '8992005003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 30.00, 115000.00 FROM `products` p WHERE p.barcode = '8992005003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 30.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 165000.00 FROM `products` p WHERE p.barcode = '8992005004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 17000.00 FROM `products` p WHERE p.barcode = '8992005005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

-- Alat Bangunan
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 6.00, 73000.00 FROM `products` p WHERE p.barcode = '8992006001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 6.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 6.00, 58000.00 FROM `products` p WHERE p.barcode = '8992006002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 6.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 33000.00 FROM `products` p WHERE p.barcode = '8992006003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 3.00, 525000.00 FROM `products` p WHERE p.barcode = '8992006004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 3.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 13000.00 FROM `products` p WHERE p.barcode = '8992006005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 36.00, 11500.00 FROM `products` p WHERE p.barcode = '8992006005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 36.00);

COMMIT;
