
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

   

<div class="container-fluid py-3">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Produk</h4>
            <p class="text-muted small mb-0">
                Kelola katalog, harga, dan ketersediaan produk toko.
            </p>
        </div>

        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalProduk">
            <i class="bi bi-plus-lg me-2"></i>Tambah Produk
        </button>
    </div>

    <!-- SUMMARY -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Total Produk</small>
                            <h3 class="fw-bold mt-2 mb-0">48</h3>
                        </div>
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Seluruh katalog</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Produk Aktif</small>
                            <h3 class="fw-bold mt-2 mb-0">42</h3>
                        </div>
                        <div class="rounded-3 bg-success-subtle text-success p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                    <small class="text-success">Ditampilkan ke pelanggan</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Stok Menipis</small>
                            <h3 class="fw-bold mt-2 mb-0">4</h3>
                        </div>
                        <div class="rounded-3 bg-warning-subtle text-warning p-3">
                            <i class="bi bi-exclamation-triangle fs-4"></i>
                        </div>
                    </div>
                    <small class="text-warning">Perlu restock</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Stok Habis</small>
                            <h3 class="fw-bold mt-2 mb-0">2</h3>
                        </div>
                        <div class="rounded-3 bg-danger-subtle text-danger p-3">
                            <i class="bi bi-x-circle fs-4"></i>
                        </div>
                    </div>
                    <small class="text-danger">Tidak tersedia</small>
                </div>
            </div>
        </div>

    </div>

    <!-- PRODUCT TABLE -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-0 pt-4 px-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Produk</h5>
                <small class="text-muted">Informasi produk dan persediaan barang</small>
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
                               placeholder="Cari nama atau kode produk...">
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <select class="form-select">
                        <option value="">Semua Kategori</option>
                        <option>Beras</option>
                        <option>Minyak Goreng</option>
                        <option>Gula & Tepung</option>
                        <option>Makanan</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <select class="form-select">
                        <option value="">Semua Status</option>
                        <option>Aktif</option>
                        <option>Nonaktif</option>
                    </select>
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
                            <th>Produk</th>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-warning-subtle p-3 text-warning">
                                        <i class="bi bi-basket fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Beras Premium 5 Kg</div>
                                        <small class="text-muted">Beras kualitas premium</small>
                                    </div>
                                </div>
                            </td>
                            <td>PRD-001</td>
                            <td>Beras</td>
                            <td class="fw-semibold">Rp75.000</td>
                            <td>
                                <span class="fw-semibold">35</span>
                                <small class="text-muted">Karung</small>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success rounded-pill">Aktif</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalProduk">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-warning-subtle p-3 text-warning">
                                        <i class="bi bi-droplet fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Minyak Goreng 1 L</div>
                                        <small class="text-muted">Minyak goreng kemasan</small>
                                    </div>
                                </div>
                            </td>
                            <td>PRD-002</td>
                            <td>Minyak Goreng</td>
                            <td class="fw-semibold">Rp20.000</td>
                            <td>
                                <span class="fw-semibold">8</span>
                                <small class="text-muted">Pcs</small>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success rounded-pill">Aktif</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalProduk">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-warning-subtle p-3 text-warning">
                                        <i class="bi bi-box fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Gula Pasir 1 Kg</div>
                                        <small class="text-muted">Gula pasir putih</small>
                                    </div>
                                </div>
                            </td>
                            <td>PRD-003</td>
                            <td>Gula & Tepung</td>
                            <td class="fw-semibold">Rp15.000</td>
                            <td>
                                <span class="fw-semibold text-warning">3</span>
                                <small class="text-muted">Kg</small>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success rounded-pill">Aktif</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalProduk">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-warning-subtle p-3 text-warning">
                                        <i class="bi bi-basket2 fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Tepung Terigu 1 Kg</div>
                                        <small class="text-muted">Tepung terigu serbaguna</small>
                                    </div>
                                </div>
                            </td>
                            <td>PRD-004</td>
                            <td>Gula & Tepung</td>
                            <td class="fw-semibold">Rp13.000</td>
                            <td>
                                <span class="fw-semibold text-danger">0</span>
                                <small class="text-muted">Kg</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill">Nonaktif</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalProduk">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">Menampilkan 1–4 dari 48 produk</small>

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

<!-- MODAL TAMBAH / EDIT PRODUK -->
<div class="modal fade" id="modalProduk" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">Tambah Produk</h5>
                    <small class="text-muted">Lengkapi informasi produk toko</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" class="form-control"
                               placeholder="Contoh: Beras Premium 5 Kg">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Produk</label>
                        <input type="text" class="form-control"
                               placeholder="PRD-001">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select class="form-select">
                            <option value="">Pilih Kategori</option>
                            <option>Beras</option>
                            <option>Minyak Goreng</option>
                            <option>Gula & Tepung</option>
                            <option>Makanan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Satuan</label>
                        <select class="form-select">
                            <option value="">Pilih Satuan</option>
                            <option>Pcs</option>
                            <option>Kg</option>
                            <option>Liter</option>
                            <option>Karung</option>
                            <option>Dus</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga Jual</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" placeholder="75000">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" class="form-control" placeholder="100">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Produk</label>
                        <textarea class="form-control" rows="3"
                                  placeholder="Masukkan deskripsi produk..."></textarea>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Foto Produk</label>
                        <input type="file" class="form-control" accept="image/*">
                        <small class="text-muted">Format JPG, PNG atau WEBP.</small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status Produk</label>
                        <select class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger">
                    <i class="bi bi-save me-1"></i>Simpan Produk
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