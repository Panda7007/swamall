
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

   


<div class="container-fluid py-3">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Penjualan</h4>
            <p class="text-muted small mb-0">
                Pantau pendapatan dan performa penjualan toko.
            </p>
        </div>

        <button class="btn btn-danger">
            <i class="bi bi-download me-2"></i>Export Laporan
        </button>
    </div>

    <!-- FILTER PERIODE -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Periode</label>
                    <select class="form-select" id="periodePenjualan">
                        <option value="harian">Hari Ini</option>
                        <option value="mingguan" selected>7 Hari Terakhir</option>
                        <option value="bulanan">Bulan Ini</option>
                        <option value="tahunan">Tahun Ini</option>
                        <option value="custom">Periode Khusus</option>
                    </select>
                </div>

                <div class="col-md-3 custom-date d-none">
                    <label class="form-label small fw-semibold">Tanggal Mulai</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-3 custom-date d-none">
                    <label class="form-label small fw-semibold">Tanggal Akhir</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-3">
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-funnel me-2"></i>Tampilkan Laporan
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- SUMMARY -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Total Pendapatan</small>
                            <h3 class="fw-bold mt-2 mb-0 fs-4">Rp8,5 Jt</h3>
                        </div>
                        <div class="rounded-3 bg-danger-subtle text-danger p-3">
                            <i class="bi bi-currency-dollar fs-4"></i>
                        </div>
                    </div>
                    <small class="text-success">
                        <i class="bi bi-arrow-up"></i> 12,5% dibanding periode sebelumnya
                    </small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Total Transaksi</small>
                            <h3 class="fw-bold mt-2 mb-0">125</h3>
                        </div>
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                    <small class="text-success">
                        <i class="bi bi-arrow-up"></i> 8,2% dibanding periode sebelumnya
                    </small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Rata-rata Transaksi</small>
                            <h3 class="fw-bold mt-2 mb-0 fs-4">Rp68.000</h3>
                        </div>
                        <div class="rounded-3 bg-warning-subtle text-warning p-3">
                            <i class="bi bi-cart-check fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Pendapatan per transaksi</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Produk Terjual</small>
                            <h3 class="fw-bold mt-2 mb-0">486</h3>
                        </div>
                        <div class="rounded-3 bg-success-subtle text-success p-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Total unit produk terjual</small>
                </div>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <div class="row g-3 mb-4">

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                        <div>
                            <h6 class="fw-bold mb-1">Grafik Pendapatan</h6>
                            <small class="text-muted">Performa penjualan berdasarkan hari</small>
                        </div>
                        <span class="badge bg-danger-subtle text-danger">
                            7 Hari Terakhir
                        </span>
                    </div>

                    <canvas id="chartPenjualan" height="115"></canvas>

                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-1">Komposisi Penjualan</h6>
                    <small class="text-muted">Berdasarkan kategori produk</small>

                    <div style="height:220px" class="mt-3">
                        <canvas id="chartKategori"></canvas>
                    </div>

                    <div class="small mt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-circle-fill text-danger me-2"></i>Beras</span>
                            <strong>35%</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-circle-fill text-warning me-2"></i>Minyak Goreng</span>
                            <strong>25%</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-circle-fill text-primary me-2"></i>Gula & Tepung</span>
                            <strong>20%</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-circle-fill text-success me-2"></i>Lainnya</span>
                            <strong>20%</strong>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- PRODUK TERLARIS -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">

        <div class="card-header bg-white border-0 pt-4 px-4">
            <h6 class="fw-bold mb-1">Produk Terlaris</h6>
            <small class="text-muted">Produk dengan jumlah penjualan tertinggi</small>
        </div>

        <div class="card-body px-4">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Terjual</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td class="fw-semibold">Beras Premium 5 Kg</td>
                            <td>Beras</td>
                            <td>85 Pcs</td>
                            <td class="fw-semibold">Rp6.375.000</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Minyak Goreng 1 L</td>
                            <td>Minyak Goreng</td>
                            <td>72 Pcs</td>
                            <td class="fw-semibold">Rp1.440.000</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Gula Pasir 1 Kg</td>
                            <td>Gula & Tepung</td>
                            <td>65 Pcs</td>
                            <td class="fw-semibold">Rp975.000</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Tepung Terigu 1 Kg</td>
                            <td>Gula & Tepung</td>
                            <td>48 Pcs</td>
                            <td class="fw-semibold">Rp624.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- DETAIL PENJUALAN -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-0 pt-4 px-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-1">Detail Penjualan</h6>
                    <small class="text-muted">Daftar transaksi yang berhasil diselesaikan</small>
                </div>
                <button class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-download me-1"></i>Export Excel
                </button>
            </div>
        </div>

        <div class="card-body px-4">

            <div class="row g-2 mb-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-start-0"
                               placeholder="Cari kode transaksi atau pelanggan...">
                    </div>
                </div>

                <div class="col-md-3">
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-light w-100">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Item</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td class="fw-bold text-danger">TRX-00125</td>
                            <td>Andi Saputra</td>
                            <td>08 Des 2026 09:30</td>
                            <td>5 Produk</td>
                            <td class="fw-semibold">Rp250.000</td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill">Lunas</span></td>
                        </tr>

                        <tr>
                            <td class="fw-bold text-danger">TRX-00124</td>
                            <td>Budi Santoso</td>
                            <td>08 Des 2026 09:15</td>
                            <td>3 Produk</td>
                            <td class="fw-semibold">Rp175.000</td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill">Lunas</span></td>
                        </tr>

                        <tr>
                            <td class="fw-bold text-danger">TRX-00123</td>
                            <td>Siti Aminah</td>
                            <td>08 Des 2026 08:45</td>
                            <td>7 Produk</td>
                            <td class="fw-semibold">Rp320.000</td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill">Lunas</span></td>
                        </tr>

                        <tr>
                            <td class="fw-bold text-danger">TRX-00122</td>
                            <td>Dewi Lestari</td>
                            <td>07 Des 2026 16:20</td>
                            <td>2 Produk</td>
                            <td class="fw-semibold">Rp95.000</td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill">Lunas</span></td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">Menampilkan 1–4 dari 125 transaksi</small>

                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>

        </div>
    </div>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Filter tanggal khusus
    document.getElementById('periodePenjualan').addEventListener('change', function () {
        document.querySelectorAll('.custom-date').forEach(el => {
            el.classList.toggle('d-none', this.value !== 'custom');
        });
    });

    // Grafik pendapatan
    new Chart(document.getElementById('chartPenjualan'), {
        type: 'line',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            datasets: [{
                label: 'Pendapatan',
                data: [850000, 1200000, 950000, 1600000, 1300000, 1800000, 850000],
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239,68,68,0.10)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: context => 'Rp' + context.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp' + (value / 1000000).toFixed(1) + ' jt'
                    }
                }
            }
        }
    });

    // Grafik kategori
    new Chart(document.getElementById('chartKategori'), {
        type: 'doughnut',
        data: {
            labels: ['Beras', 'Minyak Goreng', 'Gula & Tepung', 'Lainnya'],
            datasets: [{
                data: [35, 25, 20, 20],
                backgroundColor: ['#ef4444', '#f59e0b', '#3b82f6', '#22c55e'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>



    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>
   @endsection