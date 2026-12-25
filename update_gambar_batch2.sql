-- ============================================================================
-- update_gambar_batch2.sql — BuildTrust POS (Batch 2: Foto Unik per Produk)
-- Kategori: Semen (6 produk), Cat (7 produk), Pipa (6 produk) = 19 Produk Unik
-- Setiap produk memiliki file gambar JPEG sendiri di uploads/products/
-- ============================================================================

START TRANSACTION;

-- ----------------------------------------------------------------------------
-- 1. KATEGORI: SEMEN (6 Produk)
-- ----------------------------------------------------------------------------
-- Semen Tiga Roda 40kg (produk lama ID 1 tanpa barcode)
UPDATE `products` SET `gambar` = 'uploads/products/prod_1.jpg' WHERE `id` = 1 AND `nama` = 'Semen Tiga Roda 40kg';

-- Semen Gresik PCC 40kg
UPDATE `products` SET `gambar` = 'uploads/products/8992001001.jpg' WHERE `barcode` = '8992001001';

-- Semen Padang PCC 50kg
UPDATE `products` SET `gambar` = 'uploads/products/8992001002.jpg' WHERE `barcode` = '8992001002';

-- Semen Putih Tiga Roda 40kg
UPDATE `products` SET `gambar` = 'uploads/products/8992001003.jpg' WHERE `barcode` = '8992001003';

-- Semen Mortar MU-380 Perekat Bata Ringan 40kg
UPDATE `products` SET `gambar` = 'uploads/products/8992001004.jpg' WHERE `barcode` = '8992001004';

-- Semen Mortar MU-200 Acian Plester 40kg
UPDATE `products` SET `gambar` = 'uploads/products/8992001005.jpg' WHERE `barcode` = '8992001005';

-- ----------------------------------------------------------------------------
-- 2. KATEGORI: CAT (7 Produk)
-- ----------------------------------------------------------------------------
-- Cat Tembok Dulux Weather Shield 2.5L (produk lama ID 4 tanpa barcode)
UPDATE `products` SET `gambar` = 'uploads/products/prod_4.jpg' WHERE `id` = 4 AND `nama` = 'Cat Tembok Dulux Weather Shield 2.5L';

-- Cat Kayu & Besi Avian 1L
UPDATE `products` SET `gambar` = 'uploads/products/8991002001.jpg' WHERE `barcode` = '8991002001';

-- Cat Tembok Nippon Vinilex 5kg
UPDATE `products` SET `gambar` = 'uploads/products/8992003001.jpg' WHERE `barcode` = '8992003001';

-- Cat Tembok Avitex Interior 5kg
UPDATE `products` SET `gambar` = 'uploads/products/8992003002.jpg' WHERE `barcode` = '8992003002';

-- Cat Pelapis Anti Bocor No Drop 4kg
UPDATE `products` SET `gambar` = 'uploads/products/8992003003.jpg' WHERE `barcode` = '8992003003';

-- Cat Dasar Alkali Sealer Dulux 2.5L
UPDATE `products` SET `gambar` = 'uploads/products/8992003004.jpg' WHERE `barcode` = '8992003004';

-- Thinner A Special Impala 1 Liter
UPDATE `products` SET `gambar` = 'uploads/products/8992003005.jpg' WHERE `barcode` = '8992003005';

-- ----------------------------------------------------------------------------
-- 3. KATEGORI: PIPA (6 Produk)
-- ----------------------------------------------------------------------------
-- Pipa PVC Wavin AW 3" (produk lama ID 2 tanpa barcode)
UPDATE `products` SET `gambar` = 'uploads/products/prod_2.jpg' WHERE `id` = 2 AND `nama` = 'Pipa PVC Wavin AW 3"';

-- Pipa PVC Rucika AW 1/2 Inch
UPDATE `products` SET `gambar` = 'uploads/products/8992004001.jpg' WHERE `barcode` = '8992004001';

-- Pipa PVC Rucika AW 1 Inch
UPDATE `products` SET `gambar` = 'uploads/products/8992004002.jpg' WHERE `barcode` = '8992004002';

-- Pipa PVC Wavin D 4 Inch
UPDATE `products` SET `gambar` = 'uploads/products/8992004003.jpg' WHERE `barcode` = '8992004003';

-- Keni / Elbow PVC Rucika AW 1/2 Inch
UPDATE `products` SET `gambar` = 'uploads/products/8992004004.jpg' WHERE `barcode` = '8992004004';

-- Lem Pipa PVC Isarplas Kaleng 400gr
UPDATE `products` SET `gambar` = 'uploads/products/8992004005.jpg' WHERE `barcode` = '8992004005';

COMMIT;
