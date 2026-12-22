<?php require_once 'midtrans_config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BuildTrust Store — Belanja Bahan Bangunan dari Rumah</title>
  <meta name="description" content="Pesan bahan bangunan berkualitas dari Toko Bangunan BuildTrust langsung dari rumah atau proyek Anda. Stok real-time, harga grosir otomatis, bisa ambil di toko atau kirim ke alamat." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <!-- Midtrans Snap Sandbox JS -->
  <script src="<?= htmlspecialchars(MIDTRANS_SNAP_JS_URL) ?>" data-client-key="<?= htmlspecialchars(MIDTRANS_CLIENT_KEY) ?>"></script>

  <style>
    :root {
      --bt-navy: #111827;
      --bt-navy-soft: #1f2937;
      --bt-amber: #f59e0b;
      --bt-amber-dark: #d97706;
      --bt-bg: #f3f4f6;
      --bt-text: #111827;
      --bt-muted: #6b7280;
    }

    body {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background-color: var(--bt-bg);
      color: var(--bt-text);
    }

    .bg-navy { background-color: var(--bt-navy) !important; }
    .text-navy { color: var(--bt-navy) !important; }
    .text-amber { color: var(--bt-amber) !important; }
    .bg-amber { background-color: var(--bt-amber) !important; }

    .btn-amber {
      background-color: var(--bt-amber);
      color: var(--bt-navy);
      font-weight: 700;
      border: 1px solid var(--bt-amber);
      transition: all 0.2s ease;
    }
    .btn-amber:hover {
      background-color: var(--bt-amber-dark);
      border-color: var(--bt-amber-dark);
      color: #ffffff;
      transform: translateY(-1px);
    }

    .btn-navy {
      background-color: var(--bt-navy);
      color: #ffffff;
      font-weight: 700;
      border: 1px solid var(--bt-navy);
      transition: all 0.2s ease;
    }
    .btn-navy:hover {
      background-color: var(--bt-amber);
      border-color: var(--bt-amber);
      color: var(--bt-navy);
    }

    /* Navbar */
    .store-navbar {
      background-color: var(--bt-navy);
      border-bottom: 2px solid var(--bt-amber);
      box-shadow: 0 8px 24px rgba(17, 24, 39, 0.2);
    }
    .store-search-input {
      background-color: #1f2937;
      border: 1px solid #374151;
      color: #ffffff;
      font-size: 0.875rem;
    }
    .store-search-input::placeholder { color: #9ca3af; }
    .store-search-input:focus {
      background-color: #ffffff;
      color: var(--bt-navy);
      border-color: var(--bt-amber);
      box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.25);
    }

    /* Hero */
    .hero-store {
      background: linear-gradient(135deg, #111827 0%, #1e293b 65%, #0f172a 100%);
      color: #ffffff;
      position: relative;
      overflow: hidden;
    }
    .hero-store::after {
      content: '';
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(245, 158, 11, 0.14) 1px, transparent 1px);
      background-size: 24px 24px;
      pointer-events: none;
    }
    .hero-inner { position: relative; z-index: 2; }

    .info-pill-card {
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 16px;
      padding: 16px;
      height: 100%;
    }

    /* Category chips */
    .cat-chip {
      border-radius: 999px;
      font-size: 0.82rem;
      font-weight: 700;
      padding: 0.45rem 1.05rem;
      border: 1px solid #d1d5db;
      background: #ffffff;
      color: #374151;
      transition: all 0.2s ease;
      white-space: nowrap;
    }
    .cat-chip:hover {
      border-color: var(--bt-amber);
      color: var(--bt-navy);
    }
    .cat-chip.active {
      background-color: var(--bt-navy);
      border-color: var(--bt-navy);
      color: var(--bt-amber);
      box-shadow: 0 4px 12px rgba(17, 24, 39, 0.15);
    }

    /* Product Cards */
    .product-card {
      border: 1px solid #e5e7eb;
      border-radius: 18px;
      overflow: hidden;
      background: #ffffff;
      transition: all 0.25s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .product-card:hover {
      transform: translateY(-5px);
      border-color: var(--bt-amber);
      box-shadow: 0 18px 34px rgba(17, 24, 39, 0.08);
    }
    .product-thumb {
      height: 165px;
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .product-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .placeholder-icon-wrap {
      width: 68px;
      height: 68px;
      border-radius: 18px;
      background: #111827;
      color: #f59e0b;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.9rem;
      box-shadow: 0 10px 24px rgba(17, 24, 39, 0.15);
    }
    .swatch-dot {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      border: 2px solid #cbd5e1;
      cursor: pointer;
      transition: transform 0.15s ease;
    }
    .swatch-dot.active {
      border-color: #f59e0b;
      transform: scale(1.18);
      box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.35);
    }

    /* Stepper tracking */
    .track-step {
      position: relative;
      flex: 1;
      text-align: center;
    }
    .track-dot {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.85rem;
      font-weight: 800;
      background: #e5e7eb;
      color: #6b7280;
    }
    .track-step.done .track-dot {
      background: #10b981;
      color: #ffffff;
    }
    .track-step.current .track-dot {
      background: #f59e0b;
      color: #111827;
      box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.25);
    }
  </style>
</head>
<body>

  <!-- ========================= STICKY NAVBAR ========================= -->
  <nav class="navbar navbar-expand-lg navbar-dark store-navbar sticky-top py-3">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2 fs-4" href="store.php">
        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-amber text-navy" style="width:38px;height:38px;">
          <i class="bi bi-hammer fs-5"></i>
        </span>
        <span>BuildTrust<span class="text-amber">Store</span></span>
      </a>

      <div class="d-flex align-items-center gap-2 d-lg-none">
        <button class="btn btn-amber btn-sm position-relative rounded-pill px-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
          <i class="bi bi-cart3"></i>
          <span id="store-cart-badge-mobile" class="badge rounded-pill bg-navy text-amber ms-1">0</span>
        </button>
        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#storeNavContent">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>

      <div class="collapse navbar-collapse mt-3 mt-lg-0" id="storeNavContent">
        <!-- Search bar real-time -->
        <div class="mx-lg-4 my-2 my-lg-0 flex-grow-1" style="max-width: 440px;">
          <div class="input-group">
            <span class="input-group-text bg-dark border-secondary text-amber"><i class="bi bi-search"></i></span>
            <input type="text" id="store-search" oninput="renderStoreCatalog()" class="form-control store-search-input" placeholder="Cari semen, pipa, cat, besi, atau alat bangunan..." />
          </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
          <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#trackOrderModal">
            <i class="bi bi-geo-alt-fill text-amber me-1"></i> Lacak Pesanan
          </button>

          <button class="btn btn-amber btn-sm rounded-pill px-3 d-none d-lg-inline-flex align-items-center gap-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
            <i class="bi bi-cart3 fs-6"></i>
            <span>Keranjang</span>
            <span id="store-cart-badge" class="badge rounded-pill bg-navy text-amber ms-1">0</span>
          </button>

          <a href="index.php" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-bold">
            <i class="bi bi-person-badge me-1"></i> Login Staff / Kasir
          </a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ========================= HERO / LANDING SECTION ========================= -->
  <section class="hero-store py-5">
    <div class="container hero-inner py-lg-3">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="badge bg-amber text-navy fw-bold px-3 py-2 rounded-pill mb-3">
            <i class="bi bi-patch-check-fill me-1"></i> TOKO BAHAN BANGUNAN RESMI &bull; STOK REAL-TIME
          </span>
          <h1 class="display-5 fw-extrabold mb-3" style="font-weight:800;letter-spacing:-0.02em;">
            Belanja Material Bangunan <span class="text-amber">Dari Rumah &amp; Proyek</span> Lebih Mudah
          </h1>
          <p class="text-light opacity-75 mb-4 fs-6">
            Pesan semen, besi beton, pipa PVC, cat tembok, hingga perkakas tukang secara online langsung dari gudang <strong>Toko Bangunan BuildTrust</strong>. Bisa beli eceran desimal, harga grosir otomatis, dan layanan antar langsung ke lokasi proyek.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="#katalog-section" class="btn btn-amber btn-lg rounded-3 px-4">
              <i class="bi bi-grid-fill me-2"></i>Lihat Katalog Material
            </a>
            <button type="button" class="btn btn-outline-light btn-lg rounded-3 px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#trackOrderModal">
              <i class="bi bi-search me-2 text-amber"></i>Lacak Status Pesanan
            </button>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="row g-3">
            <div class="col-6">
              <div class="info-pill-card">
                <i class="bi bi-clock-fill text-amber fs-4 mb-2 d-block"></i>
                <h6 class="fw-bold mb-1 text-white">Jam Operasional</h6>
                <p class="small text-light opacity-75 mb-0">Senin – Sabtu: 07.30 – 17.00<br />Minggu: 08.00 – 14.00 WIB</p>
              </div>
            </div>
            <div class="col-6">
              <div class="info-pill-card">
                <i class="bi bi-truck text-amber fs-4 mb-2 d-block"></i>
                <h6 class="fw-bold mb-1 text-white">Layanan Antar Proyek</h6>
                <p class="small text-light opacity-75 mb-0">Armada Pick-up &amp; Engkel siap antar ke rumah atau lokasi proyek Anda.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="info-pill-card">
                <i class="bi bi-tags-fill text-amber fs-4 mb-2 d-block"></i>
                <h6 class="fw-bold mb-1 text-white">Harga Grosir Otomatis</h6>
                <p class="small text-light opacity-75 mb-0">Beli banyak langsung dapat potongan harga grosir bertingkat otomatis.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="info-pill-card">
                <i class="bi bi-geo-alt-fill text-amber fs-4 mb-2 d-block"></i>
                <h6 class="fw-bold mb-1 text-white">Lokasi Toko</h6>
                <p class="small text-light opacity-75 mb-0">Jl. Raya Sariwangi No. 10, Bandung<br />WA: 0823-9806-1620</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= KATALOG PRODUK ========================= -->
  <section id="katalog-section" class="py-5">
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
          <span class="text-uppercase fw-bold small text-amber" style="letter-spacing:0.08em;">Katalog Material Real-Time</span>
          <h2 class="fw-extrabold text-navy mb-1" style="font-weight:800;">Pilih Kebutuhan Bangunan Anda</h2>
          <p class="text-muted small mb-0">Stok terhubung langsung dengan gudang BuildTrust POS. Mendukung pembelian eceran desimal &amp; grosir.</p>
        </div>
        <div class="text-md-end">
          <span id="catalog-count-label" class="badge bg-white text-navy border px-3 py-2 rounded-pill fw-bold shadow-sm">
            Memuat katalog...
          </span>
        </div>
      </div>

      <!-- Filter Kategori -->
      <div id="store-category-filters" class="d-flex gap-2 overflow-auto pb-2 mb-4">
        <button type="button" onclick="setStoreCategory('Semua')" class="cat-chip active">Semua Material</button>
      </div>

      <!-- Grid Produk -->
      <div id="store-products-grid" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
        <div class="col-12 text-center py-5 text-muted">
          <div class="spinner-border text-warning mb-2" role="status"></div>
          <div class="small fw-semibold">Mengambil data katalog dari gudang...</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= FOOTER ========================= -->
  <footer class="bg-navy text-light py-4 mt-5 border-top border-warning border-2">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 small">
      <div>
        <strong class="text-white">BuildTrust<span class="text-amber">Store</span></strong> &bull; Jl. Raya Sariwangi No. 10, Bandung &bull; Telp/WA: 0823-9806-1620
      </div>
      <div class="d-flex gap-3">
        <a href="#katalog-section" class="text-light text-decoration-none opacity-75">Katalog</a>
        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#trackOrderModal" class="text-light text-decoration-none opacity-75">Lacak Pesanan</a>
        <a href="index.php" class="text-amber text-decoration-none fw-bold">Portal Staff / Kasir</a>
      </div>
    </div>
  </footer>

  <!-- ========================= OFFCANVAS KERANJANG & CHECKOUT ========================= -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel" style="width: 460px; max-width: 100vw;">
    <div class="offcanvas-header bg-navy text-white border-bottom border-warning border-2">
      <div>
        <h5 class="offcanvas-title fw-bold mb-0" id="cartOffcanvasLabel">
          <i class="bi bi-cart-check-fill text-amber me-2"></i>Keranjang &amp; Checkout
        </h5>
        <small class="text-light opacity-75">Harga grosir otomatis aktif saat memenuhi minimal qty</small>
      </div>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column gap-3 bg-light">
      <!-- Daftar Item Keranjang -->
      <div id="store-cart-items" class="d-flex flex-column gap-2">
        <!-- Rendered by JS -->
      </div>

      <!-- Ringkasan Harga -->
      <div id="store-cart-summary" class="card border-0 shadow-sm rounded-4 d-none">
        <div class="card-body p-3 small">
          <div class="d-flex justify-content-between mb-1 text-muted">
            <span>Subtotal Material</span>
            <strong id="cart-sub-text" class="text-dark">Rp 0</strong>
          </div>
          <div class="d-flex justify-content-between mb-2 text-muted">
            <span>PPN (11%)</span>
            <strong id="cart-tax-text" class="text-dark">Rp 0</strong>
          </div>
          <div class="d-flex justify-content-between pt-2 border-top fs-6 fw-bold">
            <span class="text-navy">Total Estimasi</span>
            <span id="cart-tot-text" class="text-amber fw-bolder">Rp 0</span>
          </div>
        </div>
      </div>

      <!-- Form Checkout Konsumen -->
      <form id="store-checkout-form" onsubmit="submitOnlineOrder(event)" class="card border-0 shadow-sm rounded-4 d-none">
        <div class="card-body p-3">
          <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom">
            <i class="bi bi-person-lines-fill text-amber me-1"></i> Data Pemesan &amp; Pengiriman
          </h6>

          <div class="mb-2.5">
            <label class="form-label small fw-bold mb-1">Nama Pembeli / Kontraktor <span class="text-danger">*</span></label>
            <input type="text" id="co-nama" required class="form-control form-control-sm rounded-3" placeholder="Contoh: Pak Budi / CV Karya Mandiri" />
          </div>

          <div class="mb-2.5">
            <label class="form-label small fw-bold mb-1">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
            <input type="tel" id="co-hp" required class="form-control form-control-sm rounded-3" placeholder="Contoh: 081234567890" />
          </div>

          <div class="mb-2.5">
            <label class="form-label small fw-bold mb-1">Metode Pengambilan <span class="text-danger">*</span></label>
            <div class="row g-2">
              <div class="col-6">
                <input type="radio" class="btn-check" name="co-pengambilan" id="pick-toko" value="ambil_toko" checked onchange="toggleAlamatField()" />
                <label class="btn btn-outline-dark btn-sm w-100 rounded-3 fw-semibold py-2" for="pick-toko">
                  <i class="bi bi-shop me-1"></i> Ambil di Toko
                </label>
              </div>
              <div class="col-6">
                <input type="radio" class="btn-check" name="co-pengambilan" id="pick-kirim" value="kirim_alamat" onchange="toggleAlamatField()" />
                <label class="btn btn-outline-dark btn-sm w-100 rounded-3 fw-semibold py-2" for="pick-kirim">
                  <i class="bi bi-truck me-1"></i> Kirim ke Alamat
                </label>
              </div>
            </div>
          </div>

          <div id="co-alamat-wrap" class="mb-2.5 d-none">
            <label class="form-label small fw-bold mb-1">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
            <textarea id="co-alamat" rows="2" class="form-control form-control-sm rounded-3" placeholder="Nama jalan, nomor rumah/blok, patokan proyek..."></textarea>
          </div>

          <div class="mb-2.5">
            <label class="form-label small fw-bold mb-1">Metode Pembayaran <span class="text-danger">*</span></label>
            <select id="co-pembayaran" class="form-select form-select-sm rounded-3 fw-semibold">
              <option value="Bayar di Toko / COD">Bayar di Toko / COD (Tunai saat ambil / terima)</option>
              <option value="QRIS Midtrans">QRIS (Midtrans Sandbox — Bayar Online Instan)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold mb-1">Catatan Tambahan (Opsional)</label>
            <input type="text" id="co-catatan" class="form-control form-control-sm rounded-3" placeholder="Contoh: Kirim pagi jam 09.00 / hubungi mandor" />
          </div>

          <div id="co-error-box" class="alert alert-danger py-2 px-3 small fw-semibold d-none mb-3"></div>

          <button type="submit" id="co-submit-btn" class="btn btn-amber w-100 py-2.5 rounded-3 shadow-sm">
            <i class="bi bi-send-check-fill me-1"></i> Kirim Pesanan Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================= MODAL ORDER BERHASIL ========================= -->
  <div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
        <div class="modal-header bg-navy text-white border-bottom border-warning border-2">
          <h5 class="modal-title fw-bold">
            <i class="bi bi-check-circle-fill text-amber me-2"></i>Pesanan Berhasil Dibuat!
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4 text-center">
          <p class="text-muted small mb-2">Simpan <strong>Kode Transaksi / Nomor Order</strong> berikut untuk melacak status pesanan Anda:</p>
          <div class="bg-light border border-warning rounded-4 py-3 px-4 mb-3">
            <div class="small text-uppercase text-muted fw-bold">Nomor Order Anda</div>
            <div id="succ-order-no" class="fs-3 fw-bolder text-navy font-monospace">ORD-000000</div>
            <button type="button" onclick="copyOrderCode()" class="btn btn-outline-dark btn-sm rounded-pill mt-1 px-3">
              <i class="bi bi-clipboard me-1"></i>Salin Kode
            </button>
          </div>

          <div id="succ-pay-status-wrap" class="mb-3">
            <span id="succ-pay-badge" class="badge bg-warning text-dark rounded-pill px-3 py-2">Menunggu Pembayaran</span>
          </div>

          <div id="succ-order-detail" class="text-start bg-light rounded-3 p-3 small mb-3"></div>

          <div class="d-grid gap-2">
            <button type="button" id="succ-pay-qris-btn" onclick="retryMidtransPayment()" class="btn btn-navy py-2.5 rounded-3 d-none">
              <i class="bi bi-qr-code-scan text-amber me-1"></i> Bayar QRIS Midtrans Sekarang
            </button>
            <button type="button" id="succ-check-qris-btn" onclick="checkLastOrderMidtransStatus()" class="btn btn-outline-dark btn-sm py-2 rounded-3 fw-bold d-none">
              <i class="bi bi-arrow-clockwise me-1"></i> Cek Status Pembayaran QRIS
            </button>
            <button type="button" onclick="openTrackFromSuccess()" class="btn btn-amber py-2.5 rounded-3">
              <i class="bi bi-geo-alt-fill me-1"></i> Lacak Status Pesanan Ini
            </button>
            <a id="succ-wa-link" href="#" target="_blank" class="btn btn-success py-2 rounded-3 fw-bold">
              <i class="bi bi-whatsapp me-1"></i> Konfirmasi Cepat via WhatsApp Toko
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ========================= MODAL LACAK STATUS PESANAN ========================= -->
  <div class="modal fade" id="trackOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
        <div class="modal-header bg-navy text-white border-bottom border-warning border-2">
          <h5 class="modal-title fw-bold">
            <i class="bi bi-geo-alt-fill text-amber me-2"></i>Lacak Status Pesanan Online
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4 bg-light">
          <form onsubmit="handleTrackOrderSubmit(event)" class="mb-4">
            <label class="form-label small fw-bold text-navy">Masukkan Nomor Order atau Nomor WhatsApp / HP</label>
            <div class="input-group">
              <input type="text" id="track-query-input" required class="form-control rounded-start-3" placeholder="Contoh: ORD-261216-1234 atau 081234567890" />
              <button type="submit" class="btn btn-amber px-4 rounded-end-3">
                <i class="bi bi-search me-1"></i> Lacak
              </button>
            </div>
          </form>

          <div id="track-results-container" class="d-flex flex-column gap-3">
            <div class="text-center py-4 text-muted small">
              <i class="bi bi-box-seam fs-1 text-secondary opacity-50 d-block mb-2"></i>
              Masukkan Nomor Order atau Nomor HP Anda untuk melihat status pesanan secara real-time.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3" id="store-toast-container"></div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    let storeProducts = [];
    let storeCategories = [];
    let activeStoreCategory = 'Semua';
    let selectedVariants = {};
    let storeCart = [];
    let lastCreatedOrderNo = '';
    let lastCreatedOrderObj = null;
    let lastSnapToken = null;

    try {
      const saved = localStorage.getItem('buildtrust_store_cart');
      if (saved) storeCart = JSON.parse(saved) || [];
    } catch (e) {
      storeCart = [];
    }

    function saveCartStorage() {
      try {
        localStorage.setItem('buildtrust_store_cart', JSON.stringify(storeCart));
      } catch (e) {}
    }

    function round2(n) {
      return Math.round((Number(n) + Number.EPSILON) * 100) / 100;
    }

    function formatQty(n) {
      const v = round2(n || 0);
      return Number.isInteger(v) ? v.toString() : v.toString();
    }

    function formatRupiah(n) {
      const r = Math.round(Number(n) || 0);
      return 'Rp ' + r.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function showToast(msg, type = 'dark') {
      const container = document.getElementById('store-toast-container');
      const id = 'toast-' + Date.now();
      const bg = type === 'danger' ? 'bg-danger text-white' : (type === 'success' ? 'bg-navy text-white border border-warning' : 'bg-navy text-white');
      container.insertAdjacentHTML('beforeend', `
        <div id="${id}" class="toast align-items-center ${bg} border-0 rounded-3 shadow" role="alert">
          <div class="d-flex">
            <div class="toast-body small fw-semibold">${msg}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
          </div>
        </div>
      `);
      const el = document.getElementById(id);
      const t = new bootstrap.Toast(el, { delay: 2800 });
      t.show();
      el.addEventListener('hidden.bs.toast', () => el.remove());
    }

    function getCategoryIcon(kat) {
      const k = (kat || '').toLowerCase();
      if (k.includes('semen')) return 'bi-bricks';
      if (k.includes('cat')) return 'bi-paint-bucket';
      if (k.includes('pipa')) return 'bi-bezier2';
      if (k.includes('besi')) return 'bi-sliders2-vertical';
      if (k.includes('kayu')) return 'bi-layers-fill';
      if (k.includes('alat')) return 'bi-tools';
      return 'bi-box-seam-fill';
    }

    async function loadPublicProducts() {
      try {
        const res = await fetch('api.php?action=get_public_products');
        const data = await res.json();
        if (data.status === 'success') {
          storeProducts = data.products || [];
          storeCategories = data.categories || [];
          renderCategoryFilters();
          renderStoreCatalog();
          syncCartWithLatestProducts();
          renderStoreCart();
        } else {
          document.getElementById('store-products-grid').innerHTML = `
            <div class="col-12 text-center py-5 text-danger small fw-bold">${data.message || 'Gagal memuat katalog.'}</div>
          `;
        }
      } catch (err) {
        console.error(err);
        document.getElementById('store-products-grid').innerHTML = `
          <div class="col-12 text-center py-5 text-danger small fw-bold">Gagal menghubungi server. Pastikan XAMPP Apache &amp; MySQL aktif.</div>
        `;
      }
    }

    function syncCartWithLatestProducts() {
      storeCart = storeCart.filter(ci => {
        const p = storeProducts.find(pr => pr.id === ci.productId);
        if (!p || p.stok <= 0) return false;
        if (ci.qty > p.stok) ci.qty = p.stok;
        ci.hargaNormal = p.harga;
        ci.satuan = p.satuan;
        applyWholesaleStore(ci, p);
        return true;
      });
      saveCartStorage();
    }

    function applyWholesaleStore(cartItem, product) {
      const tiers = Array.isArray(product.grosir) ? product.grosir : [];
      const matched = [...tiers]
        .sort((a, b) => b.min_qty - a.min_qty)
        .find(t => Number(cartItem.qty) >= Number(t.min_qty));
      if (matched) {
        cartItem.harga = Number(matched.harga_satuan);
        cartItem.isGrosir = true;
        cartItem.grosirMinQty = Number(matched.min_qty);
      } else {
        cartItem.harga = Number(product.harga);
        cartItem.isGrosir = false;
        cartItem.grosirMinQty = null;
      }
    }

    function renderCategoryFilters() {
      const wrap = document.getElementById('store-category-filters');
      const allCats = ['Semua', ...storeCategories];
      wrap.innerHTML = allCats.map(cat => {
        const safeCat = cat.replace(/'/g, "\\'");
        const label = cat === 'Semua' ? 'Semua Material' : cat;
        return `<button type="button" onclick="setStoreCategory('${safeCat}')" class="cat-chip ${activeStoreCategory === cat ? 'active' : ''}">${label}</button>`;
      }).join('');
    }

    function setStoreCategory(cat) {
      activeStoreCategory = cat;
      renderCategoryFilters();
      renderStoreCatalog();
    }

    function selectStoreColor(prodId, colorName, el) {
      selectedVariants[prodId] = colorName;
      const parent = el.parentElement;
      parent.querySelectorAll('.swatch-dot').forEach(b => b.classList.remove('active'));
      el.classList.add('active');
      const lbl = document.getElementById('store-color-lbl-' + prodId);
      if (lbl) lbl.innerText = colorName;
    }

    function renderStoreCatalog() {
      const q = (document.getElementById('store-search')?.value || '').trim().toLowerCase();
      const grid = document.getElementById('store-products-grid');

      const filtered = storeProducts.filter(p => {
        const matchCat = activeStoreCategory === 'Semua' || p.kategori === activeStoreCategory;
        const matchQ = !q ||
          p.nama.toLowerCase().includes(q) ||
          p.merk.toLowerCase().includes(q) ||
          p.kategori.toLowerCase().includes(q);
        return matchCat && matchQ;
      });

      document.getElementById('catalog-count-label').innerText = `${filtered.length} Material Tersedia`;

      if (filtered.length === 0) {
        grid.innerHTML = `
          <div class="col-12 text-center py-5 text-muted">
            <i class="bi bi-search fs-1 d-block mb-2 opacity-50"></i>
            <div class="fw-bold">Material tidak ditemukan</div>
            <div class="small">Coba kata kunci lain atau pilih kategori "Semua Material".</div>
          </div>
        `;
        return;
      }

      grid.innerHTML = filtered.map(p => {
        const thumbHtml = p.gambar
          ? `<img src="${p.gambar}" alt="${p.nama}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';" />
             <div class="placeholder-icon-wrap" style="display:none;"><i class="bi ${getCategoryIcon(p.kategori)}"></i></div>`
          : `<div class="placeholder-icon-wrap"><i class="bi ${getCategoryIcon(p.kategori)}"></i></div>`;

        let grosirBadge = '';
        if (Array.isArray(p.grosir) && p.grosir.length > 0) {
          const best = [...p.grosir].sort((a, b) => a.harga_satuan - b.harga_satuan)[0];
          grosirBadge = `
            <div class="mt-2 px-2 py-1 rounded-2 bg-success bg-opacity-10 text-success fw-bold" style="font-size:0.72rem;">
              <i class="bi bi-tags-fill me-1"></i>Grosir mulai ${formatRupiah(best.harga_satuan)} (&ge;${formatQty(best.min_qty)} ${p.satuan})
            </div>
          `;
        }

        let colorHtml = '';
        if (p.kategori.toLowerCase() === 'cat' && p.pilihan_warna) {
          const colors = p.pilihan_warna.split(',').map(c => {
            const parts = c.split(':');
            return { name: (parts[0] || '').trim(), hex: (parts[1] || '#CBD5E1').trim() };
          }).filter(c => c.name);
          if (colors.length > 0) {
            if (!selectedVariants[p.id]) selectedVariants[p.id] = colors[0].name;
            colorHtml = `
              <div class="mt-2 pt-2 border-top">
                <div class="d-flex justify-content-between small mb-1" style="font-size:0.72rem;">
                  <span class="text-muted">Varian Warna:</span>
                  <strong id="store-color-lbl-${p.id}" class="text-navy">${selectedVariants[p.id]}</strong>
                </div>
                <div class="d-flex flex-wrap gap-1.5">
                  ${colors.map(c => {
                    const safeName = c.name.replace(/'/g, "\\'");
                    return `<button type="button" title="${c.name}" onclick="selectStoreColor(${p.id}, '${safeName}', this)" style="background-color:${c.hex};" class="swatch-dot ${selectedVariants[p.id] === c.name ? 'active' : ''}"></button>`;
                  }).join('')}
                </div>
              </div>
            `;
          }
        }

        return `
          <div class="col">
            <div class="product-card">
              <div class="product-thumb">
                ${thumbHtml}
                <span class="badge bg-navy text-amber position-absolute top-0 start-0 m-2 px-2.5 py-1 rounded-pill" style="font-size:0.7rem;">
                  ${p.kategori}
                </span>
                <span class="badge bg-white text-navy border position-absolute bottom-0 end-0 m-2 px-2 py-1 rounded-pill shadow-sm" style="font-size:0.7rem;">
                  Stok: ${formatQty(p.stok)} ${p.satuan}
                </span>
              </div>
              <div class="p-3 d-flex flex-column flex-grow-1">
                <div class="small text-muted fw-semibold mb-1" style="font-size:0.74rem;">
                  ${p.merk} ${p.konversi ? '&bull; ' + p.konversi : ''}
                </div>
                <h6 class="fw-bold text-navy mb-2" style="line-height:1.35;">${p.nama}</h6>
                <div class="mt-auto">
                  <div class="fs-5 fw-extrabold text-navy" style="font-weight:800;">
                    ${formatRupiah(p.harga)}
                    <span class="small fw-normal text-muted" style="font-size:0.76rem;">/ ${p.satuan}</span>
                  </div>
                  ${grosirBadge}
                  ${colorHtml}
                  <button type="button" onclick="addToStoreCart(${p.id})" class="btn btn-navy w-100 rounded-3 mt-3 py-2 small">
                    <i class="bi bi-cart-plus-fill me-1"></i> Tambah ke Keranjang
                  </button>
                </div>
              </div>
            </div>
          </div>
        `;
      }).join('');
    }

    function addToStoreCart(prodId) {
      const p = storeProducts.find(pr => pr.id === prodId);
      if (!p) return;

      const varian = (p.kategori.toLowerCase() === 'cat' && p.pilihan_warna) ? (selectedVariants[p.id] || '') : '';
      const key = `${p.id}_${varian}`;

      const usedQty = storeCart.filter(c => c.productId === p.id).reduce((s, c) => s + Number(c.qty), 0);
      const remain = round2(p.stok - usedQty);

      const existing = storeCart.find(c => c.key === key);
      if (existing) {
        if (remain + 0.0001 < 1) {
          showToast(`Stok ${p.nama} tidak mencukupi (maksimal ${formatQty(p.stok)} ${p.satuan}).`, 'danger');
          return;
        }
        existing.qty = round2(existing.qty + 1);
        applyWholesaleStore(existing, p);
      } else {
        if (remain <= 0) {
          showToast(`Stok ${p.nama} habis.`, 'danger');
          return;
        }
        const initQty = remain < 1 ? remain : 1;
        const item = {
          key: key,
          productId: p.id,
          nama: varian ? `${p.nama} (${varian})` : p.nama,
          varian: varian,
          harga: p.harga,
          hargaNormal: p.harga,
          satuan: p.satuan,
          qty: initQty,
          isGrosir: false,
          grosirMinQty: null
        };
        applyWholesaleStore(item, p);
        storeCart.push(item);
      }

      saveCartStorage();
      renderStoreCart();
      showToast(`<i class="bi bi-check-circle-fill text-amber me-1"></i> ${p.nama} ditambahkan ke keranjang!`, 'success');
    }

    function updateStoreCartQty(key, delta) {
      const item = storeCart.find(c => c.key === key);
      if (!item) return;
      const next = round2(item.qty + delta);
      if (next <= 0) {
        removeStoreCartItem(key);
        return;
      }
      setStoreCartQty(key, next);
    }

    function setStoreCartQty(key, rawVal) {
      const item = storeCart.find(c => c.key === key);
      if (!item) return;
      const p = storeProducts.find(pr => pr.id === item.productId);
      if (!p) return;

      const parsed = round2(parseFloat(String(rawVal).replace(',', '.')));
      if (isNaN(parsed) || parsed <= 0) {
        removeStoreCartItem(key);
        return;
      }

      const otherQty = storeCart.filter(c => c.productId === p.id && c.key !== key).reduce((s, c) => s + Number(c.qty), 0);
      const maxAllowed = Math.max(0, round2(p.stok - otherQty));

      if (parsed > maxAllowed + 0.0001) {
        showToast(`Stok ${p.nama} tersisa ${formatQty(maxAllowed)} ${p.satuan}.`, 'danger');
        item.qty = maxAllowed;
      } else {
        item.qty = parsed;
      }

      if (item.qty <= 0) {
        removeStoreCartItem(key);
        return;
      }
      applyWholesaleStore(item, p);
      saveCartStorage();
      renderStoreCart();
    }

    function removeStoreCartItem(key) {
      storeCart = storeCart.filter(c => c.key !== key);
      saveCartStorage();
      renderStoreCart();
    }

    function renderStoreCart() {
      const listEl = document.getElementById('store-cart-items');
      const summaryEl = document.getElementById('store-cart-summary');
      const formEl = document.getElementById('store-checkout-form');

      const totalItems = storeCart.length;
      document.getElementById('store-cart-badge').innerText = totalItems;
      document.getElementById('store-cart-badge-mobile').innerText = totalItems;

      if (storeCart.length === 0) {
        listEl.innerHTML = `
          <div class="text-center py-5 text-muted">
            <i class="bi bi-cart-x fs-1 d-block mb-2 opacity-50"></i>
            <div class="fw-bold text-navy">Keranjang Masih Kosong</div>
            <div class="small">Pilih material bangunan di katalog untuk mulai memesan.</div>
          </div>
        `;
        summaryEl.classList.add('d-none');
        formEl.classList.add('d-none');
        return;
      }

      summaryEl.classList.remove('d-none');
      formEl.classList.remove('d-none');

      let subtotal = 0;
      listEl.innerHTML = storeCart.map(item => {
        const prod = storeProducts.find(pr => pr.id === item.productId);
        if (prod) applyWholesaleStore(item, prod);
        const lineTotal = Math.round(item.harga * item.qty);
        subtotal += lineTotal;
        const safeKey = item.key.replace(/'/g, "\\'");

        const grosirTag = item.isGrosir
          ? `<span class="badge bg-success ms-1" style="font-size:0.65rem;">GROSIR &ge;${formatQty(item.grosirMinQty)}</span>`
          : '';
        const strike = item.isGrosir && item.hargaNormal > item.harga
          ? `<span class="text-decoration-line-through text-muted me-1">${formatRupiah(item.hargaNormal)}</span>`
          : '';

        return `
          <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <div class="fw-bold small text-navy">${item.nama}${grosirTag}</div>
                  <div class="text-muted" style="font-size:0.75rem;">${strike}<strong class="text-dark">${formatRupiah(item.harga)}</strong> / ${item.satuan}</div>
                </div>
                <button type="button" onclick="removeStoreCartItem('${safeKey}')" class="btn btn-link text-danger p-0" title="Hapus">
                  <i class="bi bi-trash3"></i>
                </button>
              </div>
              <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                <div class="input-group input-group-sm" style="width: 138px;">
                  <button class="btn btn-outline-secondary fw-bold" type="button" onclick="updateStoreCartQty('${safeKey}', -1)">-</button>
                  <input type="number" step="0.01" min="0.01" value="${formatQty(item.qty)}" onchange="setStoreCartQty('${safeKey}', this.value)" class="form-control text-center fw-bold" title="Mendukung qty desimal (misal: 0.5, 1.5)" />
                  <button class="btn btn-outline-secondary fw-bold" type="button" onclick="updateStoreCartQty('${safeKey}', 1)">+</button>
                </div>
                <div class="fw-bold text-navy small">${formatRupiah(lineTotal)}</div>
              </div>
            </div>
          </div>
        `;
      }).join('');

      const tax = Math.round(subtotal * 0.11);
      const total = subtotal + tax;

      document.getElementById('cart-sub-text').innerText = formatRupiah(subtotal);
      document.getElementById('cart-tax-text').innerText = formatRupiah(tax);
      document.getElementById('cart-tot-text').innerText = formatRupiah(total);
    }

    function toggleAlamatField() {
      const isKirim = document.getElementById('pick-kirim').checked;
      const wrap = document.getElementById('co-alamat-wrap');
      const input = document.getElementById('co-alamat');
      if (isKirim) {
        wrap.classList.remove('d-none');
        input.required = true;
      } else {
        wrap.classList.add('d-none');
        input.required = false;
      }
    }

    async function submitOnlineOrder(e) {
      e.preventDefault();
      const errBox = document.getElementById('co-error-box');
      const btn = document.getElementById('co-submit-btn');
      errBox.classList.add('d-none');

      if (storeCart.length === 0) return;

      const metodePengambilan = document.querySelector('input[name="co-pengambilan"]:checked')?.value || 'ambil_toko';
      const payload = {
        nama_pembeli: document.getElementById('co-nama').value.trim(),
        no_hp: document.getElementById('co-hp').value.trim(),
        metode_pengambilan: metodePengambilan,
        alamat: document.getElementById('co-alamat').value.trim(),
        metode_pembayaran: document.getElementById('co-pembayaran').value,
        catatan_pembeli: document.getElementById('co-catatan').value.trim(),
        cart: storeCart.map(c => ({
          productId: c.productId,
          qty: c.qty,
          varian: c.varian || ''
        }))
      };

      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses Pesanan...';

      try {
        const res = await fetch('api.php?action=create_online_order', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.status === 'success') {
          const ord = data.order;
          lastCreatedOrderNo = ord.nota_no;
          lastCreatedOrderObj = ord;
          lastSnapToken = data.snap_token || ord.snap_token || null;

          // Kosongkan keranjang & refresh stok katalog
          storeCart = [];
          saveCartStorage();
          document.getElementById('store-checkout-form').reset();
          toggleAlamatField();
          renderStoreCart();
          loadPublicProducts();

          // Tutup offcanvas
          const offEl = document.getElementById('cartOffcanvas');
          const offInst = bootstrap.Offcanvas.getInstance(offEl);
          if (offInst) offInst.hide();

          // Jika pembayaran QRIS Midtrans, langsung buka popup Snap QRIS Sandbox
          if (lastSnapToken && typeof window.snap !== 'undefined') {
            openMidtransSnapPopup(lastSnapToken, ord);
          } else {
            showOrderSuccessModal(ord);
          }
        } else {
          errBox.innerText = data.message || 'Gagal membuat pesanan.';
          errBox.classList.remove('d-none');
        }
      } catch (err) {
        console.error(err);
        errBox.innerText = 'Gagal menghubungi server. Periksa koneksi Anda.';
        errBox.classList.remove('d-none');
      } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Kirim Pesanan Sekarang';
      }
    }

    function showOrderSuccessModal(ord) {
      document.getElementById('succ-order-no').innerText = ord.nota_no;
      const modeTxt = ord.metode_pengambilan === 'kirim_alamat'
        ? `Kirim ke Alamat (${ord.alamat_pengiriman})`
        : 'Ambil Sendiri di Toko';

      const payBadge = document.getElementById('succ-pay-badge');
      const payBtn = document.getElementById('succ-pay-qris-btn');
      const chkBtn = document.getElementById('succ-check-qris-btn');
      const pStat = ord.payment_status || 'unpaid';

      if (pStat === 'paid') {
        payBadge.innerText = '✓ PEMBAYARAN LUNAS (TERVERIFIKASI MIDTRANS)';
        payBadge.className = 'badge bg-success text-white rounded-pill px-3 py-2';
        payBtn.classList.add('d-none');
        chkBtn.classList.add('d-none');
      } else if (pStat === 'pending' && (ord.snap_token || lastSnapToken)) {
        payBadge.innerText = '⏳ MENUNGGU PEMBAYARAN QRIS MIDTRANS';
        payBadge.className = 'badge bg-warning text-dark rounded-pill px-3 py-2';
        payBtn.classList.remove('d-none');
        chkBtn.classList.remove('d-none');
      } else if (pStat === 'expired' || pStat === 'failed') {
        payBadge.innerText = '✕ PEMBAYARAN QRIS KEDALUWARSA / GAGAL';
        payBadge.className = 'badge bg-danger text-white rounded-pill px-3 py-2';
        payBtn.classList.add('d-none');
        chkBtn.classList.add('d-none');
      } else {
        payBadge.innerText = '💵 BAYAR DI TOKO / COD SAAT TERIMA BARANG';
        payBadge.className = 'badge bg-secondary text-white rounded-pill px-3 py-2';
        payBtn.classList.add('d-none');
        chkBtn.classList.add('d-none');
      }

      document.getElementById('succ-order-detail').innerHTML = `
        <div class="d-flex justify-content-between mb-1"><span class="text-muted">Pemesan:</span><strong>${ord.pelanggan} (${ord.no_hp_pembeli})</strong></div>
        <div class="d-flex justify-content-between mb-1"><span class="text-muted">Pengambilan:</span><strong class="text-end">${modeTxt}</strong></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Pembayaran:</span><strong>${ord.metode_pembayaran}</strong></div>
        <div class="border-top pt-2 mb-2">
          ${(ord.items || []).map(it => `
            <div class="d-flex justify-content-between">
              <span>${it.nama} x ${formatQty(it.qty)} ${it.satuan}</span>
              <strong>${formatRupiah(it.subtotal_item !== undefined ? it.subtotal_item : Math.round(it.harga * it.qty))}</strong>
            </div>
          `).join('')}
        </div>
        <div class="d-flex justify-content-between border-top pt-2 fs-6">
          <strong>Total (+PPN 11%):</strong>
          <strong class="text-amber">${formatRupiah(ord.total)}</strong>
        </div>
      `;

      const waText = encodeURIComponent(`Halo Toko Bangunan BuildTrust, saya baru saja membuat pesanan online dengan Nomor Order *${ord.nota_no}* atas nama *${ord.pelanggan}* senilai *${formatRupiah(ord.total)}*. Mohon konfirmasinya.`);
      document.getElementById('succ-wa-link').href = `https://wa.me/6282398061620?text=${waText}`;

      const modalEl = document.getElementById('orderSuccessModal');
      bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    function openMidtransSnapPopup(snapToken, orderObj, onAfterSync = null) {
      if (!snapToken || typeof window.snap === 'undefined') {
        showToast('Midtrans Snap JS belum siap. Pastikan koneksi internet aktif.', 'danger');
        if (orderObj) showOrderSuccessModal(orderObj);
        return;
      }

      window.snap.pay(snapToken, {
        onSuccess: async function(result) {
          showToast('Pembayaran QRIS diterima! Memverifikasi ke Midtrans...', 'success');
          const verify = await verifyMidtransStatus(orderObj ? orderObj.nota_no : result.order_id);
          if (orderObj) {
            orderObj.payment_status = verify?.payment_status || 'paid';
            showOrderSuccessModal(orderObj);
          }
          if (typeof onAfterSync === 'function') onAfterSync();
        },
        onPending: function(result) {
          showToast('Pembayaran QRIS masih menunggu penyelesaian.', 'dark');
          if (orderObj) showOrderSuccessModal(orderObj);
          if (typeof onAfterSync === 'function') onAfterSync();
        },
        onError: function(result) {
          showToast('Pembayaran QRIS gagal atau dibatalkan. Anda dapat mencoba lagi.', 'danger');
          if (orderObj) showOrderSuccessModal(orderObj);
        },
        onClose: function() {
          showToast('Popup pembayaran ditutup. Anda bisa melanjutkan bayar QRIS kapan saja.', 'dark');
          if (orderObj) showOrderSuccessModal(orderObj);
        }
      });
    }

    async function verifyMidtransStatus(orderId) {
      try {
        const res = await fetch('api.php?action=check_midtrans_status&order_id=' + encodeURIComponent(orderId));
        const data = await res.json();
        if (data.status === 'success') {
          showToast(data.message, data.payment_status === 'paid' ? 'success' : 'dark');
          return data;
        }
      } catch (e) {
        console.error(e);
      }
      return null;
    }

    function retryMidtransPayment() {
      if (!lastSnapToken || !lastCreatedOrderObj) return;
      const modalEl = document.getElementById('orderSuccessModal');
      const inst = bootstrap.Modal.getInstance(modalEl);
      if (inst) inst.hide();
      openMidtransSnapPopup(lastSnapToken, lastCreatedOrderObj);
    }

    async function checkLastOrderMidtransStatus() {
      if (!lastCreatedOrderObj) return;
      const res = await verifyMidtransStatus(lastCreatedOrderObj.nota_no);
      if (res) {
        lastCreatedOrderObj.payment_status = res.payment_status;
        showOrderSuccessModal(lastCreatedOrderObj);
      }
    }

    function payTrackedOrderQris(snapToken, notaNo) {
      const trackEl = document.getElementById('trackOrderModal');
      const inst = bootstrap.Modal.getInstance(trackEl);
      if (inst) inst.hide();
      openMidtransSnapPopup(snapToken, { nota_no: notaNo }, () => {
        document.getElementById('track-query-input').value = notaNo;
        bootstrap.Modal.getOrCreateInstance(trackEl).show();
        fetchTrackOrder(notaNo);
      });
    }

    async function checkTrackedOrderQris(notaNo) {
      await verifyMidtransStatus(notaNo);
      fetchTrackOrder(notaNo);
    }

    function copyOrderCode() {
      if (!lastCreatedOrderNo) return;
      navigator.clipboard?.writeText(lastCreatedOrderNo).then(() => {
        showToast(`Kode Order ${lastCreatedOrderNo} disalin!`, 'success');
      });
    }

    function openTrackFromSuccess() {
      const succEl = document.getElementById('orderSuccessModal');
      const succInst = bootstrap.Modal.getInstance(succEl);
      if (succInst) succInst.hide();

      document.getElementById('track-query-input').value = lastCreatedOrderNo;
      const trackModal = new bootstrap.Modal(document.getElementById('trackOrderModal'));
      trackModal.show();
      fetchTrackOrder(lastCreatedOrderNo);
    }

    function handleTrackOrderSubmit(e) {
      e.preventDefault();
      const q = document.getElementById('track-query-input').value.trim();
      if (!q) return;
      fetchTrackOrder(q);
    }

    function getStatusInfo(status) {
      const map = {
        menunggu_konfirmasi: { label: 'Menunggu Konfirmasi Toko', badge: 'bg-warning text-dark', step: 1 },
        diproses: { label: 'Sedang Diproses / Disiapkan', badge: 'bg-info text-dark', step: 2 },
        siap_diambil: { label: 'Siap Diambil di Toko', badge: 'bg-primary text-white', step: 3 },
        dikirim: { label: 'Sedang Dikirim ke Alamat', badge: 'bg-primary text-white', step: 3 },
        selesai: { label: 'Pesanan Selesai', badge: 'bg-success text-white', step: 4 },
        dibatalkan: { label: 'Pesanan Dibatalkan', badge: 'bg-danger text-white', step: 0 }
      };
      return map[status] || map.menunggu_konfirmasi;
    }

    async function fetchTrackOrder(query) {
      const container = document.getElementById('track-results-container');
      container.innerHTML = `
        <div class="text-center py-4 text-muted small">
          <div class="spinner-border spinner-border-sm text-warning me-1"></div> Mencari pesanan...
        </div>
      `;

      try {
        const res = await fetch('api.php?action=track_online_order&query=' + encodeURIComponent(query));
        const data = await res.json();

        if (data.status === 'success' && Array.isArray(data.orders) && data.orders.length > 0) {
          container.innerHTML = data.orders.map(o => {
            const st = getStatusInfo(o.status_pesanan);
            const step3Label = o.metode_pengambilan === 'kirim_alamat' ? 'Dikirim' : 'Siap Diambil';

            const stepperHtml = o.status_pesanan === 'dibatalkan'
              ? `<div class="alert alert-danger py-2 px-3 small fw-bold mb-3"><i class="bi bi-x-circle-fill me-1"></i> Pesanan ini telah dibatalkan oleh toko.</div>`
              : `
                <div class="d-flex justify-content-between align-items-start my-3 px-1">
                  ${[
                    { num: 1, label: 'Konfirmasi' },
                    { num: 2, label: 'Diproses' },
                    { num: 3, label: step3Label },
                    { num: 4, label: 'Selesai' }
                  ].map(s => {
                    const cls = st.step > s.num ? 'done' : (st.step === s.num ? 'current' : '');
                    const icon = st.step > s.num ? '<i class="bi bi-check-lg"></i>' : s.num;
                    return `
                      <div class="track-step ${cls}">
                        <div class="track-dot">${icon}</div>
                        <div class="mt-1 fw-bold" style="font-size:0.7rem;">${s.label}</div>
                      </div>
                    `;
                  }).join('')}
                </div>
              `;

            return `
              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 border-bottom">
                    <div>
                      <span class="font-monospace fw-bolder text-navy fs-6">${o.nota_no}</span>
                      <div class="small text-muted">${o.tanggal} &bull; ${o.pelanggan}</div>
                    </div>
                    <span class="badge ${st.badge} rounded-pill px-3 py-2">${st.label}</span>
                  </div>

                  ${stepperHtml}

                  <div class="bg-light rounded-3 p-2.5 small mb-2">
                    ${(o.items || []).map(it => `
                      <div class="d-flex justify-content-between">
                        <span>${it.nama} &times; ${formatQty(it.qty)} ${it.satuan}</span>
                        <strong>${formatRupiah(Math.round(it.harga * it.qty))}</strong>
                      </div>
                    `).join('')}
                  </div>

                  <div class="d-flex flex-wrap justify-content-between align-items-center small pt-1 gap-2">
                    <div class="text-muted">
                      <i class="bi ${o.metode_pengambilan === 'kirim_alamat' ? 'bi-truck' : 'bi-shop'} text-amber me-1"></i>
                      ${o.metode_pengambilan === 'kirim_alamat' ? ('Kirim: ' + (o.alamat_pengiriman || '-')) : 'Ambil di Toko'}
                      &bull; ${o.metode_pembayaran}
                      ${o.payment_status === 'paid'
                        ? '<span class="badge bg-success ms-1">LUNAS</span>'
                        : (o.payment_status === 'pending'
                            ? '<span class="badge bg-warning text-dark ms-1">MENUNGGU QRIS</span>'
                            : '')}
                    </div>
                    <div class="fw-bolder text-navy fs-6">Total: <span class="text-amber">${formatRupiah(o.total)}</span></div>
                  </div>
                  ${(o.payment_status === 'pending' && o.snap_token && o.status_pesanan !== 'dibatalkan')
                    ? `<div class="d-flex gap-2 mt-2 pt-2 border-top">
                        <button type="button" onclick="payTrackedOrderQris('${o.snap_token}', '${o.nota_no}')" class="btn btn-navy btn-sm rounded-3 fw-bold">
                          <i class="bi bi-qr-code-scan text-amber me-1"></i> Bayar QRIS Sekarang
                        </button>
                        <button type="button" onclick="checkTrackedOrderQris('${o.nota_no}')" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold">
                          <i class="bi bi-arrow-clockwise me-1"></i> Cek Status Bayar
                        </button>
                      </div>`
                    : ''}
                </div>
              </div>
            `;
          }).join('');
        } else {
          container.innerHTML = `
            <div class="alert alert-warning rounded-3 small fw-semibold text-center mb-0">
              <i class="bi bi-exclamation-triangle-fill me-1"></i>
              ${data.message || 'Pesanan tidak ditemukan. Pastikan Nomor Order atau Nomor HP sudah benar.'}
            </div>
          `;
        }
      } catch (err) {
        console.error(err);
        container.innerHTML = `<div class="alert alert-danger small">Gagal menghubungi server pelacakan pesanan.</div>`;
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadPublicProducts();
    });
  </script>
</body>
</html>
