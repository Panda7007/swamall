
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Quick Order</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #ef4444;
            --primary-dark: #dc2626;
            --accent: #f97316;
            --sidebar: #1f2937;
            --background: #f8fafc;
            --text: #1e293b;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar);
            color: white;
            padding: 24px 16px;
            z-index: 1000;
            transition: .3s;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .brand span {
            color: #fb923c;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 15px;
            margin-bottom: 6px;
            border-radius: 9px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
        }

        .sidebar-label {
            color: #64748b;
            font-size: 11px;
            font-weight: bold;
            margin: 25px 12px 10px;
            text-transform: uppercase;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px 22px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            border: 1px solid #f1f5f9;
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 700;
            margin-top: 15px;
        }

        .panel {
            background: white;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid #f1f5f9;
            height: 100%;
        }

        .table thead th {
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            background: #f8fafc;
            padding: 14px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 14px;
            vertical-align: middle;
            font-size: 13px;
        }

        .badge-status {
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-new {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-process {
            background: #ffedd5;
            color: #c2410c;
        }

        .status-done {
            background: #dcfce7;
            color: #15803d;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 15px;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: white;
        }

        .menu-toggle {
            display: none;
            border: none;
            background: transparent;
            font-size: 24px;
        }

        @media(max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <i class="bi bi-shop-window text-warning"></i>
        Quick<span>Order</span>
    </div>

    <div class="sidebar-label">Menu Utama</div>

    <nav class="nav flex-column">
        <a href="#" class="nav-link active">
            <i class="bi bi-grid"></i> Dashboard
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-receipt"></i> Pesanan
            <span class="badge bg-danger ms-auto">5</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-box-seam"></i> Produk
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-tags"></i> Kategori
        </a>

        <div class="sidebar-label">Laporan</div>

        <a href="#" class="nav-link">
            <i class="bi bi-bar-chart"></i> Penjualan
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-file-earmark-text"></i> Riwayat Transaksi
        </a>

        <div class="sidebar-label">Pengaturan</div>

        <a href="#" class="nav-link">
            <i class="bi bi-gear"></i> Pengaturan
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h5 class="fw-bold mb-0">Dashboard</h5>
                <small class="text-muted">Selamat datang di panel admin</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light position-relative">
                <i class="bi bi-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
            </button>

            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center"
                     style="width:38px;height:38px;">
                    <i class="bi bi-person"></i>
                </div>
                <div class="d-none d-md-block">
                    <div class="fw-semibold small">Administrator</div>
                    <small class="text-muted">Admin</small>
                </div>
            </div>
        </div>
    </div>

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Ringkasan Dashboard</h4>
            <p class="text-muted small mb-0">Pantau aktivitas dan penjualan toko Anda.</p>
        </div>

        <button class="btn btn-primary-custom">
            <i class="bi bi-download me-2"></i>Export Laporan
        </button>
    </div>

    <!-- STATISTICS -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <span class="text-success small">
                        <i class="bi bi-arrow-up"></i> 12%
                    </span>
                </div>
                <div class="stat-value">Rp8,5 Jt</div>
                <small class="text-muted">Total Penjualan</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <span class="text-success small">
                        <i class="bi bi-arrow-up"></i> 8%
                    </span>
                </div>
                <div class="stat-value">125</div>
                <small class="text-muted">Total Pesanan</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <span class="badge bg-info-subtle text-info">Aktif</span>
                </div>
                <div class="stat-value">12</div>
                <small class="text-muted">Pesanan Diproses</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <span class="text-success small">Tersedia</span>
                </div>
                <div class="stat-value">48</div>
                <small class="text-muted">Total Produk</small>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <div class="row g-3 mb-4">

        <div class="col-lg-8">
            <div class="panel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h6 class="fw-bold mb-1">Grafik Penjualan</h6>
                        <small class="text-muted">Statistik penjualan mingguan</small>
                    </div>
                    <select class="form-select form-select-sm" style="width:120px;">
                        <option>Mingguan</option>
                        <option>Bulanan</option>
                        <option>Tahunan</option>
                    </select>
                </div>
                <canvas id="salesChart" height="110"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel">
                <h6 class="fw-bold mb-1">Status Pesanan</h6>
                <small class="text-muted">Ringkasan pesanan saat ini</small>

                <div style="height:220px" class="d-flex justify-content-center mt-3">
                    <canvas id="orderChart"></canvas>
                </div>

                <div class="d-flex justify-content-between small mt-3">
                    <span><i class="bi bi-circle-fill text-primary me-2"></i>Pesanan Baru</span>
                    <strong>15</strong>
                </div>
                <div class="d-flex justify-content-between small mt-2">
                    <span><i class="bi bi-circle-fill text-warning me-2"></i>Diproses</span>
                    <strong>12</strong>
                </div>
                <div class="d-flex justify-content-between small mt-2">
                    <span><i class="bi bi-circle-fill text-success me-2"></i>Selesai</span>
                    <strong>98</strong>
                </div>
            </div>
        </div>

    </div>

    <!-- RECENT ORDERS -->
    <div class="panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h6 class="fw-bold mb-1">Pesanan Terbaru</h6>
                <small class="text-muted">Daftar transaksi pelanggan terbaru</small>
            </div>
            <a href="#" class="btn btn-outline-danger btn-sm">Lihat Semua</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold text-danger">ORD-00125</td>
                        <td>
                            <div class="fw-semibold">Andi Saputra</div>
                            <small class="text-muted">081234567890</small>
                        </td>
                        <td>08 Des 2026</td>
                        <td class="fw-semibold">Rp250.000</td>
                        <td><span class="badge-status status-new">Pesanan Baru</span></td>
                        <td>
                            <button class="btn btn-light btn-sm">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="fw-bold text-danger">ORD-00124</td>
                        <td>
                            <div class="fw-semibold">Budi Santoso</div>
                            <small class="text-muted">081298765432</small>
                        </td>
                        <td>08 Des 2026</td>
                        <td class="fw-semibold">Rp175.000</td>
                        <td><span class="badge-status status-process">Diproses</span></td>
                        <td>
                            <button class="btn btn-light btn-sm">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="fw-bold text-danger">ORD-00123</td>
                        <td>
                            <div class="fw-semibold">Siti Aminah</div>
                            <small class="text-muted">082112345678</small>
                        </td>
                        <td>08 Des 2026</td>
                        <td class="fw-semibold">Rp320.000</td>
                        <td><span class="badge-status status-done">Selesai</span></td>
                        <td>
                            <button class="btn btn-light btn-sm">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="fw-bold text-danger">ORD-00122</td>
                        <td>
                            <div class="fw-semibold">Dewi Lestari</div>
                            <small class="text-muted">085678901234</small>
                        </td>
                        <td>07 Des 2026</td>
                        <td class="fw-semibold">Rp95.000</td>
                        <td><span class="badge-status status-done">Selesai</span></td>
                        <td>
                            <button class="btn btn-light btn-sm">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }

    // Grafik Penjualan
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            datasets: [{
                label: 'Penjualan',
                data: [850000, 1200000, 950000, 1600000, 1300000, 1800000, 850000],
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239,68,68,0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp' + (value / 1000000).toFixed(1) + 'jt'
                    }
                }
            }
        }
    });

    // Grafik Status Pesanan
    new Chart(document.getElementById('orderChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pesanan Baru', 'Diproses', 'Selesai'],
            datasets: [{
                data: [15, 12, 98],
                backgroundColor: ['#3b82f6', '#f59e0b', '#22c55e'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>

</body>
</html>
