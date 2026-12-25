-- ============================================================================
-- seed_produk_tambahan.sql — BuildTrust POS
-- 32 Produk Bahan Bangunan Tambahan (7 Kategori Baru) + Harga Grosir Bertingkat
-- Kategori:
--   1. Keramik & Lantai (5)    : 8992007001 - 8992007005
--   2. Kelistrikan (5)         : 8992008001 - 8992008005
--   3. Atap & Plafon (5)       : 8992009001 - 8992009005
--   4. Pintu & Sanitasi (5)    : 8992010001 - 8992010005
--   5. Kaca & Aluminium (4)    : 8992011001 - 8992011004
--   6. Safety & K3 (4)         : 8992012001 - 8992012004
--   7. Perekat & Chemical (4)  : 8992013001 - 8992013004
--
-- Aman dijalankan berulang kali (idempotent):
--   - TIDAK menghapus / mengubah 12 produk lama maupun 30 produk seed_produk.sql
--   - Menggunakan barcode unik mulai dari 8992007001 tanpa duplikat
--   - Harga grosir otomatis tertaut ke ID produk berdasarkan barcode
-- ============================================================================

SET NAMES utf8mb4;
START TRANSACTION;

-- ----------------------------------------------------------------------------
-- 1. KATEGORI: KERAMIK & LANTAI (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Keramik Lantai Roman 40x40 Matte', '8992007001', 'Roman', 'Keramik & Lantai', 62000.00, 78000, 62000.00, 14000.00, 'Dus', 120.00, 25.00, '1 Dus = 6 Keping (0.96 m2)', 'Putih Tulang:#F8FAFC,Abu Beton:#94A3B8,Krem Pasir:#FDE68A'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992007001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Granit Lantai Niro 60x60 Polished', '8992007002', 'Niro Granite', 'Keramik & Lantai', 148000.00, 185000, 148000.00, 49000.00, 'Dus', 85.00, 15.00, '1 Dus = 4 Keping (1.44 m2)', 'Carrara White:#FFFFFF,Ivory Marble:#FEF3C7,Dark Grey:#475569'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992007002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Keramik Dinding Kamar Mandi Mulia 25x40', '8992007003', 'Mulia Ceramics', 'Keramik & Lantai', 54000.00, 68000, 54000.00, 7500.00, 'Dus', 110.00, 20.00, '1 Dus = 10 Keping (1.00 m2)', 'Putih Glossy:#FFFFFF,Biru Laut:#38BDF8,Abu Motif:#CBD5E1'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992007003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Lantai Vinyl SPC Motif Kayu 4mm', '8992007004', 'Taco', 'Keramik & Lantai', 215000.00, 265000, 215000.00, NULL, 'Dus', 48.00, 10.00, '1 Dus = 10 Plank (2.23 m2)', 'Natural Oak:#D97706,Walnut Brown:#78350F,Ash Grey:#94A3B8'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992007004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Nat Keramik Anti Jamur AM 50 1kg', '8992007005', 'AM Mortar', 'Keramik & Lantai', 16500.00, 23000, 16500.00, NULL, 'Pcs', 95.00, 20.00, '1 Bungkus = 1 Kg', 'Putih:#FFFFFF,Abu Muda:#94A3B8,Krem:#FDE68A,Hitam:#1E293B'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992007005');

-- ----------------------------------------------------------------------------
-- 2. KATEGORI: KELISTRIKAN (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kabel Listrik NYM 2x1.5mm Eterna (50m)', '8992008001', 'Eterna', 'Kelistrikan', 385000.00, 465000, 385000.00, 10500.00, 'Roll', 32.00, 8.00, '1 Roll = 50 Meter', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992008001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kabel Listrik NYA 1x2.5mm Supreme (100m)', '8992008002', 'Supreme', 'Kelistrikan', 435000.00, 525000, 435000.00, 6000.00, 'Roll', 28.00, 6.00, '1 Roll = 100 Meter', 'Merah:#DC2626,Biru:#2563EB,Hitam:#111827,Kuning Hijau:#84CC16'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992008002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Saklar Seri Ganda Inbow Broco Galleo', '8992008003', 'Broco', 'Kelistrikan', 21000.00, 29000, 21000.00, NULL, 'Pcs', 120.00, 25.00, '1 Pcs = 1 Unit Inbow', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992008003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Stop Kontak Arde Inbow Schneider Vivace', '8992008004', 'Schneider', 'Kelistrikan', 29000.00, 39000, 29000.00, NULL, 'Pcs', 90.00, 20.00, '1 Pcs = 1 Unit 16A', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992008004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'MCB 1 Phase 10A Schneider Domae', '8992008005', 'Schneider', 'Kelistrikan', 56000.00, 72000, 56000.00, NULL, 'Pcs', 65.00, 15.00, '1 Pcs = 1 Kutub 10A', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992008005');

-- ----------------------------------------------------------------------------
-- 3. KATEGORI: ATAP & PLAFON (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Atap Spandek Galvalum 0.30mm (3 Meter)', '8992009001', 'BlueScope', 'Atap & Plafon', 118000.00, 145000, 118000.00, NULL, 'Lembar', 140.00, 30.00, '1 Lembar = 3m x 0.75m (2.25 m2)', 'Silver Galvalum:#CBD5E1,Merah Marun:#991B1B,Hitam Doff:#1E293B,Hijau Tua:#166534'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992009001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Genteng Metal Berpasir 2x4 Daun', '8992009002', 'Sakura Roof', 'Atap & Plafon', 32000.00, 42000, 32000.00, NULL, 'Lembar', 260.00, 50.00, '1 Lembar = 80cm x 77cm', 'Hitam Pasir:#1F2937,Merah Merapi:#B91C1C,Coklat Kopi:#78350F'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992009002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Papan Gypsum Jayaboard 9mm (120x240)', '8992009003', 'Jayaboard', 'Atap & Plafon', 58000.00, 74000, 58000.00, NULL, 'Lembar', 115.00, 25.00, '1 Lembar = 2.88 m2', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992009003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Papan GRC Board 4mm (120x240)', '8992009004', 'GRC Board', 'Atap & Plafon', 54000.00, 69000, 54000.00, NULL, 'Lembar', 95.00, 20.00, '1 Lembar = 2.88 m2', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992009004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Plafon PVC Shunda Motif Kayu (4 Meter)', '8992009005', 'Shunda Plafon', 'Atap & Plafon', 52000.00, 68000, 52000.00, 18000.00, 'Lembar', 160.00, 30.00, '1 Lembar = 4m x 20cm (0.8 m2)', 'Putih Glossy:#FFFFFF,Jati Muda:#D97706,Walnut:#78350F'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992009005');

-- ----------------------------------------------------------------------------
-- 4. KATEGORI: PINTU & SANITASI (5 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kloset Duduk Monoblok Toto CW421J', '8992010001', 'Toto', 'Pintu & Sanitasi', 1950000.00, 2380000, 1950000.00, NULL, 'Unit', 10.00, 2.00, '1 Unit = Lengkap Tangki & Tutup', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992010001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kloset Jongkok Keramik Ina C-2', '8992010002', 'Ina', 'Pintu & Sanitasi', 142000.00, 185000, 142000.00, NULL, 'Unit', 24.00, 5.00, '1 Unit = Keramik Porselen', 'Putih:#FFFFFF,Ivory:#FEF3C7,Biru Muda:#BAE6FD'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992010002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kran Air Tembok Stainless 1/2 Inch', '8992010003', 'Onda', 'Pintu & Sanitasi', 36000.00, 49000, 36000.00, NULL, 'Pcs', 75.00, 15.00, '1 Pcs = Drat 1/2 Inch SUS304', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992010003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Handle & Kunci Pintu Set Stainless', '8992010004', 'Bellucci', 'Pintu & Sanitasi', 112000.00, 148000, 112000.00, NULL, 'Set', 38.00, 8.00, '1 Set = Handle + Body + Silinder', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992010004');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Pintu Kamar Mandi PVC Tebal + Kusen', '8992010005', 'Platinum', 'Pintu & Sanitasi', 245000.00, 315000, 245000.00, NULL, 'Unit', 18.00, 4.00, '1 Unit = 70cm x 195cm Lengkap', 'Putih:#FFFFFF,Abu Muda:#CBD5E1,Coklat Urat Kayu:#92400E'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992010005');

-- ----------------------------------------------------------------------------
-- 5. KATEGORI: KACA & ALUMINIUM (4 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kaca Polos Bening Asahimas 5mm', '8992011001', 'Asahimas', 'Kaca & Aluminium', 95000.00, 128000, 95000.00, NULL, 'm2', 65.00, 15.00, '1 m2 = Potong Sesuai Ukuran', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992011001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kaca Riben Hitam (Dark Grey) 5mm', '8992011002', 'Mulia Glass', 'Kaca & Aluminium', 112000.00, 148000, 112000.00, NULL, 'm2', 45.00, 10.00, '1 m2 = Potong Sesuai Ukuran', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992011002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Kusen Aluminium Profil 3 Inch (6 Meter)', '8992011003', 'Alexindo', 'Kaca & Aluminium', 125000.00, 162000, 125000.00, 30000.00, 'Batang', 70.00, 15.00, '1 Batang = 6 Meter', 'Silver Anodize:#CBD5E1,Coklat Tua:#451A03,Hitam Powder:#111827,Putih:#FFFFFF'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992011003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Aluminium Composite Panel (ACP) 4mm', '8992011004', 'Seven', 'Kaca & Aluminium', 445000.00, 555000, 445000.00, NULL, 'Lembar', 26.00, 5.00, '1 Lembar = 122cm x 244cm (2.97 m2)', 'Silver Metallic:#94A3B8,Putih Gloss:#FFFFFF,Hitam Doff:#1E293B,Abu Charcoal:#334155'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992011004');

-- ----------------------------------------------------------------------------
-- 6. KATEGORI: SAFETY & K3 (4 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Helm Proyek Safety SNI + Inner Fastrack', '8992012001', 'MSA Lokal', 'Safety & K3', 36000.00, 52000, 36000.00, NULL, 'Pcs', 60.00, 12.00, '1 Pcs = Lengkap Tali Dagu', 'Kuning:#EAB308,Putih:#FFFFFF,Merah:#DC2626,Biru:#2563EB,Hijau:#16A34A'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992012001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Rompi Proyek Safety Scotlight Jaring', '8992012002', 'Gosave', 'Safety & K3', 22000.00, 34000, 22000.00, NULL, 'Pcs', 80.00, 15.00, '1 Pcs = All Size Reflektif', 'Hijau Stabilo:#84CC16,Oranye Safety:#F97316'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992012002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Sepatu Boot Proyek Karet Ujung Baja', '8992012003', 'AP Boots', 'Safety & K3', 118000.00, 155000, 118000.00, NULL, 'Pasang', 35.00, 8.00, '1 Pasang = Steel Toe Cap', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992012003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Full Body Harness Double Hook Proyek', '8992012004', 'Krisbow', 'Safety & K3', 265000.00, 345000, 265000.00, NULL, 'Set', 16.00, 4.00, '1 Set = Harness + Double Lanyard', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992012004');

-- ----------------------------------------------------------------------------
-- 7. KATEGORI: PEREKAT & CHEMICAL (4 Produk)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Silicone Sealant Kaca Netral 300ml', '8992013001', 'Dextone', 'Perekat & Chemical', 24000.00, 34000, 24000.00, NULL, 'Tube', 96.00, 20.00, '1 Tube = 300 ml Cartridge', 'Bening:#E2E8F0,Putih:#FFFFFF,Hitam:#111827,Abu-Abu:#64748B'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992013001');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Lem Kuning Serbaguna Aica Aibon 1kg', '8992013002', 'Aica Aibon', 'Perekat & Chemical', 56000.00, 74000, 56000.00, NULL, 'Kaleng', 44.00, 10.00, '1 Kaleng = 1 Kg', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992013002');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Waterproofing Semen 2 Komponen SikaTop 107', '8992013003', 'Sika', 'Perekat & Chemical', 215000.00, 275000, 215000.00, NULL, 'Set', 30.00, 6.00, '1 Set = 20 Kg Bubuk + 5 Kg Cairan', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992013003');

INSERT INTO `products` (`nama`, `barcode`, `merk`, `kategori`, `purchase_price`, `harga`, `harga_modal`, `harga_eceran`, `satuan`, `stok`, `min_stok`, `konversi`, `pilihan_warna`)
SELECT 'Lem Epoxy Resin + Hardener 2 Komponen', '8992013004', 'Avian', 'Perekat & Chemical', 68000.00, 89000, 68000.00, NULL, 'Set', 40.00, 8.00, '1 Set = 800gr Resin + 800gr Hardener', NULL
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `barcode` = '8992013004');

-- ----------------------------------------------------------------------------
-- 8. ATURAN HARGA GROSIR BERTINGKAT (tabel `harga_grosir`)
--    Menautkan otomatis berdasarkan barcode produk & anti-duplikat
-- ----------------------------------------------------------------------------

-- Keramik & Lantai
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 74000.00 FROM `products` p WHERE p.barcode = '8992007001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 71000.00 FROM `products` p WHERE p.barcode = '8992007001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 15.00, 178000.00 FROM `products` p WHERE p.barcode = '8992007002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 15.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 40.00, 170000.00 FROM `products` p WHERE p.barcode = '8992007002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 40.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 65000.00 FROM `products` p WHERE p.barcode = '8992007003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 62000.00 FROM `products` p WHERE p.barcode = '8992007003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 252000.00 FROM `products` p WHERE p.barcode = '8992007004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 25.00, 240000.00 FROM `products` p WHERE p.barcode = '8992007004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 25.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 21000.00 FROM `products` p WHERE p.barcode = '8992007005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 30.00, 19500.00 FROM `products` p WHERE p.barcode = '8992007005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 30.00);

-- Kelistrikan
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 445000.00 FROM `products` p WHERE p.barcode = '8992008001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 15.00, 425000.00 FROM `products` p WHERE p.barcode = '8992008001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 15.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 505000.00 FROM `products` p WHERE p.barcode = '8992008002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 26500.00 FROM `products` p WHERE p.barcode = '8992008003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 36.00, 24500.00 FROM `products` p WHERE p.barcode = '8992008003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 36.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 36000.00 FROM `products` p WHERE p.barcode = '8992008004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 67000.00 FROM `products` p WHERE p.barcode = '8992008005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);

-- Atap & Plafon
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 139000.00 FROM `products` p WHERE p.barcode = '8992009001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 133000.00 FROM `products` p WHERE p.barcode = '8992009001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 39500.00 FROM `products` p WHERE p.barcode = '8992009002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 150.00, 37500.00 FROM `products` p WHERE p.barcode = '8992009002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 150.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 70000.00 FROM `products` p WHERE p.barcode = '8992009003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 67000.00 FROM `products` p WHERE p.barcode = '8992009003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 20.00, 65500.00 FROM `products` p WHERE p.barcode = '8992009004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 20.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 50.00, 62500.00 FROM `products` p WHERE p.barcode = '8992009004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 50.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 15.00, 64000.00 FROM `products` p WHERE p.barcode = '8992009005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 15.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 45.00, 60000.00 FROM `products` p WHERE p.barcode = '8992009005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 45.00);

-- Pintu & Sanitasi
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 3.00, 2280000.00 FROM `products` p WHERE p.barcode = '8992010001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 3.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 175000.00 FROM `products` p WHERE p.barcode = '8992010002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 45000.00 FROM `products` p WHERE p.barcode = '8992010003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 6.00, 139000.00 FROM `products` p WHERE p.barcode = '8992010004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 6.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 295000.00 FROM `products` p WHERE p.barcode = '8992010005'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);

-- Kaca & Aluminium
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 120000.00 FROM `products` p WHERE p.barcode = '8992011001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 30.00, 112000.00 FROM `products` p WHERE p.barcode = '8992011001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 30.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 139000.00 FROM `products` p WHERE p.barcode = '8992011002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 15.00, 154000.00 FROM `products` p WHERE p.barcode = '8992011003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 15.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 40.00, 146000.00 FROM `products` p WHERE p.barcode = '8992011003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 40.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 10.00, 530000.00 FROM `products` p WHERE p.barcode = '8992011004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 10.00);

-- Safety & K3
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 47000.00 FROM `products` p WHERE p.barcode = '8992012001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 30.00, 44000.00 FROM `products` p WHERE p.barcode = '8992012001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 30.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 30000.00 FROM `products` p WHERE p.barcode = '8992012002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 36.00, 27500.00 FROM `products` p WHERE p.barcode = '8992012002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 36.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 6.00, 146000.00 FROM `products` p WHERE p.barcode = '8992012003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 6.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 325000.00 FROM `products` p WHERE p.barcode = '8992012004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);

-- Perekat & Chemical
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 31000.00 FROM `products` p WHERE p.barcode = '8992013001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 24.00, 28500.00 FROM `products` p WHERE p.barcode = '8992013001'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 24.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 12.00, 69000.00 FROM `products` p WHERE p.barcode = '8992013002'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 12.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 5.00, 260000.00 FROM `products` p WHERE p.barcode = '8992013003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 5.00);
INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 15.00, 248000.00 FROM `products` p WHERE p.barcode = '8992013003'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 15.00);

INSERT INTO `harga_grosir` (`produk_id`, `min_qty`, `harga_satuan`)
SELECT p.id, 6.00, 83000.00 FROM `products` p WHERE p.barcode = '8992013004'
  AND NOT EXISTS (SELECT 1 FROM `harga_grosir` g WHERE g.produk_id = p.id AND g.min_qty = 6.00);

COMMIT;
