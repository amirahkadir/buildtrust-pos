<?php
// Landing page BuildTrust POS - disesuaikan ke referensi navy & gold tanpa mengubah backend/DB
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BuildTrust POS — Sistem Keuangan & Stok Toko Material</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --navy-950: #08172b;
      --navy-900: #0f294a;
      --navy-800: #163863;
      --gold-500: #d99b26;
      --gold-400: #eab338;
      --bg-page: #f4f6f9;
      --surface: #ffffff;
      --text-main: #0f294a;
      --text-muted: #5a6778;
      --border: #e3e8ef;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
      background: var(--bg-page);
      color: var(--text-main);
      line-height: 1.6;
    }
    a { color: inherit; text-decoration: none; }
    img { display: block; max-width: 100%; }

    /* Navbar */
    .topbar {
      position: sticky; top: 0; z-index: 50;
      background: rgba(11, 31, 58, 0.94);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .container { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
    .nav-inner {
      display: flex; align-items: center; justify-content: space-between;
      height: 74px; gap: 16px;
    }
    .brand { display: flex; align-items: center; gap: 10px; color: #fff; font-weight: 800; letter-spacing: 0.4px; }
    .brand-mark {
      width: 34px; height: 34px; border-radius: 8px;
      border: 2px solid var(--gold-400);
      display: grid; place-items: center; color: var(--gold-400); font-size: 15px;
    }
    .brand small { display: block; font-size: 10px; font-weight: 700; color: var(--gold-400); letter-spacing: 1.4px; margin-top: -4px; }
    .nav-links { display: flex; gap: 22px; color: rgba(255,255,255,0.86); font-size: 13.5px; font-weight: 500; }
    .nav-links a:hover { color: var(--gold-400); }
    .nav-actions { display: flex; gap: 10px; align-items: center; }
    .btn-gold {
      background: var(--gold-500); color: var(--navy-950); font-weight: 700;
      padding: 10px 18px; border-radius: 7px; font-size: 13.5px; border: none; cursor: pointer;
    }
    .btn-gold:hover { background: var(--gold-400); }
    .btn-outline-light {
      border: 1px solid rgba(255,255,255,0.28); color: #fff; font-weight: 600;
      padding: 9px 15px; border-radius: 7px; font-size: 13.5px;
    }
    .btn-outline-light:hover { border-color: var(--gold-400); color: var(--gold-400); }

    /* Hero */
    .hero {
      position: relative;
      min-height: 540px;
      display: flex; align-items: center;
      background:
        linear-gradient(90deg, rgba(8,23,43,0.94) 0%, rgba(15,41,74,0.82) 52%, rgba(15,41,74,0.25) 100%),
        url("Nova-Bootstrap5_beta1-1.0.0/assets/img/hero/hero-material.jpg") center/cover no-repeat,
        var(--navy-900);
      color: #fff;
      padding: 72px 0 110px;
    }
    .hero-content { max-width: 600px; }
    .hero-kicker { color: var(--gold-400); font-weight: 700; font-size: 13px; letter-spacing: 0.4px; margin-bottom: 12px; }
    .hero h1 { font-size: clamp(32px, 4.4vw, 48px); line-height: 1.14; font-weight: 800; margin-bottom: 18px; }
    .hero p { color: rgba(255,255,255,0.84); font-size: 15.5px; margin-bottom: 28px; }
    .hero-cta { display: flex; flex-wrap: wrap; gap: 12px; }

    /* Metrics strip */
    .metrics-wrap { margin-top: -54px; position: relative; z-index: 10; }
    .metrics-bar {
      background: var(--navy-950);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 12px;
      padding: 24px 28px;
      display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;
      color: #fff;
      box-shadow: 0 18px 40px rgba(8,23,43,0.18);
    }
    .metric { display: flex; gap: 14px; align-items: center; }
    .metric-ico {
      width: 44px; height: 44px; border-radius: 10px; flex-shrink: 0;
      border: 1px solid rgba(234,179,56,0.45); color: var(--gold-400);
      display: grid; place-items: center; font-weight: 800;
    }
    .metric strong { font-size: 24px; display: block; line-height: 1.1; }
    .metric span { font-size: 12px; color: rgba(255,255,255,0.72); }

    /* Sections */
    section { padding: 76px 0; }
    .section-tag { font-size: 11.5px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: var(--gold-500); margin-bottom: 8px; }
    .section-title { font-size: clamp(26px, 3vw, 36px); font-weight: 800; line-height: 1.2; margin-bottom: 14px; }

    /* About + 3 Pillars */
    .about-grid { display: grid; grid-template-columns: 320px 1fr; gap: 36px; align-items: start; }
    .pillars-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .card {
      background: var(--surface); border: 1px solid var(--border);
      border-radius: 12px; padding: 26px 22px;
      box-shadow: 0 6px 20px rgba(15,41,74,0.04);
    }
    .pillar-ico {
      width: 54px; height: 54px; border-radius: 50%; margin: 0 auto 14px;
      border: 1.5px solid var(--gold-400); color: var(--gold-500);
      display: grid; place-items: center; font-weight: 800; font-size: 20px;
    }
    .card h3 { font-size: 17px; margin-bottom: 8px; text-align: center; }
    .card p { font-size: 13.5px; color: var(--text-muted); text-align: center; }

    /* Modules */
    .modules-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
    .mod-card {
      background: var(--surface); border: 1px solid var(--border);
      border-radius: 12px; overflow: hidden; display: flex; flex-direction: column;
    }
    .mod-thumb {
      height: 155px; background: var(--navy-800) center/cover no-repeat;
      position: relative;
    }
    .mod-badge {
      position: absolute; left: 16px; bottom: -18px;
      width: 40px; height: 40px; border-radius: 9px;
      background: var(--gold-500); color: var(--navy-950);
      display: grid; place-items: center; font-weight: 800;
      box-shadow: 0 6px 14px rgba(15,41,74,0.18);
    }
    .mod-body { padding: 28px 20px 20px; flex: 1; display: flex; flex-direction: column; }
    .mod-body h3 { font-size: 16.5px; margin-bottom: 6px; }
    .mod-body p { font-size: 13px; color: var(--text-muted); flex: 1; margin-bottom: 14px; }
    .mod-link { font-size: 13px; font-weight: 700; color: var(--navy-900); }
    .mod-link:hover { color: var(--gold-500); }

    /* Articles */
    .articles-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 24px; }
    .articles-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
    .art-card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
    .art-thumb { height: 165px; background: #dce3ec center/cover no-repeat; }
    .art-body { padding: 18px 20px 22px; }
    .art-date { font-size: 11.5px; color: var(--text-muted); margin-bottom: 6px; }
    .art-body h3 { font-size: 16px; margin-bottom: 8px; }
    .art-body p { font-size: 13px; color: var(--text-muted); margin-bottom: 12px; }

    /* CTA Banner */
    .cta-banner {
      background: linear-gradient(120deg, var(--navy-950) 0%, var(--navy-900) 68%, var(--gold-500) 145%);
      color: #fff; padding: 42px 0;
    }
    .cta-inner { display: flex; justify-content: space-between; align-items: center; gap: 24px; flex-wrap: wrap; }
    .cta-inner h2 { font-size: 26px; font-weight: 800; }
    .cta-inner p { color: rgba(255,255,255,0.82); font-size: 14px; }

    /* Footer */
    footer { background: var(--navy-950); color: rgba(255,255,255,0.78); padding: 56px 0 28px; font-size: 13px; }
    .foot-grid { display: grid; grid-template-columns: 1.4fr repeat(4, 1fr); gap: 28px; margin-bottom: 36px; }
    footer h4 { color: #fff; font-size: 13.5px; margin-bottom: 12px; }
    footer ul { list-style: none; display: grid; gap: 8px; }
    footer a:hover { color: var(--gold-400); }
    .foot-bottom {
      border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;
      display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; font-size: 12px;
    }

    @media (max-width: 960px) {
      .nav-links { display: none; }
      .metrics-bar { grid-template-columns: repeat(2, 1fr); }
      .about-grid, .pillars-grid, .modules-grid, .articles-grid, .foot-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="container nav-inner">
      <a class="brand" href="index.php">
        <span class="brand-mark">BT</span>
        <span>BUILDTRUST<small>POS & AKUNTANSI</small></span>
      </a>
      <nav class="nav-links">
        <a href="#tentang">Tentang Kami</a>
        <a href="#fitur">Fitur Utama</a>
        <a href="store.php">Katalog / POS</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="#edukasi">Panduan</a>
      </nav>
      <div class="nav-actions">
        <a class="btn-gold" href="store.php">Belanja Konsumen</a>
        <a class="btn-outline-light" href="dashboard.php">Masuk Staff</a>
      </div>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <div class="hero-kicker">Satu Sistem. Ribuan Kemudahan.</div>
        <h1>Membangun Efisiensi, Mengoptimalkan Transaksi Toko Material.</h1>
        <p>BuildTrust POS adalah sistem kasir dan inventaris terintegrasi untuk toko bahan bangunan, kontraktor, grosir, supplier, hingga pelaporan keuangan dalam satu platform.</p>
        <div class="hero-cta">
          <a class="btn-gold" href="dashboard.php">Mulai Coba Gratis →</a>
          <a class="btn-outline-light" href="#fitur">Pelajari Fitur POS</a>
        </div>
      </div>
    </div>
  </section>

  <div class="container metrics-wrap">
    <div class="metrics-bar">
      <div class="metric"><div class="metric-ico">12+</div><div><strong>12+</strong><span>Modul Kasir & Inventaris</span></div></div>
      <div class="metric"><div class="metric-ico">16</div><div><strong>16</strong><span>Integrasi Laporan & Pajak</span></div></div>
      <div class="metric"><div class="metric-ico">8</div><div><strong>8</strong><span>Alur Supplier & PO</span></div></div>
      <div class="metric"><div class="metric-ico">203+</div><div><strong>203+</strong><span>Log Aktivitas & Audit</span></div></div>
    </div>
  </div>

  <section id="tentang">
    <div class="container about-grid">
      <div>
        <div class="section-tag">Tentang BuildTrust POS</div>
        <h2 class="section-title">Lebih Cepat, Lebih Akurat, Bisnis Semakin Kuat</h2>
        <p style="color:var(--text-muted);font-size:14px;margin-bottom:20px;">BuildTrust POS membantu pengelolaan kasir, stok material, dan jurnal akuntansi ganda secara real-time untuk toko bangunan dan mitra usahanya.</p>
        <a class="btn-gold" href="dashboard.php">Selengkapnya →</a>
      </div>
      <div class="pillars-grid">
        <div class="card"><div class="pillar-ico">V</div><h3>Visi</h3><p>Menghadirkan sistem POS dan stok bahan bangunan yang modern, transparan, dan mudah diakses.</p></div>
        <div class="card"><div class="pillar-ico">M</div><h3>Misi</h3><p>Mempercepat transaksi kasir, mencegah selisih stok, dan menyajikan laporan keuangan otomatis.</p></div>
        <div class="card"><div class="pillar-ico">N</div><h3>Nilai Kami</h3><p>Akurasi data, keamanan transaksi, dan keandalan operasional untuk pemilik toko.</p></div>
      </div>
    </div>
  </section>

  <section id="fitur" style="padding-top:0;">
    <div class="container">
      <div class="section-tag">Fitur Utama</div>
      <h2 class="section-title">Satu Platform. Solusi Lengkap Toko Material.</h2>
      <div class="modules-grid">
        <article class="mod-card">
          <div class="mod-thumb" style="background-image:url('Nova-Bootstrap5_beta1-1.0.0/assets/img/modules/kasir.jpg');"><div class="mod-badge">01</div></div>
          <div class="mod-body"><h3>Kasir & Transaksi</h3><p>Transaksi cepat, cetak struk, dan pencatatan pembayaran tunai maupun non-tunai.</p><a class="mod-link" href="store.php">Lihat Modul →</a></div>
        </article>
        <article class="mod-card">
          <div class="mod-thumb" style="background-image:url('Nova-Bootstrap5_beta1-1.0.0/assets/img/modules/stok.jpg');"><div class="mod-badge">02</div></div>
          <div class="mod-body"><h3>Manajemen Stok</h3><p>Pantau semen, cat, besi, bata, dan material lain dengan kartu stok real-time.</p><a class="mod-link" href="dashboard.php">Lihat Modul →</a></div>
        </article>
        <article class="mod-card">
          <div class="mod-thumb" style="background-image:url('Nova-Bootstrap5_beta1-1.0.0/assets/img/modules/supplier.jpg');"><div class="mod-badge">03</div></div>
          <div class="mod-body"><h3>Manajemen Supplier</h3><p>Kelola pemasok, surat jalan, pembelian, dan riwayat pengiriman material.</p><a class="mod-link" href="dashboard.php">Lihat Modul →</a></div>
        </article>
        <article class="mod-card">
          <div class="mod-thumb" style="background-image:url('Nova-Bootstrap5_beta1-1.0.0/assets/img/modules/grosir.jpg');"><div class="mod-badge">04</div></div>
          <div class="mod-body"><h3>Harga Grosir & Diskon</h3><p>Atur harga bertingkat untuk kontraktor, tukang, dan pembelian partai besar.</p><a class="mod-link" href="store.php">Lihat Modul →</a></div>
        </article>
        <article class="mod-card">
          <div class="mod-thumb" style="background-image:url('Nova-Bootstrap5_beta1-1.0.0/assets/img/modules/riwayat.jpg');"><div class="mod-badge">05</div></div>
          <div class="mod-body"><h3>Riwayat Transaksi</h3><p>Telusuri nota, retur barang, dan status pembayaran kapan saja.</p><a class="mod-link" href="dashboard.php">Lihat Modul →</a></div>
        </article>
        <article class="mod-card">
          <div class="mod-thumb" style="background-image:url('Nova-Bootstrap5_beta1-1.0.0/assets/img/modules/jurnal.jpg');"><div class="mod-badge">06</div></div>
          <div class="mod-body"><h3>Jurnal Keuangan</h3><p>Posting jurnal otomatis, neraca, dan laba rugi tanpa rekap manual.</p><a class="mod-link" href="dashboard.php">Lihat Modul →</a></div>
        </article>
      </div>
    </div>
  </section>

  <section id="edukasi" style="padding-top:0;">
    <div class="container">
      <div class="articles-head">
        <div>
          <div class="section-tag">Panduan & Update</div>
          <h2 class="section-title" style="margin-bottom:0;">Edukasi & Tips Kelola Bisnis Bahan Bangunan</h2>
        </div>
        <a class="mod-link" href="dashboard.php">Lihat Semua Panduan →</a>
      </div>
      <div class="articles-grid">
        <article class="art-card"><div class="art-thumb"></div><div class="art-body"><div class="art-date">29 Des 2026</div><h3>Tips Menyimpan Stok Semen di Gudang</h3><p>Hindari kelembapan lantai dan tumpukan berlebih agar semen tidak membatu.</p><a class="mod-link" href="dashboard.php">Baca Selengkapnya →</a></div></article>
        <article class="art-card"><div class="art-thumb"></div><div class="art-body"><div class="art-date">16 Des 2026</div><h3>Mengatur Harga Grosir Bertingkat</h3><p>Strategi margin yang sehat untuk pelanggan kontraktor dan tukang tetap.</p><a class="mod-link" href="dashboard.php">Baca Selengkapnya →</a></div></article>
        <article class="art-card"><div class="art-thumb"></div><div class="art-body"><div class="art-date">19 Des 2026</div><h3>Manfaat Jurnal Otomatis Toko Material</h3><p>Kurangi selisih kas dan percepat tutup buku bulanan tim keuangan.</p><a class="mod-link" href="dashboard.php">Baca Selengkapnya →</a></div></article>
      </div>
    </div>
  </section>

  <section class="cta-banner">
    <div class="container cta-inner">
      <div>
        <h2>Bersama BuildTrust POS, Kembangkan Bisnis Toko Material Anda</h2>
        <p>Siap dipakai untuk operasional kasir harian, stok gudang, dan laporan keuangan.</p>
      </div>
      <a class="btn-gold" href="dashboard.php">Hubungi / Masuk →</a>
    </div>
  </section>

  <footer>
    <div class="container">
      <div class="foot-grid">
        <div>
          <div class="brand" style="margin-bottom:10px;"><span class="brand-mark">BT</span><span>BUILDTRUST<small>POS & AKUNTANSI</small></span></div>
          <p>Sistem kasir, inventaris, dan pencatatan keuangan untuk toko bahan bangunan.</p>
        </div>
        <div><h4>Navigasi</h4><ul><li><a href="index.php">Beranda</a></li><li><a href="#fitur">Fitur POS</a></li><li><a href="store.php">Katalog</a></li><li><a href="dashboard.php">Dashboard</a></li></ul></div>
        <div><h4>Modul Sistem</h4><ul><li><a href="store.php">Kasir POS</a></li><li><a href="dashboard.php">Stok Material</a></li><li><a href="dashboard.php">Supplier</a></li><li><a href="dashboard.php">Jurnal</a></li></ul></div>
        <div><h4>Sumber Daya</h4><ul><li><a href="#tentang">Tentang Kami</a></li><li><a href="#edukasi">Panduan</a></li><li><a href="dashboard.php">Bantuan</a></li></ul></div>
        <div><h4>Kontak</h4><ul><li>Gudang BuildTrust POS</li><li>support@buildtrust-pos.local</li><li>Senin–Sabtu, 08.00–17.00</li></ul></div>
      </div>
      <div class="foot-bottom">
        <span>© 2026 BuildTrust POS. All Rights Reserved.</span>
        <span>Sitemap · Kebijakan Privasi</span>
      </div>
    </div>
  </footer>
</body>
</html>
