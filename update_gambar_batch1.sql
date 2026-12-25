-- ============================================================================
-- update_gambar_batch1.sql — BuildTrust POS (Batch 1: Foto Unik per Produk)
-- Kategori: Atap & Plafon (5 produk) dan Besi (7 produk) = 12 Produk Unik
-- Setiap produk memiliki file gambar JPEG sendiri di uploads/products/
-- ============================================================================

START TRANSACTION;

-- ----------------------------------------------------------------------------
-- 1. KATEGORI: ATAP & PLAFON (5 Produk)
-- ----------------------------------------------------------------------------
-- Atap Spandek Galvalum 0.30mm (3 Meter)
UPDATE `products` SET `gambar` = 'uploads/products/8992009001.jpg' WHERE `barcode` = '8992009001';

-- Genteng Metal Berpasir 2x4 Daun
UPDATE `products` SET `gambar` = 'uploads/products/8992009002.jpg' WHERE `barcode` = '8992009002';

-- Papan Gypsum Jayaboard 9mm (120x240)
UPDATE `products` SET `gambar` = 'uploads/products/8992009003.jpg' WHERE `barcode` = '8992009003';

-- Papan GRC Board 4mm (120x240)
UPDATE `products` SET `gambar` = 'uploads/products/8992009004.jpg' WHERE `barcode` = '8992009004';

-- Plafon PVC Shunda Motif Kayu (4 Meter)
UPDATE `products` SET `gambar` = 'uploads/products/8992009005.jpg' WHERE `barcode` = '8992009005';

-- ----------------------------------------------------------------------------
-- 2. KATEGORI: BESI (7 Produk)
-- ----------------------------------------------------------------------------
-- Besi Beton 10mm SNI (produk lama ID 3 yang belum memiliki barcode di database.sql)
UPDATE `products` SET `gambar` = 'uploads/products/prod_3.jpg' WHERE `id` = 3 AND `nama` = 'Besi Beton 10mm SNI';

-- Paku Beton 5 cm
UPDATE `products` SET `gambar` = 'uploads/products/8991234567891.jpg' WHERE `barcode` = '8991234567891';

-- Besi Beton Polos 8mm SNI
UPDATE `products` SET `gambar` = 'uploads/products/8992002001.jpg' WHERE `barcode` = '8992002001';

-- Besi Beton Ulir 13mm SNI
UPDATE `products` SET `gambar` = 'uploads/products/8992002002.jpg' WHERE `barcode` = '8992002002';

-- Besi Hollow Galvanis 4x4 1.2mm
UPDATE `products` SET `gambar` = 'uploads/products/8992002003.jpg' WHERE `barcode` = '8992002003';

-- Baja Ringan Kanal C75 0.75mm
UPDATE `products` SET `gambar` = 'uploads/products/8992002004.jpg' WHERE `barcode` = '8992002004';

-- Kawat Bendrat Ikat Besi Beton
UPDATE `products` SET `gambar` = 'uploads/products/8992002005.jpg' WHERE `barcode` = '8992002005';

COMMIT;
