
   @extends('admin.master')
   @section('main-panel')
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
   @endsection