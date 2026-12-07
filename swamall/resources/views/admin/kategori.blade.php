
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

   

<div class="container-fluid py-3">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Kategori</h4>
            <p class="text-muted small mb-0">
                Kelola pengelompokan produk pada katalog QuickOrder.
            </p>
        </div>

        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalKategori">
            <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
        </button>
    </div>

    <!-- SUMMARY -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Total Kategori</small>
                            <h3 class="fw-bold mt-2 mb-0">8</h3>
                        </div>
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi bi-tags fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Seluruh kategori</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Kategori Aktif</small>
                            <h3 class="fw-bold mt-2 mb-0">7</h3>
                        </div>
                        <div class="rounded-3 bg-success-subtle text-success p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                    <small class="text-success">Ditampilkan ke pembeli</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Kategori Nonaktif</small>
                            <h3 class="fw-bold mt-2 mb-0">1</h3>
                        </div>
                        <div class="rounded-3 bg-secondary-subtle text-secondary p-3">
                            <i class="bi bi-eye-slash fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Tidak ditampilkan</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Produk Terdaftar</small>
                            <h3 class="fw-bold mt-2 mb-0">48</h3>
                        </div>
                        <div class="rounded-3 bg-warning-subtle text-warning p-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Di seluruh kategori</small>
                </div>
            </div>
        </div>

    </div>

    <!-- CATEGORY TABLE -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-0 pt-4 px-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Kategori</h5>
                <small class="text-muted">Kelola kategori produk toko</small>
            </div>
        </div>

        <div class="card-body px-4">

            <!-- SEARCH & FILTER -->
            <div class="row g-2 mb-3">

                <div class="col-lg-5 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-start-0"
                               placeholder="Cari nama kategori...">
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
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
                            <th width="60">No</th>
                            <th>Kategori</th>
                            <th>Slug</th>
                            <th>Jumlah Produk</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-warning-subtle text-warning p-3">
                                        <i class="bi bi-basket fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Beras</div>
                                        <small class="text-muted">Beras dan produk turunannya</small>
                                    </div>
                                </div>
                            </td>
                            <td><code>beras</code></td>
                            <td><span class="badge bg-light text-dark">8 Produk</span></td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill">Aktif</span></td>
                            <td>01 Des 2026</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalKategori">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger"
                                        data-bs-toggle="modal" data-bs-target="#hapusKategori">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-info-subtle text-info p-3">
                                        <i class="bi bi-droplet fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Minyak Goreng</div>
                                        <small class="text-muted">Minyak goreng kemasan dan curah</small>
                                    </div>
                                </div>
                            </td>
                            <td><code>minyak-goreng</code></td>
                            <td><span class="badge bg-light text-dark">6 Produk</span></td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill">Aktif</span></td>
                            <td>01 Des 2026</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalKategori">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger"
                                        data-bs-toggle="modal" data-bs-target="#hapusKategori">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-danger-subtle text-danger p-3">
                                        <i class="bi bi-box-seam fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Gula & Tepung</div>
                                        <small class="text-muted">Gula pasir dan berbagai tepung</small>
                                    </div>
                                </div>
                            </td>
                            <td><code>gula-tepung</code></td>
                            <td><span class="badge bg-light text-dark">9 Produk</span></td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill">Aktif</span></td>
                            <td>02 Des 2026</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalKategori">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger"
                                        data-bs-toggle="modal" data-bs-target="#hapusKategori">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                                        <i class="bi bi-cup-straw fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Minuman</div>
                                        <small class="text-muted">Air mineral dan minuman kemasan</small>
                                    </div>
                                </div>
                            </td>
                            <td><code>minuman</code></td>
                            <td><span class="badge bg-light text-dark">12 Produk</span></td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill">Aktif</span></td>
                            <td>02 Des 2026</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalKategori">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger"
                                        data-bs-toggle="modal" data-bs-target="#hapusKategori">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>5</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-secondary-subtle text-secondary p-3">
                                        <i class="bi bi-basket2 fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Perlengkapan Rumah</div>
                                        <small class="text-muted">Kebutuhan rumah tangga</small>
                                    </div>
                                </div>
                            </td>
                            <td><code>perlengkapan-rumah</code></td>
                            <td><span class="badge bg-light text-dark">0 Produk</span></td>
                            <td><span class="badge bg-secondary-subtle text-secondary rounded-pill">Nonaktif</span></td>
                            <td>03 Des 2026</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light"
                                        data-bs-toggle="modal" data-bs-target="#modalKategori">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger"
                                        data-bs-toggle="modal" data-bs-target="#hapusKategori">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">Menampilkan 1–5 dari 8 kategori</small>

                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>

        </div>
    </div>

</div>

<!-- MODAL TAMBAH / EDIT KATEGORI -->
<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">Tambah Kategori</h5>
                    <small class="text-muted">Lengkapi informasi kategori</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" class="form-control"
                           placeholder="Contoh: Beras">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Slug</label>
                    <input type="text" class="form-control"
                           placeholder="beras">
                    <small class="text-muted">Digunakan sebagai identitas URL kategori.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea class="form-control" rows="3"
                              placeholder="Deskripsi kategori..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ikon Kategori</label>
                    <select class="form-select">
                        <option value="basket">Keranjang</option>
                        <option value="box">Kotak</option>
                        <option value="droplet">Tetes Air</option>
                        <option value="cup">Minuman</option>
                        <option value="house">Rumah</option>
                    </select>
                </div>

                <div>
                    <label class="form-label fw-semibold">Status</label>
                    <select class="form-select">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger">
                    <i class="bi bi-save me-1"></i>Simpan Kategori
                </button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="hapusKategori" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow text-center p-3">

            <div class="modal-body">
                <div class="text-danger mb-3">
                    <i class="bi bi-trash3" style="font-size:45px;"></i>
                </div>

                <h5 class="fw-bold">Hapus Kategori?</h5>
                <p class="text-muted small">
                    Kategori yang memiliki produk sebaiknya tidak dihapus sebelum produknya dipindahkan.
                </p>

                <div class="d-flex gap-2">
                    <button class="btn btn-light w-50" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button class="btn btn-danger w-50">
                        Ya, Hapus
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>




    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>
   @endsection