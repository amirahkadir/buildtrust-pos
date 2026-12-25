-- ============================================================================
-- update_gambar_batch3.sql — BuildTrust POS (Batch 3: Foto Unik per Produk)
-- Kategori: Kayu (6 produk), Alat Bangunan (10 produk), Keramik & Lantai (5 produk)
-- Total: 21 Produk Unik — setiap produk memiliki file JPEG sendiri di uploads/products/
-- ============================================================================

START TRANSACTION;

-- ----------------------------------------------------------------------------
-- 1. KATEGORI: KAYU (6 Produk)
-- ----------------------------------------------------------------------------
-- Papan Kayu Meranti 2x20x400 (produk lama ID 5 tanpa barcode)
UPDATE `products` SET `gambar` = 'uploads/products/prod_5.jpg' WHERE `id` = 5 AND `nama` = 'Papan Kayu Meranti 2x20x400';

-- Kayu Kaso Meranti 4x6x400 cm
UPDATE `products` SET `gambar` = 'uploads/products/8992005001.jpg' WHERE `barcode` = '8992005001';

-- Kayu Balok Kamper 6x12x400 cm
UPDATE `products` SET `gambar` = 'uploads/products/8992005002.jpg' WHERE `barcode` = '8992005002';

-- Triplek Plywood Meranti 9mm (122x244)
UPDATE `products` SET `gambar` = 'uploads/products/8992005003.jpg' WHERE `barcode` = '8992005003';

-- Triplek Plywood Phenolic 12mm (122x244)
UPDATE `products` SET `gambar` = 'uploads/products/8992005004.jpg' WHERE `barcode` = '8992005004';

-- Kayu Reng Borneo 2x3x400 cm
UPDATE `products` SET `gambar` = 'uploads/products/8992005005.jpg' WHERE `barcode` = '8992005005';

-- ----------------------------------------------------------------------------
-- 2. KATEGORI: ALAT BANGUNAN (10 Produk)
-- ----------------------------------------------------------------------------
-- Palu Kambing Gagang Fiber 16oz
UPDATE `products` SET `gambar` = 'uploads/products/8991003001.jpg' WHERE `barcode` = '8991003001';

-- Meteran Tukang Karet 5 Meter
UPDATE `products` SET `gambar` = 'uploads/products/8991003002.jpg' WHERE `barcode` = '8991003002';

-- Cetok Semen Lancip Baja
UPDATE `products` SET `gambar` = 'uploads/products/8991003003.jpg' WHERE `barcode` = '8991003003';

-- Kuas Cat Tembok 3 Inch
UPDATE `products` SET `gambar` = 'uploads/products/8991003004.jpg' WHERE `barcode` = '8991003004';

-- Sekop Pasir Gagang Besi
UPDATE `products` SET `gambar` = 'uploads/products/8991003005.jpg' WHERE `barcode` = '8991003005';

-- Gergaji Kayu Tangan 18 Inch
UPDATE `products` SET `gambar` = 'uploads/products/8992006001.jpg' WHERE `barcode` = '8992006001';

-- Waterpass Aluminium Magnet 60 cm
UPDATE `products` SET `gambar` = 'uploads/products/8992006002.jpg' WHERE `barcode` = '8992006002';

-- Kuas Roll Cat Tembok 9 Inch + Gagang
UPDATE `products` SET `gambar` = 'uploads/products/8992006003.jpg' WHERE `barcode` = '8992006003';

-- Gerobak Sorong Pasir Artco Original
UPDATE `products` SET `gambar` = 'uploads/products/8992006004.jpg' WHERE `barcode` = '8992006004';

-- Sarung Tangan Kerja Karet Proyek
UPDATE `products` SET `gambar` = 'uploads/products/8992006005.jpg' WHERE `barcode` = '8992006005';

-- ----------------------------------------------------------------------------
-- 3. KATEGORI: KERAMIK & LANTAI (5 Produk)
-- ----------------------------------------------------------------------------
-- Keramik Lantai Roman 40x40 Matte
UPDATE `products` SET `gambar` = 'uploads/products/8992007001.jpg' WHERE `barcode` = '8992007001';

-- Granit Lantai Niro 60x60 Polished
UPDATE `products` SET `gambar` = 'uploads/products/8992007002.jpg' WHERE `barcode` = '8992007002';

-- Keramik Dinding Kamar Mandi Mulia 25x40
UPDATE `products` SET `gambar` = 'uploads/products/8992007003.jpg' WHERE `barcode` = '8992007003';

-- Lantai Vinyl SPC Motif Kayu 4mm
UPDATE `products` SET `gambar` = 'uploads/products/8992007004.jpg' WHERE `barcode` = '8992007004';

-- Nat Keramik Anti Jamur AM 50 1kg
UPDATE `products` SET `gambar` = 'uploads/products/8992007005.jpg' WHERE `barcode` = '8992007005';

COMMIT;
