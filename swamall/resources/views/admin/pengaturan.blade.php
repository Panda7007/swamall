
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

   
<div class="container-fluid py-3">

    <!-- HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pengaturan</h4>
            <p class="text-muted mb-0">Kelola informasi dan konfigurasi aplikasi toko Anda.</p>
        </div>
        <button class="btn btn-danger" onclick="alert('Pengaturan berhasil disimpan (demo).')">
            <i class="bi bi-save me-2"></i>Simpan Perubahan
        </button>
    </div>

    <div class="row g-4">

        <!-- SETTINGS NAVIGATION -->
        <div class="col-12 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-2">
                    <div class="nav flex-column nav-pills gap-1" id="settingTabs" role="tablist">

                        <button class="nav-link active text-start" data-bs-toggle="pill"
                            data-bs-target="#toko" type="button">
                            <i class="bi bi-shop me-2"></i>Informasi Toko
                        </button>

                        <button class="nav-link text-start" data-bs-toggle="pill"
                            data-bs-target="#operasional" type="button">
                            <i class="bi bi-clock me-2"></i>Operasional
                        </button>

                        <button class="nav-link text-start" data-bs-toggle="pill"
                            data-bs-target="#pembayaran" type="button">
                            <i class="bi bi-credit-card me-2"></i>Pembayaran
                        </button>

                        <button class="nav-link text-start" data-bs-toggle="pill"
                            data-bs-target="#pesanan" type="button">
                            <i class="bi bi-bag-check me-2"></i>Pengaturan Pesanan
                        </button>

                        <button class="nav-link text-start" data-bs-toggle="pill"
                            data-bs-target="#akun" type="button">
                            <i class="bi bi-person-gear me-2"></i>Akun Admin
                        </button>

                        <button class="nav-link text-start" data-bs-toggle="pill"
                            data-bs-target="#aplikasi" type="button">
                            <i class="bi bi-sliders me-2"></i>Preferensi Aplikasi
                        </button>

                    </div>
                </div>
            </div>
        </div>

        <!-- SETTINGS CONTENT -->
        <div class="col-12 col-lg-9">
            <div class="tab-content">

                <!-- INFORMASI TOKO -->
                <div class="tab-pane fade show active" id="toko">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-1">Informasi Toko</h6>
                            <small class="text-muted">Informasi yang ditampilkan kepada pelanggan.</small>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">

                                <div class="col-12 text-center mb-3">
                                    <div class="rounded-3 bg-light d-inline-flex align-items-center justify-content-center"
                                        style="width:100px;height:100px;">
                                        <i class="bi bi-shop text-danger" style="font-size:3rem;"></i>
                                    </div>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-upload me-1"></i>Upload Logo
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Toko</label>
                                    <input type="text" class="form-control" value="Quick Order Store">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nomor Telepon</label>
                                    <input type="text" class="form-control" value="081234567890">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Alamat Toko</label>
                                    <textarea class="form-control" rows="3">Jl. Raya Jepara, Jawa Tengah</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Toko</label>
                                    <input type="email" class="form-control" value="admin@quickorder.com">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Deskripsi Toko</label>
                                    <input type="text" class="form-control"
                                        value="Belanja kebutuhan harian lebih mudah.">
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- OPERASIONAL -->
                <div class="tab-pane fade" id="operasional">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-1">Jam Operasional</h6>
                            <small class="text-muted">Atur jadwal layanan pengambilan pesanan.</small>
                        </div>

                        <div class="card-body">

                            <div class="alert alert-info border-0">
                                <i class="bi bi-info-circle me-2"></i>
                                Pelanggan hanya dapat membuat pesanan ketika toko menerima pesanan.
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <div class="fw-semibold">Status Toko</div>
                                    <small class="text-muted">Aktifkan atau tutup layanan pemesanan.</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked
                                        style="width:45px;height:23px;">
                                </div>
                            </div>

                            <hr>

                            <div class="row g-3 align-items-center mb-3">
                                <div class="col-4 col-md-3 fw-semibold">Senin</div>
                                <div class="col-8 col-md-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label small">Buka</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="08:00">
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="21:00">
                                </div>
                            </div>

                            <div class="row g-3 align-items-center mb-3">
                                <div class="col-4 col-md-3 fw-semibold">Selasa</div>
                                <div class="col-8 col-md-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label small">Buka</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="08:00">
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="21:00">
                                </div>
                            </div>

                            <div class="row g-3 align-items-center mb-3">
                                <div class="col-4 col-md-3 fw-semibold">Rabu</div>
                                <div class="col-8 col-md-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label small">Buka</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="08:00">
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="21:00">
                                </div>
                            </div>

                            <div class="row g-3 align-items-center mb-3">
                                <div class="col-4 col-md-3 fw-semibold">Kamis</div>
                                <div class="col-8 col-md-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label small">Buka</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="08:00">
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="21:00">
                                </div>
                            </div>

                            <div class="row g-3 align-items-center mb-3">
                                <div class="col-4 col-md-3 fw-semibold">Jumat</div>
                                <div class="col-8 col-md-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label small">Buka</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="08:00">
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="21:00">
                                </div>
                            </div>

                            <div class="row g-3 align-items-center mb-3">
                                <div class="col-4 col-md-3 fw-semibold">Sabtu</div>
                                <div class="col-8 col-md-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label small">Buka</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="08:00">
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="21:00">
                                </div>
                            </div>

                            <div class="row g-3 align-items-center">
                                <div class="col-4 col-md-3 fw-semibold">Minggu</div>
                                <div class="col-8 col-md-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox">
                                        <label class="form-check-label small">Tutup</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="08:00" disabled>
                                </div>
                                <div class="col-6 col-md-3">
                                    <input type="time" class="form-control" value="21:00" disabled>
                                </div>
                            </div>

                            <hr>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Estimasi Persiapan Pesanan</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" value="15">
                                        <span class="input-group-text">Menit</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Batas Pesanan Harian</label>
                                    <input type="number" class="form-control" value="100">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- PEMBAYARAN -->
                <div class="tab-pane fade" id="pembayaran">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-1">Metode Pembayaran</h6>
                            <small class="text-muted">Atur metode pembayaran yang tersedia.</small>
                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center p-3 border rounded-3 mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                                        <i class="bi bi-cash-stack fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Tunai / Cash</div>
                                        <small class="text-muted">Pembayaran langsung saat pengambilan.</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-3 border rounded-3 mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                                        <i class="bi bi-qr-code fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">QRIS</div>
                                        <small class="text-muted">Pembayaran menggunakan kode QR.</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-3 border rounded-3 mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                                        <i class="bi bi-bank fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Transfer Bank</div>
                                        <small class="text-muted">Pembayaran melalui rekening toko.</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox">
                                </div>
                            </div>

                            <hr>

                            <h6 class="fw-bold mb-3">Informasi Rekening</h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Bank</label>
                                    <select class="form-select">
                                        <option>BCA</option>
                                        <option>BRI</option>
                                        <option>BNI</option>
                                        <option>Mandiri</option>
                                        <option>BSI</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nomor Rekening</label>
                                    <input type="text" class="form-control" placeholder="Masukkan nomor rekening">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Atas Nama</label>
                                    <input type="text" class="form-control" placeholder="Nama pemilik rekening">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- PENGATURAN PESANAN -->
                <div class="tab-pane fade" id="pesanan">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-1">Pengaturan Pesanan</h6>
                            <small class="text-muted">Konfigurasi alur pemesanan pelanggan.</small>
                        </div>

                        <div class="card-body">

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Format Kode Pesanan</label>
                                <input type="text" class="form-control" value="ORD-{YYYY}-{NUMBER}">
                                <small class="text-muted">Contoh hasil: ORD-2026-00001.</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Masa Berlaku Kode Pengambilan</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" value="24">
                                    <span class="input-group-text">Jam</span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Batas Waktu Pembayaran</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" value="30">
                                    <span class="input-group-text">Menit</span>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="fw-semibold">Izinkan Pesanan Tanpa Login</div>
                                    <small class="text-muted">Pelanggan dapat memesan tanpa membuat akun.</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="fw-semibold">Stok Otomatis Berkurang</div>
                                    <small class="text-muted">Kurangi stok setelah pembayaran berhasil.</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="fw-semibold">Notifikasi Pesanan Baru</div>
                                    <small class="text-muted">Tampilkan pemberitahuan saat pesanan masuk.</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">Izinkan Pembatalan Pesanan</div>
                                    <small class="text-muted">Admin dapat membatalkan pesanan yang belum dibayar.</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- AKUN ADMIN -->
                <div class="tab-pane fade" id="akun">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-1">Akun Administrator</h6>
                            <small class="text-muted">Kelola informasi login administrator.</small>
                        </div>

                        <div class="card-body">

                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center"
                                    style="width:65px;height:65px;">
                                    <i class="bi bi-person-fill fs-2"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Administrator</h6>
                                    <small class="text-muted">admin@quickorder.com</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" class="form-control" value="Administrator">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Username</label>
                                    <input type="text" class="form-control" value="admin">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" value="admin@quickorder.com">
                                </div>
                            </div>

                            <hr class="my-4">

                            <h6 class="fw-bold mb-3">Ubah Password</h6>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Password Saat Ini</label>
                                    <input type="password" class="form-control"
                                        placeholder="Masukkan password saat ini">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password Baru</label>
                                    <input type="password" class="form-control"
                                        placeholder="Masukkan password baru">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Konfirmasi Password</label>
                                    <input type="password" class="form-control"
                                        placeholder="Ulangi password baru">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- PREFERENSI APLIKASI -->
                <div class="tab-pane fade" id="aplikasi">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-1">Preferensi Aplikasi</h6>
                            <small class="text-muted">Pengaturan tampilan dan sistem aplikasi.</small>
                        </div>

                        <div class="card-body">

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Zona Waktu</label>
                                    <select class="form-select">
                                        <option>WIB (Asia/Jakarta)</option>
                                        <option>WITA (Asia/Makassar)</option>
                                        <option>WIT (Asia/Jayapura)</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Format Mata Uang</label>
                                    <select class="form-select">
                                        <option>Rupiah (IDR)</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Jumlah Data per Halaman</label>
                                    <select class="form-select">
                                        <option>10 Data</option>
                                        <option selected>25 Data</option>
                                        <option>50 Data</option>
                                        <option>100 Data</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Bahasa Aplikasi</label>
                                    <select class="form-select">
                                        <option>Bahasa Indonesia</option>
                                        <option>English</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <h6 class="fw-bold mb-3">Informasi Sistem</h6>

                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Nama Aplikasi</span>
                                <span class="fw-semibold">Quick Order</span>
                            </div>

                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Versi Aplikasi</span>
                                <span class="fw-semibold">1.0.0</span>
                            </div>

                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Status Sistem</span>
                                <span class="badge bg-success">Normal</span>
                            </div>

                            <hr>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div>
                                    <div class="fw-semibold text-danger">Reset Pengaturan</div>
                                    <small class="text-muted">Kembalikan pengaturan ke nilai awal.</small>
                                </div>
                                <button class="btn btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#resetSettingModal">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- RESET MODAL -->
<div class="modal fade" id="resetSettingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex p-3 mb-3">
                    <i class="bi bi-exclamation-triangle fs-2"></i>
                </div>
                <h5 class="fw-bold">Reset Pengaturan?</h5>
                <p class="text-muted mb-4">
                    Pengaturan aplikasi akan dikembalikan ke nilai awal. Tindakan ini perlu dikonfirmasi.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger"
                        onclick="alert('Reset pengaturan (demo).')">
                        Ya, Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #settingTabs .nav-link {
        color: #495057;
        border-radius: 8px;
        padding: 12px 14px;
        font-weight: 500;
    }

    #settingTabs .nav-link:hover {
        background: #fff1ee;
        color: #dc3545;
    }

    #settingTabs .nav-link.active {
        background: #dc3545;
        color: #fff;
    }

    .form-check-input:checked {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 .2rem rgba(220, 53, 69, .12);
    }

    @media (max-width: 767px) {
        #settingTabs {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        #settingTabs .nav-link {
            font-size: 13px;
            padding: 10px;
        }
    }
</style>


    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>
   @endsection