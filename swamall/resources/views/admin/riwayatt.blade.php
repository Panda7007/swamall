
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

   
<div class="container-fluid py-3">

    <!-- HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Transaksi</h4>
            <p class="text-muted mb-0">Kelola dan lihat seluruh catatan transaksi pelanggan.</p>
        </div>
        <button class="btn btn-outline-danger">
            <i class="bi bi-download me-2"></i>Export Transaksi
        </button>
    </div>

    <!-- SUMMARY -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Transaksi</p>
                            <h4 class="fw-bold mb-0">1.284</h4>
                        </div>
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                    <small class="text-success">Seluruh transaksi tercatat</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Transaksi Lunas</p>
                            <h4 class="fw-bold mb-0">1.250</h4>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Pembayaran berhasil</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Menunggu Pembayaran</p>
                            <h4 class="fw-bold mb-0">24</h4>
                        </div>
                        <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Belum diselesaikan</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Pembayaran</p>
                            <h4 class="fw-bold mb-0">Rp18,5 Jt</h4>
                        </div>
                        <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Akumulasi transaksi</small>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                <div class="col-12 col-lg-4">
                    <label class="form-label small fw-semibold">Cari Transaksi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control"
                            placeholder="Kode transaksi, pesanan, nama pelanggan...">
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <label class="form-label small fw-semibold">Dari Tanggal</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-6 col-lg-2">
                    <label class="form-label small fw-semibold">Sampai Tanggal</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-6 col-lg-2">
                    <label class="form-label small fw-semibold">Metode Pembayaran</label>
                    <select class="form-select">
                        <option value="">Semua Metode</option>
                        <option>Tunai</option>
                        <option>QRIS</option>
                        <option>Transfer</option>
                    </select>
                </div>

                <div class="col-6 col-lg-2">
                    <label class="form-label small fw-semibold">Status</label>
                    <select class="form-select">
                        <option value="">Semua Status</option>
                        <option>Lunas</option>
                        <option>Menunggu</option>
                        <option>Dibatalkan</option>
                    </select>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2">
                    <button class="btn btn-light border">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                    <button class="btn btn-danger">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- TRANSACTION TABLE -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold mb-1">Daftar Transaksi</h6>
                    <small class="text-muted">Catatan seluruh pembayaran pelanggan.</small>
                </div>
                <span class="badge bg-light text-dark border">1.284 Transaksi</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode Transaksi</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="ps-3">
                            <span class="fw-semibold text-danger">TRX-001284</span>
                        </td>
                        <td>ORD-001284</td>
                        <td>
                            <div class="fw-semibold">Andi Saputra</div>
                            <small class="text-muted">081234567890</small>
                        </td>
                        <td>
                            08 Des 2026
                            <small class="d-block text-muted">10:25 WIB</small>
                        </td>
                        <td><i class="bi bi-cash me-1"></i> Tunai</td>
                        <td class="fw-semibold">Rp125.000</td>
                        <td><span class="badge bg-success bg-opacity-10 text-success">Lunas</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light border"
                                data-bs-toggle="modal" data-bs-target="#detailTransaksi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="ps-3">
                            <span class="fw-semibold text-danger">TRX-001283</span>
                        </td>
                        <td>ORD-001283</td>
                        <td>
                            <div class="fw-semibold">Siti Aminah</div>
                            <small class="text-muted">081298765432</small>
                        </td>
                        <td>
                            08 Des 2026
                            <small class="d-block text-muted">09:48 WIB</small>
                        </td>
                        <td><i class="bi bi-qr-code me-1"></i> QRIS</td>
                        <td class="fw-semibold">Rp87.500</td>
                        <td><span class="badge bg-success bg-opacity-10 text-success">Lunas</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light border"
                                data-bs-toggle="modal" data-bs-target="#detailTransaksi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="ps-3">
                            <span class="fw-semibold text-danger">TRX-001282</span>
                        </td>
                        <td>ORD-001282</td>
                        <td>
                            <div class="fw-semibold">Budi Santoso</div>
                            <small class="text-muted">085712345678</small>
                        </td>
                        <td>
                            08 Des 2026
                            <small class="d-block text-muted">09:15 WIB</small>
                        </td>
                        <td><i class="bi bi-cash me-1"></i> Tunai</td>
                        <td class="fw-semibold">Rp210.000</td>
                        <td><span class="badge bg-warning bg-opacity-10 text-warning">Menunggu</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light border"
                                data-bs-toggle="modal" data-bs-target="#detailTransaksi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="ps-3">
                            <span class="fw-semibold text-danger">TRX-001281</span>
                        </td>
                        <td>ORD-001281</td>
                        <td>
                            <div class="fw-semibold">Dewi Lestari</div>
                            <small class="text-muted">082112345678</small>
                        </td>
                        <td>
                            07 Des 2026
                            <small class="d-block text-muted">16:30 WIB</small>
                        </td>
                        <td><i class="bi bi-bank me-1"></i> Transfer</td>
                        <td class="fw-semibold">Rp156.000</td>
                        <td><span class="badge bg-success bg-opacity-10 text-success">Lunas</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light border"
                                data-bs-toggle="modal" data-bs-target="#detailTransaksi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="ps-3">
                            <span class="fw-semibold text-danger">TRX-001280</span>
                        </td>
                        <td>ORD-001280</td>
                        <td>
                            <div class="fw-semibold">Rina Oktavia</div>
                            <small class="text-muted">081355667788</small>
                        </td>
                        <td>
                            07 Des 2026
                            <small class="d-block text-muted">15:12 WIB</small>
                        </td>
                        <td><i class="bi bi-cash me-1"></i> Tunai</td>
                        <td class="fw-semibold">Rp65.000</td>
                        <td><span class="badge bg-danger bg-opacity-10 text-danger">Dibatalkan</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light border"
                                data-bs-toggle="modal" data-bs-target="#detailTransaksi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="card-body border-top">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <small class="text-muted">Menampilkan 1–5 dari 1.284 transaksi</small>

                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Sebelumnya</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link bg-danger border-danger" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link text-danger" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link text-danger" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link text-danger" href="#">Selanjutnya</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

</div>

<!-- DETAIL TRANSAKSI MODAL -->
<div class="modal fade" id="detailTransaksi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">Detail Transaksi</h5>
                    <small class="text-muted">TRX-001284</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">
                    <div>
                        <small class="text-muted d-block">Tanggal Transaksi</small>
                        <span class="fw-semibold">08 Desember 2026, 10:25 WIB</span>
                    </div>
                    <div>
                        <small class="text-muted d-block">Status Pembayaran</small>
                        <span class="badge bg-success">Lunas</span>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <small class="text-muted d-block mb-2">Informasi Pelanggan</small>
                            <div class="fw-bold">Andi Saputra</div>
                            <small>081234567890</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <small class="text-muted d-block mb-2">Informasi Pembayaran</small>
                            <div class="fw-bold">Tunai</div>
                            <small>Kode Pesanan: ORD-001284</small>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold mb-3">Rincian Produk</h6>

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Beras Premium 5 Kg</td>
                                <td class="text-center">1</td>
                                <td class="text-end">Rp75.000</td>
                                <td class="text-end">Rp75.000</td>
                            </tr>
                            <tr>
                                <td>Minyak Goreng 1 L</td>
                                <td class="text-center">2</td>
                                <td class="text-end">Rp18.000</td>
                                <td class="text-end">Rp36.000</td>
                            </tr>
                            <tr>
                                <td>Gula Pasir 1 Kg</td>
                                <td class="text-center">1</td>
                                <td class="text-end">Rp14.000</td>
                                <td class="text-end">Rp14.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>Rp125.000</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Diskon</span>
                        <span>Rp0</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total Pembayaran</span>
                        <span class="text-danger">Rp125.000</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Uang Diterima</span>
                        <span>Rp150.000</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Kembalian</span>
                        <span class="fw-semibold">Rp25.000</span>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-light border" data-bs-dismiss="modal">Tutup</button>
                <button class="btn btn-danger" onclick="window.print()">
                    <i class="bi bi-printer me-2"></i>Cetak Struk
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