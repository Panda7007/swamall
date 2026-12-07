
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

   
<div class="container-fluid py-3">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Pesanan</h4>
            <p class="text-muted small mb-0">
                Kelola pesanan pelanggan dan proses pemenuhan barang.
            </p>
        </div>

        <button class="btn btn-outline-danger">
            <i class="bi bi-download me-2"></i>Export Data
        </button>
    </div>

    <!-- SUMMARY -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Pesanan Baru</small>
                            <h3 class="fw-bold mt-2 mb-0">15</h3>
                        </div>
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi bi-bag-plus fs-4"></i>
                        </div>
                    </div>
                    <small class="text-primary">Menunggu konfirmasi</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Diproses</small>
                            <h3 class="fw-bold mt-2 mb-0">12</h3>
                        </div>
                        <div class="rounded-3 bg-warning-subtle text-warning p-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </div>
                    <small class="text-warning">Sedang disiapkan</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Selesai</small>
                            <h3 class="fw-bold mt-2 mb-0">98</h3>
                        </div>
                        <div class="rounded-3 bg-success-subtle text-success p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                    <small class="text-success">Pesanan terpenuhi</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Total Pesanan</small>
                            <h3 class="fw-bold mt-2 mb-0">125</h3>
                        </div>
                        <div class="rounded-3 bg-danger-subtle text-danger p-3">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Seluruh transaksi</small>
                </div>
            </div>
        </div>

    </div>

    <!-- ORDER TABLE -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-0 pt-4 px-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Pesanan</h5>
                    <small class="text-muted">Informasi pesanan pelanggan</small>
                </div>

                <span class="badge bg-danger-subtle text-danger px-3 py-2">
                    125 Pesanan
                </span>
            </div>
        </div>

        <div class="card-body px-4">

            <!-- FILTER -->
            <div class="row g-2 mb-3">

                <div class="col-lg-4 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-start-0"
                               placeholder="Cari kode atau nama pelanggan...">
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <select class="form-select">
                        <option value="">Semua Status</option>
                        <option>Pesanan Baru</option>
                        <option>Diproses</option>
                        <option>Selesai</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <input type="date" class="form-control">
                </div>

                <div class="col-lg-2 col-md-6">
                    <button class="btn btn-outline-secondary w-100">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                </div>

                <div class="col-lg-2 col-md-6">
                    <button class="btn btn-light w-100">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </button>
                </div>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Jumlah Item</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>
                                <span class="fw-bold text-danger">ORD-00125</span>
                            </td>
                            <td>
                                <div class="fw-semibold">Andi Saputra</div>
                                <small class="text-muted">081234567890</small>
                            </td>
                            <td>08 Des 2026<br>
                                <small class="text-muted">09:30 WIB</small>
                            </td>
                            <td>5 Produk</td>
                            <td class="fw-semibold">Rp250.000</td>
                            <td>
                                <span class="badge rounded-pill bg-primary-subtle text-primary">
                                    Pesanan Baru
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailPesanan">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <span class="fw-bold text-danger">ORD-00124</span>
                            </td>
                            <td>
                                <div class="fw-semibold">Budi Santoso</div>
                                <small class="text-muted">081298765432</small>
                            </td>
                            <td>08 Des 2026<br>
                                <small class="text-muted">09:15 WIB</small>
                            </td>
                            <td>3 Produk</td>
                            <td class="fw-semibold">Rp175.000</td>
                            <td>
                                <span class="badge rounded-pill bg-warning-subtle text-warning">
                                    Diproses
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailPesanan">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <span class="fw-bold text-danger">ORD-00123</span>
                            </td>
                            <td>
                                <div class="fw-semibold">Siti Aminah</div>
                                <small class="text-muted">082112345678</small>
                            </td>
                            <td>08 Des 2026<br>
                                <small class="text-muted">08:45 WIB</small>
                            </td>
                            <td>7 Produk</td>
                            <td class="fw-semibold">Rp320.000</td>
                            <td>
                                <span class="badge rounded-pill bg-success-subtle text-success">
                                    Selesai
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailPesanan">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <span class="fw-bold text-danger">ORD-00122</span>
                            </td>
                            <td>
                                <div class="fw-semibold">Dewi Lestari</div>
                                <small class="text-muted">085678901234</small>
                            </td>
                            <td>07 Des 2026<br>
                                <small class="text-muted">16:20 WIB</small>
                            </td>
                            <td>2 Produk</td>
                            <td class="fw-semibold">Rp95.000</td>
                            <td>
                                <span class="badge rounded-pill bg-success-subtle text-success">
                                    Selesai
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailPesanan">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">Menampilkan 1–4 dari 125 pesanan</small>

                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Previous</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link bg-danger border-danger" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>

        </div>
    </div>

</div>

<!-- MODAL DETAIL PESANAN -->
<div class="modal fade" id="detailPesanan" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">Detail Pesanan</h5>
                    <small class="text-danger fw-semibold">ORD-00125</small>
                </div>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <small class="text-muted">Nama Pelanggan</small>
                        <div class="fw-semibold">Andi Saputra</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Nomor Telepon</small>
                        <div class="fw-semibold">081234567890</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Kode Pengambilan</small>
                        <div class="fw-bold text-danger fs-5">QT-82519</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tanggal Pesanan</small>
                        <div class="fw-semibold">08 Desember 2026</div>
                    </div>
                </div>

                <h6 class="fw-bold mb-3">Produk Pesanan</h6>

                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Beras Premium 5 Kg</td>
                                <td>Rp75.000</td>
                                <td>2</td>
                                <td class="text-end">Rp150.000</td>
                            </tr>
                            <tr>
                                <td>Minyak Goreng 1 L</td>
                                <td>Rp20.000</td>
                                <td>2</td>
                                <td class="text-end">Rp40.000</td>
                            </tr>
                            <tr>
                                <td>Gula Pasir 1 Kg</td>
                                <td>Rp15.000</td>
                                <td>4</td>
                                <td class="text-end">Rp60.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between border-top pt-3">
                    <span class="fw-bold">Total Pembayaran</span>
                    <span class="fw-bold text-danger fs-5">Rp250.000</span>
                </div>

                <hr>

                <label class="form-label fw-semibold">Status Pesanan</label>
                <select class="form-select">
                    <option selected>Pesanan Baru</option>
                    <option>Diproses</option>
                    <option>Selesai</option>
                </select>

                <small class="text-muted d-block mt-2">
                    Ubah status sesuai perkembangan pesanan pelanggan.
                </small>

            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">
                    Tutup
                </button>
                <button class="btn btn-danger">
                    <i class="bi bi-save me-1"></i>Simpan Status
                </button>
            </div>

        </div>
    </div>
</div>


    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>
   @endsection