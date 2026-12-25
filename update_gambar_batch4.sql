-- ============================================================================
-- update_gambar_batch4.sql — BuildTrust POS (Batch 4 / Batch Terakhir)
-- Kategori:
--   1. Kelistrikan (5)        : 8992008001 - 8992008005
--   2. Pintu & Sanitasi (5)   : 8992010001 - 8992010005
--   3. Kaca & Aluminium (4)   : 8992011001 - 8992011004
--   4. Safety & K3 (4)        : 8992012001 - 8992012004
--   5. Perekat & Chemical (4) : 8992013001 - 8992013004
-- Total: 22 Produk Unik — melengkapi 74/74 produk dengan foto unik sendiri
-- ============================================================================

START TRANSACTION;

-- ----------------------------------------------------------------------------
-- 1. KATEGORI: KELISTRIKAN (5 Produk)
-- ----------------------------------------------------------------------------
-- Kabel Listrik NYM 2x1.5mm Eterna (50m)
UPDATE `products` SET `gambar` = 'uploads/products/8992008001.jpg' WHERE `barcode` = '8992008001';

-- Kabel Listrik NYA 1x2.5mm Supreme (100m)
UPDATE `products` SET `gambar` = 'uploads/products/8992008002.jpg' WHERE `barcode` = '8992008002';

-- Saklar Seri Ganda Inbow Broco Galleo
UPDATE `products` SET `gambar` = 'uploads/products/8992008003.jpg' WHERE `barcode` = '8992008003';

-- Stop Kontak Arde Inbow Schneider Vivace
UPDATE `products` SET `gambar` = 'uploads/products/8992008004.jpg' WHERE `barcode` = '8992008004';

-- MCB 1 Phase 10A Schneider Domae
UPDATE `products` SET `gambar` = 'uploads/products/8992008005.jpg' WHERE `barcode` = '8992008005';

-- ----------------------------------------------------------------------------
-- 2. KATEGORI: PINTU & SANITASI (5 Produk)
-- ----------------------------------------------------------------------------
-- Kloset Duduk Monoblok Toto CW421J
UPDATE `products` SET `gambar` = 'uploads/products/8992010001.jpg' WHERE `barcode` = '8992010001';

-- Kloset Jongkok Keramik Ina C-2
UPDATE `products` SET `gambar` = 'uploads/products/8992010002.jpg' WHERE `barcode` = '8992010002';

-- Kran Air Tembok Stainless 1/2 Inch
UPDATE `products` SET `gambar` = 'uploads/products/8992010003.jpg' WHERE `barcode` = '8992010003';

-- Handle & Kunci Pintu Set Stainless
UPDATE `products` SET `gambar` = 'uploads/products/8992010004.jpg' WHERE `barcode` = '8992010004';

-- Pintu Kamar Mandi PVC Tebal + Kusen
UPDATE `products` SET `gambar` = 'uploads/products/8992010005.jpg' WHERE `barcode` = '8992010005';

-- ----------------------------------------------------------------------------
-- 3. KATEGORI: KACA & ALUMINIUM (4 Produk)
-- ----------------------------------------------------------------------------
-- Kaca Polos Bening Asahimas 5mm
UPDATE `products` SET `gambar` = 'uploads/products/8992011001.jpg' WHERE `barcode` = '8992011001';

-- Kaca Riben Hitam (Dark Grey) 5mm
UPDATE `products` SET `gambar` = 'uploads/products/8992011002.jpg' WHERE `barcode` = '8992011002';

-- Kusen Aluminium Profil 3 Inch (6 Meter)
UPDATE `products` SET `gambar` = 'uploads/products/8992011003.jpg' WHERE `barcode` = '8992011003';

-- Aluminium Composite Panel (ACP) 4mm
UPDATE `products` SET `gambar` = 'uploads/products/8992011004.jpg' WHERE `barcode` = '8992011004';

-- ----------------------------------------------------------------------------
-- 4. KATEGORI: SAFETY & K3 (4 Produk)
-- ----------------------------------------------------------------------------
-- Helm Proyek Safety SNI + Inner Fastrack
UPDATE `products` SET `gambar` = 'uploads/products/8992012001.jpg' WHERE `barcode` = '8992012001';

-- Rompi Proyek Safety Scotlight Jaring
UPDATE `products` SET `gambar` = 'uploads/products/8992012002.jpg' WHERE `barcode` = '8992012002';

-- Sepatu Boot Proyek Karet Ujung Baja
UPDATE `products` SET `gambar` = 'uploads/products/8992012003.jpg' WHERE `barcode` = '8992012003';

-- Full Body Harness Double Hook Proyek
UPDATE `products` SET `gambar` = 'uploads/products/8992012004.jpg' WHERE `barcode` = '8992012004';

-- ----------------------------------------------------------------------------
-- 5. KATEGORI: PEREKAT & CHEMICAL (4 Produk)
-- ----------------------------------------------------------------------------
-- Silicone Sealant Kaca Netral 300ml
UPDATE `products` SET `gambar` = 'uploads/products/8992013001.jpg' WHERE `barcode` = '8992013001';

-- Lem Kuning Serbaguna Aica Aibon 1kg
UPDATE `products` SET `gambar` = 'uploads/products/8992013002.jpg' WHERE `barcode` = '8992013002';

-- Waterproofing Semen 2 Komponen SikaTop 107
UPDATE `products` SET `gambar` = 'uploads/products/8992013003.jpg' WHERE `barcode` = '8992013003';

-- Lem Epoxy Resin + Hardener 2 Komponen
UPDATE `products` SET `gambar` = 'uploads/products/8992013004.jpg' WHERE `barcode` = '8992013004';

COMMIT;
