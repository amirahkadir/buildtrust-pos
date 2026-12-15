# RENCANA PERBAIKAN & PENGEMBANGAN BUILDTRUST POS

## 1. Tujuan Pengembangan
Mengembangkan aplikasi **BuildTrust POS** (Sistem Kasir, Inventori, dan Pembukuan Toko Bangunan) dengan mengadaptasi fitur-fitur inti standar industri POS modern (**Moka POS** dan **Majoo**) yang relevan untuk operasional toko bangunan, tanpa merusak struktur dan fitur existing.

### Fitur Existing yang Dipertahankan (Jangan Dirombak dari Nol)
- **Manajemen Role & Akses:** Pemisahan hak akses **Owner**, **Admin**, dan **Kasir** pada `dashboard.php` dan `api.php`.
- **Manajemen Produk & Varian Toko Bangunan:** Input varian warna cat (tanpa duplikasi stok dasar), kategori alat bangunan, dan peringatan stok minimum.
- **Akuntansi Double-Entry:** Pencatatan jurnal umum otomatis pada setiap transaksi penjualan dan pembelian.

### Fitur Kebaharuan yang Diadaptasi dari Aplikasi Referensi (Moka POS / Majoo)
1. **Stok Desimal & Multi-Satuan:** Mendukung penjualan bahan bangunan eceran dalam pecahan desimal (misal: pasir `0.5` m³, kabel `2.5` meter, cat kiloan `1.5` kg).
2. **Diskon & Harga Grosir Bertingkat:** Diskon per item maupun per nota transaksi, serta harga grosir otomatis berdasarkan jumlah beli.
3. **Void & Refund Transaksi:** Pembatalan transaksi atau retur barang oleh Admin/Owner yang otomatis mengembalikan stok dan membuat jurnal balik (*reversal entry*).
4. **Buka/Tutup Kasir (Shift Management):** Pencatatan modal kas awal, total penjualan per shift, dan selisih kas fisik saat tutup toko.
5. **Manajemen Pelanggan & Piutang Tempo (Bon Kontraktor):** Pencatatan data pelanggan/mandor, limit piutang, jatuh tempo, dan cicilan pelunasan piutang.
6. **Pembelian Supplier (Purchase Order) & Surat Jalan:** Pencatatan barang masuk dari supplier, hutang dagang, serta cetak surat jalan pengiriman bahan bangunan.
7. **Laporan Keuangan & Ekspor:** Filter laporan per periode tanggal, laporan Laba Rugi (menghitung HPP), grafik produk terlaris, dan ekspor PDF/Excel.

*(Catatan Scope: Fitur QRIS terintegrasi, Multi-outlet, Toko online, dan Aplikasi mobile dikecualikan dari rencana pengembangan ini).*

---

## 2. Aturan Teknis Wajib untuk Antigravity IDE
1. **Pertahankan Struktur File Utama:** Seluruh perubahan backend tetap terpusat di `api.php`, tampilan antarmuka di `dashboard.php` (menggunakan Tailwind CSS dan palet warna existing), koneksi database di `db.php`, dan skema database di `database.sql`.
2. **Eksekusi Bertahap:** Kerjakan satu tahap pada satu waktu (mulai dari Tahap 1 hingga Tahap 4). Jangan melompati tahap sebelum tahap sebelumnya terverifikasi berjalan tanpa error.
3. **Kompatibilitas Database:** Setiap penambahan tabel atau kolom wajib disertai query SQL (`CREATE TABLE` / `ALTER TABLE`) yang valid untuk MySQL/MariaDB (XAMPP) dan diperbarui ke dalam file `database.sql`.
4. **Integritas Jurnal & Stok:** Setiap perubahan stok (void/retur/pembelian) dan transaksi tempo wajib terhubung ke tabel jurnal akuntansi (`double-entry`) agar neraca tetap seimbang.

---

## 3. Tahapan Implementasi Teknis

### Tahap 1: Fondasi Database, Stok Desimal & Keamanan Role
- **Perubahan Database (`database.sql`):**
  - Ubah tipe kolom `stok` dan `stok_minimum` pada tabel produk serta kolom `qty` pada detail transaksi dari `INT` menjadi `DECIMAL(10,2)` agar mendukung satuan pecahan (`0.5`, `1.25`, dll.).
  - Tambahkan kolom `harga_modal` (`DECIMAL(15,2)`) pada tabel produk untuk akurasi perhitungan HPP (Harga Pokok Penjualan).
- **Backend (`api.php`) & Frontend (`dashboard.php`):**
  - Pastikan input quantity di kasir dan form produk menerima angka desimal (`step="0.01"`).
  - Kunci endpoint dan tombol manajemen user/karyawan agar hanya dapat diakses oleh role **Owner** dan **Admin**.
  - Lengkapi pencatatan HPP otomatis pada jurnal penjualan.

### Tahap 2: Pengembangan Fitur Kasir (Diskon, Void/Retur, Shift & Harga Grosir)
- **Perubahan Database (`database.sql`):**
  - Tambahkan kolom `diskon_item` pada detail transaksi serta `diskon_nota` dan `status_transaksi` (`ENUM('selesai', 'void', 'retur')`) pada tabel transaksi.
  - Buat tabel baru `kasir_shifts` (`id`, `user_id`, `waktu_buka`, `waktu_tutup`, `kas_awal`, `kas_akhir_sistem`, `kas_akhir_fisik`, `selisih`, `status`).
  - Buat tabel `harga_grosir` (`id`, `produk_id`, `min_qty`, `harga_satuan`) untuk harga bertingkat.
- **Backend (`api.php`) & Frontend (`dashboard.php`):**
  - Tambahkan modal **Buka Shift** (input kas awal) sebelum Kasir dapat memproses transaksi, dan modal **Tutup Shift** untuk rekap kas harian.
  - Tambahkan input diskon per item/nota serta penerapan harga grosir otomatis di keranjang kasir.
  - Tambahkan tombol **Void / Retur** pada riwayat transaksi (khusus Owner/Admin) yang mengembalikan stok produk dan mencatat jurnal balik otomatis.

### Tahap 3: Operasional Toko Bangunan (Pelanggan Tempo, Pembelian Supplier & Surat Jalan)
- **Perubahan Database (`database.sql`):**
  - Buat tabel `pelanggan` (`id`, `nama`, `no_hp`, `alamat`, `limit_piutang`, `total_piutang`) dan tabel `pembayaran_piutang` (`id`, `transaksi_id`, `pelanggan_id`, `tanggal`, `jumlah_bayar`, `keterangan`).
  - Tambahkan kolom `metode_bayar` (`ENUM('tunai', 'transfer', 'tempo')`) dan `jatuh_tempo` pada tabel transaksi.
  - Buat tabel `pembelian` & `detail_pembelian` untuk mencatat stok masuk dari supplier beserta status hutang ke supplier.
- **Backend (`api.php`) & Frontend (`dashboard.php`):**
  - Tambahkan menu **Pelanggan & Piutang Tempo** untuk memilih pelanggan saat transaksi bon/tempo dan mencatat cicilan pelunasan (terhubung ke jurnal kas/piutang).
  - Tambahkan menu **Pembelian Supplier** yang otomatis menambah stok barang dan mencatat jurnal persediaan/hutang dagang.
  - Tambahkan tombol **Cetak Surat Jalan** pada transaksi pengiriman material bangunan (menampilkan daftar barang & volume tanpa harga jual).

### Tahap 4: Laporan Keuangan Lengkap & Ekspor Data
- **Backend (`api.php`) & Frontend (`dashboard.php`):**
  - Tambahkan filter rentang tanggal (`tanggal_mulai` s/d `tanggal_akhir`) pada seluruh tab laporan.
  - Buat tampilan **Laporan Laba Rugi** otomatis (Pendapatan Penjualan - Diskon - HPP - Biaya Operasional = Laba Bersih).
  - Tambahkan kartu/grafik **Produk Terlaris** dan ringkasan piutang jatuh tempo di dashboard Owner.
  - Tambahkan tombol **Ekspor Excel (.csv/.xlsx)** dan **Cetak / Simpan PDF** pada laporan penjualan dan jurnal umum.