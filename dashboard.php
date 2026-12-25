<?php require_once 'midtrans_config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BuildTrust POS - Manajemen Buku Besar & Pencatatan Keuangan</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Lucide Icons (Untuk icon modern) -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Midtrans Snap Sandbox JS -->
    <script src="<?= htmlspecialchars(MIDTRANS_SNAP_JS_URL) ?>" data-client-key="<?= htmlspecialchars(MIDTRANS_CLIENT_KEY) ?>"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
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
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
        }
        /* Penyelarasan tema Navy & Gold konsisten dengan index.php & store.php */
        .bt-sidebar {
            background: linear-gradient(180deg, var(--navy-950) 0%, var(--navy-900) 100%) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        .bt-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            border: 2px solid var(--gold-400);
            display: grid;
            place-items: center;
            color: var(--gold-400);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.4px;
            flex-shrink: 0;
            background: rgba(234, 179, 56, 0.06);
        }
        .bg-slate-900 { background-color: var(--navy-950) !important; }
        .bg-slate-950 { background-color: var(--navy-950) !important; }
        .text-slate-900 { color: var(--navy-900) !important; }
        .bg-amber-500 { background-color: var(--gold-500) !important; }
        .hover\:bg-amber-600:hover,
        .hover\:bg-amber-500:hover { background-color: var(--gold-400) !important; }
        .text-amber-500 { color: var(--gold-500) !important; }
        .text-amber-400 { color: var(--gold-400) !important; }
        .border-amber-500 { border-color: var(--gold-500) !important; }
        @media print {
            body.printing-sj > *:not(#surat-jalan-modal),
            body.printing-nota > *:not(#nota-modal) {
                display: none !important;
            }
            body.printing-sj #surat-jalan-modal,
            body.printing-nota #nota-modal {
                position: static !important;
                inset: auto !important;
                background: #ffffff !important;
                padding: 0 !important;
                display: block !important;
            }
            body.printing-sj #surat-jalan-modal > div,
            body.printing-nota #nota-modal > div {
                box-shadow: none !important;
                border: none !important;
                max-width: 100% !important;
                width: 100% !important;
                max-height: none !important;
                overflow: visible !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body class="bg-[#f4f6f9] text-[#0f294a] flex flex-col min-h-screen">

    <!-- Kontainer Utama Aplikasi -->
    <div id="main-app" class="hidden flex flex-col md:flex-row min-h-screen w-full">
        
        <!-- SIDEBAR -->
        <aside class="bt-sidebar w-full md:w-72 text-white flex flex-col justify-between shadow-xl">
            <div>
                <!-- Header Sidebar (Seragam dengan index.php & store.php) -->
                <div class="p-6 border-b border-white/10 flex items-center gap-3">
                    <div class="bt-brand-mark">BT</div>
                    <div class="leading-tight">
                        <h1 class="font-extrabold text-[17px] tracking-wide text-white">BUILDTRUST</h1>
                        <p class="text-[10px] font-bold text-[#eab338] tracking-[1.4px] uppercase mt-0.5">POS &amp; AKUNTANSI</p>
                    </div>
                </div>

                <!-- Navigasi -->
                <nav class="p-4 space-y-1">
                    <button onclick="switchView('dashboard')" id="nav-dashboard" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all bg-[#d99b26] text-[#08172b] shadow-lg shadow-[#d99b26]/20">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>Dashboard Utama</span>
                    </button>
                    <button onclick="switchView('kasir')" id="nav-kasir" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                        <span>Transaksi Kasir</span>
                    </button>
                    <button onclick="switchView('riwayat')" id="nav-riwayat" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all">
                        <i data-lucide="history" class="w-5 h-5"></i>
                        <span>Riwayat & Shift</span>
                    </button>
                    <button onclick="switchView('titipan')" id="nav-titipan" class="nav-btn w-full flex items-center justify-between gap-2 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all">
                        <span class="flex items-center gap-3">
                            <i data-lucide="package-check" class="w-5 h-5"></i>
                            <span>Titip Material</span>
                        </span>
                        <span id="badge-titipan-count" class="hidden px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-[#eab338] text-[#08172b]">0</span>
                    </button>
                    <button onclick="switchView('online-orders')" id="nav-online-orders" class="nav-btn w-full flex items-center justify-between gap-2 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all">
                        <span class="flex items-center gap-3">
                            <i data-lucide="globe" class="w-5 h-5"></i>
                            <span>Pesanan Online</span>
                        </span>
                        <span id="badge-online-count" class="hidden px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-rose-500 text-white animate-pulse">0</span>
                    </button>
                    <button onclick="switchView('supplier')" id="nav-supplier" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all hidden">
                        <i data-lucide="truck" class="w-5 h-5"></i>
                        <span>Supplier</span>
                    </button>
                    <button onclick="switchView('jurnal')" id="nav-jurnal" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                        <span>Jurnal Umum</span>
                    </button>
                    <button onclick="switchView('bukubesar')" id="nav-bukubesar" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all">
                        <i data-lucide="scale" class="w-5 h-5"></i>
                        <span>Buku Besar (T-Account)</span>
                    </button>
                    <button onclick="switchView('stok')" id="nav-stok" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all">
                        <i data-lucide="boxes" class="w-5 h-5"></i>
                        <span>Inventaris & Satuan</span>
                    </button>
                    <button onclick="switchView('logs')" id="nav-logs" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                        <span>Log Aktivitas</span>
                    </button>
                    <button onclick="switchView('users')" id="nav-users" class="nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-[#eab338] transition-all hidden">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span>Manajemen Karyawan</span>
                    </button>
                </nav>
            </div>

            <!-- Footer Sidebar - Profil Pembuat Dokumen & Logout -->
            <div class="p-4 border-t border-white/10 bg-[#08172b]/80 space-y-3">
                <!-- Logged in User Profile Card -->
                <div class="bg-[#0f294a]/75 rounded-xl p-3 border border-white/10 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-lg bg-[#d99b26] text-[#08172b] font-extrabold flex items-center justify-center text-xs shrink-0" id="sidebar-user-avatar">
                            U
                        </div>
                        <div class="text-left leading-tight">
                            <p id="sidebar-user-name" class="text-xs font-bold text-white truncate max-w-[125px]">User</p>
                            <p id="sidebar-user-role" class="text-[10px] text-[#eab338]/90 font-semibold capitalize">Role</p>
                        </div>
                    </div>
                    <button onclick="handleLogout()" title="Keluar Sistem" class="p-2 text-rose-400 hover:text-white bg-rose-500/15 hover:bg-rose-500 rounded-lg transition-all">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
            
            <!-- HEADER BAR -->
            <header class="bg-white border-b border-[#e3e8ef] h-20 px-6 flex items-center justify-between sticky top-0 z-30 shadow-sm">
                <div class="flex items-center gap-4">
                    <button class="md:hidden p-2 text-[#0f294a] rounded-lg hover:bg-slate-100">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    <div>
                        <h2 id="view-title" class="text-xl font-extrabold text-[#0f294a]">Dashboard Utama</h2>
                        <p class="text-xs text-[#5a6778] font-medium">Visualisasi Manajemen Kasir & Jurnal Akuntansi</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="bg-emerald-100 text-emerald-800 text-xs px-3 py-1.5 rounded-full font-bold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Status Sistem Online
                    </div>
                    <div class="h-8 w-px bg-[#e3e8ef]"></div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-[#08172b] border-2 border-[#eab338] flex items-center justify-center font-extrabold text-xs text-[#eab338] tracking-wide shadow-sm">
                            BT
                        </div>
                        <div class="hidden sm:block text-left">
                            <p id="header-user-name" class="text-xs font-bold text-[#0f294a]">Administrator Utama</p>
                            <p id="header-user-role" class="text-[10px] text-[#5a6778] font-medium">Hak Akses: Penuh</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- AREA KONTEN DINAMIS -->
            <div class="p-6 flex-1 space-y-6">

                <!-- 1. VIEW: DASHBOARD -->
                <section id="view-dashboard" class="space-y-6">
                    <!-- Ringkasan Keuangan (KPI Cards) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex justify-between items-start">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Saldo Kas Toko</p>
                                <h3 id="kpi-kas" class="text-2xl font-bold text-slate-900 mt-2">Rp 12.500.000</h3>
                                <p class="text-[11px] text-emerald-600 font-medium mt-1 flex items-center gap-0.5">
                                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i> +14.5% dari hari kemarin
                                </p>
                            </div>
                            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                                <i data-lucide="wallet" class="w-6 h-6"></i>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex justify-between items-start">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pendapatan</p>
                                <h3 id="kpi-revenue" class="text-2xl font-bold text-slate-900 mt-2">Rp 8.540.000</h3>
                                <p class="text-[11px] text-emerald-600 font-medium mt-1 flex items-center gap-0.5">
                                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i> Real-time terintegrasi POS
                                </p>
                            </div>
                            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                                <i data-lucide="banknote" class="w-6 h-6"></i>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex justify-between items-start">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Nilai Persediaan</p>
                                <h3 id="kpi-inventory" class="text-2xl font-bold text-slate-900 mt-2">Rp 45.300.000</h3>
                                <p class="text-[11px] text-slate-500 font-medium mt-1">
                                    Mengikuti HPP Aktual
                                </p>
                            </div>
                            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                                <i data-lucide="package" class="w-6 h-6"></i>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex justify-between items-start">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Potensi Selisih/Kebocoran</p>
                                <h3 class="text-2xl font-bold text-slate-900 mt-2">Rp 0</h3>
                                <p class="text-[11px] text-emerald-600 font-semibold mt-1 flex items-center gap-1">
                                    <i data-lucide="shield" class="w-3.5 h-3.5"></i> Monitoring Sistem Aktif
                                </p>
                            </div>
                            <div class="p-3 bg-rose-50 text-rose-600 rounded-xl">
                                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Chart Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Chart Keuangan (Debit Kredit) -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm lg:col-span-2 flex flex-col justify-between">
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <h4 class="font-bold text-slate-900">Aliran Akun Kas & Pendapatan</h4>
                                    <p class="text-xs text-slate-400">Pencatatan real-time otomatis dari Buku Besar</p>
                                </div>
                                <span class="text-xs font-bold text-[#0f294a] bg-[#d99b26]/15 border border-[#d99b26]/35 px-2.5 py-1 rounded-lg">Update Setiap Detik</span>
                            </div>
                            <div class="h-64 flex items-center justify-center">
                                <canvas id="financialChart" class="w-full h-full"></canvas>
                            </div>
                        </div>

                        <!-- Alert Stok Minimum & Konversi Satuan -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col">
                            <h4 class="font-bold text-slate-900 mb-1">Alert Stok & Reorder</h4>
                            <p class="text-xs text-slate-400 mb-4">Stok yang menyentuh batas kritis di gudang</p>
                            
                            <div id="stok-alert-container" class="space-y-3 flex-1 overflow-y-auto max-h-64">
                                <!-- Rendered dynamically by JS -->
                            </div>
                        </div>
                    </div>

                    <!-- Alur Kerja / Workflow Real-time POS -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-2 mb-4">
                            <i data-lucide="git-branch" class="text-amber-500 w-5 h-5"></i>
                            <h4 class="font-bold text-slate-900">Visualisasi Sistem Pengolahan Data (Input &rarr; Proses &rarr; Output)</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                            <div class="p-4 bg-amber-50/50 rounded-xl border border-amber-100">
                                <span class="px-2 py-0.5 text-[10px] bg-amber-500 text-slate-950 font-bold rounded">INPUT DATA</span>
                                <h5 class="font-semibold text-slate-800 text-sm mt-2">Detail Pembelian Material</h5>
                                <p class="text-xs text-slate-500 mt-1">Kasir memilih barang, menyesuaikan satuan (kg, dus, batang), dan memasukkan jumlah beli.</p>
                            </div>
                            <div class="p-4 bg-emerald-50/50 rounded-xl border border-emerald-100">
                                <span class="px-2 py-0.5 text-[10px] bg-emerald-500 text-white font-bold rounded">PROSES DIGITAL</span>
                                <h5 class="font-semibold text-slate-800 text-sm mt-2">Auto-Ledger & Update Stok</h5>
                                <p class="text-xs text-slate-500 mt-1">Sistem mengurangi stok material secara otomatis & menjurnal transaksi ke dalam akun debet-kredit.</p>
                            </div>
                            <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-100">
                                <span class="px-2 py-0.5 text-[10px] bg-blue-500 text-white font-bold rounded">OUTPUT SISTEM</span>
                                <h5 class="font-semibold text-slate-800 text-sm mt-2">Struk Akurat & Buku Besar</h5>
                                <p class="text-xs text-slate-500 mt-1">Dokumen struk belanja terbit beserta riwayat buku besar lengkap untuk memvalidasi proses retur.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 2. VIEW: TRANSAKSI KASIR (UPGRADED POS SYSTEM) -->
                <section id="view-kasir" class="hidden space-y-6">
                    <!-- Banner Status Shift Kasir (Buka/Tutup Kasir) -->
                    <div id="shift-banner-container">
                        <!-- Rendered dynamically by JS -->
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        
                        <!-- Panel Katalog Produk (Kiri) -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm lg:col-span-2 space-y-4">
                            <!-- Search & Filter Controls -->
                            <div class="flex flex-col gap-3">
                                <div class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-center justify-between">
                                    <div class="relative flex-1 flex flex-wrap gap-2 items-center">
                                        <div class="relative flex-1 min-w-[180px]">
                                            <i data-lucide="search" class="absolute left-3.5 top-3 w-4 h-4 text-slate-400"></i>
                                            <input type="text" id="search-produk" oninput="filterKatalog()" placeholder="Cari nama atau merk material..." class="w-full bg-slate-50 border border-slate-200 pl-10 pr-4 py-2.5 text-xs rounded-xl focus:outline-none focus:border-amber-500 focus:bg-white transition-all">
                                        </div>
                                        <input type="text" id="barcode-kasir" oninput="filterKatalog()" placeholder="Scan barcode..." class="w-36 bg-amber-50 border border-amber-200 px-3 py-2.5 text-xs rounded-xl">
                                        <button type="button" onclick="openBarcodeScanner()" class="px-3.5 py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition-all">
                                            📷 Scan
                                        </button>
                                    </div>
                                    <button type="button" onclick="openEstimatorModal()" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 rounded-xl text-xs font-extrabold shadow-sm shadow-amber-500/20 flex items-center justify-center gap-1.5 transition-all shrink-0">
                                        <i data-lucide="calculator" class="w-4 h-4"></i>
                                        <span>Kalkulator Proyek</span>
                                    </button>
                                </div>
                                
                                <!-- Category Chips (Dirender dinamis sesuai kategori produk) -->
                                <div class="flex gap-1.5 overflow-x-auto w-full pb-1 sm:pb-0" id="category-chips">
                                    <button onclick="setCategoryFilter('Semua')" class="chip-btn whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-all">Semua</button>
                                </div>
                            </div>
                            
                            <!-- Grid Produk -->
                            <div id="grid-produk-kasir" class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-[500px] overflow-y-auto pr-1">
                                <!-- Rendered dynamically by JS -->
                            </div>
                        </div>

                        <!-- Panel Checkout/Keranjang (Kanan) -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                    <h4 class="font-bold text-slate-900 flex items-center gap-2">
                                        <i data-lucide="shopping-bag" class="text-amber-500"></i> Keranjang Transaksi
                                    </h4>
                                    <button onclick="clearCart()" class="text-xs text-rose-500 font-semibold hover:underline">Hapus Semua</button>
                                </div>

                                <!-- Input Detail Pelanggan -->
                                <div class="grid grid-cols-1 gap-2.5 bg-slate-50 p-3 rounded-xl border border-slate-200">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Informasi Transaksi</span>
                                    <div>
                                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Nama Pelanggan (Opsional)</label>
                                        <input type="text" id="kasir-pelanggan" placeholder="Umum / Nama Kontraktor" class="w-full bg-white border border-slate-200 px-3 py-1.5 text-xs rounded-lg focus:outline-none focus:border-amber-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Metode Pembayaran</label>
                                        <select id="kasir-metode" class="w-full bg-white border border-slate-200 px-3 py-1.5 text-xs rounded-lg focus:outline-none focus:border-amber-500">
                                            <option value="Tunai">Tunai / Cash</option>
                                            <option value="QRIS Midtrans">QRIS (Midtrans Sandbox)</option>
                                            <option value="Transfer Bank">Transfer Bank</option>
                                            <option value="Tempo">Kredit / Tempo</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Mode Pengambilan / Pengiriman</label>
                                        <select id="kasir-mode-pengiriman" onchange="handleModePengirimanChange()" class="w-full bg-white border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-800 rounded-lg focus:outline-none focus:border-amber-500">
                                            <option value="penuh">Ambil Semua Sekarang</option>
                                            <option value="titip">Titip Material / Ambil Bertahap</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Alamat Proyek / Kirim (Opsional - Surat Jalan)</label>
                                        <input type="text" id="kasir-alamat" placeholder="Contoh: Proyek Perumahan Sariwangi Blok B4" class="w-full bg-white border border-slate-200 px-3 py-1.5 text-xs rounded-lg focus:outline-none focus:border-amber-500">
                                    </div>
                                    <div id="titip-mode-helper" class="hidden flex items-center justify-between bg-amber-50 border border-amber-200 px-2.5 py-1.5 rounded-lg text-[10px] text-amber-900">
                                        <span class="font-semibold">Atur qty <strong>Ambil Hari Ini</strong> pada tiap item di bawah.</span>
                                        <button type="button" onclick="setTitipSemuaCart()" class="ml-2 font-extrabold text-slate-900 underline whitespace-nowrap">Titip Semua (0)</button>
                                    </div>
                                </div>

                                <!-- Item Keranjang Belanja -->
                                <div id="cart-container" class="space-y-2.5 max-h-[220px] overflow-y-auto pr-1">
                                    <!-- Dynamic elements from JS -->
                                    <div class="text-center py-8 text-slate-400 text-xs">
                                        <i data-lucide="shopping-cart" class="w-10 h-10 mx-auto mb-2 stroke-1 text-slate-300"></i>
                                        Keranjang belanja kosong. <br>Pilih produk di sebelah kiri.
                                    </div>
                                </div>
                            </div>

                            <!-- Ringkasan Bayar & Kalkulator Pembayaran -->
                            <div class="border-t border-slate-100 pt-4 space-y-3.5">
                                <div class="space-y-1.5 text-xs">
                                    <div class="flex justify-between items-center text-slate-500 font-medium">
                                        <span>Subtotal</span>
                                        <span id="cart-subtotal" class="font-bold text-slate-800">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between items-center text-slate-500 font-medium gap-2">
                                        <label for="kasir-diskon-nota" class="whitespace-nowrap">Diskon Nota (Rp)</label>
                                        <input type="number" id="kasir-diskon-nota" min="0" step="100" value="0" oninput="renderCart()" class="w-28 text-right bg-slate-50 border border-slate-200 px-2 py-1 text-xs font-bold text-rose-600 rounded-lg focus:outline-none focus:border-amber-500 focus:bg-white">
                                    </div>
                                    <div class="flex justify-between items-center text-slate-500 font-medium">
                                        <span>Pajak (11%)</span>
                                        <span id="cart-tax" class="font-bold text-slate-800">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between items-center border-t border-dashed border-slate-200 pt-2 text-sm">
                                        <span class="text-slate-900 font-bold">Total Belanja</span>
                                        <span id="cart-total" class="text-base font-extrabold text-amber-600">Rp 0</span>
                                    </div>
                                </div>

                                <!-- Cash Calculator (Input Nominal Pembayaran & Kembalian) -->
                                <div class="bg-amber-50/50 border border-amber-100 p-3 rounded-xl space-y-2 text-xs">
                                    <div class="flex items-center justify-between">
                                        <label for="input-bayar" class="font-bold text-slate-700">Uang Diterima (Rp)</label>
                                        <button onclick="setNominalPas()" class="text-[10px] text-amber-700 font-bold hover:underline">Uang Pas</button>
                                    </div>
                                    <input type="number" id="input-bayar" oninput="hitungKembalian()" placeholder="Masukkan uang tunai..." class="w-full border border-slate-200 px-3 py-2 text-sm font-bold rounded-lg text-slate-800 focus:outline-none focus:border-amber-500">
                                    
                                    <div class="flex justify-between items-center pt-1 border-t border-amber-200/50 text-xs font-semibold">
                                        <span class="text-slate-500">Uang Kembalian:</span>
                                        <span id="cart-kembalian" class="font-bold text-slate-900">Rp 0</span>
                                    </div>
                                </div>

                              
                                <!-- Tombol Proses Pembayaran -->
                                <button id="btn-checkout-submit" onclick="checkout()" class="w-full bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 transition-all py-3.5 rounded-xl font-bold text-sm shadow-md mt-1 flex items-center justify-center gap-2">
                                    <i data-lucide="check-circle" class="w-4.5 h-4.5"></i>
                                    Proses Transaksi & Cetak Nota
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 3. VIEW: SUPPLIER -->
                <section id="view-supplier" class="hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex justify-between items-center mb-5">
                            <div>
                                <h3 class="text-2xl font-bold text-slate-900">Manajemen Supplier</h3>
                                <p class="text-slate-500 text-sm">Kelola seluruh data supplier BuildTrust POS.</p>
                            </div>
                            <button onclick="openSupplierModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl">
                                + Tambah Supplier
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-slate-200 rounded-xl overflow-hidden">
                                <thead class="bg-slate-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Kode</th>
                                        <th class="px-4 py-3 text-left">Nama Supplier</th>
                                        <th class="px-4 py-3 text-left">Telepon</th>
                                        <th class="px-4 py-3 text-left">Email</th>
                                        <th class="px-4 py-3 text-left">Status</th>
                                        <th class="px-4 py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="supplier-body">
                                    <tr>
                                        <td colspan="6" class="text-center py-8 text-slate-400">
                                            Belum ada data supplier.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- 4. VIEW: JURNAL UMUM -->
                <section id="view-jurnal" class="hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">Jurnal Umum Sistem (Pencatatan Otomatis)</h4>
                                <p class="text-xs text-slate-500">Pencatatan berpasangan otomatis setiap terjadi penjualan (Double-entry system)</p>
                            </div>
                            <button onclick="seedInitialJurnal()" class="text-xs bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg font-semibold hover:bg-slate-200">Reset Jurnal</button>
                        </div>

                        <!-- Tabel Jurnal -->
                        <div class="overflow-x-auto rounded-xl border border-slate-100">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold tracking-wider">
                                    <tr>
                                        <th class="p-4 border-b border-slate-100">Tanggal & Kode</th>
                                        <th class="p-4 border-b border-slate-100">Keterangan Akun</th>
                                        <th class="p-4 border-b border-slate-100">Ref</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Debet (Rp)</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Kredit (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody id="jurnal-table-body" class="divide-y divide-slate-100">
                                    <!-- Rendered dynamically by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- 4. VIEW: BUKU BESAR -->
                <section id="view-bukubesar" class="hidden space-y-6">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                        <div>
                            <h4 class="font-bold text-slate-900 text-lg">Buku Besar Akuntansi Toko Bangunan (T-Accounts)</h4>
                            <p class="text-xs text-slate-500">Klasifikasi transaksi per akun utama untuk mendeteksi anomali aliran kas & material</p>
                        </div>
                        <div class="flex gap-2">
                            <select id="select-account-filter" onchange="renderBukuBesar()" class="text-xs font-semibold bg-white border border-slate-200 rounded-lg px-3 py-2">
                                <option value="all">Tampilkan Semua Akun</option>
                                <option value="111">111 - Kas Toko</option>
                                <option value="113">113 - Persediaan Barang</option>
                                <option value="411">411 - Pendapatan Penjualan</option>
                                <option value="412">412 - Potongan / Diskon Penjualan</option>
                                <option value="511">511 - HPP (Beban Pokok Penjualan)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Grid Buku Besar -->
                    <div id="bukubesar-grid" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Rendered dynamically by JS (T-Accounts style) -->
                    </div>
                </section>

                <!-- 5. VIEW: STOK & INVENTARIS -->
                <section id="view-stok" class="hidden space-y-6">
                    <!-- Penjelasan Konversi Satuan Toko Bangunan -->
                    <div class="bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 p-6 rounded-2xl shadow-sm relative overflow-hidden">
                        <div class="relative z-10 max-w-xl space-y-2">
                            <span class="px-2 py-0.5 text-[10px] bg-slate-950 text-white font-bold rounded">LOGIKA SATUAN & KONVERSI</span>
                            <h4 class="font-extrabold text-xl">Sistem Satuan Fleksibel BuildTrust POS</h4>
                            <p class="text-xs text-slate-900/90 leading-relaxed font-medium">Toko bangunan menjual material dalam satuan yang beragam. Misalnya, semen dapat dijual per **Sak** atau **Kilogram (Kg)**, pipa per **Batang** atau per **Meter**. Sistem kami menghitung konversi stok secara real-time demi mencegah selisih fisik gudang.</p>
                        </div>
                        <i data-lucide="info" class="absolute right-6 bottom-6 w-32 h-32 opacity-10 -rotate-12"></i>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-bold text-slate-900">Inventaris Barang & Pengaturan Stok</h4>
                                <p class="text-xs text-slate-400">Kelola stok material utama dan konfigurasi batas reorder minimum</p>
                            </div>
                            <button onclick="openAddProductModal()" class="bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs px-3.5 py-2 rounded-xl font-bold flex items-center gap-1">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Material Baru
                            </button>
                        </div>

                        <!-- Tabel Inventaris -->
                        <div class="overflow-x-auto rounded-xl border border-slate-100">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold tracking-wider">
                                    <tr>
                                        <th class="p-4 border-b border-slate-100">Nama Barang & Merk</th>
                                        <th class="p-4 border-b border-slate-100">Kategori</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Harga Jual</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Harga Modal (HPP)</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Stok Saat Ini</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Stok Minimum</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Konversi Satuan</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Status</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="stok-table-body" class="divide-y divide-slate-100">
                                    <!-- Rendered dynamically by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- 6. VIEW: LOG AKTIVITAS -->
                <section id="view-logs" class="hidden space-y-6">
                    <div class="bg-rose-50 border border-rose-100 p-5 rounded-2xl flex items-start gap-4">
                        <div class="p-3 bg-rose-500 text-white rounded-xl shadow-md">
                            <i data-lucide="shield-alert" class="w-6 h-6"></i>
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-bold text-rose-900 text-base">Fitur Keamanan: Pencegahan Fraud Toko (`Log_Activity`)</h4>
                            <p class="text-xs text-rose-700 leading-relaxed font-medium">Salah satu risiko terbesar toko bangunan tradisional adalah manipulasi harga jual dan penghapusan transaksi secara ilegal oleh oknum karyawan. Melalui pencatatan audit trail log ini, setiap tindakan kasir dan perubahan inventaris terekam permanen dan tidak dapat diedit kembali oleh kasir biasa.</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-bold text-slate-900">Log Aktivitas Sistem (Keamanan Real-time)</h4>
                                <p class="text-xs text-slate-400">Riwayat audit digital yang mencatat segala bentuk interaksi sensitif sistem</p>
                            </div>
                            <button onclick="clearSystemLogs()" class="text-xs text-rose-500 font-semibold border border-rose-200 px-3 py-1.5 rounded-lg hover:bg-rose-50">Reset Log Aktivitas</button>
                        </div>

                        <!-- Timeline Log -->
                        <div class="relative pl-6 border-l-2 border-slate-100 space-y-6 id-logs-timeline" id="logs-container">
                            <!-- Rendered dynamically by JS -->
                        </div>
                    </div>
                </section>

                <!-- 7. VIEW: MANAJEMEN USER & KARYAWAN (KHUSUS OWNER & ADMIN) -->
                <section id="view-users" class="hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="font-bold text-slate-900 text-lg">Manajemen User & Karyawan</h4>
                                    <span class="px-2 py-0.5 text-[10px] bg-amber-100 text-amber-800 font-bold rounded-full">Owner & Admin</span>
                                </div>
                                <p class="text-xs text-slate-400">Kelola akun login, hak akses (Owner, Admin, Kasir), serta keamanan operasional toko</p>
                            </div>
                            <button id="btn-add-user" onclick="openUserModal()" class="bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs px-4 py-2.5 rounded-xl font-bold flex items-center gap-1.5 shadow-sm transition-all">
                                <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Karyawan
                            </button>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-100">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold tracking-wider">
                                    <tr>
                                        <th class="p-4 border-b border-slate-100">Nama Lengkap</th>
                                        <th class="p-4 border-b border-slate-100">Username</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Role / Hak Akses</th>
                                        <th class="p-4 border-b border-slate-100">Terdaftar Sejak</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="users-table-body" class="divide-y divide-slate-100">
                                    <!-- Rendered dynamically by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- 8. VIEW: RIWAYAT TRANSAKSI (VOID/RETUR) & SHIFT KASIR -->
                <section id="view-riwayat" class="hidden space-y-6">
                    <!-- Kartu 1: Riwayat Transaksi Penjualan -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">Riwayat Transaksi Penjualan</h4>
                                <p class="text-xs text-slate-400">Daftar nota transaksi kasir. Fitur Void / Retur (khusus Owner & Admin) otomatis mengembalikan stok dan mencatat jurnal balik.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="text" id="search-riwayat" oninput="renderRiwayat()" placeholder="Cari No. Nota / Pelanggan..." class="bg-slate-50 border border-slate-200 px-3 py-1.5 text-xs rounded-xl focus:outline-none focus:border-amber-500">
                                <select id="filter-status-riwayat" onchange="renderRiwayat()" class="bg-white border border-slate-200 px-3 py-1.5 text-xs font-semibold rounded-xl focus:outline-none focus:border-amber-500">
                                    <option value="all">Semua Status</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="void">Void</option>
                                    <option value="retur">Retur</option>
                                </select>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-100">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold tracking-wider">
                                    <tr>
                                        <th class="p-4 border-b border-slate-100">No. Nota & Waktu</th>
                                        <th class="p-4 border-b border-slate-100">Pelanggan & Kasir</th>
                                        <th class="p-4 border-b border-slate-100">Ringkasan Material</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Diskon</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Total</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Status</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="riwayat-table-body" class="divide-y divide-slate-100">
                                    <!-- Rendered dynamically by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kartu 2: Riwayat Buka/Tutup Shift Kasir -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">Rekap Shift Kasir (Buka / Tutup Kasir)</h4>
                                <p class="text-xs text-slate-400">Monitoring kas awal, total kas sistem, kas fisik di laci, dan selisih kas per shift operasional</p>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-100">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold tracking-wider">
                                    <tr>
                                        <th class="p-4 border-b border-slate-100">Shift & Kasir</th>
                                        <th class="p-4 border-b border-slate-100">Waktu Buka / Tutup</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Kas Awal</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Kas Sistem</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Kas Fisik</th>
                                        <th class="p-4 border-b border-slate-100 text-right">Selisih</th>
                                        <th class="p-4 border-b border-slate-100 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="shifts-table-body" class="divide-y divide-slate-100">
                                    <!-- Rendered dynamically by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- 9. VIEW: TITIP MATERIAL & PENGIRIMAN BERTAHAP (PARTIAL DELIVERY) -->
                <section id="view-titipan" class="hidden space-y-6">
                    <!-- Banner & KPI Ringkasan Titip Material -->
                    <div class="bg-slate-900 text-white p-6 rounded-2xl border border-slate-800 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="px-2.5 py-0.5 text-[10px] bg-amber-500 text-slate-950 font-extrabold rounded-full uppercase tracking-wider">Fitur Khusus Toko Bangunan</span>
                            <h3 class="text-xl font-extrabold text-white">Titip Material &amp; Pengiriman Bertahap (Partial Delivery)</h3>
                            <p class="text-xs text-slate-300 max-w-2xl">Pantau material proyek yang sudah dibayar lunas oleh pelanggan/kontraktor namun diambil secara bertahap. Setiap pengiriman menghasilkan Surat Jalan resmi otomatis.</p>
                        </div>
                        <div class="grid grid-cols-3 gap-3 shrink-0">
                            <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-4 py-3 text-center">
                                <div id="kpi-titipan-aktif" class="text-xl font-black text-amber-400">0</div>
                                <div class="text-[10px] text-slate-300 font-semibold">Nota Titipan</div>
                            </div>
                            <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-4 py-3 text-center">
                                <div id="kpi-titipan-item" class="text-xl font-black text-white">0</div>
                                <div class="text-[10px] text-slate-300 font-semibold">Item Belum Diambil</div>
                            </div>
                            <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-4 py-3 text-center">
                                <div id="kpi-titipan-selesai" class="text-xl font-black text-emerald-400">0</div>
                                <div class="text-[10px] text-slate-300 font-semibold">Tuntas Diambil</div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter & Daftar Nota Titipan -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">Daftar Material Titipan Pelanggan</h4>
                                <p class="text-xs text-slate-400">Klik "Ambil / Kirim Bertahap" untuk mencatat pengiriman baru &amp; mencetak Surat Jalan</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="text" id="search-titipan" oninput="renderTitipan()" placeholder="Cari Nota / Pelanggan..." class="bg-slate-50 border border-slate-200 px-3 py-1.5 text-xs rounded-xl focus:outline-none focus:border-amber-500">
                                <select id="filter-status-titipan" onchange="renderTitipan()" class="bg-white border border-slate-200 px-3 py-1.5 text-xs font-semibold rounded-xl focus:outline-none focus:border-amber-500">
                                    <option value="aktif">Masih Dititip (Aktif)</option>
                                    <option value="selesai">Sudah Tuntas Diambil</option>
                                    <option value="all">Semua Riwayat Titipan</option>
                                </select>
                            </div>
                        </div>

                        <div id="titipan-list-container" class="space-y-4">
                            <!-- Rendered dynamically by JS -->
                        </div>
                    </div>
                </section>

                <!-- 10. VIEW: PESANAN ONLINE KONSUMEN (TAHAP 6 - ORDER DARI RUMAH) -->
                <section id="view-online-orders" class="hidden space-y-6">
                    <div class="bg-slate-900 text-white p-6 rounded-2xl border border-slate-800 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-0.5 text-[10px] bg-amber-500 text-slate-950 font-extrabold rounded-full uppercase tracking-wider">Online Store Integration</span>
                                <a href="store.php" target="_blank" class="text-[11px] text-amber-400 hover:underline font-bold flex items-center gap-1">
                                    <span>Buka Halaman Toko (store.php)</span>
                                    <i data-lucide="external-link" class="w-3 h-3"></i>
                                </a>
                            </div>
                            <h3 class="text-xl font-extrabold text-white">Manajemen Pesanan Online Konsumen</h3>
                            <p class="text-xs text-slate-300 max-w-2xl">Terima pesanan dari katalog konsumen (Order dari Rumah), hubungi pembeli langsung via WhatsApp, dan perbarui status pesanan secara real-time. Saat status diubah ke <strong>Selesai</strong>, Jurnal Penjualan &amp; HPP dicatat otomatis.</p>
                        </div>
                        <div class="grid grid-cols-4 gap-2.5 shrink-0">
                            <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-3 py-2.5 text-center">
                                <div id="kpi-online-pending" class="text-lg font-black text-rose-400">0</div>
                                <div class="text-[9px] text-slate-300 font-semibold">Menunggu</div>
                            </div>
                            <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-3 py-2.5 text-center">
                                <div id="kpi-online-proses" class="text-lg font-black text-amber-400">0</div>
                                <div class="text-[9px] text-slate-300 font-semibold">Diproses</div>
                            </div>
                            <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-3 py-2.5 text-center">
                                <div id="kpi-online-siap" class="text-lg font-black text-sky-400">0</div>
                                <div class="text-[9px] text-slate-300 font-semibold">Siap / Kirim</div>
                            </div>
                            <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-3 py-2.5 text-center">
                                <div id="kpi-online-selesai" class="text-lg font-black text-emerald-400">0</div>
                                <div class="text-[9px] text-slate-300 font-semibold">Selesai</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">Daftar Pesanan Masuk dari Konsumen</h4>
                                <p class="text-xs text-slate-400">Perbarui status pesanan agar konsumen langsung melihat progres pada fitur Lacak Pesanan di store.php</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="text" id="search-online-orders" oninput="renderOnlineOrders()" placeholder="Cari Order / Pembeli / No HP..." class="bg-slate-50 border border-slate-200 px-3 py-1.5 text-xs rounded-xl focus:outline-none focus:border-amber-500">
                                <select id="filter-status-online" onchange="renderOnlineOrders()" class="bg-white border border-slate-200 px-3 py-1.5 text-xs font-semibold rounded-xl focus:outline-none focus:border-amber-500">
                                    <option value="all">Semua Status</option>
                                    <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                                    <option value="diproses">Diproses</option>
                                    <option value="siap_diambil">Siap Diambil</option>
                                    <option value="dikirim">Dikirim</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="dibatalkan">Dibatalkan</option>
                                </select>
                                <button type="button" onclick="loadOnlineOrders(true)" class="bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 text-xs font-bold px-3.5 py-1.5 rounded-xl flex items-center gap-1 transition-all">
                                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Refresh
                                </button>
                            </div>
                        </div>

                        <div id="online-orders-container" class="space-y-4">
                            <!-- Rendered dynamically by JS -->
                        </div>
                    </div>
                </section>

            </div>
        </main>
    </div>

    <!-- MODAL POPUP: NOTA BELANJA DIGITAL -->
    <div id="nota-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200">
            <!-- Header Nota -->
            <div class="bg-slate-950 p-5 text-white flex justify-between items-center no-print">
                <div class="flex items-center gap-2">
                    <i data-lucide="receipt" class="text-amber-500 w-5 h-5"></i>
                    <h4 class="font-bold text-sm uppercase tracking-wider">STRUK BELANJA DIGITAL #<span id="nota-no"></span></h4>
                </div>
                <button onclick="closeNotaModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <!-- Isi Nota -->
            <div class="p-6 space-y-4 text-xs font-mono text-slate-800 max-h-[70vh] overflow-y-auto" id="nota-print-area">
                <div class="text-center space-y-1 pb-4 border-b border-dashed border-slate-200">
                    <h3 class="font-bold text-base text-slate-900">TOKO BANGUNAN BUILDTRUST</h3>
                    <p class="text-[10px] text-slate-500">Jl. Raya Sariwangi No. 10, Bandung</p>
                    <p class="text-[10px] text-slate-500">Telp: 0823-9806-1620</p>
                </div>

                <div class="flex justify-between text-slate-500 pt-1">
                    <span>Kasir:</span>
                    <span id="nota-kasir">Amirah / Kayla</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Pelanggan:</span>
                    <span id="nota-pelanggan-name" class="font-bold text-slate-900"></span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Metode:</span>
                    <span id="nota-payment-method" class="font-bold text-slate-800"></span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Tanggal:</span>
                    <span id="nota-tanggal"></span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Pengiriman:</span>
                    <span id="nota-pengiriman-badge" class="font-bold text-slate-800">DIAMBIL PENUH</span>
                </div>
                <div class="flex justify-between text-slate-500 border-b border-dashed border-slate-200 pb-3">
                    <span>Status:</span>
                    <span id="nota-status-badge" class="text-emerald-600 font-bold">LUNAS - REGISTERED LEDGER</span>
                </div>
                <div id="nota-catatan-void" class="hidden p-2.5 bg-rose-50 border border-rose-200 rounded-lg text-[11px] text-rose-700 font-sans"></div>

                <!-- Daftar Barang Terbeli -->
                <div class="space-y-2 py-3 border-b border-dashed border-slate-200">
                    <div class="flex justify-between text-[11px] font-bold text-slate-500">
                        <span>Nama Barang</span>
                        <span>Total</span>
                    </div>
                    <div id="nota-items" class="space-y-1.5">
                        <!-- Dynamic items -->
                    </div>
                </div>

                <!-- Bagian Keuangan -->
                <div class="space-y-1.5 text-right pt-2 text-slate-500">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span id="nota-subtotal">Rp 0</span>
                    </div>
                    <div id="nota-diskon-row" class="hidden flex justify-between text-rose-600 font-bold">
                        <span>Diskon Nota:</span>
                        <span id="nota-diskon-nota">- Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span>PPN (11%):</span>
                        <span id="nota-tax">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-slate-950 pt-1.5 border-t border-slate-100">
                        <span>TOTAL AKHIR:</span>
                        <span id="nota-total">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-slate-600 pt-1">
                        <span>Jumlah Dibayar:</span>
                        <span id="nota-bayar">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-amber-700 font-bold">
                        <span>Uang Kembalian:</span>
                        <span id="nota-kembalian">Rp 0</span>
                    </div>
                </div>

                <div class="text-center pt-6 space-y-1 border-t border-dashed border-slate-200 text-slate-400 text-[10px]">
                    <p class="font-bold text-slate-600">Terima Kasih Atas Kunjungan Anda!</p>
                    <p>Barang yang sudah dibeli dapat diretur dalam 14 hari</p>
                    <p class="text-emerald-600">Struk tervalidasi database akuntansi BuildTrust POS</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex flex-wrap gap-2 no-print">
                <button onclick="printNotaModal()" class="flex-1 bg-slate-900 text-white font-bold py-2.5 rounded-xl text-xs hover:bg-slate-800 transition-colors flex items-center justify-center gap-1.5">
                    <i data-lucide="printer" class="w-4 h-4"></i> Cetak Struk
                </button>
                <button onclick="openSuratJalanFromNota()" class="flex-1 bg-amber-500 text-slate-950 font-extrabold py-2.5 rounded-xl text-xs hover:bg-amber-400 transition-colors flex items-center justify-center gap-1.5">
                    <i data-lucide="truck" class="w-4 h-4"></i> Surat Jalan
                </button>
                <button onclick="closeNotaModal()" class="w-full sm:w-auto px-4 border border-slate-200 text-slate-700 font-bold py-2.5 rounded-xl text-xs hover:bg-slate-100 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL POPUP: TAMBAH / EDIT MATERIAL -->
    <div id="product-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200 max-h-[92vh] overflow-y-auto">
            <div class="bg-slate-900 p-5 text-white flex justify-between items-center sticky top-0 z-10">
                <h4 id="product-modal-title" class="font-bold text-sm">Tambah Material Bangunan Baru</h4>
                <button onclick="closeProductModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form id="product-form" onsubmit="handleNewProductSubmit(event)" class="p-5 space-y-4 text-xs">
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Nama Barang</label>
                    <input type="text" id="add-nama" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: Semen Gresik / Pasir Beton">
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Barcode</label>
                    <input type="text" id="add-barcode" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: 8991234567890">
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Merek</label>
                        <input type="text" id="add-merk" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: Gresik">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Kategori</label>
                        <select id="add-kategori" onchange="refreshProductImagePreview()" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500">
                            <option value="Semen">Semen</option>
                            <option value="Pipa">Pipa PVC</option>
                            <option value="Besi">Besi Beton</option>
                            <option value="Cat">Cat & Coating</option>
                            <option value="Kayu">Perkayuan</option>
                            <option value="Alat Bangunan">Alat & Perkakas Bangunan</option>
                            <option value="Keramik & Lantai">Keramik & Lantai</option>
                            <option value="Kelistrikan">Kelistrikan</option>
                            <option value="Atap & Plafon">Atap & Plafon</option>
                            <option value="Pintu & Sanitasi">Pintu & Sanitasi</option>
                            <option value="Kaca & Aluminium">Kaca & Aluminium</option>
                            <option value="Safety & K3">Safety & K3</option>
                            <option value="Perekat & Chemical">Perekat & Chemical</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Harga Jual (Rp)</label>
                        <input type="number" id="add-harga" min="1" step="1" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: 75000">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Harga Modal / HPP (Rp)</label>
                        <input type="number" id="add-harga-modal" min="0" step="0.01" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: 56000">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Satuan Utama</label>
                        <input type="text" id="add-satuan" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Sak / m³ / Kg">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Stok Saat Ini</label>
                        <input type="number" id="add-stok" min="0" step="0.01" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: 12.5">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Stok Minimum</label>
                        <input type="number" id="add-stok-min" min="0" step="0.01" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: 2.5">
                    </div>
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Rasio Konversi Satuan (Opsional)</label>
                    <input type="text" id="add-konversi" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: 1 Sak = 40 Kg">
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Pilihan Warna Cat (Khusus Kategori Cat)</label>
                    <input type="text" id="add-warna" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: Putih:#FFFFFF,Abu:#94A3B8,Krem:#FEF3C7">
                </div>

                <!-- Upload Gambar Produk (Tahap 5) -->
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-slate-700 font-bold">Foto Produk (Opsional)</label>
                        <button type="button" id="btn-remove-gambar" onclick="removeSelectedProductImage()" class="hidden text-[11px] font-bold text-rose-600 hover:text-rose-700 hover:underline">
                            Hapus Foto
                        </button>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-20 h-16 rounded-xl overflow-hidden border border-slate-200 bg-slate-900 shrink-0 shadow-2xs">
                            <img id="add-gambar-preview" src="assets/img/categories/semen.jpg" alt="Preview Produk" class="w-full h-full object-cover" />
                        </div>
                        <div class="flex-1 min-w-0 space-y-1">
                            <input type="file" id="add-gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" onchange="handleProductImageChange(event)" class="block w-full text-[11px] text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-900 file:text-amber-400 hover:file:bg-slate-800 cursor-pointer" />
                            <p id="add-gambar-info" class="text-[10px] text-slate-400">Format JPG, JPEG, PNG, WEBP &bull; Maks. 2 MB. Kosongkan untuk gambar otomatis sesuai kategori.</p>
                        </div>
                    </div>
                    <input type="hidden" id="add-hapus-gambar" value="0">
                </div>

                <div class="pt-3 border-t border-slate-100 flex gap-2">
                    <button type="button" onclick="closeProductModal()" class="flex-1 border border-slate-200 py-2.5 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Batalkan</button>
                    <button type="submit" id="product-submit-btn" class="flex-1 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2.5 rounded-xl">Simpan Material</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL POPUP: TAMBAH / EDIT KARYAWAN (KHUSUS OWNER & ADMIN) -->
    <div id="user-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200">
            <div class="bg-slate-900 p-5 text-white flex justify-between items-center">
                <h4 id="user-modal-title" class="font-bold text-sm">Tambah Akun Karyawan</h4>
                <button onclick="closeUserModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form id="user-form" onsubmit="handleUserSubmit(event)" class="p-5 space-y-4 text-xs">
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Nama Lengkap</label>
                    <input type="text" id="user-nama" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: Budi Santoso (Kasir)">
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Username</label>
                    <input type="text" id="user-username" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: budi_kasir">
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Password <span id="user-password-hint" class="text-[10px] font-normal text-slate-400">(Wajib diisi)</span></label>
                    <input type="password" id="user-password" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Masukkan password">
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Role / Hak Akses</label>
                    <select id="user-role" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500">
                        <option value="kasir">Kasir (Transaksi POS & Cek Stok)</option>
                        <option value="admin">Admin (Inventaris, Supplier, Karyawan & Audit)</option>
                        <option value="owner">Owner (Akses Penuh & Laporan Keuangan)</option>
                    </select>
                </div>
                <div class="pt-3 border-t border-slate-100 flex gap-2">
                    <button type="button" onclick="closeUserModal()" class="flex-1 border border-slate-200 py-2.5 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" id="user-submit-btn" class="flex-1 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2.5 rounded-xl">Simpan Karyawan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL POPUP: BUKA SHIFT KASIR -->
    <div id="buka-shift-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200">
            <div class="bg-slate-900 p-5 text-white flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <i data-lucide="door-open" class="text-amber-500 w-5 h-5"></i>
                    <h4 class="font-bold text-sm">Buka Shift Kasir</h4>
                </div>
                <button onclick="closeBukaShiftModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form onsubmit="handleBukaShiftSubmit(event)" class="p-5 space-y-4 text-xs">
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-900">
                    Masukkan jumlah <strong>modal uang tunai awal</strong> di laci kasir sebelum memulai transaksi harian.
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Modal Kas Awal (Rp)</label>
                    <input type="number" id="shift-kas-awal" min="0" step="1000" required value="0" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm font-bold text-slate-900 focus:outline-amber-500" placeholder="Contoh: 500000">
                </div>
                <div class="pt-3 border-t border-slate-100 flex gap-2">
                    <button type="button" onclick="closeBukaShiftModal()" class="flex-1 border border-slate-200 py-2.5 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2.5 rounded-xl">Buka Shift Sekarang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL POPUP: TUTUP SHIFT KASIR & REKAP KAS -->
    <div id="tutup-shift-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200">
            <div class="bg-slate-900 p-5 text-white flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <i data-lucide="lock" class="text-amber-500 w-5 h-5"></i>
                    <h4 class="font-bold text-sm">Tutup Shift & Rekap Kas Harian</h4>
                </div>
                <button onclick="closeTutupShiftModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form onsubmit="handleTutupShiftSubmit(event)" class="p-5 space-y-4 text-xs">
                <input type="hidden" id="tutup-shift-id" value="">
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-2">
                    <div class="flex justify-between text-slate-600">
                        <span>Kasir / Shift:</span>
                        <span id="rekap-shift-info" class="font-bold text-slate-900">-</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Modal Kas Awal:</span>
                        <span id="rekap-kas-awal" class="font-bold text-slate-800">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Penjualan Tunai (Shift Ini):</span>
                        <span id="rekap-tunai" class="font-bold text-emerald-600">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Penjualan Non-Tunai (Transfer/Tempo):</span>
                        <span id="rekap-non-tunai" class="font-bold text-blue-600">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                        <span>Total Kas Sistem Seharusnya:</span>
                        <span id="rekap-kas-sistem" class="text-amber-600">Rp 0</span>
                    </div>
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Hitung Uang Fisik di Laci Kasir (Rp)</label>
                    <input type="number" id="shift-kas-fisik" min="0" step="100" required oninput="updateSelisihShiftPreview()" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm font-bold text-slate-900 focus:outline-amber-500" placeholder="Masukkan nominal uang fisik aktual...">
                </div>

                <div class="flex justify-between items-center p-3 rounded-xl border border-slate-200 bg-slate-50">
                    <span class="font-bold text-slate-700">Selisih Kas (Fisik - Sistem):</span>
                    <span id="rekap-selisih" class="font-extrabold text-sm text-slate-900">Rp 0</span>
                </div>

                <div class="pt-3 border-t border-slate-100 flex gap-2">
                    <button type="button" onclick="closeTutupShiftModal()" class="flex-1 border border-slate-200 py-2.5 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 rounded-xl">Konfirmasi Tutup Shift</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL POPUP: ATUR HARGA GROSIR BERTINGKAT (KHUSUS OWNER & ADMIN) -->
    <div id="grosir-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200">
            <div class="bg-slate-900 p-5 text-white flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-sm">Atur Harga Grosir Bertingkat</h4>
                    <p id="grosir-modal-subtitle" class="text-[11px] text-amber-400 font-semibold mt-0.5">-</p>
                </div>
                <button onclick="closeGrosirModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form onsubmit="handleGrosirSubmit(event)" class="p-5 space-y-4 text-xs">
                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-600">
                    Harga grosir berlaku otomatis di kasir saat pelanggan membeli satuan utama dengan jumlah minimal tertentu.
                </div>

                <div class="space-y-2">
                    <div class="grid grid-cols-12 gap-2 text-[10px] font-bold text-slate-500 uppercase px-1">
                        <div class="col-span-5">Min. Qty (<span id="grosir-unit-label">Unit</span>)</div>
                        <div class="col-span-5">Harga Satuan Grosir (Rp)</div>
                        <div class="col-span-2 text-center">Hapus</div>
                    </div>
                    <div id="grosir-tiers-container" class="space-y-2 max-h-56 overflow-y-auto">
                        <!-- Dynamic rows -->
                    </div>
                    <button type="button" onclick="addGrosirRow()" class="w-full border border-dashed border-amber-400 text-amber-700 hover:bg-amber-50 py-2 rounded-xl font-bold flex items-center justify-center gap-1 transition-all">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Tingkat Harga Grosir
                    </button>
                </div>

                <div class="pt-3 border-t border-slate-100 flex gap-2">
                    <button type="button" onclick="closeGrosirModal()" class="flex-1 border border-slate-200 py-2.5 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2.5 rounded-xl">Simpan Harga Grosir</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL POPUP: VOID / RETUR TRANSAKSI (KHUSUS OWNER & ADMIN) -->
    <div id="void-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200">
            <div class="bg-rose-600 p-5 text-white flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                    <h4 class="font-bold text-sm">Void / Retur Transaksi</h4>
                </div>
                <button onclick="closeVoidModal()" class="text-rose-200 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form onsubmit="handleVoidSubmit(event)" class="p-5 space-y-4 text-xs">
                <div id="void-tx-summary" class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1">
                    <!-- Dynamic summary -->
                </div>

                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 leading-relaxed">
                    <strong>Perhatian:</strong> Proses ini akan otomatis <strong>mengembalikan stok material</strong> ke gudang dan mencatat <strong>Jurnal Balik (Reversal Entry)</strong> pada Jurnal Umum & Buku Besar.
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Jenis Pembatalan</label>
                    <select id="void-status-baru" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-semibold focus:outline-rose-500">
                        <option value="void">VOID (Pembatalan Transaksi / Salah Input)</option>
                        <option value="retur">RETUR (Pengembalian Barang dari Pelanggan)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Alasan Void / Retur (Wajib untuk Audit Log)</label>
                    <textarea id="void-alasan" required rows="3" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-rose-500" placeholder="Contoh: Salah input jumlah semen / Pelanggan mengembalikan barang rusak"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex gap-2">
                    <button type="button" onclick="closeVoidModal()" class="flex-1 border border-slate-200 py-2.5 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 rounded-xl">Proses Void / Retur</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL POPUP: KALKULATOR ESTIMASI MATERIAL PROYEK (SMART ESTIMATOR) -->
    <div id="estimator-modal" class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-2xl overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200 max-h-[92vh]">
            <div class="bg-slate-900 p-5 text-white flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-amber-500 text-slate-950 rounded-xl font-black">
                        <i data-lucide="calculator" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-sm">Smart Estimator — Kalkulator Material Proyek</h4>
                        <p class="text-[11px] text-slate-300">Hitung cepat kebutuhan cat, semen, keramik/kayu, atau besi &amp; langsung masukkan ke keranjang kasir</p>
                    </div>
                </div>
                <button onclick="closeEstimatorModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-5 space-y-4 overflow-y-auto text-xs">
                <!-- Tab Jenis Perhitungan -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <button type="button" onclick="setEstimatorTab('cat')" id="est-tab-cat" class="est-tab-btn px-3 py-2.5 rounded-xl font-extrabold bg-slate-900 text-amber-400 border border-slate-900 transition-all">🎨 Cat Tembok</button>
                    <button type="button" onclick="setEstimatorTab('semen')" id="est-tab-semen" class="est-tab-btn px-3 py-2.5 rounded-xl font-bold bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200 transition-all">🧱 Semen / Plester</button>
                    <button type="button" onclick="setEstimatorTab('keramik')" id="est-tab-keramik" class="est-tab-btn px-3 py-2.5 rounded-xl font-bold bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200 transition-all">🪵 Keramik / Kayu</button>
                    <button type="button" onclick="setEstimatorTab('besi')" id="est-tab-besi" class="est-tab-btn px-3 py-2.5 rounded-xl font-bold bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200 transition-all">📏 Besi / Pipa</button>
                </div>

                <!-- Pilih Produk dari Katalog -->
                <div class="bg-slate-50 border border-slate-200 p-3.5 rounded-xl space-y-1.5">
                    <label class="block font-bold text-slate-700">Pilih Produk Katalog yang Akan Dimasukkan ke Keranjang</label>
                    <select id="est-product-select" onchange="onEstimatorProductChange()" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs font-bold text-slate-900 focus:outline-none focus:border-amber-500">
                        <!-- Rendered dynamically -->
                    </select>
                </div>

                <!-- Form Input Spesifik: CAT TEMBOK -->
                <div id="est-panel-cat" class="est-panel grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Luas Dinding / Bidang (m²)</label>
                        <input type="number" id="est-cat-luas" step="0.1" min="0" value="45" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Jumlah Lapisan (Coat)</label>
                        <input type="number" id="est-cat-lapis" step="1" min="1" value="2" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Daya Sebar Cat (m² / Liter)</label>
                        <input type="number" id="est-cat-sebar" step="0.5" min="1" value="10" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Isi per Kemasan (Liter / Pail)</label>
                        <input type="number" id="est-cat-isi" step="0.1" min="0.1" value="2.5" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                </div>

                <!-- Form Input Spesifik: SEMEN / PLESTERAN -->
                <div id="est-panel-semen" class="est-panel hidden grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Jenis Pekerjaan Proyek</label>
                        <select id="est-semen-jenis" onchange="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                            <option value="0.25">Plesteran Dinding 1.5cm (0.25 Sak/m²)</option>
                            <option value="0.35">Pasangan Bata Merah (0.35 Sak/m²)</option>
                            <option value="0.10">Acian Dinding Halus (0.10 Sak/m²)</option>
                            <option value="8.00">Cor Beton 1:2:3 (8.0 Sak/m³)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Luas (m²) / Volume (m³)</label>
                        <input type="number" id="est-semen-luas" step="0.1" min="0" value="40" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Cadangan / Waste (%)</label>
                        <input type="number" id="est-semen-waste" step="1" min="0" max="50" value="5" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                </div>

                <!-- Form Input Spesifik: KERAMIK / KAYU / LEMBAR -->
                <div id="est-panel-keramik" class="est-panel hidden grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Luas Lantai / Bidang (m²)</label>
                        <input type="number" id="est-keramik-luas" step="0.1" min="0" value="24" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Luas per Dus / Lembar (m²)</label>
                        <input type="number" id="est-keramik-perunit" step="0.05" min="0.05" value="1" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Cadangan Potong / Waste (%)</label>
                        <input type="number" id="est-keramik-waste" step="1" min="0" max="50" value="10" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                </div>

                <!-- Form Input Spesifik: BESI BETON / PIPA -->
                <div id="est-panel-besi" class="est-panel hidden grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Total Panjang Kebutuhan (Meter)</label>
                        <input type="number" id="est-besi-panjang" step="0.5" min="0" value="72" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Panjang per Batang (Meter)</label>
                        <input type="number" id="est-besi-perbatang" step="0.5" min="0.5" value="12" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Cadangan Sambungan (%)</label>
                        <input type="number" id="est-besi-waste" step="1" min="0" max="50" value="5" oninput="calculateEstimator()" class="w-full border border-slate-200 rounded-xl px-3 py-2 font-bold text-slate-900 focus:outline-amber-500">
                    </div>
                </div>

                <!-- Hasil Estimasi (Navy + Amber Highlight) -->
                <div class="bg-slate-900 text-white rounded-2xl p-4 border border-slate-800 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-amber-400 font-bold">Hasil Perhitungan Kebutuhan</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span id="est-result-qty" class="text-2xl font-black text-amber-400">0</span>
                                <span id="est-result-unit" class="text-xs font-bold text-slate-300">Unit</span>
                                <span id="est-result-exact" class="text-[11px] text-slate-400 font-mono">(Eksak: 0)</span>
                            </div>
                        </div>
                        <div class="sm:text-right">
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Estimasi Subtotal</span>
                            <div id="est-result-cost" class="text-lg font-extrabold text-white mt-0.5">Rp 0</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-800 text-[11px]">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-300">
                            <input type="checkbox" id="est-round-up" checked onchange="calculateEstimator()" class="accent-amber-500 w-3.5 h-3.5">
                            <span>Bulatkan ke atas (rekomendasi satuan kemasan proyek)</span>
                        </label>
                        <span id="est-stock-info" class="text-emerald-400 font-bold">Stok tersedia</span>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-200 flex gap-2">
                <button type="button" onclick="closeEstimatorModal()" class="px-5 py-2.5 border border-slate-200 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-100">Tutup</button>
                <button type="button" onclick="addEstimatedToCart()" class="flex-1 bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold py-2.5 rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-sm transition-all">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i> Masukkan Hasil Estimasi ke Keranjang Kasir
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL POPUP: AMBIL / KIRIM TITIPAN MATERIAL BERTAHAP -->
    <div id="ambil-titipan-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-xl overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200 max-h-[92vh]">
            <div class="bg-slate-900 p-5 text-white flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="package-check" class="text-amber-500 w-5 h-5"></i>
                    <div>
                        <h4 class="font-bold text-sm">Pengambilan / Pengiriman Bertahap</h4>
                        <p id="ambil-titipan-subtitle" class="text-[11px] text-amber-400 font-semibold">-</p>
                    </div>
                </div>
                <button onclick="closeAmbilTitipanModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form onsubmit="handleAmbilTitipanSubmit(event)" class="p-5 space-y-4 text-xs overflow-y-auto">
                <div class="flex items-center justify-between bg-amber-50 border border-amber-200 px-3.5 py-2.5 rounded-xl text-amber-950">
                    <span>Masukkan jumlah material yang <strong>diambil / dikirim hari ini</strong>.</span>
                    <button type="button" onclick="isiSemuaSisaTitipan()" class="font-extrabold text-slate-900 underline ml-2 whitespace-nowrap">Ambil Semua Sisa</button>
                </div>

                <div id="ambil-titipan-items-container" class="space-y-2.5">
                    <!-- Dynamic item rows -->
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Nama Penerima / Mandor</label>
                        <input type="text" id="ambil-penerima" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Nama penerima barang">
                    </div>
                    <div>
                        <label class="block text-slate-600 font-bold mb-1">Supir &amp; No. Kendaraan (Opsional)</label>
                        <input type="text" id="ambil-supir" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: Pak Dedi / D 8412 AB">
                    </div>
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Alamat Tujuan Proyek</label>
                    <input type="text" id="ambil-alamat" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Alamat pengiriman proyek">
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Catatan Pengiriman (Opsional)</label>
                    <input type="text" id="ambil-catatan" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-amber-500" placeholder="Contoh: Pengiriman tahap 2 - turun di depan pos satpam">
                </div>

                <div class="pt-3 border-t border-slate-100 flex gap-2">
                    <button type="button" onclick="closeAmbilTitipanModal()" class="flex-1 border border-slate-200 py-2.5 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold py-2.5 rounded-xl flex items-center justify-center gap-1.5">
                        <i data-lucide="truck" class="w-4 h-4"></i> Simpan &amp; Buat Surat Jalan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL POPUP: CETAK SURAT JALAN PENGIRIMAN MATERIAL -->
    <div id="surat-jalan-modal" class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-2xl overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200 max-h-[94vh]">
            <!-- Modal Header (Hidden on print) -->
            <div class="bg-slate-900 p-4 text-white flex justify-between items-center no-print">
                <div class="flex items-center gap-2">
                    <i data-lucide="truck" class="text-amber-500 w-5 h-5"></i>
                    <h4 class="font-bold text-sm uppercase tracking-wider">Pratinjau &amp; Cetak Surat Jalan</h4>
                </div>
                <button onclick="closeSuratJalanModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Bar Kontrol Batch & Info Supir sebelum Cetak (Hidden on print) -->
            <div class="p-4 bg-slate-50 border-b border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs no-print">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Pilih Batch Surat Jalan</label>
                    <select id="sj-batch-select" onchange="renderSuratJalanContent()" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 font-bold text-slate-800 focus:outline-amber-500">
                        <option value="all">Keseluruhan Nota</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Supir / No. Polisi</label>
                    <input type="text" id="sj-input-supir" oninput="syncSuratJalanEditableFields()" placeholder="Nama supir / plat nomor" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 focus:outline-amber-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Alamat Tujuan Proyek</label>
                    <input type="text" id="sj-input-alamat" oninput="syncSuratJalanEditableFields()" placeholder="Alamat kirim" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 focus:outline-amber-500">
                </div>
            </div>

            <!-- Area Dokumen Surat Jalan Siap Cetak -->
            <div id="surat-jalan-print-area" class="p-6 sm:p-8 space-y-5 text-xs text-slate-800 overflow-y-auto bg-white">
                <!-- Kop Surat -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-4 border-b-4 border-slate-900">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-amber-500 text-slate-950 font-black text-[10px] rounded">BUILDTRUST POS</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Logistik Material</span>
                        </div>
                        <h2 class="text-xl font-black text-slate-900 mt-1 tracking-tight">TOKO BANGUNAN BUILDTRUST</h2>
                        <p class="text-[11px] text-slate-500">Jl. Raya Sariwangi No. 10, Bandung &bull; Telp: 0823-9806-1620</p>
                    </div>
                    <div class="sm:text-right bg-slate-900 text-white px-4 py-2.5 rounded-xl">
                        <div class="text-[10px] text-amber-400 font-bold uppercase tracking-widest">Dokumen Pengiriman</div>
                        <div class="text-base font-black tracking-wide">SURAT JALAN</div>
                        <div id="sj-doc-no" class="text-[11px] font-mono text-slate-300">SJ-000000</div>
                    </div>
                </div>

                <!-- Informasi Pengiriman -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div class="space-y-1">
                        <div class="flex justify-between gap-2"><span class="text-slate-500">Referensi Nota:</span><strong id="sj-nota-no" class="font-mono text-slate-900">-</strong></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">Tanggal Kirim:</span><strong id="sj-tanggal" class="text-slate-900">-</strong></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">Status Pengiriman:</span><strong id="sj-status-label" class="text-amber-600">-</strong></div>
                    </div>
                    <div class="space-y-1">
                        <div class="flex justify-between gap-2"><span class="text-slate-500">Kepada / Penerima:</span><strong id="sj-penerima" class="text-slate-900">-</strong></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">Alamat Proyek:</span><strong id="sj-alamat" class="text-slate-900 text-right">-</strong></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">Supir / Kendaraan:</span><strong id="sj-supir" class="text-slate-900">-</strong></div>
                    </div>
                </div>

                <!-- Tabel Daftar Material (TANPA HARGA JUAL) -->
                <div>
                    <table class="w-full border-collapse border border-slate-300 text-xs">
                        <thead>
                            <tr class="bg-slate-900 text-white">
                                <th class="border border-slate-700 px-3 py-2 text-center w-10">No</th>
                                <th class="border border-slate-700 px-3 py-2 text-left">Nama Material &amp; Spesifikasi</th>
                                <th class="border border-slate-700 px-3 py-2 text-center w-24">Qty Dikirim</th>
                                <th class="border border-slate-700 px-3 py-2 text-center w-24">Satuan</th>
                                <th class="border border-slate-700 px-3 py-2 text-left">Keterangan / Sisa Titipan</th>
                            </tr>
                        </thead>
                        <tbody id="sj-items-tbody">
                            <!-- Dynamic rows -->
                        </tbody>
                    </table>
                    <p id="sj-catatan-box" class="hidden mt-2 text-[11px] bg-amber-50 border border-amber-200 text-amber-900 px-3 py-2 rounded-lg"></p>
                </div>

                <!-- Catatan & Tanda Tangan 3 Pihak -->
                <div class="pt-2 space-y-6">
                    <p class="text-[10px] text-slate-500 italic">
                        * Dokumen ini adalah bukti resmi pengiriman fisik material bangunan (tanpa nominal harga). Mohon periksa jenis dan jumlah barang sebelum menandatangani Surat Jalan ini.
                    </p>
                    <div class="grid grid-cols-3 gap-4 text-center pt-2">
                        <div class="space-y-12">
                            <div class="font-bold text-slate-700">Hormat Kami (Gudang/Kasir)</div>
                            <div class="border-t border-slate-400 pt-1 text-[11px] font-bold text-slate-900" id="sj-ttd-petugas">( ......................... )</div>
                        </div>
                        <div class="space-y-12">
                            <div class="font-bold text-slate-700">Pengirim / Supir</div>
                            <div class="border-t border-slate-400 pt-1 text-[11px] font-bold text-slate-900" id="sj-ttd-supir">( ......................... )</div>
                        </div>
                        <div class="space-y-12">
                            <div class="font-bold text-slate-700">Penerima Barang</div>
                            <div class="border-t border-slate-400 pt-1 text-[11px] font-bold text-slate-900" id="sj-ttd-penerima">( ......................... )</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons (Hidden on print) -->
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex gap-2 no-print">
                <button onclick="printSuratJalan()" class="flex-1 bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 font-extrabold py-2.5 rounded-xl text-xs flex items-center justify-center gap-1.5 transition-all">
                    <i data-lucide="printer" class="w-4 h-4"></i> Cetak Surat Jalan
                </button>
                <button onclick="closeSuratJalanModal()" class="px-6 border border-slate-200 text-slate-700 font-bold py-2.5 rounded-xl text-xs hover:bg-slate-100">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- LAYAR LOGIN & REGISTRASI MODERN -->
    <div id="login-screen" class="fixed inset-0 bg-[#08172b] flex items-center justify-center z-50 p-4">
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#eab338_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>
        <div class="bg-[#0f294a] border border-white/10 rounded-3xl shadow-2xl shadow-black/40 w-full max-w-md overflow-hidden relative p-8 space-y-6 animate-in fade-in zoom-in-95 duration-300">
            <div class="text-center space-y-2">
                <div class="w-14 h-14 rounded-2xl border-2 border-[#eab338] bg-[#08172b] text-[#eab338] font-black text-xl tracking-wide flex items-center justify-center shadow-lg shadow-black/30 mx-auto">
                    BT
                </div>
                <h3 class="text-2xl font-black tracking-wide text-white">BUILDTRUST</h3>
                <p class="text-[11px] font-bold text-[#eab338] tracking-[1.6px] uppercase -mt-1">POS &amp; AKUNTANSI</p>
                <p id="auth-subtitle" class="text-xs text-slate-300 font-medium">Sistem Keuangan & Kasir Toko Bangunan</p>
            </div>
            
            <!-- FORM LOGIN -->
            <form id="login-form" onsubmit="handleLoginSubmit(event)" class="space-y-4 text-xs">
                <div id="login-error-msg" class="hidden p-3.5 bg-rose-500/10 border border-rose-500/30 text-rose-400 font-bold rounded-xl flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                    <span id="login-error-text">Kredensial tidak valid!</span>
                </div>
                
                <div class="space-y-1.5">
                    <label class="block text-slate-400 font-bold">Username</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-3.5 top-3 w-4.5 h-4.5 text-slate-500"></i>
                        <input type="text" id="login-username" required class="w-full bg-slate-950/50 border border-slate-800 focus:border-amber-500 focus:bg-slate-950 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none transition-all" placeholder="Masukkan username Anda">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-slate-400 font-bold">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-3.5 top-3 w-4.5 h-4.5 text-slate-500"></i>
                        <input type="password" id="login-password" required class="w-full bg-slate-950/50 border border-slate-800 focus:border-amber-500 focus:bg-slate-950 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none transition-all" placeholder="Masukkan password Anda">
                    </div>
                </div>

                <button type="submit" id="login-btn-submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold py-3.5 rounded-xl text-sm transition-all shadow-lg shadow-amber-500/10 hover:shadow-amber-500/20 active:scale-[0.98] mt-2 flex items-center justify-center gap-2">
                    <span>Masuk ke Sistem</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>

                <p class="text-center text-[11px] text-slate-400 mt-4">
                    Belum memiliki akun? 
                    <a href="javascript:void(0)" onclick="toggleAuthView('register')" class="text-amber-500 hover:underline font-bold">Daftar Baru</a>
                </p>
            </form>

            <!-- FORM REGISTRASI -->
            <form id="register-form" onsubmit="handleRegisterSubmit(event)" class="hidden space-y-4 text-xs">
                <div id="register-error-msg" class="hidden p-3.5 bg-rose-500/10 border border-rose-500/30 text-rose-400 font-bold rounded-xl flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                    <span id="register-error-text">Registrasi gagal!</span>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-slate-400 font-bold">Nama Lengkap</label>
                    <div class="relative">
                        <i data-lucide="info" class="absolute left-3.5 top-3 w-4.5 h-4.5 text-slate-500"></i>
                        <input type="text" id="register-nama" required class="w-full bg-slate-950/50 border border-slate-800 focus:border-amber-500 focus:bg-slate-950 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none transition-all" placeholder="Contoh: Kayla Aura">
                    </div>
                </div>
                
                <div class="space-y-1.5">
                    <label class="block text-slate-400 font-bold">Username</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-3.5 top-3 w-4.5 h-4.5 text-slate-500"></i>
                        <input type="text" id="register-username" required class="w-full bg-slate-950/50 border border-slate-800 focus:border-amber-500 focus:bg-slate-950 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none transition-all" placeholder="Buat username unik">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-slate-400 font-bold">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-3.5 top-3 w-4.5 h-4.5 text-slate-500"></i>
                        <input type="password" id="register-password" required class="w-full bg-slate-950/50 border border-slate-800 focus:border-amber-500 focus:bg-slate-950 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none transition-all" placeholder="Buat password aman">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-slate-400 font-bold">Peran (Role)</label>
                    <div class="relative">
                        <i data-lucide="shield-check" class="absolute left-3.5 top-3 w-4.5 h-4.5 text-slate-500"></i>
                        <select id="register-role" required class="w-full bg-slate-900 border border-slate-800 focus:border-amber-500 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none transition-all cursor-pointer">
                            <option value="kasir">Kasir (Operator POS & Checkout)</option>
                        </select>
                    </div>
                    <p class="text-[10px] text-slate-500">Akun Admin/Owner hanya dapat dibuat oleh Owner atau Admin melalui menu Manajemen Karyawan.</p>
                </div>

                <button type="submit" id="register-btn-submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold py-3.5 rounded-xl text-sm transition-all shadow-lg shadow-amber-500/10 hover:shadow-amber-500/20 active:scale-[0.98] mt-2 flex items-center justify-center gap-2">
                    <span>Daftar Akun</span>
                    <i data-lucide="arrow-right" class="w-4.5 h-4.5"></i>
                </button>

                <p class="text-center text-[11px] text-slate-400 mt-4">
                    Sudah memiliki akun? 
                    <a href="javascript:void(0)" onclick="toggleAuthView('login')" class="text-amber-500 hover:underline font-bold">Masuk Sekarang</a>
                </p>
            </form>

            <div class="pt-3 border-t border-slate-800/80 space-y-3">
                <a href="store.php" class="w-full bg-slate-800 hover:bg-amber-500/20 text-amber-400 border border-amber-500/40 font-bold py-2.5 px-4 rounded-xl text-xs transition-all flex items-center justify-center gap-2">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    <span>Masuk ke Halaman Belanja Konsumen (Order dari Rumah)</span>
                </a>
                <div class="text-center">
                    <span class="text-[10px] text-slate-500 font-medium">Kelompok 28 • Universitas Logistik & Bisnis Internasional</span>
                </div>
            </div>
        </div>
    </div>

    <!-- JS LOGIC AND STATE MANAGEMENT -->
    <script>
        // --- DATA STATE UTAMA ---
        let products = [];
        let suppliers = [];
        let users = [];
        let transactions = [];
        let onlineOrders = [];
        let activeShift = null;
        let shifts = [];
        let cart = [];
        let currentCategoryFilter = "Semua";
        let jurnal = [];
        let systemLogs = [];
        let financialChart;
        let currentUser = null;
        let editingProductId = null;
        let editingUserId = null;
        let grosirProductId = null;
        let voidTransactionId = null;
        let tutupShiftTargetCash = 0;
        let notaOpenedFromHistory = false;
        let currentNotaTxId = null;
        let currentEstimatorTab = 'cat';
        let currentEstimatedQty = 0;
        let ambilTitipanTxId = null;
        let suratJalanTxId = null;

        // Helper untuk pembulatan desimal 2 angka
        function round2(angka) {
            return Math.round((Number(angka) + Number.EPSILON) * 100) / 100;
        }

        // Helper untuk format quantity desimal secara rapi (contoh: 12.00 -> 12, 12.50 -> 12.5, 1.25 -> 1.25)
        function formatQty(angka) {
            const val = round2(angka || 0);
            return Number.isInteger(val) ? val.toString() : val.toString();
        }

        // Helper untuk format rupiah
        function formatRupiah(angka) {
            const rounded = Math.round(Number(angka) || 0);
            return 'Rp ' + rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Fungsi mengecek status login di backend
        function checkAuth() {
            return fetch('api.php?action=get_user')
                .then(response => response.json())
                .then(res => {
                    if (res.status === 'success') {
                        currentUser = res.user;
                        document.getElementById('login-screen').classList.add('hidden');
                        document.getElementById('main-app').classList.remove('hidden');

                        // Update layout profil dinamis
                        document.getElementById('header-user-name').innerText = currentUser.nama;
                        document.getElementById('header-user-role').innerText = "Hak Akses: " + currentUser.role.toUpperCase();

                        document.getElementById('sidebar-user-name').innerText = currentUser.role.charAt(0).toUpperCase() + currentUser.role.slice(1);
                        document.getElementById('sidebar-user-role').innerText = currentUser.role;
                        document.getElementById('sidebar-user-avatar').innerText = currentUser.nama.charAt(0);

                        applyRBAC(currentUser.role);
                        initChatbotForUser(currentUser);
                        return true;
                    } else {
                        currentUser = null;
                        document.getElementById('main-app').classList.add('hidden');
                        document.getElementById('login-screen').classList.remove('hidden');
                        hideChatbotWidget();
                        return false;
                    }
                })
                .catch(err => {
                    console.error("Gagal verifikasi autentikasi:", err);
                    return false;
                });
        }

        // Fungsi penyaringan menu sidebar berdasarkan role (RBAC)
        function applyRBAC(role) {
            const navDashboard = document.getElementById('nav-dashboard');
            const navKasir = document.getElementById('nav-kasir');
            const navRiwayat = document.getElementById('nav-riwayat');
            const navTitipan = document.getElementById('nav-titipan');
            const navOnlineOrders = document.getElementById('nav-online-orders');
            const navSupplier = document.getElementById('nav-supplier');
            const navJurnal = document.getElementById('nav-jurnal');
            const navBukuBesar = document.getElementById('nav-bukubesar');
            const navStok = document.getElementById('nav-stok');
            const navLogs = document.getElementById('nav-logs');
            const navUsers = document.getElementById('nav-users');

            const isOwnerOrAdmin = (role === 'owner' || role === 'admin');

            const allNavs = [navDashboard, navKasir, navRiwayat, navTitipan, navOnlineOrders, navJurnal, navBukuBesar, navStok, navLogs];
            allNavs.forEach(nav => {
                if (nav) nav.classList.remove('hidden');
            });

            // Kunci menu Supplier & Manajemen Karyawan hanya untuk Owner dan Admin
            if (navSupplier) {
                navSupplier.classList.toggle('hidden', !isOwnerOrAdmin);
            }
            if (navUsers) {
                navUsers.classList.toggle('hidden', !isOwnerOrAdmin);
            }

            // Kunci tombol Tambah Material, Tambah Karyawan, Reset Log, Reset Jurnal hanya untuk Owner dan Admin
            const btnAddMaterial = document.querySelector('button[onclick="openAddProductModal()"]');
            if (btnAddMaterial) {
                btnAddMaterial.classList.toggle('hidden', !isOwnerOrAdmin);
            }

            const btnAddUser = document.getElementById('btn-add-user');
            if (btnAddUser) {
                btnAddUser.classList.toggle('hidden', !isOwnerOrAdmin);
            }

            const btnClearLogs = document.querySelector('button[onclick="clearSystemLogs()"]');
            if (btnClearLogs) {
                btnClearLogs.classList.toggle('hidden', !isOwnerOrAdmin);
            }

            const btnResetJurnal = document.querySelector('button[onclick="seedInitialJurnal()"]');
            if (btnResetJurnal) {
                btnResetJurnal.classList.toggle('hidden', !isOwnerOrAdmin);
            }

            if (role === 'kasir') {
                if (navJurnal) navJurnal.classList.add('hidden');
                if (navBukuBesar) navBukuBesar.classList.add('hidden');
                if (navLogs) navLogs.classList.add('hidden');

                const viewTitle = document.getElementById('view-title').innerText;
                if (!viewTitle.includes("Kasir") && !viewTitle.includes("Dashboard") && !viewTitle.includes("Inventaris") && !viewTitle.includes("Riwayat") && !viewTitle.includes("Titip") && !viewTitle.includes("Pesanan Online")) {
                    switchView('kasir');
                }
            } else if (role === 'admin') {
                if (navKasir) navKasir.classList.add('hidden');

                const viewTitle = document.getElementById('view-title').innerText;
                if (viewTitle.includes("Kasir")) {
                    switchView('dashboard');
                }
            }
        }

        // Toggle tampilan antara login dan register
        function toggleAuthView(view) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const subtitle = document.getElementById('auth-subtitle');
            
            if (view === 'register') {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                subtitle.innerText = "Daftar Akun Baru BuildTrust POS";
                window.location.hash = 'register';
            } else {
                registerForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
                subtitle.innerText = "Sistem Keuangan & Kasir Toko Bangunan";
                window.location.hash = '';
            }
            lucide.createIcons();
        }

        // Penanganan register form submit
        function handleRegisterSubmit(e) {
            e.preventDefault();
            const namaVal = document.getElementById('register-nama').value;
            const usernameVal = document.getElementById('register-username').value;
            const passwordVal = document.getElementById('register-password').value;
            const roleVal = document.getElementById('register-role').value;
            
            const errorMsg = document.getElementById('register-error-msg');
            const errorText = document.getElementById('register-error-text');
            const btnSubmit = document.getElementById('register-btn-submit');

            btnSubmit.disabled = true;
            btnSubmit.innerHTML = 'Memproses registrasi...';

            fetch('api.php?action=register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    nama: namaVal,
                    username: usernameVal,
                    password: passwordVal,
                    role: roleVal
                })
            })
            .then(res => res.json())
            .then(res => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = `<span>Daftar Akun</span><i data-lucide="arrow-right" class="w-4.5 h-4.5"></i>`;
                lucide.createIcons();

                if (res.status === 'success') {
                    errorMsg.classList.add('hidden');
                    document.getElementById('register-nama').value = '';
                    document.getElementById('register-username').value = '';
                    document.getElementById('register-password').value = '';
                    
                    toggleAuthView('login');
                    showDialogMessage("Registrasi Berhasil", res.message || "Silakan masuk menggunakan akun baru Anda.", "sukses");
                } else {
                    errorText.innerText = res.message || "Gagal melakukan registrasi!";
                    errorMsg.classList.remove('hidden');
                }
            })
            .catch(err => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = `<span>Daftar Akun</span><i data-lucide="arrow-right" class="w-4.5 h-4.5"></i>`;
                lucide.createIcons();
                
                errorText.innerText = "Gagal menghubungi server. Hubungkan ke database.";
                errorMsg.classList.remove('hidden');
                console.error(err);
            });
        }

        // Penanganan login form submit
        function handleLoginSubmit(e) {
            e.preventDefault();
            const usernameInput = document.getElementById('login-username').value;
            const passwordInput = document.getElementById('login-password').value;
            const errorMsg = document.getElementById('login-error-msg');
            const errorText = document.getElementById('login-error-text');
            const btnSubmit = document.getElementById('login-btn-submit');

            btnSubmit.disabled = true;
            btnSubmit.innerHTML = 'Memproses masuk...';

            fetch('api.php?action=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    username: usernameInput,
                    password: passwordInput
                })
            })
            .then(res => res.json())
            .then(res => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = `<span>Masuk ke Sistem</span><i data-lucide="arrow-right" class="w-4 h-4"></i>`;
                lucide.createIcons();

                if (res.status === 'success') {
                    errorMsg.classList.add('hidden');
                    document.getElementById('login-username').value = '';
                    document.getElementById('login-password').value = '';

                    checkAuth().then(() => {
                        loadState().then(() => {
                            if (currentUser.role === 'kasir') {
                                switchView('kasir');
                            } else {
                                switchView('dashboard');
                            }
                            showDialogMessage("Berhasil", "Selamat datang kembali, " + currentUser.nama + "!", "sukses");
                        });
                    });
                } else {
                    errorText.innerText = res.message || "Username atau password salah!";
                    errorMsg.classList.remove('hidden');
                }
            })
            .catch(err => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = `<span>Masuk ke Sistem</span><i data-lucide="arrow-right" class="w-4 h-4"></i>`;
                lucide.createIcons();

                errorText.innerText = "Gagal menghubungi server. Hubungkan ke database.";
                errorMsg.classList.remove('hidden');
                console.error(err);
            });
        }

        // Penanganan logout
        function handleLogout() {
            fetch('api.php?action=logout')
                .then(res => res.json())
                .then(res => {
                    if (res.status === 'success') {
                        checkAuth().then(() => {
                            showDialogMessage("Berhasil", "Anda telah keluar dari sistem.", "sukses");
                        });
                    }
                })
                .catch(err => {
                    console.error("Gagal logout:", err);
                    showDialogMessage("Error", "Gagal memproses logout.", "error");
                });
        }

        // Fungsi untuk mengambil State terbaru dari backend
        function loadState() {
            return fetch('api.php?action=get_state')
                .then(response => response.json())
                .then(res => {
                    if (res.status === 'success') {
                        products = res.state.products;
                        suppliers = res.state.suppliers;
                        jurnal = res.state.jurnal;
                        systemLogs = res.state.logs;
                        users = res.state.users || [];
                        transactions = res.state.transactions || [];
                        onlineOrders = res.state.online_orders || [];
                        activeShift = res.state.active_shift || null;
                        shifts = res.state.shifts || [];
                        updateTitipanBadge();
                        updateOnlineBadge();
                    } else if (res.message === 'not_logged_in') {
                        checkAuth();
                    } else {
                        showDialogMessage("Error", res.message || "Gagal sinkronisasi data", "error");
                    }
                })
                .catch(err => {
                    console.error("Gagal menghubungi server:", err);
                    showDialogMessage("Koneksi Gagal", "Gagal memuat data dari database. Pastikan Apache & MySQL menyala.", "error");
                });
        }

        // --- SISTEM INISIALISASI ON-LOAD ---
        window.onload = function() {
            checkAuth().then(loggedIn => {
                if (loggedIn) {
                    loadState().then(() => {
                        if (currentUser.role === 'kasir') {
                            switchView('kasir');
                        } else {
                            switchView('dashboard');
                        }
                    });
                } else {
                    if (window.location.hash === '#register') {
                        toggleAuthView('register');
                    }
                }
            });
            lucide.createIcons();
        }

        // Listener perubahan hash URL untuk routing tampilan login/register
        window.addEventListener('hashchange', function() {
            if (!currentUser) {
                if (window.location.hash === '#register') {
                    toggleAuthView('register');
                } else {
                    toggleAuthView('login');
                }
            }
        });

        // --- ROUTING NAVIGASI VIEW ---
        function switchView(viewId) {
            // Proteksi akses view berbasis role di frontend
            if (currentUser && currentUser.role === 'kasir' && ['jurnal', 'bukubesar', 'logs', 'supplier', 'users'].includes(viewId)) {
                showDialogMessage("Akses Ditolak", "Menu ini hanya dapat diakses oleh Owner atau Admin.", "error");
                return;
            }
            if (currentUser && currentUser.role === 'admin' && viewId === 'kasir') {
                showDialogMessage("Akses Ditolak", "Menu Kasir hanya untuk Owner atau Kasir.", "error");
                return;
            }

            // Sembunyikan semua section
            document.querySelectorAll('section').forEach(section => section.classList.add('hidden'));
            // Tampilkan yang dipilih
            document.getElementById('view-' + viewId).classList.remove('hidden');

            // Set Title Header
            const titleMap = {
                dashboard: "Dashboard Utama & Ringkasan Buku Besar",
                kasir: "Kasir Pembelian Material & POS",
                riwayat: "Riwayat Transaksi (Void/Retur) & Shift Kasir",
                titipan: "Titip Material & Pengiriman Bertahap (Partial Delivery)",
                'online-orders': "Pesanan Online Konsumen (Order dari Rumah)",
                supplier: "Manajemen Supplier",
                purchase: "Purchase Order",
                jurnal: "Pencatatan Jurnal Umum (Double-Entry)",
                bukubesar: "Buku Besar (Pengelompokan Akun Akuntansi)",
                stok: "Inventarisasi Stok & Konversi Satuan",
                logs: "Log Aktivitas Keamanan Sistem",
                users: "Manajemen User & Karyawan"
            };
            document.getElementById('view-title').innerText = titleMap[viewId];

            // Update Class Active Tombol Navigasi (Navy & Gold konsisten dengan index.php & store.php)
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove(
                    "bg-[#d99b26]",
                    "text-[#08172b]",
                    "font-bold",
                    "shadow-lg",
                    "shadow-[#d99b26]/20"
                );

                btn.classList.add(
                    "text-white/80",
                    "font-semibold",
                    "hover:bg-white/10",
                    "hover:text-[#eab338]"
                );
            });
            const activeBtn = document.getElementById('nav-' + viewId);
            if (activeBtn) {
                activeBtn.classList.remove(
                    "text-white/80",
                    "font-semibold",
                    "hover:bg-white/10",
                    "hover:text-[#eab338]"
                );

                activeBtn.classList.add(
                    "bg-[#d99b26]",
                    "text-[#08172b]",
                    "font-bold",
                    "shadow-lg",
                    "shadow-[#d99b26]/20"
                );
            }

            // Segarkan data spesifik view dari database
            loadState().then(() => {
                if (viewId === 'dashboard') {
                    updateFinancialKPIs();
                    renderDashboard();
                    if (financialChart) financialChart.destroy();
                    initChart();
                } else if (viewId === 'kasir') {
                    renderKasir();
                    if (!activeShift) {
                        openBukaShiftModal();
                    }
                } else if (viewId === 'riwayat') {
                    renderRiwayat();
                } else if (viewId === 'titipan') {
                    renderTitipan();
                } else if (viewId === 'online-orders') {
                    loadOnlineOrders(false);
                } else if (viewId === 'supplier') {
                    renderSuppliers();
                } else if (viewId === 'jurnal') {
                    renderJurnal();
                } else if (viewId === 'bukubesar') {
                    renderBukuBesar();
                } else if (viewId === 'stok') {
                    renderStok();
                } else if (viewId === 'logs') {
                    renderLogs();
                } else if (viewId === 'users') {
                    renderUsers();
                }
            });
        }
        
        // --- RENDER COMPONENT: DASHBOARD ---
        function renderDashboard() {
            updateFinancialKPIs();
            renderLowStockAlerts();
        }

        function updateFinancialKPIs() {
            let totalKas = 0;
            let totalPendapatan = 0;

            jurnal.forEach(j => {
                if (j.ref === "111") totalKas += (j.d - j.k);
                if (j.ref === "411") totalPendapatan += (j.k - j.d);
                if (j.ref === "412") totalPendapatan -= (j.d - j.k);
            });

            // Nilai Persediaan Berdasarkan Harga Modal (HPP Aktual) * Stok di DB
            let totalNilaiPersediaan = Math.round(products.reduce((acc, p) => {
                const basisHarga = (p.harga_modal && p.harga_modal > 0) ? p.harga_modal : p.harga;
                return acc + (basisHarga * p.stok);
            }, 0));

            document.getElementById('kpi-kas').innerText = formatRupiah(totalKas);
            document.getElementById('kpi-revenue').innerText = formatRupiah(totalPendapatan);
            document.getElementById('kpi-inventory').innerText = formatRupiah(totalNilaiPersediaan);
        }

        function renderLowStockAlerts() {
            const container = document.getElementById('stok-alert-container');
            container.innerHTML = '';

            const lowStockProducts = products.filter(p => p.stok <= p.minStok);

            if (lowStockProducts.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-6 text-emerald-600 bg-emerald-50 rounded-xl border border-emerald-100 p-4">
                        <i data-lucide="check-circle" class="w-8 h-8 mx-auto mb-2 text-emerald-500"></i>
                        <p class="text-xs font-bold">Semua Stok Aman!</p>
                        <p class="text-[10px] text-slate-500 mt-1">Tidak ada stok di bawah batas kritis.</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            lowStockProducts.forEach(p => {
                const percent = p.minStok > 0 ? Math.min(100, Math.max(10, (p.stok / p.minStok) * 100)) : 0;
                container.innerHTML += `
                    <div class="p-3.5 bg-rose-50 border border-rose-100 rounded-xl space-y-2.5">
                        <div class="flex justify-between items-start">
                            <div>
                                <h5 class="font-bold text-xs text-rose-950">${p.nama}</h5>
                                <p class="text-[10px] text-rose-600 font-semibold mt-0.5">Sisa Stok: ${formatQty(p.stok)} ${p.satuan} (Batas Min: ${formatQty(p.minStok)})</p>
                            </div>
                            <span class="px-2 py-0.5 text-[9px] bg-rose-200 text-rose-700 font-bold rounded-md uppercase">${p.kategori}</span>
                        </div>
                        <div class="space-y-1">
                            <div class="w-full bg-rose-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-rose-500 h-1.5 rounded-full" style="width: ${percent}%"></div>
                            </div>
                            <div class="flex justify-between text-[9px] text-rose-500 font-bold">
                                <span>Kapasitas: ${Math.round(percent)}%</span>
                                <span>Reorder Segera</span>
                            </div>
                        </div>
                    </div>
                `;
            });
            lucide.createIcons();
        }

        // --- INISIALISASI CHART DARI DATABASE JURNAL ---
        function initChart() {
            const ctx = document.getElementById('financialChart').getContext('2d');
            
            let kasValues = [];
            let pendapatanValues = [];
            let dates = [];

            let runningKas = 0;
            let runningPendapatan = 0;

            jurnal.forEach(j => {
                if (j.ref === "111") runningKas += (j.d - j.k);
                if (j.ref === "411") runningPendapatan += (j.k - j.d);
                
                // Format tanggal untuk visualisasi chart
                const formattedDate = new Date(j.tanggal).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
                if (!dates.includes(formattedDate)) {
                    dates.push(formattedDate);
                    kasValues.push(runningKas);
                    pendapatanValues.push(runningPendapatan);
                }
            });

            // Fallback default jika data transaksi masih sedikit
            if (dates.length < 5) {
                dates = ["15 Mei", "16 Mei", "17 Mei", "18 Mei", "19 Mei"];
                kasValues = [10000000, 11200000, 12500000, 13800000, runningKas || 15000000];
                pendapatanValues = [300000, 1500000, 3000000, 4200000, runningPendapatan || 15000000];
            }

            financialChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [
                        {
                            label: 'Akun Kas Toko (IDR)',
                            data: kasValues,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.05)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3
                        },
                        {
                            label: 'Total Pendapatan (IDR)',
                            data: pendapatanValues,
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.05)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    family: 'Plus Jakarta Sans',
                                    size: 11,
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        }

        // --- HELPER GAMBAR PRODUK & FALLBACK 13 KATEGORI (TAHAP 5) ---
        function getCategoryFallbackImage(kategori) {
            const k = (kategori || '').trim().toLowerCase();
            if (k.includes('semen')) return 'assets/img/categories/semen.jpg';
            if (k.includes('besi')) return 'assets/img/categories/besi.jpg';
            if (k === 'cat' || k.includes('cat ')) return 'assets/img/categories/cat.jpg';
            if (k.includes('pipa')) return 'assets/img/categories/pipa.jpg';
            if (k.includes('kayu')) return 'assets/img/categories/kayu.jpg';
            if (k.includes('alat')) return 'assets/img/categories/alat-bangunan.jpg';
            if (k.includes('keramik') || k.includes('lantai')) return 'assets/img/categories/keramik-lantai.jpg';
            if (k.includes('listrik')) return 'assets/img/categories/kelistrikan.jpg';
            if (k.includes('atap') || k.includes('plafon')) return 'assets/img/categories/atap-plafon.jpg';
            if (k.includes('pintu') || k.includes('sanitasi')) return 'assets/img/categories/pintu-sanitasi.jpg';
            if (k.includes('kaca') || k.includes('aluminium')) return 'assets/img/categories/kaca-aluminium.jpg';
            if (k.includes('safety') || k.includes('k3')) return 'assets/img/categories/safety-k3.jpg';
            if (k.includes('perekat') || k.includes('chemical')) return 'assets/img/categories/perekat-chemical.jpg';
            return 'assets/img/categories/default.jpg';
        }

        function getProductImageUrl(product) {
            if (product && product.gambar && String(product.gambar).trim() !== '') {
                return String(product.gambar).trim();
            }
            return getCategoryFallbackImage(product ? product.kategori : '');
        }

        function renderKasirCategoryChips() {
            const wrap = document.getElementById('category-chips');
            if (!wrap) return;
            const catSet = new Set();
            (products || []).forEach(p => {
                const c = (p.kategori || '').trim();
                if (c) catSet.add(c);
            });
            const orderedCats = ['Semua', ...Array.from(catSet).sort((a, b) => a.localeCompare(b))];
            if (!orderedCats.includes(currentCategoryFilter)) {
                currentCategoryFilter = 'Semua';
            }
            wrap.innerHTML = orderedCats.map(cat => {
                const isActive = currentCategoryFilter === cat;
                const safeCat = cat.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                const cls = isActive
                    ? 'chip-btn whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white transition-all'
                    : 'chip-btn whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all';
                return `<button type="button" onclick="setCategoryFilter('${safeCat}')" class="${cls}">${cat}</button>`;
            }).join('');
        }

        // --- SYSTEM KASIR: KATALOG FILTER & CARI ---
        function setCategoryFilter(category) {
            currentCategoryFilter = category;
            renderKasirCategoryChips();
            filterKatalog();
        }

        let selectedColors = {};

        function selectProductColor(productId, colorName, btnEl) {
            selectedColors[productId] = colorName;
            const parent = btnEl.parentElement;
            parent.querySelectorAll('.color-swatch-btn').forEach(b => {
                b.classList.remove('ring-2', 'ring-amber-500', 'scale-110');
            });
            btnEl.classList.add('ring-2', 'ring-amber-500', 'scale-110');
            const label = document.getElementById(`selected-color-label-${productId}`);
            if (label) label.innerText = colorName;
        }

        function filterKatalog() {
            const searchQuery = document.getElementById('search-produk').value.toLowerCase();
            const container = document.getElementById('grid-produk-kasir');
            container.innerHTML = '';

            const filteredProducts = products.filter(p => {
                const matchesSearch = p.nama.toLowerCase().includes(searchQuery) || p.merk.toLowerCase().includes(searchQuery);
                const matchesCategory = currentCategoryFilter === "Semua" || p.kategori === currentCategoryFilter;
                return matchesSearch && matchesCategory;
            });

            if (filteredProducts.length === 0) {
                container.innerHTML = `
                    <div class="col-span-2 text-center py-12 text-slate-400">
                        <i data-lucide="info" class="w-12 h-12 mx-auto mb-2 stroke-1 text-slate-300"></i>
                        <p class="text-sm font-semibold">Material tidak ditemukan</p>
                        <p class="text-xs">Coba ketik kata kunci lain atau ubah filter kategori.</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            filteredProducts.forEach(p => {
                const isLow = p.stok <= p.minStok;
                const lowLabel = isLow ? `<span class="text-[9px] bg-rose-500 text-white font-extrabold px-1.5 py-0.5 rounded-full ml-1.5">STOK MINIMUM</span>` : '';

                let colorPickerHtml = '';
                if (p.kategori === 'Cat' && p.pilihan_warna) {
                    const colors = p.pilihan_warna.split(',').map(c => {
                        const [name, hex] = c.split(':');
                        return { name: (name || '').trim(), hex: (hex || '#CBD5E1').trim() };
                    }).filter(c => c.name);
                    if (colors.length > 0) {
                        if (!selectedColors[p.id]) {
                            selectedColors[p.id] = colors[0].name;
                        }
                        const swatches = colors.map(c => {
                            const safeName = c.name.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                            return `
                                <button type="button"
                                    onclick="selectProductColor(${p.id}, '${safeName}', this)"
                                    title="${c.name}"
                                    style="background-color: ${c.hex};"
                                    class="color-swatch-btn w-5 h-5 rounded-full border border-slate-300 transition-transform ${selectedColors[p.id] === c.name ? 'ring-2 ring-amber-500 scale-110' : ''}">
                                </button>
                            `;
                        }).join('');

                        colorPickerHtml = `
                            <div class="pt-1.5">
                                <div class="flex items-center justify-between text-[10px] text-slate-500 mb-1">
                                    <span>Pilih Warna:</span>
                                    <span id="selected-color-label-${p.id}" class="font-bold text-slate-800">${selectedColors[p.id]}</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5">${swatches}</div>
                            </div>
                        `;
                    }
                }

                let grosirBadgeHtml = '';
                if (p.grosir && p.grosir.length > 0) {
                    const lowestTier = [...p.grosir].sort((a, b) => a.harga_satuan - b.harga_satuan)[0];
                    grosirBadgeHtml = `<p class="text-[10px] text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md inline-block font-bold mt-1">Grosir mulai ${formatRupiah(lowestTier.harga_satuan)} (&ge;${formatQty(lowestTier.min_qty)} ${p.satuan})</p>`;
                }

                const fallbackImg = getCategoryFallbackImage(p.kategori);
                const prodImg = getProductImageUrl(p);
                const safeNamaAlt = (p.nama || '').replace(/"/g, '&quot;');

                container.innerHTML += `
                    <div class="border border-slate-200 hover:border-amber-400 p-3.5 rounded-2xl bg-slate-50 hover:bg-white transition-all duration-200 flex flex-col justify-between space-y-3 shadow-2xs">
                        <div class="space-y-2">
                            <div class="relative w-full h-28 rounded-xl overflow-hidden bg-slate-900 border border-slate-200">
                                <img src="${prodImg}" alt="${safeNamaAlt}" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImg}';" class="w-full h-full object-cover" />
                                <span class="absolute top-2 left-2 px-2 py-0.5 text-[9px] bg-slate-900/90 text-amber-400 font-bold rounded-md uppercase backdrop-blur-xs">${p.kategori}</span>
                                ${isLow ? `<span class="absolute top-2 right-2 text-[9px] bg-rose-500 text-white font-extrabold px-1.5 py-0.5 rounded-full shadow-xs">STOK MINIMUM</span>` : ''}
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-semibold text-slate-500 truncate">${p.merk || ''}</span>
                                    <span class="text-[10px] font-semibold text-slate-400 font-mono shrink-0">${p.konversi || ''}</span>
                                </div>
                                <h5 class="font-extrabold text-slate-900 text-sm leading-snug">${p.nama}</h5>
                                <p class="text-amber-600 font-extrabold text-sm">${formatRupiah(p.harga)} <span class="text-[10px] text-slate-400 font-medium">/ ${p.satuan}</span></p>
                                ${grosirBadgeHtml}
                                ${colorPickerHtml}
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <span class="text-xs text-slate-500 font-semibold">Stok: <strong class="text-slate-800">${formatQty(p.stok)}</strong> ${p.satuan}</span>
                            <button onclick="addToCart(${p.id})" class="bg-slate-950 text-white hover:bg-amber-500 hover:text-slate-950 transition-all px-3.5 py-2 rounded-xl font-bold text-xs flex items-center gap-1 shadow-xs">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah
                            </button>
                        </div>
                    </div>
                `;
            });
            lucide.createIcons();
        }

        function openBarcodeScanner() {
            const scannerWindow = document.createElement('div');

            scannerWindow.id = 'barcode-scanner-window';

            scannerWindow.className =
                'fixed inset-0 bg-black/70 flex items-center justify-center z-50';

            scannerWindow.innerHTML = `
                <div class="bg-white rounded-2xl p-5 w-[400px] max-w-[90%]">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-slate-800">
                            📷 Scan Barcode
                        </h3>

                        <button onclick="closeBarcodeScanner()"
                                class="text-slate-500 hover:text-red-500 text-xl">
                            ✕
                        </button>
                    </div>

                    <div id="reader"
                        class="w-full rounded-xl overflow-hidden">
                    </div>

                    <p class="text-xs text-slate-500 text-center mt-3">
                        Arahkan kamera ke barcode material
                    </p>
                </div>
            `;

            document.body.appendChild(scannerWindow);

            startBarcodeScanner();
        }

        function closeBarcodeScanner() {
            const scannerWindow = document.getElementById('barcode-scanner-window');

            if (window.barcodeScanner) {
                window.barcodeScanner.stop()
                    .catch(() => {})
                    .finally(() => {
                        window.barcodeScanner = null;
                    });
            }

            window.barcodeScanProcessing = false;

            if (scannerWindow) {
                scannerWindow.remove();
            }
        }

        function startBarcodeScanner() {

            const reader = document.getElementById('reader');
            reader.style.transform = 'scaleX(-1)';

            window.barcodeScanner = new Html5Qrcode("reader", {
                formatsToSupport: [
                    Html5QrcodeSupportedFormats.EAN_13,
                    Html5QrcodeSupportedFormats.CODE_128
                ],
                useBarCodeDetectorIfSupported: false
            });

            window.barcodeScanner.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 350, height: 150 }
                },
                (decodedText) => {
                    if (window.barcodeScanProcessing) return;
                    window.barcodeScanProcessing = true;
                    const barcodeInput = document.getElementById('barcode-kasir');

                    barcodeInput.value = decodedText;

                    const product = products.find(
                        p => String(p.barcode) === String(decodedText)
                    );

                    if (product) {
                        addToCart(product.id);
                        barcodeInput.value = '';
                        closeBarcodeScanner();
                    } else {
                        alert('Barcode terbaca: ' + decodedText);
                    }
                },
                (errorMessage) => {
                    // Abaikan error saat kamera sedang mencari barcode
                }
            ).catch((err) => {
                alert('Kamera tidak dapat dibuka. Pastikan izin kamera diberikan.');
                console.error(err);
            });
        }

        document.getElementById('barcode-kasir').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();

                const barcode = this.value.trim();

                if (!barcode) return;

                const product = products.find(p => String(p.barcode) === barcode);

                if (!product) {
                    alert('Barcode tidak ditemukan!');
                    this.select();
                    return;
                }

                addToCart(product.id);

                this.value = '';
                this.focus();
            }
        });

        // --- RENDER COMPONENT: KASIR ---
        function renderKasir() {
            renderShiftBanner();
            renderKasirCategoryChips();
            filterKatalog();
            renderCart();
        }

        // Helper penerapan harga grosir otomatis untuk satuan utama
        function applyWholesalePricing(item) {
            const product = products.find(p => p.id === item.productId);
            if (!product) return;

            if (item.satuan === item.satuanUtama) {
                const tiers = Array.isArray(product.grosir) ? product.grosir : [];
                const matched = [...tiers]
                    .sort((a, b) => b.min_qty - a.min_qty)
                    .find(t => Number(item.qty) >= Number(t.min_qty));

                if (matched) {
                    item.harga = Number(matched.harga_satuan);
                    item.hargaNormal = Number(product.harga);
                    item.isGrosir = true;
                    item.grosirMinQty = Number(matched.min_qty);
                } else {
                    item.harga = Number(product.harga);
                    item.hargaNormal = Number(product.harga);
                    item.isGrosir = false;
                    item.grosirMinQty = null;
                }
            } else {
                item.isGrosir = false;
                item.grosirMinQty = null;
            }
        }

        // Helper konversi qty item keranjang ke satuan utama produk
        function getItemBaseQty(item, qtyOverride = null) {
            const q = qtyOverride !== null ? Number(qtyOverride) : Number(item.qty);
            if (item.satuan && item.satuanUtama && item.satuan !== item.satuanUtama && item.konversi) {
                const match = item.konversi.match(/1\s+\S+\s*=\s*(\d+(?:\.\d+)?)\s+\S+/i);
                if (match && parseFloat(match[1]) > 0) {
                    return q / parseFloat(match[1]);
                }
            }
            return q;
        }

        function getTotalBaseQtyInCart(productId, excludeCartKey = null) {
            return cart
                .filter(c => c.productId === productId && c.cartKey !== excludeCartKey)
                .reduce((sum, c) => sum + getItemBaseQty(c), 0);
        }

        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            let chosenColor = '';
            if (product.kategori === 'Cat') {
                if (!selectedColors[productId] && product.pilihan_warna) {
                    const firstColor = product.pilihan_warna.split(',')[0]?.split(':')[0]?.trim();
                    if (firstColor) selectedColors[productId] = firstColor;
                }
                chosenColor = selectedColors[productId] || '';
            }
            const cartKey = `${product.id}_${chosenColor}`;
            const usedBaseQty = getTotalBaseQtyInCart(productId);
            const remainingBaseQty = round2(product.stok - usedBaseQty);

            const itemInCart = cart.find(c => c.cartKey === cartKey);
            if (itemInCart) {
                const stepAdd = 1;
                const addBase = getItemBaseQty(itemInCart, stepAdd);
                if (remainingBaseQty + 0.0001 < addBase) {
                    showDialogMessage("Gagal", `Stok produk ${product.nama} tidak mencukupi di gudang! (Sisa tersedia: ${formatQty(remainingBaseQty)} ${product.satuan})`, "error");
                    return;
                }
                itemInCart.qty = round2(itemInCart.qty + stepAdd);
                applyWholesalePricing(itemInCart);
            } else {
                if (remainingBaseQty <= 0 || product.stok <= 0) {
                    showDialogMessage("Gagal", `Stok produk ${product.nama} habis / tidak mencukupi!`, "error");
                    return;
                }
                const initialQty = remainingBaseQty < 1 ? remainingBaseQty : 1;
                const newItem = {
                    cartKey: cartKey,
                    productId: product.id,
                    nama: chosenColor ? `${product.nama} (${chosenColor})` : product.nama,
                    varian: chosenColor,
                    harga: product.harga,
                    hargaNormal: product.harga,
                    hargaEceran: product.harga_eceran,
                    satuan: product.satuan,
                    satuanUtama: product.satuan,
                    konversi: product.konversi,
                    qty: initialQty,
                    qty_diambil: initialQty,
                    diskon_item: 0,
                    isGrosir: false,
                    grosirMinQty: null
                };
                applyWholesalePricing(newItem);
                cart.push(newItem);
            }

            renderCart();
        }

        function handleModePengirimanChange() {
            const mode = document.getElementById('kasir-mode-pengiriman')?.value || 'penuh';
            const helper = document.getElementById('titip-mode-helper');
            if (helper) {
                helper.classList.toggle('hidden', mode !== 'titip');
            }
            cart.forEach(item => {
                if (mode === 'penuh') {
                    item.qty_diambil = item.qty;
                } else if (item.qty_diambil === undefined || item.qty_diambil > item.qty) {
                    item.qty_diambil = item.qty;
                }
            });
            renderCart();
        }

        function setTitipSemuaCart() {
            cart.forEach(item => {
                item.qty_diambil = 0;
            });
            renderCart();
        }

        function setCartItemDiambil(cartKey, rawVal) {
            const item = cart.find(c => c.cartKey === cartKey);
            if (!item) return;
            let val = round2(parseFloat(String(rawVal).replace(',', '.')));
            if (isNaN(val) || val < 0) val = 0;
            if (val > item.qty) val = item.qty;
            item.qty_diambil = val;
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-container');
            container.innerHTML = '';

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-8 text-slate-400 text-xs">
                        <i data-lucide="shopping-cart" class="w-10 h-10 mx-auto mb-2 stroke-1 text-slate-300"></i>
                        Keranjang belanja kosong. <br>Pilih produk di katalog.
                    </div>
                `;
                document.getElementById('cart-subtotal').innerText = "Rp 0";
                const discNotaEl = document.getElementById('kasir-diskon-nota');
                if (discNotaEl) discNotaEl.value = 0;
                document.getElementById('cart-tax').innerText = "Rp 0";
                document.getElementById('cart-total').innerText = "Rp 0";
                document.getElementById('input-bayar').value = '';
                document.getElementById('cart-kembalian').innerText = "Rp 0";
                lucide.createIcons();
                return;
            }

            let subtotal = 0;
            const modePengiriman = document.getElementById('kasir-mode-pengiriman')?.value || 'penuh';

            cart.forEach(item => {
                applyWholesalePricing(item);
                const grossItem = Math.round(item.harga * item.qty);
                let discItem = Math.round(Number(item.diskon_item) || 0);
                if (discItem < 0) discItem = 0;
                if (discItem > grossItem) discItem = grossItem;
                item.diskon_item = discItem;

                if (modePengiriman === 'penuh') {
                    item.qty_diambil = item.qty;
                } else {
                    if (item.qty_diambil === undefined || isNaN(item.qty_diambil)) item.qty_diambil = item.qty;
                    if (item.qty_diambil > item.qty) item.qty_diambil = item.qty;
                    if (item.qty_diambil < 0) item.qty_diambil = 0;
                }
                const sisaTitip = Math.max(0, round2(item.qty - item.qty_diambil));

                const totalHargaItem = Math.max(0, grossItem - discItem);
                const konversiMatch = item.konversi?.match(/1\s+\S+\s*=\s*(\d+(?:\.\d+)?)\s+(\S+)/i);
                const safeCartKey = String(item.cartKey).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                subtotal += totalHargaItem;

                const grosirTag = item.isGrosir
                    ? `<span class="px-1.5 py-0.5 text-[9px] bg-emerald-100 text-emerald-800 font-extrabold rounded">GROSIR &ge;${formatQty(item.grosirMinQty)}</span>`
                    : '';
                const strikePrice = item.isGrosir && item.hargaNormal > item.harga
                    ? `<span class="line-through text-slate-400 mr-1">${formatRupiah(item.hargaNormal)}</span>`
                    : '';

                const partialDeliveryRow = modePengiriman === 'titip'
                    ? `
                        <div class="flex items-center justify-between pt-1.5 border-t border-amber-200/70 bg-amber-50/70 -mx-3 -mb-3 px-3 py-2 rounded-b-xl text-[10px]">
                            <div class="flex items-center gap-1.5">
                                <span class="text-slate-700 font-bold">Ambil Hari Ini:</span>
                                <input type="number"
                                    step="0.01"
                                    min="0"
                                    max="${formatQty(item.qty)}"
                                    value="${formatQty(item.qty_diambil)}"
                                    onchange="setCartItemDiambil('${safeCartKey}', this.value)"
                                    class="w-16 text-center bg-white border border-amber-300 rounded px-1.5 py-0.5 font-extrabold text-slate-900 focus:outline-none focus:border-amber-500">
                            </div>
                            <span class="font-extrabold ${sisaTitip > 0 ? 'text-amber-700' : 'text-emerald-700'}">
                                ${sisaTitip > 0 ? ('Titip: ' + formatQty(sisaTitip) + ' ' + item.satuan) : 'Ambil Penuh'}
                            </span>
                        </div>
                    `
                    : '';

                container.innerHTML += `
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-1 flex-1 min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h6 class="font-bold text-xs text-slate-900 leading-snug truncate">${item.nama}</h6>
                                    ${grosirTag}
                                </div>
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="text-[10px] text-slate-600 font-semibold">
                                        ${strikePrice}${formatRupiah(item.harga)} / ${item.satuan}
                                    </span>

                                    <select
                                        onchange="ubahSatuanCart('${safeCartKey}', this.value)"
                                        class="text-[10px] border border-slate-200 bg-white rounded px-1 py-0.5">
                                        <option value="${item.satuanUtama}" ${item.satuan === item.satuanUtama ? 'selected' : ''}>
                                            ${item.satuanUtama}
                                        </option>

                                        ${
                                            item.konversi && konversiMatch
                                                ? `<option value="${konversiMatch[2]}" ${item.satuan === konversiMatch[2] ? 'selected' : ''}>
                                                    ${konversiMatch[2]}
                                                </option>`
                                                : ''
                                        }
                                    </select>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-1 shrink-0">
                                <span class="font-bold text-xs text-slate-900">${formatRupiah(totalHargaItem)}</span>
                                <div class="flex items-center border border-slate-300 rounded-lg overflow-hidden bg-white">
                                    <button type="button" onclick="updateCartQty('${safeCartKey}', -1)" class="px-2 py-0.5 text-slate-600 hover:bg-slate-100 font-bold">-</button>
                                    <input type="number"
                                        step="0.01"
                                        min="0.01"
                                        value="${formatQty(item.qty)}"
                                        onchange="setCartQty('${safeCartKey}', this.value)"
                                        title="Bisa diisi desimal (misal: 0.5, 1.25)"
                                        class="w-14 text-center text-xs font-semibold text-slate-800 py-0.5 focus:outline-none focus:bg-amber-50">
                                    <button type="button" onclick="updateCartQty('${safeCartKey}', 1)" class="px-2 py-0.5 text-slate-600 hover:bg-slate-100 font-bold">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-1.5 border-t border-slate-200/70 text-[10px]">
                            <span class="text-slate-500 font-semibold">Diskon Item (Rp):</span>
                            <input type="number"
                                min="0"
                                step="100"
                                value="${discItem}"
                                onchange="setCartItemDiscount('${safeCartKey}', this.value)"
                                class="w-24 text-right bg-white border border-slate-200 rounded px-2 py-0.5 font-bold text-rose-600 focus:outline-none focus:border-amber-500">
                        </div>
                        ${partialDeliveryRow}
                    </div>
                `;
            });

            const discNotaInput = document.getElementById('kasir-diskon-nota');
            let diskonNota = Math.round(parseFloat(discNotaInput ? discNotaInput.value : 0) || 0);
            if (diskonNota < 0) diskonNota = 0;
            if (diskonNota > subtotal) {
                diskonNota = subtotal;
                if (discNotaInput) discNotaInput.value = diskonNota;
            }

            const dpp = Math.max(0, subtotal - diskonNota);
            const tax = Math.round(dpp * 0.11);
            const total = dpp + tax;

            document.getElementById('cart-subtotal').innerText = formatRupiah(subtotal);
            document.getElementById('cart-tax').innerText = formatRupiah(tax);
            document.getElementById('cart-total').innerText = formatRupiah(total);

            hitungKembalian();
            lucide.createIcons();
        }

        function setCartItemDiscount(cartKey, rawVal) {
            const item = cart.find(c => c.cartKey === cartKey);
            if (!item) return;
            const val = Math.max(0, Math.round(parseFloat(rawVal) || 0));
            const grossItem = Math.round(item.harga * item.qty);
            item.diskon_item = Math.min(val, grossItem);
            renderCart();
        }

        function setCartQty(cartKey, rawVal) {
            const item = cart.find(c => c.cartKey === cartKey);
            if (!item) return;
            const product = products.find(p => p.id === item.productId);
            if (!product) return;

            const parsed = round2(parseFloat(String(rawVal).replace(',', '.')));
            if (isNaN(parsed) || parsed <= 0) {
                cart = cart.filter(c => c.cartKey !== cartKey);
                renderCart();
                return;
            }

            const otherBaseQty = getTotalBaseQtyInCart(item.productId, cartKey);
            const requestedBaseQty = getItemBaseQty(item, parsed);

            if (otherBaseQty + requestedBaseQty > product.stok + 0.0001) {
                const maxBase = Math.max(0, round2(product.stok - otherBaseQty));
                showDialogMessage("Stok Terbatas", `Stok maksimum ${product.nama} adalah ${formatQty(product.stok)} ${product.satuan}.`, "warning");
                const factor = getItemBaseQty(item, 1);
                item.qty = factor > 0 ? round2(maxBase / factor) : maxBase;
                if (item.qty <= 0) {
                    cart = cart.filter(c => c.cartKey !== cartKey);
                }
                applyWholesalePricing(item);
                renderCart();
                return;
            }

            item.qty = parsed;
            applyWholesalePricing(item);
            renderCart();
        }

        function updateCartQty(cartKey, delta) {
            const item = cart.find(c => c.cartKey === cartKey);
            if (!item) return;
            const nextQty = round2(item.qty + delta);
            if (nextQty <= 0) {
                cart = cart.filter(c => c.cartKey !== cartKey);
                renderCart();
                return;
            }
            setCartQty(cartKey, nextQty);
        }

        function ubahSatuanCart(cartKey, satuanBaru) {
            const item = cart.find(c => c.cartKey === cartKey);
            if (!item) return;
            const product = products.find(p => p.id === item.productId);
            if (!product) return;

            const prevSatuan = item.satuan;
            const prevHarga = item.harga;
            item.satuan = satuanBaru;

            if (satuanBaru === item.satuanUtama) {
                item.harga = product.harga;
                applyWholesalePricing(item);
            } else if (item.konversi) {
                item.isGrosir = false;
                item.grosirMinQty = null;
                const match = item.konversi.match(
                    /1\s+\S+\s*=\s*(\d+(?:\.\d+)?)\s+(\S+)/i
                );

                if (match) {
                    const satuanKonversi = match[2];

                    if (satuanBaru === satuanKonversi && item.hargaEceran) {
                        item.harga = parseFloat(item.hargaEceran);
                    } else {
                        const jumlahKonversi = parseFloat(match[1]);
                        item.harga = product.harga / jumlahKonversi;
                    }
                }
            }

            // Pastikan konversi satuan baru tidak melebihi stok gudang
            const otherBaseQty = getTotalBaseQtyInCart(item.productId, cartKey);
            const newBaseQty = getItemBaseQty(item, item.qty);
            if (otherBaseQty + newBaseQty > product.stok + 0.0001) {
                item.satuan = prevSatuan;
                item.harga = prevHarga;
                applyWholesalePricing(item);
                showDialogMessage("Stok Terbatas", `Jumlah ${formatQty(item.qty)} ${satuanBaru} melebihi stok tersedia (${formatQty(product.stok)} ${product.satuan}). Kurangi jumlah terlebih dahulu.`, "warning");
            }

            renderCart();
        }

        function clearCart() {
            cart = [];
            const discNotaEl = document.getElementById('kasir-diskon-nota');
            if (discNotaEl) discNotaEl.value = 0;
            const modeEl = document.getElementById('kasir-mode-pengiriman');
            if (modeEl) modeEl.value = 'penuh';
            const helperEl = document.getElementById('titip-mode-helper');
            if (helperEl) helperEl.classList.add('hidden');
            const alamatEl = document.getElementById('kasir-alamat');
            if (alamatEl) alamatEl.value = '';
            renderCart();
        }

        // --- SISTEM PEMBAYARAN KAS KEMBALIAN ---
        function setNominalPas() {
            const totalStr = document.getElementById('cart-total').innerText.replace(/[^0-9]/g, '');
            const totalVal = parseInt(totalStr) || 0;
            if (totalVal === 0) return;

            document.getElementById('input-bayar').value = totalVal;
            hitungKembalian();
        }

        function hitungKembalian() {
            const totalStr = document.getElementById('cart-total').innerText.replace(/[^0-9]/g, '');
            const totalVal = parseInt(totalStr) || 0;

            const bayarVal = parseInt(document.getElementById('input-bayar').value) || 0;
            const kembalianNode = document.getElementById('cart-kembalian');

            if (bayarVal < totalVal) {
                kembalianNode.innerText = "Uang Kurang!";
                kembalianNode.className = "font-bold text-rose-500";
            } else {
                const kembalian = bayarVal - totalVal;
                kembalianNode.innerText = formatRupiah(kembalian);
                kembalianNode.className = "font-bold text-emerald-600";
            }
        }

        // --- HELPER POPULATE MODAL NOTA DIGITAL ---
        function populateNotaModal(n, fromHistory = false) {
            notaOpenedFromHistory = fromHistory;
            currentNotaTxId = n.id || null;
            document.getElementById('nota-kasir').innerText = n.kasir_nama || (currentUser ? currentUser.nama : 'Kasir');
            document.getElementById('nota-pelanggan-name').innerText = n.pelanggan;
            document.getElementById('nota-payment-method').innerText = n.metode || n.metode_pembayaran || 'Tunai';
            document.getElementById('nota-bayar').innerText = formatRupiah(n.bayar);
            document.getElementById('nota-kembalian').innerText = formatRupiah(n.kembalian);

            document.getElementById('nota-no').innerText = n.txNo || n.nota_no;
            document.getElementById('nota-tanggal').innerText = n.tanggal;
            document.getElementById('nota-subtotal').innerText = formatRupiah(n.subtotal);
            document.getElementById('nota-tax').innerText = formatRupiah(n.tax);
            document.getElementById('nota-total').innerText = formatRupiah(n.total);

            const pengBadge = document.getElementById('nota-pengiriman-badge');
            const sp = n.status_pengiriman || 'selesai';
            if (pengBadge) {
                if (sp === 'titip') {
                    pengBadge.innerText = 'TITIP MATERIAL (BELUM DIAMBIL)';
                    pengBadge.className = 'font-bold text-amber-600';
                } else if (sp === 'sebagian') {
                    pengBadge.innerText = 'TITIP MATERIAL (SEBAGIAN DIAMBIL)';
                    pengBadge.className = 'font-bold text-amber-600';
                } else {
                    pengBadge.innerText = 'DIAMBIL PENUH';
                    pengBadge.className = 'font-bold text-emerald-600';
                }
            }

            const discRow = document.getElementById('nota-diskon-row');
            const discNotaVal = Number(n.diskon_nota || 0);
            if (discNotaVal > 0) {
                discRow.classList.remove('hidden');
                document.getElementById('nota-diskon-nota').innerText = '- ' + formatRupiah(discNotaVal);
            } else {
                discRow.classList.add('hidden');
            }

            const statusBadge = document.getElementById('nota-status-badge');
            const voidNoteEl = document.getElementById('nota-catatan-void');
            const st = n.status_transaksi || 'selesai';
            if (st === 'void') {
                statusBadge.innerText = 'VOID - DIBATALKAN (JURNAL BALIK)';
                statusBadge.className = 'text-rose-600 font-bold';
                voidNoteEl.innerText = 'Alasan Void: ' + (n.catatan_void || '-');
                voidNoteEl.classList.remove('hidden');
            } else if (st === 'retur') {
                statusBadge.innerText = 'RETUR - DIKEMBALIKAN (JURNAL BALIK)';
                statusBadge.className = 'text-amber-600 font-bold';
                voidNoteEl.innerText = 'Alasan Retur: ' + (n.catatan_void || '-');
                voidNoteEl.classList.remove('hidden');
            } else {
                statusBadge.innerText = 'LUNAS - REGISTERED LEDGER';
                statusBadge.className = 'text-emerald-600 font-bold';
                voidNoteEl.classList.add('hidden');
            }

            const itemsContainer = document.getElementById('nota-items');
            itemsContainer.innerHTML = '';
            (n.items || []).forEach(item => {
                const discItem = Number(item.diskon_item || 0);
                const lineTotal = item.subtotal_item !== undefined
                    ? item.subtotal_item
                    : Math.max(0, Math.round(item.harga * item.qty) - Math.round(discItem));
                const discSubHtml = discItem > 0
                    ? `<div class="text-[10px] text-rose-500 pl-2">↳ Diskon item: -${formatRupiah(discItem)}</div>`
                    : '';
                const sisaTitipVal = item.sisa_titipan !== undefined ? Number(item.sisa_titipan) : 0;
                const titipSubHtml = sisaTitipVal > 0
                    ? `<div class="text-[10px] text-amber-700 pl-2 font-bold">↳ Diambil: ${formatQty(item.qty_diambil || 0)} | Sisa Titip: ${formatQty(sisaTitipVal)} ${item.satuan}</div>`
                    : '';
                itemsContainer.innerHTML += `
                    <div class="leading-relaxed">
                        <div class="flex justify-between">
                            <span>${item.nama} x ${formatQty(item.qty)} ${item.satuan}</span>
                            <span>${formatRupiah(lineTotal)}</span>
                        </div>
                        ${discSubHtml}
                        ${titipSubHtml}
                    </div>
                `;
            });

            document.getElementById('nota-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function printNotaModal() {
            document.body.classList.add('printing-nota');
            const cleanup = () => {
                document.body.classList.remove('printing-nota');
                window.removeEventListener('afterprint', cleanup);
            };
            window.addEventListener('afterprint', cleanup);
            window.print();
            setTimeout(cleanup, 1000);
        }

        function openSuratJalanFromNota() {
            if (!currentNotaTxId) {
                showDialogMessage("Info", "Data transaksi tidak ditemukan untuk dicetak Surat Jalan.", "warning");
                return;
            }
            const targetId = currentNotaTxId;
            document.getElementById('nota-modal').classList.add('hidden');
            openSuratJalanModal(targetId);
        }

        // --- PROSES CHECKOUT API BACKEND ---
        function checkout() {
            if (!activeShift) {
                showDialogMessage("Shift Belum Dibuka", "Silakan buka shift kasir dan masukkan modal kas awal terlebih dahulu.", "warning");
                openBukaShiftModal();
                return;
            }

            if (cart.length === 0) {
                showDialogMessage("Keranjang Kosong", "Masukkan barang ke dalam keranjang belanja terlebih dahulu.", "error");
                return;
            }

            const totalStr = document.getElementById('cart-total').innerText.replace(/[^0-9]/g, '');
            const totalBayar = parseInt(totalStr) || 0;
            const bayarVal = parseInt(document.getElementById('input-bayar').value) || 0;
            const metode = document.getElementById('kasir-metode').value;
            const pelanggan = document.getElementById('kasir-pelanggan').value || "Pelanggan Umum";
            const alamatPengiriman = document.getElementById('kasir-alamat')?.value.trim() || "";
            const modePengiriman = document.getElementById('kasir-mode-pengiriman')?.value || "penuh";
            const diskonNota = Math.max(0, Math.round(parseFloat(document.getElementById('kasir-diskon-nota')?.value) || 0));

            if (metode === "Tunai" && bayarVal < totalBayar) {
                showDialogMessage("Pembayaran Kurang", "Nominal pembayaran tunai kurang dari total belanja!", "error");
                return;
            }

            fetch('api.php?action=checkout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    pelanggan: pelanggan,
                    alamat_pengiriman: alamatPengiriman,
                    mode_pengiriman: modePengiriman,
                    metode: metode,
                    cart: cart,
                    diskon_nota: diskonNota,
                    bayar: bayarVal
                })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    // Update state lokal
                    products = res.state.products;
                    jurnal = res.state.jurnal;
                    systemLogs = res.state.logs;
                    transactions = res.state.transactions || [];
                    activeShift = res.state.active_shift || null;
                    shifts = res.state.shifts || [];
                    updateTitipanBadge();

                    // Bersihkan nota input & form
                    document.getElementById('kasir-pelanggan').value = '';
                    const alamatEl = document.getElementById('kasir-alamat');
                    if (alamatEl) alamatEl.value = '';
                    const modeEl = document.getElementById('kasir-mode-pengiriman');
                    if (modeEl) modeEl.value = 'penuh';
                    const helperEl = document.getElementById('titip-mode-helper');
                    if (helperEl) helperEl.classList.add('hidden');
                    const discEl = document.getElementById('kasir-diskon-nota');
                    if (discEl) discEl.value = 0;
                    cart = [];
                    renderCart();

                    // Jika metode QRIS Midtrans, buka popup Midtrans Snap Sandbox
                    if (res.snap_token && typeof window.snap !== 'undefined') {
                        window.snap.pay(res.snap_token, {
                            onSuccess: function() {
                                syncMidtransStatusInDashboard(res.nota.txNo, res.nota);
                            },
                            onPending: function() {
                                showDialogMessage("Menunggu QRIS", "Pembayaran QRIS masih pending. Anda dapat mengecek statusnya di menu Riwayat & Shift.", "warning");
                                populateNotaModal(res.nota, false);
                            },
                            onError: function() {
                                showDialogMessage("Gagal QRIS", "Pembayaran QRIS gagal di Midtrans.", "error");
                            },
                            onClose: function() {
                                showDialogMessage("Popup Ditutup", "Popup QRIS ditutup. Klik 'Cek QRIS' di Riwayat Transaksi untuk sinkronisasi status.", "warning");
                                populateNotaModal(res.nota, false);
                            }
                        });
                    } else {
                        // Tampilkan nota belanja modal
                        populateNotaModal(res.nota, false);
                        showDialogMessage("Sukses", res.message, "sukses");
                    }

                    renderKasir();
                    renderJurnal();
                    renderBukuBesar();
                    updateFinancialKPIs();
                } else {
                    showDialogMessage("Gagal Transaksi", res.message || "Terjadi kesalahan", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal memproses transaksi di server.", "error");
                console.error(err);
            });
        }

        // --- RENDER COMPONENT: JURNAL UMUM ---
        function renderJurnal() {
            const tbody = document.getElementById('jurnal-table-body');
            tbody.innerHTML = '';

            let tempJurnal = [...jurnal].reverse();

            tempJurnal.forEach(j => {
                const debitText = j.d > 0 ? formatRupiah(j.d) : "-";
                const kreditText = j.k > 0 ? formatRupiah(j.k) : "-";
                const paddingClass = j.k > 0 ? "pl-8 text-slate-500 font-medium italic" : "font-semibold text-slate-900";

                tbody.innerHTML += `
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4">
                            <span class="block font-bold text-xs text-slate-700">${j.tanggal}</span>
                            <span class="text-[10px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded font-mono">${j.jurnal_no}</span>
                        </td>
                        <td class="p-4">
                            <div class="${paddingClass}">
                                ${j.akun}
                            </div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">${j.desc}</span>
                        </td>
                        <td class="p-4 font-mono text-xs text-slate-500 font-bold">${j.ref}</td>
                        <td class="p-4 text-right font-bold text-emerald-600">${debitText}</td>
                        <td class="p-4 text-right font-bold text-rose-600">${kreditText}</td>
                    </tr>
                `;
            });
        }

        function seedInitialJurnal() {
            fetch('api.php?action=reset_jurnal', { method: 'POST' })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    products = res.state.products;
                    jurnal = res.state.jurnal;
                    systemLogs = res.state.logs;

                    renderJurnal();
                    renderBukuBesar();
                    renderKasir();
                    renderStok();
                    updateFinancialKPIs();
                    if (financialChart) financialChart.destroy();
                    initChart();

                    showDialogMessage("Sukses", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal melakukan reset", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal mereset database.", "error");
                console.error(err);
            });
        }

        // --- RENDER COMPONENT: BUKU BESAR ---
        function renderBukuBesar() {
            const grid = document.getElementById('bukubesar-grid');
            grid.innerHTML = '';

            const selectedFilter = document.getElementById('select-account-filter').value;

            const accounts = [
                { code: "111", name: "Kas Toko" },
                { code: "113", name: "Persediaan Barang" },
                { code: "411", name: "Pendapatan Penjualan" },
                { code: "412", name: "Potongan / Diskon Penjualan" },
                { code: "511", name: "HPP (Beban Pokok Penjualan)" }
            ];

            accounts.forEach(acc => {
                if (selectedFilter !== 'all' && selectedFilter !== acc.code) return;

                const entries = jurnal.filter(j => j.ref === acc.code);

                let totalDebit = 0;
                let totalKredit = 0;
                let rowElements = '';

                entries.forEach(entry => {
                    totalDebit += entry.d;
                    totalKredit += entry.k;

                    rowElements += `
                        <div class="grid grid-cols-2 text-xs border-b border-slate-100 py-1.5 px-3">
                            <div class="border-r border-slate-200 pr-2">
                                ${entry.d > 0 ? `<div class="flex justify-between">
                                    <span class="text-slate-400 text-[10px]">${entry.tanggal}</span>
                                    <span class="font-bold text-emerald-600">${formatRupiah(entry.d)}</span>
                                </div>` : '<span class="text-slate-300">-</span>'}
                            </div>
                            <div class="pl-2">
                                ${entry.k > 0 ? `<div class="flex justify-between">
                                    <span class="font-bold text-rose-600">${formatRupiah(entry.k)}</span>
                                    <span class="text-slate-400 text-[10px]">${entry.tanggal}</span>
                                </div>` : '<span class="text-slate-300">-</span>'}
                            </div>
                        </div>
                    `;
                });

                let saldoAkhirHtml = '';
                if (acc.code.startsWith('1') || acc.code.startsWith('5') || acc.code === '412') {
                    const saldo = totalDebit - totalKredit;
                    saldoAkhirHtml = `
                        <div class="bg-amber-50 p-3 flex justify-between items-center border-t border-slate-200 text-xs">
                            <span class="font-bold text-slate-700">SALDO AKHIR DEBET:</span>
                            <span class="font-extrabold text-slate-900 text-sm">${formatRupiah(saldo)}</span>
                        </div>
                    `;
                } else {
                    const saldo = totalKredit - totalDebit;
                    saldoAkhirHtml = `
                        <div class="bg-amber-50 p-3 flex justify-between items-center border-t border-slate-200 text-xs">
                            <span class="font-bold text-slate-700">SALDO AKHIR KREDIT:</span>
                            <span class="font-extrabold text-slate-900 text-sm">${formatRupiah(saldo)}</span>
                        </div>
                    `;
                }

                grid.innerHTML += `
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="bg-slate-900 text-white p-3.5 flex justify-between items-center">
                                <span class="font-bold text-xs font-mono bg-slate-800 px-2 py-0.5 rounded text-amber-400">${acc.code}</span>
                                <span class="font-extrabold text-xs uppercase tracking-wider">${acc.name}</span>
                            </div>

                            <div class="grid grid-cols-2 bg-slate-50 text-center font-bold text-[10px] text-slate-500 border-b border-slate-200 py-1.5 uppercase tracking-wider">
                                <div class="border-r border-slate-200">DEBET (MASUK)</div>
                                <div>KREDIT (KELUAR)</div>
                            </div>

                            <div class="min-h-[120px] max-h-[220px] overflow-y-auto">
                                ${rowElements || '<div class="text-center py-8 text-slate-300 text-xs">Belum ada mutasi akun.</div>'}
                            </div>
                        </div>

                        <div class="border-t border-slate-200 bg-slate-50">
                            <div class="grid grid-cols-2 text-xs font-bold py-2 px-3 border-b border-slate-100">
                                <div class="border-r border-slate-200 pr-2 flex justify-between">
                                    <span class="text-[10px] text-slate-400">Total Dr:</span>
                                    <span>${formatRupiah(totalDebit)}</span>
                                </div>
                                <div class="pl-2 flex justify-between">
                                    <span class="text-[10px] text-slate-400">Total Kr:</span>
                                    <span>${formatRupiah(totalKredit)}</span>
                                </div>
                            </div>
                            ${saldoAkhirHtml}
                        </div>
                    </div>
                `;
            });
        }

        // --- RENDER COMPONENT: STOK ---
        function renderStok() {
            const tbody = document.getElementById('stok-table-body');
            tbody.innerHTML = '';
            const isOwnerOrAdmin = currentUser && (currentUser.role === 'owner' || currentUser.role === 'admin');

            products.forEach(p => {
                const isLow = p.stok <= p.minStok;
                const badgeClass = isLow 
                    ? "bg-rose-100 text-rose-800 border-rose-200 font-bold" 
                    : "bg-emerald-100 text-emerald-800 border-emerald-200 font-bold";
                const statusText = isLow ? "Harus Reorder!" : "Stok Aman";
                const hargaModalText = isOwnerOrAdmin ? formatRupiah(p.harga_modal || 0) : '<span class="text-slate-300">-</span>';
                const grosirCount = Array.isArray(p.grosir) ? p.grosir.length : 0;
                const grosirPill = grosirCount > 0
                    ? `<div class="text-[10px] text-emerald-700 font-bold mt-0.5">${grosirCount} tingkat grosir</div>`
                    : '';
                const actionHtml = isOwnerOrAdmin
                    ? `<div class="flex items-center justify-center gap-2">
                            <button onclick="editProduct(${p.id})" class="text-xs font-bold text-amber-600 hover:text-amber-700 hover:underline">Edit</button>
                            <button onclick="openGrosirModal(${p.id})" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">Grosir</button>
                       </div>`
                    : `<span class="text-xs text-slate-300">-</span>`;

                const fallbackImg = getCategoryFallbackImage(p.kategori);
                const prodImg = getProductImageUrl(p);
                const safeNamaAlt = (p.nama || '').replace(/"/g, '&quot;');

                tbody.innerHTML += `
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-10 rounded-xl overflow-hidden border border-slate-200 bg-slate-900 shrink-0">
                                    <img src="${prodImg}" alt="${safeNamaAlt}" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImg}';" class="w-full h-full object-cover" />
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900">${p.nama}</div>
                                    <div class="text-[10px] text-slate-400">Merek: ${p.merk} ${p.gambar ? '&bull; <span class="text-emerald-600 font-semibold">Foto Kustom</span>' : ''}</div>
                                    ${grosirPill}
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 text-xs bg-slate-100 rounded-lg text-slate-600 font-medium">${p.kategori}</span>
                        </td>
                        <td class="p-4 text-right font-bold text-slate-800">${formatRupiah(p.harga)}</td>
                        <td class="p-4 text-right font-semibold text-slate-600">${hargaModalText}</td>
                        <td class="p-4 text-center font-extrabold text-slate-900">${formatQty(p.stok)} <span class="text-xs font-normal text-slate-400">(${p.satuan})</span></td>
                        <td class="p-4 text-center text-slate-500 font-bold">${formatQty(p.minStok)} ${p.satuan}</td>
                        <td class="p-4 text-center">
                            <span class="px-2 py-1 text-[10px] bg-amber-50 text-amber-700 border border-amber-200 rounded-md font-bold font-mono">${p.konversi || '-'}</span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="px-2.5 py-1 text-[10px] rounded-full border ${badgeClass}">${statusText}</span>
                        </td>
                        <td class="p-4 text-center">
                            ${actionHtml}
                        </td>
                    </tr>
                `;
            });
        }

       // --- RENDER KOMPONEN: SUPPLIER ---
        function renderSuppliers() {
            const tbody = document.getElementById('supplier-body');
            if (!tbody) return;
            tbody.innerHTML = '';
            if (!suppliers || suppliers.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center py-8 text-slate-400">
                            Belum ada data supplier.
                        </td>
                    </tr>
                `;
                return;
            }

            suppliers.forEach(s => {
                tbody.innerHTML += `
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-mono">
                            ${s.kode_supplier}
                        </td>
                        <td class="px-4 py-3 font-semibold">
                            ${s.nama_supplier}
                        </td>
                        <td class="px-4 py-3">
                            ${s.telepon ?? '-'}
                        </td>
                        <td class="px-4 py-3">
                            ${s.email ?? '-'}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                ${s.status}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button
                                onclick="editSupplier(${s.id})"
                                class="text-blue-600 hover:underline">
                                Edit
                            </button>
                        </td>
                    </tr>
                `;
            });
        }

        // --- MODAL SUPPLIER ---
        window.openSupplierModal = function() {
            editingSupplierId = null;
            document.getElementById('supplier-modal').classList.remove('hidden');
        };


        function closeSupplierModal() {
            document.getElementById('supplier-modal').classList.add('hidden');
        }


        // --- SIMPAN SUPPLIER ---
        let editingSupplierId = null;

        window.saveSupplier = async function() {
            const data = {
                kode_supplier: document.getElementById('supplier-kode').value,
                nama_supplier: document.getElementById('supplier-nama').value,
                telepon: document.getElementById('supplier-telepon').value,
                email: document.getElementById('supplier-email').value,
                alamat: document.getElementById('supplier-alamat').value
            };

            if (!data.kode_supplier || !data.nama_supplier) {
                alert('Kode dan nama supplier wajib diisi.');
                return;
            }

            try {

                const action = editingSupplierId ? 'update_supplier' : 'create_supplier';

                if (editingSupplierId) {
                    data.id = editingSupplierId;
                }

                const response = await fetch(`api.php?action=${action}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                console.log(result);

                if (result.status === 'success') {

                    alert('Supplier berhasil disimpan!');

                    closeSupplierModal();

                    loadState();

                } else {

                    alert(result.message || 'Gagal menyimpan supplier.');

                }

            } catch (error) {

                console.error(error);

                alert('Gagal menghubungi server.');

            }
        };


        // --- EDIT SUPPLIER ---
        window.editSupplier = function(id) {

            editingSupplierId = id;

            const supplier = suppliers.find(
                s => Number(s.id) === Number(id)
            );

            if (!supplier) {
                alert('Data supplier tidak ditemukan.');
                return;
            }

            document.getElementById('supplier-kode').value =
                supplier.kode_supplier || '';

            document.getElementById('supplier-nama').value =
                supplier.nama_supplier || '';

            document.getElementById('supplier-telepon').value =
                supplier.telepon || '';

            document.getElementById('supplier-email').value =
                supplier.email || '';

            document.getElementById('supplier-alamat').value =
                supplier.alamat || '';

            document.getElementById('supplier-modal')
                .classList.remove('hidden');
        };
        // --- RENDER COMPONENT: AUDIT LOGS ---
        function renderLogs() {
            const container = document.getElementById('logs-container');
            container.innerHTML = '';

            let tempLogs = [...systemLogs].reverse();

            tempLogs.forEach(log => {
                let badgeColor = "bg-slate-200 text-slate-700";
                if (log.tipe === "sukses") badgeColor = "bg-emerald-500 text-white";
                if (log.tipe === "warning") badgeColor = "bg-rose-500 text-white";
                if (log.tipe === "info") badgeColor = "bg-blue-500 text-white";

                container.innerHTML += `
                    <div class="relative pl-6 pb-4">
                        <div class="absolute -left-1.5 top-1.5 w-3.5 h-3.5 rounded-full ${badgeColor} border-2 border-white flex items-center justify-center"></div>
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200/60 shadow-2xs">
                            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-1">
                                <span class="text-xs font-bold text-slate-900">${log.aksi}</span>
                                <span class="text-[9px] text-slate-400 font-mono">${log.waktu}</span>
                            </div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-[9px] font-bold text-amber-600 uppercase">AKTOR: ${log.user}</span>
                                <span class="text-[9px] text-slate-400">• Secure MD5 Guard</span>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        function clearSystemLogs() {
            fetch('api.php?action=clear_logs', { method: 'POST' })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    products = res.state.products;
                    jurnal = res.state.jurnal;
                    systemLogs = res.state.logs;

                    renderLogs();
                    showDialogMessage("Sukses", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal membersihkan log", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal membersihkan log di server.", "error");
                console.error(err);
            });
        }

        // --- NOTA DIALOG & MODAL ---
        function showNotaModal(txNo, totalBayar, subtotal, tax) {
            // Logika digantikan sepenuhnya oleh data yang dikembalikan backend (ada di checkout)
        }

        function closeNotaModal() {
            document.getElementById('nota-modal').classList.add('hidden');
            if (!notaOpenedFromHistory) {
                switchView('kasir');
            }
            notaOpenedFromHistory = false;
        }

        // --- MANAJEMEN SHIFT KASIR (BUKA / TUTUP KASIR) ---
        function renderShiftBanner() {
            const container = document.getElementById('shift-banner-container');
            const checkoutBtn = document.getElementById('btn-checkout-submit');
            if (!container) return;

            if (activeShift) {
                container.innerHTML = `
                    <div class="bg-slate-900 text-white p-4 rounded-2xl border border-slate-800 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-emerald-500/20 text-emerald-400 rounded-xl">
                                <i data-lucide="clock" class="w-5 h-5"></i>
                            </div>
                            <div class="text-xs space-y-0.5">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-extrabold text-sm text-white">Shift Kasir #${activeShift.id} Aktif</span>
                                    <span class="px-2 py-0.5 text-[10px] bg-emerald-500/20 text-emerald-300 font-bold rounded-full">BUKA SEJAK ${activeShift.waktu_buka}</span>
                                </div>
                                <p class="text-slate-300">
                                    Kas Awal: <strong class="text-white">${formatRupiah(activeShift.kas_awal)}</strong>
                                    &bull; Transaksi: <strong class="text-amber-400">${activeShift.total_transaksi} nota</strong>
                                    &bull; Kas Sistem: <strong class="text-emerald-400">${formatRupiah(activeShift.kas_akhir_sistem)}</strong>
                                </p>
                            </div>
                        </div>
                        <button onclick="openTutupShiftModal()" class="bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl flex items-center justify-center gap-1.5 transition-all shrink-0">
                            <i data-lucide="lock" class="w-4 h-4"></i> Tutup Shift & Rekap Kas
                        </button>
                    </div>
                `;
                if (checkoutBtn) {
                    checkoutBtn.classList.remove('opacity-60');
                }
            } else {
                container.innerHTML = `
                    <div class="bg-amber-50 border border-amber-300 p-4 rounded-2xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-amber-500 text-slate-950 rounded-xl">
                                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                            </div>
                            <div class="text-xs space-y-0.5">
                                <h5 class="font-extrabold text-sm text-slate-900">Shift Kasir Belum Dibuka</h5>
                                <p class="text-slate-600">Anda wajib membuka shift dan mencatat <strong>modal kas awal</strong> sebelum memproses transaksi pembayaran.</p>
                            </div>
                        </div>
                        <button onclick="openBukaShiftModal()" class="bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 text-xs font-bold px-4 py-2.5 rounded-xl flex items-center justify-center gap-1.5 transition-all shrink-0">
                            <i data-lucide="door-open" class="w-4 h-4"></i> Buka Shift Kasir
                        </button>
                    </div>
                `;
                if (checkoutBtn) {
                    checkoutBtn.classList.add('opacity-60');
                }
            }
            lucide.createIcons();
        }

        function openBukaShiftModal() {
            document.getElementById('shift-kas-awal').value = 0;
            document.getElementById('buka-shift-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeBukaShiftModal() {
            document.getElementById('buka-shift-modal').classList.add('hidden');
        }

        function handleBukaShiftSubmit(e) {
            e.preventDefault();
            const kasAwal = Math.max(0, parseFloat(document.getElementById('shift-kas-awal').value) || 0);

            fetch('api.php?action=open_shift', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ kas_awal: kasAwal })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    activeShift = res.state.active_shift || null;
                    shifts = res.state.shifts || [];
                    systemLogs = res.state.logs || [];
                    closeBukaShiftModal();
                    renderShiftBanner();
                    showDialogMessage("Shift Dibuka", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal membuka shift kasir", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal menghubungi server.", "error");
                console.error(err);
            });
        }

        function openTutupShiftModal(targetShiftId = null) {
            let target = activeShift;
            if (targetShiftId) {
                const found = shifts.find(s => Number(s.id) === Number(targetShiftId) && s.status === 'buka');
                if (found) {
                    target = {
                        id: found.id,
                        kasir_nama: found.kasir_nama,
                        kas_awal: found.kas_awal,
                        total_tunai: Math.max(0, found.kas_akhir_sistem - found.kas_awal),
                        total_non_tunai: 0,
                        kas_akhir_sistem: found.kas_akhir_sistem
                    };
                }
            }
            if (!target) {
                showDialogMessage("Info", "Tidak ada shift kasir aktif untuk ditutup.", "warning");
                return;
            }

            tutupShiftTargetCash = Number(target.kas_akhir_sistem || 0);
            document.getElementById('tutup-shift-id').value = target.id;
            document.getElementById('rekap-shift-info').innerText = `Shift #${target.id} (${target.kasir_nama || '-'})`;
            document.getElementById('rekap-kas-awal').innerText = formatRupiah(target.kas_awal || 0);
            document.getElementById('rekap-tunai').innerText = formatRupiah(target.total_tunai || 0);
            document.getElementById('rekap-non-tunai').innerText = formatRupiah(target.total_non_tunai || 0);
            document.getElementById('rekap-kas-sistem').innerText = formatRupiah(tutupShiftTargetCash);
            document.getElementById('shift-kas-fisik').value = Math.round(tutupShiftTargetCash);

            updateSelisihShiftPreview();
            document.getElementById('tutup-shift-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeTutupShiftModal() {
            document.getElementById('tutup-shift-modal').classList.add('hidden');
        }

        function updateSelisihShiftPreview() {
            const fisik = parseFloat(document.getElementById('shift-kas-fisik').value) || 0;
            const selisih = Math.round(fisik - tutupShiftTargetCash);
            const node = document.getElementById('rekap-selisih');
            if (selisih === 0) {
                node.innerText = 'Rp 0 (Klop)';
                node.className = 'font-extrabold text-sm text-emerald-600';
            } else if (selisih > 0) {
                node.innerText = '+' + formatRupiah(selisih) + ' (Lebih)';
                node.className = 'font-extrabold text-sm text-blue-600';
            } else {
                node.innerText = '-' + formatRupiah(Math.abs(selisih)) + ' (Kurang)';
                node.className = 'font-extrabold text-sm text-rose-600';
            }
        }

        function handleTutupShiftSubmit(e) {
            e.preventDefault();
            const shiftId = parseInt(document.getElementById('tutup-shift-id').value) || 0;
            const kasFisik = parseFloat(document.getElementById('shift-kas-fisik').value);
            if (isNaN(kasFisik) || kasFisik < 0) {
                showDialogMessage("Input Tidak Valid", "Masukkan nominal uang fisik di laci kasir.", "error");
                return;
            }

            fetch('api.php?action=close_shift', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    shift_id: shiftId,
                    kas_akhir_fisik: kasFisik
                })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    activeShift = res.state.active_shift || null;
                    shifts = res.state.shifts || [];
                    systemLogs = res.state.logs || [];
                    closeTutupShiftModal();
                    renderShiftBanner();
                    renderRiwayat();
                    showDialogMessage("Shift Ditutup", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal menutup shift", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal menghubungi server.", "error");
                console.error(err);
            });
        }

        // --- PENGATURAN HARGA GROSIR BERTINGKAT (KHUSUS OWNER & ADMIN) ---
        function openGrosirModal(productId) {
            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                showDialogMessage("Akses Ditolak", "Hanya Owner dan Admin yang dapat mengatur harga grosir.", "error");
                return;
            }
            const prod = products.find(p => Number(p.id) === Number(productId));
            if (!prod) return;

            grosirProductId = prod.id;
            document.getElementById('grosir-modal-subtitle').innerText = `${prod.nama} — Harga Normal: ${formatRupiah(prod.harga)} / ${prod.satuan}`;
            document.getElementById('grosir-unit-label').innerText = prod.satuan;

            const container = document.getElementById('grosir-tiers-container');
            container.innerHTML = '';

            const existingTiers = Array.isArray(prod.grosir) ? prod.grosir : [];
            if (existingTiers.length > 0) {
                existingTiers.forEach(t => addGrosirRow(t.min_qty, t.harga_satuan));
            } else {
                addGrosirRow(10, Math.round(prod.harga * 0.95));
            }

            document.getElementById('grosir-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeGrosirModal() {
            grosirProductId = null;
            document.getElementById('grosir-modal').classList.add('hidden');
        }

        function addGrosirRow(minQty = '', hargaSatuan = '') {
            const container = document.getElementById('grosir-tiers-container');
            const row = document.createElement('div');
            row.className = 'grosir-tier-row grid grid-cols-12 gap-2 items-center';
            row.innerHTML = `
                <div class="col-span-5">
                    <input type="number" step="0.01" min="0.01" required value="${minQty}" placeholder="Misal: 10" class="grosir-min-qty w-full border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-amber-500">
                </div>
                <div class="col-span-5">
                    <input type="number" step="100" min="1" required value="${hargaSatuan}" placeholder="Misal: 65000" class="grosir-harga w-full border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-emerald-700 focus:outline-amber-500">
                </div>
                <div class="col-span-2 text-center">
                    <button type="button" onclick="removeGrosirRow(this)" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg font-bold" title="Hapus baris">✕</button>
                </div>
            `;
            container.appendChild(row);
        }

        function removeGrosirRow(btn) {
            const row = btn.closest('.grosir-tier-row');
            if (row) row.remove();
        }

        function handleGrosirSubmit(e) {
            e.preventDefault();
            if (!grosirProductId) return;

            const rows = document.querySelectorAll('#grosir-tiers-container .grosir-tier-row');
            const tiers = [];
            rows.forEach(r => {
                const mq = parseFloat(r.querySelector('.grosir-min-qty').value);
                const hs = parseFloat(r.querySelector('.grosir-harga').value);
                if (!isNaN(mq) && mq > 0 && !isNaN(hs) && hs > 0) {
                    tiers.push({ min_qty: mq, harga_satuan: hs });
                }
            });

            fetch('api.php?action=save_harga_grosir', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    produk_id: grosirProductId,
                    tiers: tiers
                })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    products = res.state.products;
                    systemLogs = res.state.logs || [];
                    closeGrosirModal();
                    renderStok();
                    renderKasir();
                    showDialogMessage("Sukses", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal menyimpan harga grosir", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal menghubungi server.", "error");
                console.error(err);
            });
        }

        // --- RIWAYAT TRANSAKSI (VOID / RETUR) & REKAP SHIFT ---
        function renderRiwayat() {
            const tbody = document.getElementById('riwayat-table-body');
            if (tbody) {
                tbody.innerHTML = '';
                const searchQ = (document.getElementById('search-riwayat')?.value || '').toLowerCase();
                const statusFilter = document.getElementById('filter-status-riwayat')?.value || 'all';
                const isOwnerOrAdmin = currentUser && (currentUser.role === 'owner' || currentUser.role === 'admin');

                const filtered = (transactions || []).filter(t => {
                    const matchSearch = (t.nota_no || '').toLowerCase().includes(searchQ)
                        || (t.pelanggan || '').toLowerCase().includes(searchQ)
                        || (t.kasir_nama || '').toLowerCase().includes(searchQ);
                    const matchStatus = statusFilter === 'all' || (t.status_transaksi || 'selesai') === statusFilter;
                    return matchSearch && matchStatus;
                });

                if (filtered.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400 text-xs">
                                Belum ada riwayat transaksi yang sesuai filter.
                            </td>
                        </tr>
                    `;
                } else {
                    filtered.forEach(t => {
                        const st = t.status_transaksi || 'selesai';
                        const badgeClass = st === 'void'
                            ? 'bg-rose-100 text-rose-700 border-rose-200'
                            : (st === 'retur'
                                ? 'bg-amber-100 text-amber-800 border-amber-200'
                                : 'bg-emerald-100 text-emerald-700 border-emerald-200');
                        const totalDiskonItem = (t.items || []).reduce((acc, it) => acc + Number(it.diskon_item || 0), 0);
                        const totalDiskon = Math.round(totalDiskonItem + Number(t.diskon_nota || 0));
                        const itemSummary = (t.items || [])
                            .map(it => `${it.nama} (${formatQty(it.qty)} ${it.satuan})`)
                            .join(', ') || '-';
                        const voidReasonHtml = t.catatan_void
                            ? `<div class="text-[10px] text-rose-500 mt-0.5 italic">Alasan: ${t.catatan_void}</div>`
                            : '';
                        const voidBtnHtml = (isOwnerOrAdmin && st === 'selesai')
                            ? `<button onclick="openVoidModal(${t.id})" class="text-xs font-bold text-rose-600 hover:underline ml-2">Void/Retur</button>`
                            : '';
                        const sp = t.status_pengiriman || 'selesai';
                        const deliverySubBadge = st === 'selesai' && sp !== 'selesai'
                            ? `<div class="mt-1"><span class="px-2 py-0.5 text-[9px] rounded-full bg-amber-100 text-amber-800 border border-amber-300 font-extrabold uppercase">${sp === 'titip' ? 'Titip Penuh' : 'Ambil Sebagian'}</span></div>`
                            : '';
                        const sjBtnHtml = st === 'selesai'
                            ? `<button onclick="openSuratJalanModal(${t.id})" class="text-xs font-bold text-amber-600 hover:text-amber-700 hover:underline ml-2">Surat Jalan</button>`
                            : '';
                        const checkQrisBtn = (t.payment_status === 'pending' && st === 'selesai')
                            ? `<button onclick="syncMidtransStatusInDashboard('${t.nota_no}')" class="text-xs font-bold text-indigo-600 hover:underline ml-2">Cek QRIS</button>`
                            : '';
                        const paySubBadge = t.payment_status === 'pending'
                            ? `<div class="mt-1"><span class="px-2 py-0.5 text-[9px] rounded-full bg-indigo-100 text-indigo-800 border border-indigo-200 font-extrabold uppercase">Menunggu QRIS</span></div>`
                            : '';

                        tbody.innerHTML += `
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-4">
                                    <div class="font-bold font-mono text-xs text-slate-900">${t.nota_no}</div>
                                    <div class="text-[10px] text-slate-400">${t.tanggal}</div>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-xs text-slate-800">${t.pelanggan}</div>
                                    <div class="text-[10px] text-slate-400">Kasir: ${t.kasir_nama} &bull; ${t.metode_pembayaran}</div>
                                </td>
                                <td class="p-4 text-xs text-slate-600 max-w-xs">
                                    <div class="line-clamp-2">${itemSummary}</div>
                                    ${voidReasonHtml}
                                </td>
                                <td class="p-4 text-right text-xs font-semibold ${totalDiskon > 0 ? 'text-rose-600' : 'text-slate-400'}">
                                    ${totalDiskon > 0 ? ('-' + formatRupiah(totalDiskon)) : '-'}
                                </td>
                                <td class="p-4 text-right font-extrabold text-xs text-slate-900">${formatRupiah(t.total)}</td>
                                <td class="p-4 text-center">
                                    <span class="px-2.5 py-1 text-[10px] rounded-full border font-bold uppercase ${badgeClass}">${st}</span>
                                    ${deliverySubBadge}
                                    ${paySubBadge}
                                </td>
                                <td class="p-4 text-center whitespace-nowrap">
                                    <button onclick="viewReceiptFromHistory(${t.id})" class="text-xs font-bold text-slate-700 hover:text-amber-600 hover:underline">Struk</button>
                                    ${checkQrisBtn}
                                    ${sjBtnHtml}
                                    ${voidBtnHtml}
                                </td>
                            </tr>
                        `;
                    });
                }
            }

            renderShiftsHistory();
        }

        function renderShiftsHistory() {
            const tbody = document.getElementById('shifts-table-body');
            if (!tbody) return;
            tbody.innerHTML = '';
            const isOwnerOrAdmin = currentUser && (currentUser.role === 'owner' || currentUser.role === 'admin');

            if (!shifts || shifts.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center py-8 text-slate-400 text-xs">
                            Belum ada riwayat shift kasir.
                        </td>
                    </tr>
                `;
                return;
            }

            shifts.forEach(s => {
                const isOpen = s.status === 'buka';
                const statusBadge = isOpen
                    ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                    : 'bg-slate-100 text-slate-600 border-slate-200';
                let selisihHtml = '<span class="text-slate-400">-</span>';
                if (s.selisih !== null && s.selisih !== undefined) {
                    const sel = Math.round(Number(s.selisih));
                    if (sel === 0) {
                        selisihHtml = '<span class="text-emerald-600 font-bold">Rp 0 (Klop)</span>';
                    } else if (sel > 0) {
                        selisihHtml = `<span class="text-blue-600 font-bold">+${formatRupiah(sel)}</span>`;
                    } else {
                        selisihHtml = `<span class="text-rose-600 font-bold">-${formatRupiah(Math.abs(sel))}</span>`;
                    }
                }

                const closeAction = (isOpen && (isOwnerOrAdmin || (currentUser && Number(currentUser.id) === Number(s.user_id))))
                    ? `<button onclick="openTutupShiftModal(${s.id})" class="ml-2 text-[10px] font-bold text-rose-600 hover:underline">Tutup</button>`
                    : '';

                tbody.innerHTML += `
                    <tr class="hover:bg-slate-50 transition-colors text-xs">
                        <td class="p-4">
                            <div class="font-bold text-slate-900">Shift #${s.id}</div>
                            <div class="text-[10px] text-slate-400">${s.kasir_nama}</div>
                        </td>
                        <td class="p-4 text-[11px] text-slate-600 font-mono">
                            <div>Buka: ${s.waktu_buka}</div>
                            <div class="text-slate-400">Tutup: ${s.waktu_tutup || '-'}</div>
                        </td>
                        <td class="p-4 text-right font-semibold text-slate-700">${formatRupiah(s.kas_awal)}</td>
                        <td class="p-4 text-right font-bold text-slate-900">${formatRupiah(s.kas_akhir_sistem)}</td>
                        <td class="p-4 text-right font-semibold text-slate-700">${s.kas_akhir_fisik !== null ? formatRupiah(s.kas_akhir_fisik) : '-'}</td>
                        <td class="p-4 text-right">${selisihHtml}</td>
                        <td class="p-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 text-[10px] rounded-full border font-bold uppercase ${statusBadge}">${s.status}</span>
                            ${closeAction}
                        </td>
                    </tr>
                `;
            });
        }

        function viewReceiptFromHistory(txId) {
            const tx = (transactions || []).find(t => Number(t.id) === Number(txId));
            if (!tx) return;
            populateNotaModal(tx, true);
        }

        function openVoidModal(txId) {
            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                showDialogMessage("Akses Ditolak", "Hanya Owner dan Admin yang dapat melakukan Void / Retur transaksi.", "error");
                return;
            }
            const tx = (transactions || []).find(t => Number(t.id) === Number(txId));
            if (!tx || (tx.status_transaksi || 'selesai') !== 'selesai') return;

            voidTransactionId = tx.id;
            const itemsList = (tx.items || []).map(it => `<li>&bull; ${it.nama} — <strong>${formatQty(it.qty)} ${it.satuan}</strong></li>`).join('');
            document.getElementById('void-tx-summary').innerHTML = `
                <div class="flex justify-between font-bold text-slate-900">
                    <span>Nota #${tx.nota_no}</span>
                    <span class="text-amber-600">${formatRupiah(tx.total)}</span>
                </div>
                <div class="text-[11px] text-slate-500">Pelanggan: ${tx.pelanggan} &bull; ${tx.tanggal}</div>
                <ul class="text-[11px] text-slate-700 mt-2 space-y-0.5">${itemsList}</ul>
            `;
            document.getElementById('void-status-baru').value = 'void';
            document.getElementById('void-alasan').value = '';
            document.getElementById('void-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeVoidModal() {
            voidTransactionId = null;
            document.getElementById('void-modal').classList.add('hidden');
        }

        // =========================================================================
        // TAHAP 3 NOVELTY 1: SMART ESTIMATOR (KALKULATOR MATERIAL PROYEK)
        // =========================================================================
        function openEstimatorModal() {
            document.getElementById('estimator-modal').classList.remove('hidden');
            setEstimatorTab(currentEstimatorTab || 'cat');
            lucide.createIcons();
        }

        function closeEstimatorModal() {
            document.getElementById('estimator-modal').classList.add('hidden');
        }

        function setEstimatorTab(tab) {
            currentEstimatorTab = tab;
            document.querySelectorAll('.est-tab-btn').forEach(btn => {
                btn.className = "est-tab-btn px-3 py-2.5 rounded-xl font-bold bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200 transition-all";
            });
            const activeTab = document.getElementById('est-tab-' + tab);
            if (activeTab) {
                activeTab.className = "est-tab-btn px-3 py-2.5 rounded-xl font-extrabold bg-slate-900 text-amber-400 border border-slate-900 transition-all";
            }

            document.querySelectorAll('.est-panel').forEach(p => p.classList.add('hidden'));
            const activePanel = document.getElementById('est-panel-' + tab);
            if (activePanel) activePanel.classList.remove('hidden');

            populateEstimatorProducts();
            calculateEstimator();
        }

        function populateEstimatorProducts() {
            const select = document.getElementById('est-product-select');
            if (!select) return;

            const categoryHints = {
                cat: ['Cat'],
                semen: ['Semen'],
                keramik: ['Kayu', 'Keramik', 'Alat Bangunan'],
                besi: ['Besi', 'Pipa']
            };
            const preferred = categoryHints[currentEstimatorTab] || [];

            const sortedProducts = [...products].sort((a, b) => {
                const aMatch = preferred.includes(a.kategori) ? 0 : 1;
                const bMatch = preferred.includes(b.kategori) ? 0 : 1;
                if (aMatch !== bMatch) return aMatch - bMatch;
                return a.nama.localeCompare(b.nama);
            });

            select.innerHTML = '';
            if (sortedProducts.length === 0) {
                select.innerHTML = '<option value="">Belum ada produk di katalog</option>';
                return;
            }

            sortedProducts.forEach(p => {
                const tag = preferred.includes(p.kategori) ? '★ ' : '';
                select.innerHTML += `<option value="${p.id}">${tag}${p.nama} — ${formatRupiah(p.harga)}/${p.satuan} (Stok: ${formatQty(p.stok)})</option>`;
            });

            onEstimatorProductChange();
        }

        function onEstimatorProductChange() {
            const prodId = parseInt(document.getElementById('est-product-select')?.value) || 0;
            const prod = products.find(p => p.id === prodId);
            if (prod && prod.konversi) {
                const match = prod.konversi.match(/1\s+\S+\s*=\s*(\d+(?:\.\d+)?)\s+(\S+)/i);
                if (match) {
                    const num = parseFloat(match[1]);
                    const unit = match[2].toLowerCase();
                    if (currentEstimatorTab === 'cat' && (unit.includes('liter') || unit === 'l' || unit === 'kg')) {
                        document.getElementById('est-cat-isi').value = num;
                    } else if (currentEstimatorTab === 'besi' && (unit.includes('meter') || unit === 'm')) {
                        document.getElementById('est-besi-perbatang').value = num;
                    }
                }
            }
            calculateEstimator();
        }

        function calculateEstimator() {
            const prodId = parseInt(document.getElementById('est-product-select')?.value) || 0;
            const prod = products.find(p => p.id === prodId);
            const roundUp = document.getElementById('est-round-up')?.checked ?? true;

            let exactQty = 0;

            if (currentEstimatorTab === 'cat') {
                const luas = parseFloat(document.getElementById('est-cat-luas')?.value) || 0;
                const lapis = parseFloat(document.getElementById('est-cat-lapis')?.value) || 1;
                const sebar = Math.max(0.1, parseFloat(document.getElementById('est-cat-sebar')?.value) || 10);
                const isi = Math.max(0.1, parseFloat(document.getElementById('est-cat-isi')?.value) || 2.5);
                const totalLiter = (luas * lapis) / sebar;
                exactQty = totalLiter / isi;
            } else if (currentEstimatorTab === 'semen') {
                const koef = parseFloat(document.getElementById('est-semen-jenis')?.value) || 0.25;
                const luas = parseFloat(document.getElementById('est-semen-luas')?.value) || 0;
                const waste = parseFloat(document.getElementById('est-semen-waste')?.value) || 0;
                exactQty = luas * koef * (1 + waste / 100);
            } else if (currentEstimatorTab === 'keramik') {
                const luas = parseFloat(document.getElementById('est-keramik-luas')?.value) || 0;
                const perUnit = Math.max(0.05, parseFloat(document.getElementById('est-keramik-perunit')?.value) || 1);
                const waste = parseFloat(document.getElementById('est-keramik-waste')?.value) || 0;
                exactQty = (luas / perUnit) * (1 + waste / 100);
            } else if (currentEstimatorTab === 'besi') {
                const panjang = parseFloat(document.getElementById('est-besi-panjang')?.value) || 0;
                const perBatang = Math.max(0.5, parseFloat(document.getElementById('est-besi-perbatang')?.value) || 12);
                const waste = parseFloat(document.getElementById('est-besi-waste')?.value) || 0;
                exactQty = (panjang / perBatang) * (1 + waste / 100);
            }

            const finalQty = exactQty <= 0 ? 0 : (roundUp ? Math.ceil(exactQty) : round2(exactQty));
            currentEstimatedQty = finalQty;

            const unitName = prod ? prod.satuan : 'Unit';
            let unitPrice = prod ? Number(prod.harga) : 0;
            if (prod && Array.isArray(prod.grosir) && finalQty > 0) {
                const matched = [...prod.grosir]
                    .sort((a, b) => b.min_qty - a.min_qty)
                    .find(t => finalQty >= Number(t.min_qty));
                if (matched) unitPrice = Number(matched.harga_satuan);
            }
            const estCost = Math.round(unitPrice * finalQty);

            document.getElementById('est-result-qty').innerText = formatQty(finalQty);
            document.getElementById('est-result-unit').innerText = unitName;
            document.getElementById('est-result-exact').innerText = `(Eksak: ${round2(exactQty)} ${unitName})`;
            document.getElementById('est-result-cost').innerText = formatRupiah(estCost);

            const stockInfo = document.getElementById('est-stock-info');
            if (prod) {
                if (finalQty > prod.stok) {
                    stockInfo.innerText = `⚠ Stok gudang hanya ${formatQty(prod.stok)} ${prod.satuan}`;
                    stockInfo.className = 'text-rose-400 font-bold';
                } else {
                    stockInfo.innerText = `✓ Stok cukup (Tersedia ${formatQty(prod.stok)} ${prod.satuan})`;
                    stockInfo.className = 'text-emerald-400 font-bold';
                }
            } else {
                stockInfo.innerText = '-';
            }
        }

        function addEstimatedToCart() {
            const prodId = parseInt(document.getElementById('est-product-select')?.value) || 0;
            const prod = products.find(p => p.id === prodId);
            if (!prod) {
                showDialogMessage("Pilih Produk", "Pilih material dari katalog terlebih dahulu.", "warning");
                return;
            }
            if (currentEstimatedQty <= 0) {
                showDialogMessage("Hasil Kosong", "Masukkan dimensi proyek agar jumlah kebutuhan > 0.", "warning");
                return;
            }

            let chosenColor = '';
            if (prod.kategori === 'Cat') {
                if (!selectedColors[prodId] && prod.pilihan_warna) {
                    const firstColor = prod.pilihan_warna.split(',')[0]?.split(':')[0]?.trim();
                    if (firstColor) selectedColors[prodId] = firstColor;
                }
                chosenColor = selectedColors[prodId] || '';
            }

            const cartKey = `${prod.id}_${chosenColor}`;
            const usedBaseQty = getTotalBaseQtyInCart(prod.id);
            const availableQty = round2(prod.stok - usedBaseQty);

            if (availableQty <= 0) {
                showDialogMessage("Stok Habis", `Stok ${prod.nama} di gudang habis / sudah maksimal di keranjang.`, "error");
                return;
            }

            let qtyToAdd = currentEstimatedQty;
            let partialWarning = '';
            if (qtyToAdd > availableQty) {
                qtyToAdd = availableQty;
                partialWarning = ` (disesuaikan ke sisa stok tersedia: ${formatQty(qtyToAdd)} ${prod.satuan})`;
            }

            const existing = cart.find(c => c.cartKey === cartKey);
            if (existing) {
                existing.qty = round2(existing.qty + qtyToAdd);
                if (document.getElementById('kasir-mode-pengiriman')?.value !== 'titip') {
                    existing.qty_diambil = existing.qty;
                }
                applyWholesalePricing(existing);
            } else {
                const newItem = {
                    cartKey: cartKey,
                    productId: prod.id,
                    nama: chosenColor ? `${prod.nama} (${chosenColor})` : prod.nama,
                    varian: chosenColor,
                    harga: prod.harga,
                    hargaNormal: prod.harga,
                    hargaEceran: prod.harga_eceran,
                    satuan: prod.satuan,
                    satuanUtama: prod.satuan,
                    konversi: prod.konversi,
                    qty: qtyToAdd,
                    qty_diambil: document.getElementById('kasir-mode-pengiriman')?.value === 'titip' ? 0 : qtyToAdd,
                    diskon_item: 0,
                    isGrosir: false,
                    grosirMinQty: null
                };
                applyWholesalePricing(newItem);
                cart.push(newItem);
            }

            closeEstimatorModal();
            renderCart();
            showDialogMessage("Masuk Keranjang", `${prod.nama} sebanyak ${formatQty(qtyToAdd)} ${prod.satuan} berhasil ditambahkan dari Smart Estimator${partialWarning}.`, "sukses");
        }

        // =========================================================================
        // TAHAP 3 NOVELTY 2: TITIP MATERIAL & PENGIRIMAN BERTAHAP (PARTIAL DELIVERY)
        // =========================================================================
        function updateTitipanBadge() {
            const badge = document.getElementById('badge-titipan-count');
            if (!badge) return;
            const activeCount = (transactions || []).filter(t =>
                (t.status_transaksi || 'selesai') === 'selesai' &&
                ['titip', 'sebagian'].includes(t.status_pengiriman || 'selesai')
            ).length;
            if (activeCount > 0) {
                badge.innerText = activeCount;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        function renderTitipan() {
            const container = document.getElementById('titipan-list-container');
            if (!container) return;

            const validTx = (transactions || []).filter(t => (t.status_transaksi || 'selesai') === 'selesai');
            const aktifList = validTx.filter(t => ['titip', 'sebagian'].includes(t.status_pengiriman || 'selesai'));
            const tuntasList = validTx.filter(t =>
                (t.status_pengiriman || 'selesai') === 'selesai' &&
                Array.isArray(t.pengiriman) && t.pengiriman.length > 0
            );
            const totalItemPending = aktifList.reduce((sum, t) =>
                sum + (t.items || []).filter(it => Number(it.sisa_titipan || 0) > 0).length
            , 0);

            document.getElementById('kpi-titipan-aktif').innerText = aktifList.length;
            document.getElementById('kpi-titipan-item').innerText = totalItemPending;
            document.getElementById('kpi-titipan-selesai').innerText = tuntasList.length;
            updateTitipanBadge();

            const searchQ = (document.getElementById('search-titipan')?.value || '').toLowerCase();
            const filterVal = document.getElementById('filter-status-titipan')?.value || 'aktif';

            let listToShow = [];
            if (filterVal === 'aktif') {
                listToShow = aktifList;
            } else if (filterVal === 'selesai') {
                listToShow = tuntasList;
            } else {
                listToShow = validTx.filter(t =>
                    ['titip', 'sebagian'].includes(t.status_pengiriman || 'selesai') ||
                    (Array.isArray(t.pengiriman) && t.pengiriman.length > 0)
                );
            }

            listToShow = listToShow.filter(t =>
                (t.nota_no || '').toLowerCase().includes(searchQ) ||
                (t.pelanggan || '').toLowerCase().includes(searchQ) ||
                (t.alamat_pengiriman || '').toLowerCase().includes(searchQ)
            );

            if (listToShow.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12 bg-slate-50 border border-dashed border-slate-200 rounded-2xl text-slate-400 text-xs space-y-2">
                        <i data-lucide="package-check" class="w-10 h-10 mx-auto text-slate-300"></i>
                        <p class="font-bold text-slate-600">Tidak ada data titipan material pada filter ini.</p>
                        <p>Saat transaksi di Kasir, pilih mode <strong>"Titip Material / Ambil Bertahap"</strong> untuk mencatat titipan material proyek.</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            container.innerHTML = '';
            listToShow.forEach(t => {
                const items = t.items || [];
                const totalQtyAll = items.reduce((s, it) => s + Number(it.qty || 0), 0);
                const totalTakenAll = items.reduce((s, it) => s + Number(it.qty_diambil || 0), 0);
                const progressPct = totalQtyAll > 0 ? Math.min(100, Math.round((totalTakenAll / totalQtyAll) * 100)) : 100;
                const sp = t.status_pengiriman || 'selesai';
                const spBadge = sp === 'selesai'
                    ? '<span class="px-2.5 py-0.5 text-[10px] rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 font-extrabold uppercase">Tuntas Diambil</span>'
                    : (sp === 'sebagian'
                        ? '<span class="px-2.5 py-0.5 text-[10px] rounded-full bg-amber-100 text-amber-800 border border-amber-300 font-extrabold uppercase">Pengambilan Sebagian</span>'
                        : '<span class="px-2.5 py-0.5 text-[10px] rounded-full bg-slate-900 text-amber-400 font-extrabold uppercase">Titip Penuh (Belum Diambil)</span>');

                const itemRowsHtml = items.map(it => {
                    const sisa = Number(it.sisa_titipan || 0);
                    return `
                        <tr class="border-t border-slate-100 text-xs">
                            <td class="py-2 pr-3 font-semibold text-slate-800">${it.nama}</td>
                            <td class="py-2 px-2 text-center font-bold text-slate-700">${formatQty(it.qty)} ${it.satuan}</td>
                            <td class="py-2 px-2 text-center font-bold text-emerald-600">${formatQty(it.qty_diambil || 0)} ${it.satuan}</td>
                            <td class="py-2 pl-2 text-center font-extrabold ${sisa > 0 ? 'text-amber-600' : 'text-slate-400'}">${formatQty(sisa)} ${it.satuan}</td>
                        </tr>
                    `;
                }).join('');

                const batches = t.pengiriman || [];
                const batchChipsHtml = batches.length > 0
                    ? `<div class="pt-2 border-t border-slate-100 flex flex-wrap items-center gap-2 text-[11px]">
                            <span class="text-slate-500 font-bold">Riwayat Pengiriman:</span>
                            ${batches.map((b, idx) => `
                                <button onclick="openSuratJalanModal(${t.id}, ${b.id})" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-900 hover:text-amber-400 text-slate-700 rounded-lg font-mono font-bold transition-all flex items-center gap-1">
                                    <span>Tahap ${idx + 1}: ${b.no_surat_jalan}</span>
                                    <span class="text-[9px] opacity-75">(${b.tanggal_kirim})</span>
                                </button>
                            `).join('')}
                       </div>`
                    : '';

                const actionAmbilBtn = sp !== 'selesai'
                    ? `<button onclick="openAmbilTitipanModal(${t.id})" class="bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-extrabold px-4 py-2 rounded-xl flex items-center gap-1.5 shadow-sm transition-all">
                            <i data-lucide="truck" class="w-4 h-4"></i> Ambil / Kirim Bertahap
                       </button>`
                    : '';

                container.innerHTML += `
                    <div class="border border-slate-200 rounded-2xl p-5 bg-white shadow-2xs space-y-3">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-mono font-extrabold text-sm text-slate-900">${t.nota_no}</span>
                                    ${spBadge}
                                    <span class="text-[11px] text-slate-400">&bull; Bayar: ${t.tanggal}</span>
                                </div>
                                <p class="text-xs text-slate-600">
                                    Pelanggan: <strong class="text-slate-900">${t.pelanggan}</strong>
                                    ${t.alamat_pengiriman ? ` &bull; Alamat: <span class="text-slate-700">${t.alamat_pengiriman}</span>` : ''}
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                ${actionAmbilBtn}
                                <button onclick="openSuratJalanModal(${t.id})" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-3.5 py-2 rounded-xl flex items-center gap-1.5 transition-all">
                                    <i data-lucide="printer" class="w-3.5 h-3.5 text-amber-400"></i> Surat Jalan
                                </button>
                            </div>
                        </div>

                        <!-- Progress Bar Pengambilan -->
                        <div class="space-y-1">
                            <div class="flex justify-between text-[10px] font-bold text-slate-500">
                                <span>Progres Pengambilan Material</span>
                                <span class="text-slate-900">${progressPct}% Diambil</span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-2 rounded-full transition-all ${progressPct >= 100 ? 'bg-emerald-500' : 'bg-amber-500'}" style="width: ${progressPct}%"></div>
                            </div>
                        </div>

                        <!-- Tabel Detail Item Titipan -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] uppercase text-slate-400 font-bold">
                                        <th class="pb-1.5">Material</th>
                                        <th class="pb-1.5 text-center">Total Beli</th>
                                        <th class="pb-1.5 text-center">Sudah Diambil</th>
                                        <th class="pb-1.5 text-center">Sisa Titipan</th>
                                    </tr>
                                </thead>
                                <tbody>${itemRowsHtml}</tbody>
                            </table>
                        </div>

                        ${batchChipsHtml}
                    </div>
                `;
            });
            lucide.createIcons();
        }

        function openAmbilTitipanModal(txId) {
            const tx = (transactions || []).find(t => Number(t.id) === Number(txId));
            if (!tx) return;

            const pendingItems = (tx.items || []).filter(it => Number(it.sisa_titipan || 0) > 0);
            if (pendingItems.length === 0) {
                showDialogMessage("Selesai", "Seluruh material pada nota ini sudah selesai diambil.", "info");
                return;
            }

            ambilTitipanTxId = tx.id;
            document.getElementById('ambil-titipan-subtitle').innerText = `Nota #${tx.nota_no} — ${tx.pelanggan}`;
            document.getElementById('ambil-penerima').value = tx.pelanggan || '';
            document.getElementById('ambil-supir').value = '';
            document.getElementById('ambil-alamat').value = tx.alamat_pengiriman || '';
            document.getElementById('ambil-catatan').value = '';

            const container = document.getElementById('ambil-titipan-items-container');
            container.innerHTML = '';
            pendingItems.forEach(it => {
                container.innerHTML += `
                    <div class="flex items-center justify-between gap-3 p-3 bg-slate-50 border border-slate-200 rounded-xl">
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-slate-900 truncate">${it.nama}</div>
                            <div class="text-[10px] text-slate-500">
                                Total Beli: ${formatQty(it.qty)} ${it.satuan} &bull; Sudah Diambil: ${formatQty(it.qty_diambil || 0)} &bull; <strong class="text-amber-700">Sisa: ${formatQty(it.sisa_titipan)} ${it.satuan}</strong>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <input type="number"
                                step="0.01"
                                min="0"
                                max="${formatQty(it.sisa_titipan)}"
                                value="0"
                                data-item-id="${it.id}"
                                data-max-sisa="${formatQty(it.sisa_titipan)}"
                                class="ambil-qty-input w-24 text-center bg-white border border-slate-300 rounded-xl px-2 py-1.5 font-extrabold text-slate-900 focus:outline-amber-500">
                            <span class="text-[11px] font-bold text-slate-500 w-12">${it.satuan}</span>
                        </div>
                    </div>
                `;
            });

            document.getElementById('ambil-titipan-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeAmbilTitipanModal() {
            ambilTitipanTxId = null;
            document.getElementById('ambil-titipan-modal').classList.add('hidden');
        }

        function isiSemuaSisaTitipan() {
            document.querySelectorAll('.ambil-qty-input').forEach(inp => {
                inp.value = inp.dataset.maxSisa || 0;
            });
        }

        function handleAmbilTitipanSubmit(e) {
            e.preventDefault();
            if (!ambilTitipanTxId) return;

            const itemsPayload = [];
            document.querySelectorAll('.ambil-qty-input').forEach(inp => {
                const qtyKirim = round2(parseFloat(inp.value) || 0);
                if (qtyKirim > 0) {
                    itemsPayload.push({
                        transaction_item_id: parseInt(inp.dataset.itemId),
                        qty_kirim: qtyKirim
                    });
                }
            });

            if (itemsPayload.length === 0) {
                showDialogMessage("Jumlah Kosong", "Isi jumlah pengambilan (> 0) minimal pada satu material.", "warning");
                return;
            }

            const payload = {
                transaction_id: ambilTitipanTxId,
                penerima: document.getElementById('ambil-penerima').value.trim(),
                supir_kendaraan: document.getElementById('ambil-supir').value.trim(),
                alamat_tujuan: document.getElementById('ambil-alamat').value.trim(),
                catatan: document.getElementById('ambil-catatan').value.trim(),
                items: itemsPayload
            };

            fetch('api.php?action=ambil_titipan', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    transactions = res.state.transactions || [];
                    systemLogs = res.state.logs || [];
                    closeAmbilTitipanModal();
                    renderTitipan();
                    renderRiwayat();
                    showDialogMessage("Sukses", res.message, "sukses");
                    // Langsung buka Surat Jalan untuk batch yang baru dibuat
                    if (res.transaction_id && res.pengiriman_id) {
                        openSuratJalanModal(res.transaction_id, res.pengiriman_id);
                    }
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal mencatat pengambilan bertahap", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal menghubungi server.", "error");
                console.error(err);
            });
        }

        // =========================================================================
        // TAHAP 3 NOVELTY 3: CETAK SURAT JALAN PENGIRIMAN MATERIAL
        // =========================================================================
        function openSuratJalanModal(txId, batchId = null) {
            const tx = (transactions || []).find(t => Number(t.id) === Number(txId));
            if (!tx) {
                showDialogMessage("Info", "Transaksi tidak ditemukan.", "warning");
                return;
            }

            suratJalanTxId = tx.id;
            const select = document.getElementById('sj-batch-select');
            select.innerHTML = `<option value="all">Keseluruhan Nota (${tx.nota_no})</option>`;

            const batches = tx.pengiriman || [];
            batches.forEach((b, idx) => {
                select.innerHTML += `<option value="${b.id}">Tahap ${idx + 1} — ${b.no_surat_jalan} (${b.tanggal_kirim})</option>`;
            });

            if (batchId && batches.some(b => Number(b.id) === Number(batchId))) {
                select.value = String(batchId);
            } else {
                select.value = 'all';
            }

            renderSuratJalanContent();
            document.getElementById('surat-jalan-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeSuratJalanModal() {
            suratJalanTxId = null;
            document.getElementById('surat-jalan-modal').classList.add('hidden');
        }

        function renderSuratJalanContent() {
            const tx = (transactions || []).find(t => Number(t.id) === Number(suratJalanTxId));
            if (!tx) return;

            const selectedBatchVal = document.getElementById('sj-batch-select')?.value || 'all';
            const batches = tx.pengiriman || [];
            const batch = selectedBatchVal !== 'all'
                ? batches.find(b => Number(b.id) === Number(selectedBatchVal))
                : null;

            const docNo = batch ? batch.no_surat_jalan : ('SJ-' + (tx.nota_no || '').replace(/^TX-/, ''));
            const tglKirim = batch ? batch.tanggal_kirim : tx.tanggal;
            const penerima = batch ? batch.penerima : tx.pelanggan;
            const alamat = (batch && batch.alamat_tujuan) ? batch.alamat_tujuan : (tx.alamat_pengiriman || '-');
            const supir = (batch && batch.supir_kendaraan) ? batch.supir_kendaraan : '';
            const petugas = batch ? batch.petugas_nama : (tx.kasir_nama || (currentUser ? currentUser.nama : 'Admin Gudang'));
            const catatan = batch ? (batch.catatan || '') : '';

            document.getElementById('sj-input-supir').value = supir;
            document.getElementById('sj-input-alamat').value = alamat === '-' ? '' : alamat;

            document.getElementById('sj-doc-no').innerText = docNo;
            document.getElementById('sj-nota-no').innerText = tx.nota_no;
            document.getElementById('sj-tanggal').innerText = tglKirim;
            document.getElementById('sj-penerima').innerText = penerima;
            document.getElementById('sj-alamat').innerText = alamat || '-';
            document.getElementById('sj-supir').innerText = supir || '-';
            document.getElementById('sj-ttd-petugas').innerText = `( ${petugas} )`;
            document.getElementById('sj-ttd-supir').innerText = supir ? `( ${supir} )` : '( ......................... )';
            document.getElementById('sj-ttd-penerima').innerText = `( ${penerima} )`;

            const statusEl = document.getElementById('sj-status-label');
            const sp = tx.status_pengiriman || 'selesai';
            if (batch) {
                const idx = batches.findIndex(b => Number(b.id) === Number(batch.id));
                statusEl.innerText = `PENGIRIMAN BERTAHAP #${idx + 1}`;
                statusEl.className = 'text-amber-600 font-extrabold';
            } else if (sp === 'selesai') {
                statusEl.innerText = 'PENGIRIMAN PENUH / LUNAS';
                statusEl.className = 'text-emerald-600 font-extrabold';
            } else {
                statusEl.innerText = sp === 'titip' ? 'TITIP MATERIAL (BELUM DIAMBIL)' : 'TITIP MATERIAL (SEBAGIAN DIAMBIL)';
                statusEl.className = 'text-amber-600 font-extrabold';
            }

            const tbody = document.getElementById('sj-items-tbody');
            tbody.innerHTML = '';

            if (batch) {
                (batch.items || []).forEach((it, idx) => {
                    const origItem = (tx.items || []).find(ti => Number(ti.id) === Number(it.transaction_item_id));
                    const sisaInfo = origItem
                        ? (Number(origItem.sisa_titipan || 0) > 0
                            ? `Sisa titipan saat ini: ${formatQty(origItem.sisa_titipan)} ${origItem.satuan}`
                            : 'Pengambilan selesai (0 sisa)')
                        : 'Pengiriman bertahap';
                    tbody.innerHTML += `
                        <tr>
                            <td class="border border-slate-300 px-3 py-2 text-center font-bold">${idx + 1}</td>
                            <td class="border border-slate-300 px-3 py-2 font-bold text-slate-900">${it.nama}</td>
                            <td class="border border-slate-300 px-3 py-2 text-center font-black text-slate-900">${formatQty(it.qty_kirim)}</td>
                            <td class="border border-slate-300 px-3 py-2 text-center font-semibold">${it.satuan}</td>
                            <td class="border border-slate-300 px-3 py-2 text-slate-600">${sisaInfo}</td>
                        </tr>
                    `;
                });
            } else {
                (tx.items || []).forEach((it, idx) => {
                    const sisa = Number(it.sisa_titipan || 0);
                    const ket = sisa > 0
                        ? `Diambil: ${formatQty(it.qty_diambil || 0)} | Sisa Titip: ${formatQty(sisa)} ${it.satuan}`
                        : 'Diambil penuh';
                    tbody.innerHTML += `
                        <tr>
                            <td class="border border-slate-300 px-3 py-2 text-center font-bold">${idx + 1}</td>
                            <td class="border border-slate-300 px-3 py-2 font-bold text-slate-900">${it.nama}</td>
                            <td class="border border-slate-300 px-3 py-2 text-center font-black text-slate-900">${formatQty(it.qty)}</td>
                            <td class="border border-slate-300 px-3 py-2 text-center font-semibold">${it.satuan}</td>
                            <td class="border border-slate-300 px-3 py-2 text-slate-600">${ket}</td>
                        </tr>
                    `;
                });
            }

            const catBox = document.getElementById('sj-catatan-box');
            if (catatan) {
                catBox.innerText = 'Catatan Pengiriman: ' + catatan;
                catBox.classList.remove('hidden');
            } else {
                catBox.classList.add('hidden');
            }
        }

        function syncSuratJalanEditableFields() {
            const supirVal = document.getElementById('sj-input-supir')?.value.trim() || '';
            const alamatVal = document.getElementById('sj-input-alamat')?.value.trim() || '';
            document.getElementById('sj-supir').innerText = supirVal || '-';
            document.getElementById('sj-ttd-supir').innerText = supirVal ? `( ${supirVal} )` : '( ......................... )';
            document.getElementById('sj-alamat').innerText = alamatVal || '-';
        }

        function printSuratJalan() {
            document.body.classList.add('printing-sj');
            const cleanup = () => {
                document.body.classList.remove('printing-sj');
                window.removeEventListener('afterprint', cleanup);
            };
            window.addEventListener('afterprint', cleanup);
            window.print();
            setTimeout(cleanup, 1000);
        }

        function handleVoidSubmit(e) {
            e.preventDefault();
            if (!voidTransactionId) return;

            const statusBaru = document.getElementById('void-status-baru').value;
            const alasan = document.getElementById('void-alasan').value.trim();
            if (!alasan) {
                showDialogMessage("Alasan Wajib", "Tuliskan alasan pembatalan/retur untuk catatan audit.", "warning");
                return;
            }

            fetch('api.php?action=void_transaction', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    transaction_id: voidTransactionId,
                    status_baru: statusBaru,
                    alasan: alasan
                })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    products = res.state.products;
                    jurnal = res.state.jurnal;
                    systemLogs = res.state.logs;
                    transactions = res.state.transactions || [];
                    activeShift = res.state.active_shift || null;
                    shifts = res.state.shifts || [];

                    closeVoidModal();
                    updateTitipanBadge();
                    renderRiwayat();
                    renderJurnal();
                    renderBukuBesar();
                    renderStok();
                    updateFinancialKPIs();
                    showDialogMessage("Berhasil", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal memproses Void/Retur", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal menghubungi server.", "error");
                console.error(err);
            });
        }

        // --- TAMBAH & EDIT MATERIAL (DENGAN UPLOAD GAMBAR TAHAP 5) ---
        let editingProductExistingImage = null;
        let productPreviewObjectUrl = null;

        function setProductPreviewSrc(src, fallbackSrc) {
            const img = document.getElementById('add-gambar-preview');
            if (!img) return;
            img.onerror = function() {
                this.onerror = null;
                this.src = fallbackSrc || 'assets/img/categories/default.jpg';
            };
            img.src = src || fallbackSrc || 'assets/img/categories/default.jpg';
        }

        function refreshProductImagePreview() {
            const fileInput = document.getElementById('add-gambar');
            const hapusFlag = document.getElementById('add-hapus-gambar')?.value === '1';
            const kategori = document.getElementById('add-kategori')?.value || '';
            const fallback = getCategoryFallbackImage(kategori);
            const btnRemove = document.getElementById('btn-remove-gambar');
            const infoEl = document.getElementById('add-gambar-info');

            if (fileInput && fileInput.files && fileInput.files[0]) {
                if (productPreviewObjectUrl) URL.revokeObjectURL(productPreviewObjectUrl);
                productPreviewObjectUrl = URL.createObjectURL(fileInput.files[0]);
                setProductPreviewSrc(productPreviewObjectUrl, fallback);
                if (btnRemove) btnRemove.classList.remove('hidden');
                if (infoEl) infoEl.innerText = `File dipilih: ${fileInput.files[0].name} (${(fileInput.files[0].size / 1024).toFixed(0)} KB)`;
            } else if (!hapusFlag && editingProductExistingImage) {
                setProductPreviewSrc(editingProductExistingImage, fallback);
                if (btnRemove) btnRemove.classList.remove('hidden');
                if (infoEl) infoEl.innerText = 'Foto tersimpan aktif. Pilih file baru untuk mengganti atau klik Hapus Foto.';
            } else {
                setProductPreviewSrc(fallback, 'assets/img/categories/default.jpg');
                if (btnRemove) btnRemove.classList.add('hidden');
                if (infoEl) infoEl.innerText = 'Format JPG, JPEG, PNG, WEBP • Maks. 2 MB. Kosongkan untuk gambar otomatis sesuai kategori.';
            }
        }

        function handleProductImageChange(event) {
            const input = event.target;
            const file = input.files && input.files[0];
            if (!file) {
                refreshProductImagePreview();
                return;
            }
            const allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!allowedExts.includes(ext)) {
                input.value = '';
                showDialogMessage('Format Tidak Didukung', 'Hanya file JPG, JPEG, PNG, atau WEBP yang diperbolehkan.', 'error');
                refreshProductImagePreview();
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                input.value = '';
                showDialogMessage('Ukuran File Terlalu Besar', 'Ukuran maksimal gambar produk adalah 2 MB.', 'error');
                refreshProductImagePreview();
                return;
            }
            document.getElementById('add-hapus-gambar').value = '0';
            refreshProductImagePreview();
        }

        function removeSelectedProductImage() {
            const fileInput = document.getElementById('add-gambar');
            if (fileInput) fileInput.value = '';
            if (productPreviewObjectUrl) {
                URL.revokeObjectURL(productPreviewObjectUrl);
                productPreviewObjectUrl = null;
            }
            document.getElementById('add-hapus-gambar').value = '1';
            refreshProductImagePreview();
        }

        function ensureCategoryOptionExists(kategori) {
            const sel = document.getElementById('add-kategori');
            if (!sel || !kategori) return;
            const exists = Array.from(sel.options).some(opt => opt.value === kategori);
            if (!exists) {
                const opt = document.createElement('option');
                opt.value = kategori;
                opt.textContent = kategori;
                sel.appendChild(opt);
            }
        }

        function openAddProductModal() {
            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                showDialogMessage("Akses Ditolak", "Hanya Owner dan Admin yang dapat menambah material.", "error");
                return;
            }
            editingProductId = null;
            editingProductExistingImage = null;
            document.getElementById('product-form').reset();
            document.getElementById('add-hapus-gambar').value = '0';
            document.getElementById('product-modal-title').innerText = "Tambah Material Bangunan Baru";
            document.getElementById('product-submit-btn').innerText = "Simpan Material";
            refreshProductImagePreview();
            document.getElementById('product-modal').classList.remove('hidden');
        }

        function editProduct(id) {
            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                showDialogMessage("Akses Ditolak", "Hanya Owner dan Admin yang dapat mengubah data material.", "error");
                return;
            }
            const p = products.find(item => Number(item.id) === Number(id));
            if (!p) return;

            editingProductId = p.id;
            editingProductExistingImage = p.gambar || null;
            document.getElementById('product-modal-title').innerText = "Edit Material Bangunan";
            document.getElementById('product-submit-btn').innerText = "Perbarui Material";
            document.getElementById('add-nama').value = p.nama || '';
            document.getElementById('add-barcode').value = p.barcode || '';
            document.getElementById('add-merk').value = p.merk || '';
            const kat = (p.kategori || 'Semen').trim();
            ensureCategoryOptionExists(kat);
            document.getElementById('add-kategori').value = kat;
            document.getElementById('add-harga').value = p.harga || 0;
            document.getElementById('add-harga-modal').value = p.harga_modal ?? 0;
            document.getElementById('add-satuan').value = p.satuan || '';
            document.getElementById('add-stok').value = p.stok ?? 0;
            document.getElementById('add-stok-min').value = p.minStok ?? 0;
            document.getElementById('add-konversi').value = p.konversi || '';
            document.getElementById('add-warna').value = p.pilihan_warna || '';
            document.getElementById('add-gambar').value = '';
            document.getElementById('add-hapus-gambar').value = '0';
            refreshProductImagePreview();

            document.getElementById('product-modal').classList.remove('hidden');
        }

        function closeProductModal() {
            editingProductId = null;
            editingProductExistingImage = null;
            if (productPreviewObjectUrl) {
                URL.revokeObjectURL(productPreviewObjectUrl);
                productPreviewObjectUrl = null;
            }
            document.getElementById('product-modal').classList.add('hidden');
        }

        function handleNewProductSubmit(e) {
            e.preventDefault();
            const nama = document.getElementById('add-nama').value;
            const barcode = document.getElementById('add-barcode').value;
            const merk = document.getElementById('add-merk').value;
            const kategori = document.getElementById('add-kategori').value;
            const harga = parseFloat(document.getElementById('add-harga').value);
            const hargaModal = parseFloat(document.getElementById('add-harga-modal').value);
            const satuan = document.getElementById('add-satuan').value;
            const stok = parseFloat(document.getElementById('add-stok').value);
            const minStok = parseFloat(document.getElementById('add-stok-min').value);
            const konversiRaw = document.getElementById('add-konversi').value;
            const pilihanWarna = document.getElementById('add-warna').value;
            const gambarInput = document.getElementById('add-gambar');
            const hapusGambar = document.getElementById('add-hapus-gambar').value;

            const action = editingProductId ? 'update_product' : 'add_product';
            const formData = new FormData();
            formData.append('nama', nama);
            formData.append('barcode', barcode);
            formData.append('merk', merk);
            formData.append('kategori', kategori);
            formData.append('harga', isNaN(harga) ? 0 : harga);
            formData.append('harga_modal', isNaN(hargaModal) ? 0 : hargaModal);
            formData.append('satuan', satuan);
            formData.append('stok', isNaN(stok) ? 0 : stok);
            formData.append('minStok', isNaN(minStok) ? 0 : minStok);
            formData.append('konversi', konversiRaw);
            formData.append('pilihan_warna', pilihanWarna);
            formData.append('hapus_gambar', hapusGambar);
            if (editingProductId) {
                formData.append('id', editingProductId);
            }
            if (gambarInput && gambarInput.files && gambarInput.files[0]) {
                formData.append('gambar', gambarInput.files[0]);
            }

            const submitBtn = document.getElementById('product-submit-btn');
            const prevBtnText = submitBtn ? submitBtn.innerText : 'Simpan Material';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerText = 'Menyimpan...';
            }

            fetch(`api.php?action=${action}`, {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    products = res.state.products;
                    jurnal = res.state.jurnal;
                    systemLogs = res.state.logs;

                    closeProductModal();
                    e.target.reset();

                    renderStok();
                    renderKasir();
                    renderDashboard();
                    showDialogMessage("Sukses", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal menyimpan produk", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal menyimpan data material ke database.", "error");
                console.error(err);
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerText = prevBtnText;
                }
            });
        }

        // --- MANAJEMEN USER & KARYAWAN (KHUSUS OWNER & ADMIN) ---
        function renderUsers() {
            const tbody = document.getElementById('users-table-body');
            if (!tbody) return;
            tbody.innerHTML = '';

            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-8 text-rose-500 font-semibold text-xs">
                            Akses ditolak. Hanya Owner dan Admin yang dapat mengelola akun karyawan.
                        </td>
                    </tr>
                `;
                return;
            }

            if (!users || users.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-400 text-xs">
                            Belum ada data karyawan.
                        </td>
                    </tr>
                `;
                return;
            }

            users.forEach(u => {
                const roleBadge = u.role === 'owner'
                    ? 'bg-amber-100 text-amber-800 border-amber-200'
                    : (u.role === 'admin'
                        ? 'bg-slate-900 text-white border-slate-900'
                        : 'bg-emerald-100 text-emerald-800 border-emerald-200');
                const isSelf = currentUser && Number(currentUser.id) === Number(u.id);
                const deleteBtnHtml = isSelf
                    ? `<span class="text-[10px] text-slate-400 italic">Akun Aktif</span>`
                    : `<button onclick="deleteUser(${u.id})" class="text-xs font-bold text-rose-600 hover:underline ml-3">Hapus</button>`;

                tbody.innerHTML += `
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4 font-bold text-slate-900">${u.nama}</td>
                        <td class="p-4 font-mono text-xs text-slate-600">@${u.username}</td>
                        <td class="p-4 text-center">
                            <span class="px-2.5 py-1 text-[10px] rounded-full border font-bold uppercase ${roleBadge}">${u.role}</span>
                        </td>
                        <td class="p-4 text-xs text-slate-500 font-mono">${u.created_at || '-'}</td>
                        <td class="p-4 text-center">
                            <button onclick="editUser(${u.id})" class="text-xs font-bold text-amber-600 hover:underline">Edit</button>
                            ${deleteBtnHtml}
                        </td>
                    </tr>
                `;
            });
        }

        function openUserModal() {
            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                showDialogMessage("Akses Ditolak", "Hanya Owner dan Admin yang dapat menambahkan karyawan.", "error");
                return;
            }
            editingUserId = null;
            document.getElementById('user-form').reset();
            document.getElementById('user-modal-title').innerText = "Tambah Akun Karyawan";
            document.getElementById('user-submit-btn').innerText = "Simpan Karyawan";
            document.getElementById('user-password').required = true;
            document.getElementById('user-password-hint').innerText = "(Wajib diisi)";
            document.getElementById('user-modal').classList.remove('hidden');
        }

        function editUser(id) {
            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                showDialogMessage("Akses Ditolak", "Hanya Owner dan Admin yang dapat mengubah data karyawan.", "error");
                return;
            }
            const u = users.find(item => Number(item.id) === Number(id));
            if (!u) return;

            editingUserId = u.id;
            document.getElementById('user-modal-title').innerText = "Edit Akun Karyawan";
            document.getElementById('user-submit-btn').innerText = "Perbarui Karyawan";
            document.getElementById('user-nama').value = u.nama || '';
            document.getElementById('user-username').value = u.username || '';
            document.getElementById('user-password').value = '';
            document.getElementById('user-password').required = false;
            document.getElementById('user-password-hint').innerText = "(Kosongkan jika tidak ingin mengganti)";
            document.getElementById('user-role').value = u.role || 'kasir';
            document.getElementById('user-modal').classList.remove('hidden');
        }

        function closeUserModal() {
            editingUserId = null;
            document.getElementById('user-modal').classList.add('hidden');
        }

        function handleUserSubmit(e) {
            e.preventDefault();
            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                showDialogMessage("Akses Ditolak", "Hanya Owner dan Admin yang memiliki izin ini.", "error");
                return;
            }

            const payload = {
                nama: document.getElementById('user-nama').value.trim(),
                username: document.getElementById('user-username').value.trim(),
                password: document.getElementById('user-password').value,
                role: document.getElementById('user-role').value
            };

            const action = editingUserId ? 'update_user' : 'create_user';
            if (editingUserId) {
                payload.id = editingUserId;
            }

            fetch(`api.php?action=${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    users = res.state.users || [];
                    systemLogs = res.state.logs || [];
                    closeUserModal();
                    renderUsers();
                    showDialogMessage("Sukses", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal menyimpan data karyawan", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal menghubungi server.", "error");
                console.error(err);
            });
        }

        function deleteUser(id) {
            if (!currentUser || !['owner', 'admin'].includes(currentUser.role)) {
                showDialogMessage("Akses Ditolak", "Hanya Owner dan Admin yang dapat menghapus karyawan.", "error");
                return;
            }
            const u = users.find(item => Number(item.id) === Number(id));
            if (!u) return;

            if (!confirm(`Yakin ingin menghapus akun karyawan "${u.nama}" (@${u.username})?`)) {
                return;
            }

            fetch('api.php?action=delete_user', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    users = res.state.users || [];
                    systemLogs = res.state.logs || [];
                    renderUsers();
                    showDialogMessage("Sukses", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal menghapus karyawan", "error");
                }
            })
            .catch(err => {
                showDialogMessage("Error", "Gagal menghubungi server.", "error");
                console.error(err);
            });
        }

        // --- DIALOG MESSAGE HELPER ---
        function showDialogMessage(title, text, type) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `fixed bottom-5 right-5 z-50 p-4 rounded-2xl shadow-xl flex items-start gap-3 border animate-in slide-in-from-bottom-5 duration-200 ${
                type === 'error' ? 'bg-rose-50 border-rose-200 text-rose-900' :
                type === 'warning' ? 'bg-amber-50 border-amber-200 text-amber-900' :
                'bg-emerald-50 border-emerald-200 text-emerald-900'
            }`;
            
            const icon = type === 'error' ? 'x-circle' : type === 'warning' ? 'alert-triangle' : 'check-circle';
            const iconColor = type === 'error' ? 'text-rose-600' : type === 'warning' ? 'text-amber-600' : 'text-emerald-600';

            alertDiv.innerHTML = `
                <div class="p-1 bg-white rounded-lg shadow-sm ${iconColor}">
                    <i data-lucide="${icon}" class="w-5 h-5"></i>
                </div>
                <div>
                    <h5 class="font-extrabold text-sm">${title}</h5>
                    <p class="text-xs text-slate-600 mt-0.5">${text}</p>
                </div>
            `;
            document.body.appendChild(alertDiv);
            lucide.createIcons();

            setTimeout(() => {
                alertDiv.classList.add('animate-out', 'fade-out-0', 'slide-out-to-bottom-5');
                setTimeout(() => alertDiv.remove(), 250);
            }, 3500);
        }

        // =========================================================================
        // TAHAP 4 (TAHAP AKHIR): AI ASSISTANT / CHATBOT OPERASIONAL REAL-TIME
        // =========================================================================
        let chatbotInitializedUserId = null;
        let chatbotIsSending = false;

        function initChatbotForUser(user) {
            const widget = document.getElementById('chatbot-widget');
            if (!widget || !user) return;
            widget.classList.remove('hidden');

            const roleSub = document.getElementById('chatbot-role-subtitle');
            if (roleSub) {
                roleSub.innerText = `MySQL Real-Time • Role: ${user.role.toUpperCase()}`;
            }

            renderChatbotQuickPrompts(user.role);

            if (chatbotInitializedUserId !== user.id) {
                chatbotInitializedUserId = user.id;
                resetChatbotMessages(user);
            }
            lucide.createIcons();
        }

        function hideChatbotWidget() {
            const widget = document.getElementById('chatbot-widget');
            const popup = document.getElementById('chatbot-popup');
            if (widget) widget.classList.add('hidden');
            if (popup) popup.classList.add('hidden');
            chatbotInitializedUserId = null;
        }

        function renderChatbotQuickPrompts(role) {
            const container = document.getElementById('chatbot-quick-prompts');
            if (!container) return;

            const isOwnerOrAdmin = (role === 'owner' || role === 'admin');
            const prompts = isOwnerOrAdmin
                ? [
                    { label: '💰 Omzet & Shift', text: 'Ringkasan penjualan hari ini dan status shift kasir' },
                    { label: '⚠️ Stok Menipis', text: 'Material apa saja yang stoknya menipis?' },
                    { label: '🚚 Titip Material', text: 'Cek daftar transaksi titip material yang belum diambil' },
                    { label: '🎨 Simulasi Cat 50m²', text: 'Hitung kebutuhan cat tembok untuk luas 50 m2' },
                    { label: '🧱 Simulasi Semen 40m²', text: 'Estimasi kebutuhan semen plesteran untuk 40 m2' }
                ]
                : [
                    { label: '🕒 Shift Saya', text: 'Cek status shift kasir saya saat ini' },
                    { label: '⚠️ Stok Menipis', text: 'Material apa saja yang stoknya menipis?' },
                    { label: '🚚 Titip Material', text: 'Cek daftar transaksi titip material yang belum diambil' },
                    { label: '🎨 Simulasi Cat 50m²', text: 'Hitung kebutuhan cat tembok untuk luas 50 m2' },
                    { label: '🧱 Simulasi Semen 40m²', text: 'Estimasi kebutuhan semen plesteran untuk 40 m2' }
                ];

            container.innerHTML = prompts.map(p => {
                const safeText = p.text.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                return `<button type="button" onclick="sendChatbotMessage('${safeText}')" class="px-2.5 py-1 bg-slate-100 hover:bg-[#F59E0B] hover:text-[#111827] text-slate-700 border border-slate-200 hover:border-[#F59E0B] rounded-full text-[10px] font-bold transition-all whitespace-nowrap">${p.label}</button>`;
            }).join('');
        }

        function resetChatbotMessages(userObj = null) {
            const u = userObj || currentUser;
            const msgBox = document.getElementById('chatbot-messages');
            if (!msgBox) return;
            msgBox.innerHTML = '';

            const roleLabel = u ? u.role.toUpperCase() : 'USER';
            const namaLabel = u ? u.nama : 'Pengguna';
            const extraCap = (u && (u.role === 'owner' || u.role === 'admin'))
                ? '\n• Cek **omzet hari ini, HPP, & shift kasir aktif**'
                : '\n• Cek **status shift kasir Anda**';

            appendChatbotBubble(
                'bot',
                `👋 Halo **${namaLabel}** (*${roleLabel}*)!\nSaya **BuildTrust AI Assistant** yang terhubung langsung ke database toko.\n\nAnda dapat bertanya:\n• Cek **stok material** atau **stok menipis**\n• Cek **transaksi titip material** di gudang${extraCap}\n• **Simulasi kebutuhan** cat, semen, keramik, atau besi`,
                null,
                [],
                null
            );
        }

        function toggleChatbot() {
            const popup = document.getElementById('chatbot-popup');
            if (!popup) return;
            const willOpen = popup.classList.contains('hidden');
            popup.classList.toggle('hidden');
            if (willOpen) {
                const inputEl = document.getElementById('chatbot-input');
                if (inputEl) setTimeout(() => inputEl.focus(), 100);
                const msgBox = document.getElementById('chatbot-messages');
                if (msgBox) msgBox.scrollTop = msgBox.scrollHeight;
            }
            lucide.createIcons();
        }

        function formatChatbotMarkdown(rawText) {
            const escaped = String(rawText || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
            return escaped
                .replace(/\*\*(.+?)\*\*/g, '<strong class="font-extrabold text-[#111827]">$1</strong>')
                .replace(/`([^`]+)`/g, '<code class="px-1 py-0.5 bg-amber-100 text-[#111827] rounded font-mono text-[10px]">$1</code>')
                .replace(/\*(.+?)\*/g, '<em class="italic text-slate-600">$1</em>')
                .replace(/\n/g, '<br>');
        }

        function appendChatbotBubble(sender, text, timestamp = null, suggestions = [], actionHint = null) {
            const msgBox = document.getElementById('chatbot-messages');
            if (!msgBox) return;

            const timeStr = timestamp || new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            const wrapper = document.createElement('div');

            if (sender === 'user') {
                wrapper.className = 'flex justify-end';
                const safeUserText = String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\n/g, '<br>');
                wrapper.innerHTML = `
                    <div class="max-w-[85%] bg-[#111827] text-white px-3.5 py-2.5 rounded-2xl rounded-br-sm text-xs shadow-sm space-y-1">
                        <div class="leading-relaxed">${safeUserText}</div>
                        <div class="text-[9px] text-amber-400/80 text-right font-mono">${timeStr}</div>
                    </div>
                `;
            } else {
                wrapper.className = 'flex justify-start';
                const actionBtnHtml = actionHint
                    ? `<div class="pt-2">
                            <button type="button" onclick="handleChatbotAction('${actionHint.action}')" class="px-3 py-1.5 bg-[#111827] hover:bg-[#F59E0B] text-amber-400 hover:text-[#111827] rounded-lg text-[10px] font-extrabold transition-all flex items-center gap-1">
                                <span>⚡ ${actionHint.label}</span>
                            </button>
                       </div>`
                    : '';

                const suggHtml = (Array.isArray(suggestions) && suggestions.length > 0)
                    ? `<div class="flex flex-wrap gap-1.5 pt-2 border-t border-slate-100 mt-2">
                            ${suggestions.map(s => {
                                const safeS = String(s).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                                return `<button type="button" onclick="sendChatbotMessage('${safeS}')" class="px-2 py-0.5 bg-amber-50 hover:bg-[#F59E0B] text-[#111827] border border-amber-200 rounded-md text-[10px] font-bold transition-all">${s}</button>`;
                            }).join('')}
                       </div>`
                    : '';

                wrapper.innerHTML = `
                    <div class="max-w-[92%] bg-white border border-slate-200 border-l-4 border-l-[#F59E0B] px-3.5 py-2.5 rounded-2xl rounded-bl-sm text-xs text-slate-700 shadow-2xs space-y-1">
                        <div class="leading-relaxed">${formatChatbotMarkdown(text)}</div>
                        ${actionBtnHtml}
                        ${suggHtml}
                        <div class="text-[9px] text-slate-400 text-right font-mono">${timeStr}</div>
                    </div>
                `;
            }

            msgBox.appendChild(wrapper);
            msgBox.scrollTop = msgBox.scrollHeight;
        }

        function handleChatbotAction(actionName) {
            if (actionName === 'open_estimator') {
                toggleChatbot();
                if (currentUser && (currentUser.role === 'owner' || currentUser.role === 'kasir')) {
                    switchView('kasir');
                    setTimeout(() => openEstimatorModal(), 250);
                }
            } else if (actionName === 'goto_titipan') {
                toggleChatbot();
                switchView('titipan');
            } else if (actionName === 'goto_stok') {
                toggleChatbot();
                switchView('stok');
            }
        }

        function handleChatbotSubmit(e) {
            e.preventDefault();
            const inputEl = document.getElementById('chatbot-input');
            if (!inputEl) return;
            const msg = inputEl.value.trim();
            if (!msg) return;
            inputEl.value = '';
            sendChatbotMessage(msg);
        }

        function sendChatbotMessage(messageText) {
            const msg = String(messageText || '').trim();
            if (!msg || chatbotIsSending) return;

            const popup = document.getElementById('chatbot-popup');
            if (popup && popup.classList.contains('hidden')) {
                popup.classList.remove('hidden');
            }

            appendChatbotBubble('user', msg);
            chatbotIsSending = true;

            const msgBox = document.getElementById('chatbot-messages');
            const typingId = 'chatbot-typing-indicator';
            const typingEl = document.createElement('div');
            typingEl.id = typingId;
            typingEl.className = 'flex justify-start';
            typingEl.innerHTML = `
                <div class="bg-white border border-slate-200 px-3.5 py-2 rounded-2xl text-[11px] text-slate-500 flex items-center gap-2 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-[#F59E0B] animate-ping"></span>
                    <span>Memeriksa database BuildTrust POS...</span>
                </div>
            `;
            msgBox.appendChild(typingEl);
            msgBox.scrollTop = msgBox.scrollHeight;

            fetch('api.php?action=chatbot', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: msg })
            })
            .then(res => res.json())
            .then(res => {
                const tNode = document.getElementById(typingId);
                if (tNode) tNode.remove();
                chatbotIsSending = false;

                if (res.status === 'success') {
                    appendChatbotBubble('bot', res.reply, res.timestamp, res.suggestions || [], res.action_hint || null);
                } else {
                    appendChatbotBubble('bot', '⚠️ ' + (res.message || 'Gagal memproses pertanyaan.'));
                }
            })
            .catch(err => {
                const tNode = document.getElementById(typingId);
                if (tNode) tNode.remove();
                chatbotIsSending = false;
                appendChatbotBubble('bot', '⚠️ Gagal terhubung ke server database. Pastikan XAMPP Apache & MySQL aktif.');
                console.error(err);
            });
        }

        // =========================================================================
        // TAHAP 6: MANAJEMEN PESANAN ONLINE KONSUMEN (KASIR / ADMIN / OWNER)
        // =========================================================================
        function updateOnlineBadge() {
            const badge = document.getElementById('badge-online-count');
            if (!badge) return;
            const pendingCount = (onlineOrders || []).filter(o => o.status_pesanan === 'menunggu_konfirmasi').length;
            if (pendingCount > 0) {
                badge.innerText = pendingCount;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        function formatWaNumber(rawHp) {
            let digits = String(rawHp || '').replace(/[^0-9]/g, '');
            if (!digits) return '';
            if (digits.startsWith('0')) {
                digits = '62' + digits.substring(1);
            } else if (!digits.startsWith('62')) {
                digits = '62' + digits;
            }
            return digits;
        }

        function loadOnlineOrders(showToastMsg = false) {
            fetch('api.php?action=get_online_orders')
                .then(res => res.json())
                .then(res => {
                    if (res.status === 'success') {
                        onlineOrders = res.orders || [];
                        updateOnlineBadge();
                        renderOnlineOrders();
                        if (showToastMsg) {
                            showDialogMessage("Disegarkan", "Daftar pesanan online terbaru berhasil dimuat.", "sukses");
                        }
                    } else {
                        showDialogMessage("Gagal", res.message || "Gagal memuat pesanan online.", "error");
                    }
                })
                .catch(err => {
                    console.error(err);
                    showDialogMessage("Error", "Gagal mengambil pesanan online dari server.", "error");
                });
        }

        function renderOnlineOrders() {
            const container = document.getElementById('online-orders-container');
            if (!container) return;

            const all = onlineOrders || [];
            document.getElementById('kpi-online-pending').innerText = all.filter(o => o.status_pesanan === 'menunggu_konfirmasi').length;
            document.getElementById('kpi-online-proses').innerText = all.filter(o => o.status_pesanan === 'diproses').length;
            document.getElementById('kpi-online-siap').innerText = all.filter(o => ['siap_diambil', 'dikirim'].includes(o.status_pesanan)).length;
            document.getElementById('kpi-online-selesai').innerText = all.filter(o => o.status_pesanan === 'selesai').length;
            updateOnlineBadge();

            const searchQ = (document.getElementById('search-online-orders')?.value || '').toLowerCase();
            const statusFilter = document.getElementById('filter-status-online')?.value || 'all';

            const filtered = all.filter(o => {
                const matchStatus = statusFilter === 'all' || o.status_pesanan === statusFilter;
                const matchQ = !searchQ
                    || (o.nota_no || '').toLowerCase().includes(searchQ)
                    || (o.pelanggan || '').toLowerCase().includes(searchQ)
                    || (o.no_hp_pembeli || '').toLowerCase().includes(searchQ);
                return matchStatus && matchQ;
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12 bg-slate-50 border border-dashed border-slate-200 rounded-2xl text-slate-400 text-xs space-y-2">
                        <i data-lucide="globe" class="w-10 h-10 mx-auto text-slate-300"></i>
                        <p class="font-bold text-slate-600">Belum ada pesanan online pada filter ini.</p>
                        <p>Konsumen dapat memesan langsung melalui halaman <a href="store.php" target="_blank" class="text-amber-600 font-bold underline">store.php</a>.</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            const statusMeta = {
                menunggu_konfirmasi: { label: 'Menunggu Konfirmasi', cls: 'bg-rose-100 text-rose-700 border-rose-200' },
                diproses: { label: 'Sedang Diproses', cls: 'bg-amber-100 text-amber-800 border-amber-300' },
                siap_diambil: { label: 'Siap Diambil di Toko', cls: 'bg-sky-100 text-sky-800 border-sky-200' },
                dikirim: { label: 'Sedang Dikirim', cls: 'bg-indigo-100 text-indigo-800 border-indigo-200' },
                selesai: { label: 'Selesai & Terjurnal', cls: 'bg-emerald-100 text-emerald-700 border-emerald-200' },
                dibatalkan: { label: 'Dibatalkan', cls: 'bg-slate-200 text-slate-600 border-slate-300' }
            };

            container.innerHTML = '';
            filtered.forEach(o => {
                const st = statusMeta[o.status_pesanan] || statusMeta.menunggu_konfirmasi;
                const isKirim = o.metode_pengambilan === 'kirim_alamat';
                const modeBadge = isKirim
                    ? `<span class="px-2 py-0.5 text-[10px] rounded-full bg-slate-900 text-amber-400 font-bold">🚚 Kirim ke Alamat</span>`
                    : `<span class="px-2 py-0.5 text-[10px] rounded-full bg-slate-100 text-slate-700 border border-slate-200 font-bold">🏪 Ambil di Toko</span>`;

                const waDigits = formatWaNumber(o.no_hp_pembeli);
                const waText = encodeURIComponent(`Halo ${o.pelanggan}, kami dari Toko Bangunan BuildTrust mengonfirmasi pesanan online Anda *#${o.nota_no}* senilai *${formatRupiah(o.total)}*.`);
                const waBtn = waDigits
                    ? `<a href="https://wa.me/${waDigits}?text=${waText}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[11px] font-bold transition-all">
                            <i data-lucide="message-circle" class="w-3.5 h-3.5"></i> Chat WA (${o.no_hp_pembeli})
                       </a>`
                    : `<span class="text-slate-400 text-[11px]">No HP: -</span>`;

                const itemRows = (o.items || []).map(it => `
                    <tr class="border-t border-slate-100 text-xs">
                        <td class="py-1.5 pr-2 font-semibold text-slate-800">${it.nama}</td>
                        <td class="py-1.5 px-2 text-center font-bold text-slate-700">${formatQty(it.qty)} ${it.satuan}</td>
                        <td class="py-1.5 px-2 text-right text-slate-600">${formatRupiah(it.harga)}</td>
                        <td class="py-1.5 pl-2 text-right font-bold text-slate-900">${formatRupiah(Math.round(it.harga * it.qty))}</td>
                    </tr>
                `).join('');

                // Tombol transisi status real-time
                let actionControls = '';
                if (!['selesai', 'dibatalkan'].includes(o.status_pesanan)) {
                    const nextStepBtn = o.status_pesanan === 'menunggu_konfirmasi'
                        ? `<button onclick="updateOnlineOrderStatus(${o.id}, 'diproses')" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 rounded-xl text-xs font-extrabold transition-all">✓ Konfirmasi &amp; Proses</button>`
                        : (o.status_pesanan === 'diproses'
                            ? (isKirim
                                ? `<button onclick="updateOnlineOrderStatus(${o.id}, 'dikirim')" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all">🚚 Tandai Dikirim</button>`
                                : `<button onclick="updateOnlineOrderStatus(${o.id}, 'siap_diambil')" class="px-3.5 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition-all">📦 Tandai Siap Diambil</button>`)
                            : '');

                    actionControls = `
                        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                            ${nextStepBtn}
                            <button onclick="updateOnlineOrderStatus(${o.id}, 'selesai')" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all">✔ Selesai (Catat Jurnal)</button>
                            <select onchange="if(this.value){ updateOnlineOrderStatus(${o.id}, this.value); this.value=''; }" class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-amber-500">
                                <option value="">Ubah Status Lain...</option>
                                <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                                <option value="diproses">Diproses</option>
                                <option value="siap_diambil">Siap Diambil</option>
                                <option value="dikirim">Dikirim</option>
                                <option value="selesai">Selesai</option>
                                <option value="dibatalkan">Batalkan Pesanan</option>
                            </select>
                            <button onclick="openSuratJalanModal(${o.id})" class="px-3 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all">🖨 Surat Jalan</button>
                            <button onclick="updateOnlineOrderStatus(${o.id}, 'dibatalkan')" class="ml-auto px-3 py-2 border border-rose-200 text-rose-600 hover:bg-rose-50 rounded-xl text-xs font-bold transition-all">Batalkan</button>
                        </div>
                    `;
                } else {
                    actionControls = `
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                            <span class="text-slate-400 italic">${o.status_pesanan === 'selesai' ? 'Pesanan tuntas & otomatis tercatat di Jurnal Umum.' : 'Pesanan dibatalkan & stok telah dikembalikan.'}</span>
                            ${o.status_pesanan === 'selesai' ? `<button onclick="openSuratJalanModal(${o.id})" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-bold">🖨 Surat Jalan</button>` : ''}
                        </div>
                    `;
                }

                container.innerHTML += `
                    <div class="border ${o.status_pesanan === 'menunggu_konfirmasi' ? 'border-rose-300 bg-rose-50/20' : 'border-slate-200 bg-white'} rounded-2xl p-5 shadow-2xs space-y-3">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-mono font-extrabold text-sm text-slate-900">${o.nota_no}</span>
                                    <span class="px-2.5 py-0.5 text-[10px] rounded-full border font-extrabold uppercase ${st.cls}">${st.label}</span>
                                    ${modeBadge}
                                    <span class="text-[11px] text-slate-400">&bull; ${o.tanggal}</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-700 pt-0.5">
                                    <span>Pembeli: <strong class="text-slate-900">${o.pelanggan}</strong></span>
                                    ${waBtn}
                                    <span class="px-2 py-0.5 bg-amber-50 text-amber-800 border border-amber-200 rounded-md text-[10px] font-bold">${o.metode_pembayaran}</span>
                                    ${o.payment_status === 'paid'
                                        ? `<span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-md text-[10px] font-extrabold">✓ LUNAS QRIS</span>`
                                        : (o.payment_status === 'pending'
                                            ? `<span class="px-2 py-0.5 bg-indigo-100 text-indigo-800 border border-indigo-200 rounded-md text-[10px] font-extrabold">⏳ MENUNGGU QRIS</span>
                                               <button onclick="syncMidtransStatusInDashboard('${o.nota_no}')" class="px-2 py-0.5 bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 rounded-md text-[10px] font-bold">Cek QRIS</button>`
                                            : '')}
                                </div>
                                ${isKirim && o.alamat_pengiriman ? `<div class="text-xs text-slate-600"><strong class="text-slate-800">Alamat Kirim:</strong> ${o.alamat_pengiriman}</div>` : ''}
                                ${o.catatan_pembeli ? `<div class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-lg inline-block">Catatan: ${o.catatan_pembeli}</div>` : ''}
                            </div>
                            <div class="md:text-right shrink-0">
                                <div class="text-[10px] text-slate-400 font-semibold uppercase">Total (+PPN 11%)</div>
                                <div class="text-lg font-black text-amber-600">${formatRupiah(o.total)}</div>
                            </div>
                        </div>

                        <div class="overflow-x-auto bg-slate-50 rounded-xl p-3 border border-slate-100">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] uppercase text-slate-400 font-bold">
                                        <th class="pb-1">Material</th>
                                        <th class="pb-1 text-center">Qty</th>
                                        <th class="pb-1 text-right">Harga</th>
                                        <th class="pb-1 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>${itemRows}</tbody>
                            </table>
                        </div>

                        ${actionControls}
                    </div>
                `;
            });
            lucide.createIcons();
        }

        function updateOnlineOrderStatus(txId, newStatus) {
            if (newStatus === 'dibatalkan') {
                if (!confirm('Yakin ingin membatalkan pesanan online ini? Stok material yang direservasi akan otomatis dikembalikan ke gudang.')) {
                    return;
                }
            } else if (newStatus === 'selesai') {
                if (!confirm('Tandai pesanan ini SELESAI? Pembayaran akan dianggap lunas dan Jurnal Penjualan & HPP akan otomatis tercatat.')) {
                    return;
                }
            }

            fetch('api.php?action=update_order_status', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    transaction_id: txId,
                    status_pesanan: newStatus
                })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    onlineOrders = res.orders || [];
                    if (res.state) {
                        products = res.state.products;
                        jurnal = res.state.jurnal;
                        systemLogs = res.state.logs;
                        transactions = res.state.transactions || [];
                        updateTitipanBadge();
                    }
                    updateOnlineBadge();
                    renderOnlineOrders();
                    updateFinancialKPIs();
                    showDialogMessage("Status Diperbarui", res.message, "sukses");
                } else {
                    showDialogMessage("Gagal", res.message || "Gagal memperbarui status pesanan.", "error");
                }
            })
            .catch(err => {
                console.error(err);
                showDialogMessage("Error", "Gagal menghubungi server.", "error");
            });
        }

        // --- TAHAP 7: SINKRONISASI STATUS PEMBAYARAN QRIS MIDTRANS SANDBOX ---
        function syncMidtransStatusInDashboard(orderId, notaDataToShow = null) {
            fetch('api.php?action=check_midtrans_status&order_id=' + encodeURIComponent(orderId))
                .then(res => res.json())
                .then(res => {
                    if (res.status === 'success') {
                        if (res.state) {
                            products = res.state.products;
                            jurnal = res.state.jurnal;
                            systemLogs = res.state.logs;
                            transactions = res.state.transactions || [];
                            onlineOrders = res.state.online_orders || [];
                            activeShift = res.state.active_shift || null;
                            shifts = res.state.shifts || [];
                            updateTitipanBadge();
                            updateOnlineBadge();
                        }
                        renderRiwayat();
                        renderOnlineOrders();
                        renderJurnal();
                        renderBukuBesar();
                        updateFinancialKPIs();

                        if (notaDataToShow) {
                            notaDataToShow.payment_status = res.payment_status;
                            if (res.payment_status === 'paid') {
                                notaDataToShow.bayar = notaDataToShow.total;
                            }
                            populateNotaModal(notaDataToShow, false);
                        }

                        showDialogMessage(
                            res.payment_status === 'paid' ? "Pembayaran QRIS Lunas" : "Status QRIS Midtrans",
                            res.message,
                            res.payment_status === 'paid' ? "sukses" : "warning"
                        );
                    } else {
                        showDialogMessage("Gagal", res.message || "Gagal mengecek status Midtrans.", "error");
                    }
                })
                .catch(err => {
                    console.error(err);
                    showDialogMessage("Error", "Gagal menghubungi API status Midtrans.", "error");
                });
        }
    </script>

    <div id="supplier-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6">

        <div class="flex justify-between items-center mb-5">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Tambah Supplier</h2>
                <p class="text-sm text-slate-500">Masukkan data supplier baru.</p>
            </div>

            <button onclick="closeSupplierModal()"
                    class="text-slate-400 hover:text-slate-700 text-xl">
                ✕
            </button>
        </div>

        <div class="space-y-4">

            <div>
                <label class="block text-sm font-semibold mb-1">Kode Supplier</label>
                <input type="text" id="supplier-kode"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5"
                       placeholder="Contoh: SUP004">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Nama Supplier</label>
                <input type="text" id="supplier-nama"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5"
                       placeholder="Nama supplier">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Telepon</label>
                <input type="text" id="supplier-telepon"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5"
                       placeholder="08xxxxxxxxxx">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" id="supplier-email"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5"
                       placeholder="supplier@email.com">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Alamat</label>
                <textarea id="supplier-alamat"
                          class="w-full border border-slate-300 rounded-xl px-4 py-2.5"
                          rows="3"
                          placeholder="Alamat supplier"></textarea>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-6">
            <button onclick="closeSupplierModal()"
                    class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700">
                Batal
            </button>

            <button onclick="saveSupplier()"
                    class="px-5 py-2.5 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
                Simpan Supplier
            </button>
        </div>

    </div>
</div>

<!-- FLOATING AI ASSISTANT / CHATBOT OPERASIONAL (TAHAP 4) -->
<div id="chatbot-widget" class="hidden no-print">
    <!-- Popup Jendela Chat -->
    <div id="chatbot-popup" class="hidden fixed bottom-24 right-5 z-40 w-[360px] sm:w-[410px] max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col animate-in fade-in slide-in-from-bottom-4 duration-200">
        <!-- Header Navy + Accent Gold -->
        <div class="bg-[#08172b] text-white p-4 flex items-center justify-between border-b-2 border-[#d99b26]">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#d99b26] text-[#08172b] flex items-center justify-center font-black shadow-md shadow-[#d99b26]/20">
                    <i data-lucide="bot" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm tracking-tight flex items-center gap-1.5">
                        <span>BuildTrust AI Assistant</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    </h4>
                    <p id="chatbot-role-subtitle" class="text-[10px] text-[#eab338] font-semibold">MySQL Real-Time • Role</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button type="button" onclick="resetChatbotMessages()" title="Bersihkan Percakapan" class="p-1.5 text-slate-400 hover:text-[#eab338] rounded-lg hover:bg-white/10 transition-colors">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </button>
                <button type="button" onclick="toggleChatbot()" title="Tutup Asisten" class="p-1.5 text-slate-400 hover:text-white rounded-lg hover:bg-white/10 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- Bar Pertanyaan Cepat (Quick Prompts) -->
        <div class="px-3.5 py-2.5 bg-white border-b border-slate-200 space-y-1.5">
            <div class="text-[9px] uppercase tracking-wider font-extrabold text-slate-400">Pertanyaan Cepat</div>
            <div id="chatbot-quick-prompts" class="flex gap-1.5 overflow-x-auto pb-1">
                <!-- Rendered dynamically per role -->
            </div>
        </div>

        <!-- Area Percakapan -->
        <div id="chatbot-messages" class="h-[330px] overflow-y-auto p-3.5 space-y-3 bg-slate-50">
            <!-- Dynamic chat bubbles -->
        </div>

        <!-- Kolom Ketik Pesan Bebas -->
        <form onsubmit="handleChatbotSubmit(event)" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
            <input type="text"
                id="chatbot-input"
                autocomplete="off"
                placeholder="Tanya stok, omzet, titipan, atau simulasi..."
                class="flex-1 bg-slate-50 border border-slate-200 focus:border-[#F59E0B] focus:bg-white rounded-xl px-3.5 py-2 text-xs text-slate-800 focus:outline-none transition-all">
            <button type="submit" id="chatbot-send-btn" class="px-3.5 py-2 bg-[#d99b26] hover:bg-[#eab338] text-[#08172b] rounded-xl font-extrabold text-xs flex items-center gap-1 shadow-sm transition-all shrink-0">
                <i data-lucide="send" class="w-3.5 h-3.5"></i>
                <span>Kirim</span>
            </button>
        </form>
    </div>

    <!-- Tombol Widget Melayang (Floating Chat Button) -->
    <button type="button"
        id="chatbot-fab"
        onclick="toggleChatbot()"
        title="Buka BuildTrust AI Assistant"
        class="fixed bottom-6 right-5 z-40 bg-[#08172b] hover:bg-[#d99b26] text-white hover:text-[#08172b] border-2 border-[#eab338] rounded-full px-4 py-3 shadow-2xl shadow-slate-900/40 flex items-center gap-2 font-extrabold text-xs transition-all duration-200 active:scale-95 group">
        <span class="relative flex items-center justify-center">
            <i data-lucide="sparkles" class="w-5 h-5 text-[#eab338] group-hover:text-[#08172b] transition-colors"></i>
            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-[#08172b]"></span>
        </span>
        <span class="hidden sm:inline">AI Asisten</span>
    </button>
</div>

<?php
    $bt_chat_role = 'admin';
    $bt_chat_name = 'Admin Toko';
    include 'chat_widget.php';
?>
<style>
    /* Posisi tombol Live Chat CS tepat di atas tombol AI Asisten agar tidak bertumpuk */
    #bt-chat-fab {
        position: fixed !important;
        bottom: 84px !important;
        right: 20px !important;
        z-index: 9999 !important;
        background: #08172b !important;
        border: 1.5px solid #eab338 !important;
    }
    #bt-chat-fab:hover {
        background: #0f294a !important;
    }
    #bt-chat-box {
        position: fixed !important;
        bottom: 140px !important;
        right: 20px !important;
        z-index: 10000 !important;
    }
    @media print {
        #bt-chat-fab, #bt-chat-box { display: none !important; }
    }
</style>
</body>
</html>