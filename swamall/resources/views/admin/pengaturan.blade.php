@extends('admin.master')

@section('title', 'Pengaturan')

@section('page-title', 'Pengaturan')

@section('main-panel')

@php
    $dayNames = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu'
    ];

    $hoursMap = collect($operatingHours ?? [])->keyBy('day_of_week');
@endphp

<style>
    .setting-wrapper {
        padding-bottom: 30px;
    }

    .setting-header {
        background: linear-gradient(120deg, #dc3545, #fd7e14);
        border-radius: 15px;
        padding: 25px;
        color: white;
        margin-bottom: 25px;
    }

    .setting-header h4 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .setting-header p {
        margin-bottom: 0;
        opacity: .9;
    }

    .setting-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #eee;
        padding: 22px;
        margin-bottom: 20px;
    }

    .setting-card-title {
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .setting-card-description {
        font-size: 13px;
        color: #888;
        margin-bottom: 20px;
    }

    .setting-tabs {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .setting-tabs .nav-link {
        white-space: nowrap;
        color: #555;
        border-radius: 8px;
        border: 1px solid #eee;
        background: #fff;
        padding: 11px 16px;
        font-size: 13px;
    }

    .setting-tabs .nav-link.active {
        color: #fff;
        background: #dc3545;
        border-color: #dc3545;
    }

    .setting-tabs .nav-link i {
        margin-right: 5px;
    }

    .setting-section {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .setting-section-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #fff0f0;
        color: #dc3545;
        font-size: 20px;
    }

    .setting-section h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
    }

    .setting-section small {
        color: #888;
    }

    .setting-label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .setting-table th {
        font-size: 12px;
        color: #777;
        font-weight: 600;
        background: #f8f9fa;
        white-space: nowrap;
    }

    .setting-table td {
        font-size: 13px;
        vertical-align: middle;
    }

    .setting-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        border-radius: 9px;
        color: #dc3545;
        font-size: 18px;
    }

    .setting-empty {
        padding: 35px 10px;
        text-align: center;
        color: #999;
    }

    .setting-empty i {
        font-size: 35px;
        display: block;
        margin-bottom: 10px;
    }

    .setting-save {
        min-width: 145px;
    }

    .payment-status {
        font-size: 11px;
        padding: 5px 9px;
        border-radius: 20px;
    }

    @media(max-width: 767px) {
        .setting-header {
            padding: 20px;
        }

        .setting-card {
            padding: 16px;
        }

        .setting-tabs .nav-link {
            padding: 10px 12px;
        }

        .setting-save {
            width: 100%;
        }
    }
</style>

<main class="main-content">
<div class="setting-wrapper">

    {{-- HEADER --}}
    <div class="setting-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4><i class="bi bi-gear-fill me-2"></i>Pengaturan Aplikasi</h4>
                <p>Kelola informasi toko, operasional, pembayaran, dan konfigurasi Quick Order.</p>
            </div>

            <div>
                <span class="badge bg-light text-danger px-3 py-2">
                    <i class="bi bi-shield-check me-1"></i> Admin Panel
                </span>
            </div>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong><i class="bi bi-exclamation-circle me-1"></i> Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- NAVIGATION --}}
    <ul class="nav setting-tabs" id="settingTabs" role="tablist">

        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-store" type="button">
                <i class="bi bi-shop"></i> Informasi Toko
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-operational" type="button">
                <i class="bi bi-clock"></i> Operasional
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-payment" type="button">
                <i class="bi bi-credit-card"></i> Pembayaran
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-order" type="button">
                <i class="bi bi-receipt"></i> Pesanan
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-account" type="button">
                <i class="bi bi-person"></i> Akun Admin
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-preference" type="button">
                <i class="bi bi-sliders"></i> Preferensi
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-logs" type="button">
                <i class="bi bi-clock-history"></i> Log Aktivitas
            </button>
        </li>

    </ul>

    <div class="tab-content">

        {{-- ================================================= --}}
        {{-- INFORMASI TOKO --}}
        {{-- ================================================= --}}
        <div class="tab-pane fade show active" id="tab-store">

            <div class="setting-card">

                <div class="setting-section">
                    <div class="setting-section-icon">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div>
                        <h5>Informasi Toko</h5>
                        <small>Informasi identitas dan kontak toko Anda.</small>
                    </div>
                </div>

                <form action="{{ route('pengaturan.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Nama Toko *</label>
                            <input type="text"
                                name="store_name"
                                class="form-control"
                                value="{{ old('store_name', $settings['store_name'] ?? '') }}"
                                placeholder="Contoh: Quick Order Store"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Nomor Telepon</label>
                            <input type="text"
                                name="store_phone"
                                class="form-control"
                                value="{{ old('store_phone', $settings['store_phone'] ?? '') }}"
                                placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Email Toko</label>
                            <input type="email"
                                name="store_email"
                                class="form-control"
                                value="{{ old('store_email', $settings['store_email'] ?? '') }}"
                                placeholder="email@tokomu.com">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Alamat Toko</label>
                            <input type="text"
                                name="store_address"
                                class="form-control"
                                value="{{ old('store_address', $settings['store_address'] ?? '') }}"
                                placeholder="Alamat lengkap toko">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="setting-label">Deskripsi Toko</label>
                            <textarea name="store_description"
                                class="form-control"
                                rows="4"
                                placeholder="Deskripsi singkat toko...">{{ old('store_description', $settings['store_description'] ?? '') }}</textarea>
                        </div>

                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-danger setting-save">
                            <i class="bi bi-save me-1"></i> Simpan Informasi
                        </button>
                    </div>

                </form>
            </div>
        </div>


        {{-- ================================================= --}}
        {{-- OPERASIONAL --}}
        {{-- ================================================= --}}
        <div class="tab-pane fade" id="tab-operational">

            <div class="setting-card">

                <div class="setting-section">
                    <div class="setting-section-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div>
                        <h5>Jam Operasional</h5>
                        <small>Atur jadwal buka dan tutup toko setiap hari.</small>
                    </div>
                </div>

                <form action="{{ route('pengaturan.operasional') }}" method="POST">
                    @csrf

                    <div class="table-responsive">
                        <table class="table setting-table align-middle">
                            <thead>
                                <tr>
                                    <th>Hari</th>
                                    <th>Status</th>
                                    <th>Jam Buka</th>
                                    <th>Jam Tutup</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($dayNames as $day => $dayName)
                                    @php
                                        $hour = $hoursMap->get($day);
                                    @endphp

                                    <tr>
                                        <td class="fw-semibold">{{ $dayName }}</td>

                                        <td>
                                            <div class="form-check form-switch">
                                                <input type="checkbox"
                                                    name="hours[{{ $day }}][is_open]"
                                                    value="1"
                                                    class="form-check-input"
                                                    {{ $hour && $hour->is_open ? 'checked' : '' }}>
                                                <label class="form-check-label small">Buka</label>
                                            </div>
                                        </td>

                                        <td>
                                            <input type="time"
                                                name="hours[{{ $day }}][open_time]"
                                                class="form-control form-control-sm"
                                                value="{{ $hour->open_time ?? '08:00' }}">
                                        </td>

                                        <td>
                                            <input type="time"
                                                name="hours[{{ $day }}][close_time]"
                                                class="form-control form-control-sm"
                                                value="{{ $hour->close_time ?? '17:00' }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-danger setting-save">
                            <i class="bi bi-save me-1"></i> Simpan Operasional
                        </button>
                    </div>

                </form>
            </div>
        </div>


        {{-- ================================================= --}}
        {{-- PEMBAYARAN --}}
        {{-- ================================================= --}}
        <div class="tab-pane fade" id="tab-payment">

            <div class="setting-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                    <div class="setting-section mb-0">
                        <div class="setting-section-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>
                        <div>
                            <h5>Metode Pembayaran</h5>
                            <small>Kelola metode pembayaran yang tersedia.</small>
                        </div>
                    </div>

                    <button class="btn btn-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalAddPayment">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Metode
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table setting-table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Metode Pembayaran</th>
                                <th>Informasi</th>
                                <th>Status</th>
                                <th>Urutan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($paymentMethods ?? [] as $index => $method)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <div class="fw-semibold">{{ $method->name }}</div>
                                        <small class="text-muted">{{ $method->code }}</small>
                                    </td>

                                    <td>
                                        @if($method->bank_name)
                                            <div>{{ $method->bank_name }}</div>
                                            <small class="text-muted">
                                                {{ $method->account_name }} -
                                                {{ $method->account_number }}
                                            </small>
                                        @else
                                            <span class="text-muted">Pembayaran langsung</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($method->is_active)
                                            <span class="badge bg-success payment-status">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary payment-status">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td>{{ $method->sort_order }}</td>

                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditPayment{{ $method->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form action="{{ route('payment-methods.destroy', $method->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Hapus metode pembayaran ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT --}}
                                <div class="modal fade" id="modalEditPayment{{ $method->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">

                                            <form action="{{ route('payment-methods.update', $method->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Metode Pembayaran</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="mb-3">
                                                        <label class="setting-label">Kode Metode</label>
                                                        <input type="text" name="code"
                                                            class="form-control"
                                                            value="{{ $method->code }}" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="setting-label">Nama Metode</label>
                                                        <input type="text" name="name"
                                                            class="form-control"
                                                            value="{{ $method->name }}" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="setting-label">Nama Bank</label>
                                                        <input type="text" name="bank_name"
                                                            class="form-control"
                                                            value="{{ $method->bank_name }}">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="setting-label">Nama Pemilik Rekening</label>
                                                        <input type="text" name="account_name"
                                                            class="form-control"
                                                            value="{{ $method->account_name }}">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="setting-label">Nomor Rekening</label>
                                                        <input type="text" name="account_number"
                                                            class="form-control"
                                                            value="{{ $method->account_number }}">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="setting-label">Urutan Tampilan</label>
                                                        <input type="number" name="sort_order"
                                                            class="form-control"
                                                            value="{{ $method->sort_order }}" min="0">
                                                    </div>

                                                    <div class="form-check form-switch">
                                                        <input type="checkbox" name="is_active"
                                                            value="1" class="form-check-input"
                                                            {{ $method->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label">Metode Aktif</label>
                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                        Batal
                                                    </button>
                                                    <button type="submit" class="btn btn-danger">
                                                        Simpan Perubahan
                                                    </button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>
                                </div>

                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="setting-empty">
                                            <i class="bi bi-credit-card"></i>
                                            Belum ada metode pembayaran.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>


        {{-- ================================================= --}}
        {{-- PENGATURAN PESANAN --}}
        {{-- ================================================= --}}
        <div class="tab-pane fade" id="tab-order">

            <div class="setting-card">

                <div class="setting-section">
                    <div class="setting-section-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h5>Pengaturan Pesanan</h5>
                        <small>Atur ketentuan pemesanan pelanggan.</small>
                    </div>
                </div>

                <form action="{{ route('pengaturan.pesanan') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Minimal Transaksi (Rp)</label>
                            <input type="number"
                                name="minimum_order"
                                class="form-control"
                                min="0"
                                value="{{ old('minimum_order', $settings['minimum_order'] ?? 0) }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Batas Waktu Pengambilan</label>
                            <div class="input-group">
                                <input type="number"
                                    name="pickup_expired_minutes"
                                    class="form-control"
                                    min="5"
                                    max="1440"
                                    value="{{ old('pickup_expired_minutes', $settings['pickup_expired_minutes'] ?? 60) }}"
                                    required>
                                <span class="input-group-text">Menit</span>
                            </div>
                            <small class="text-muted">Batas waktu sebelum kode pengambilan kedaluwarsa.</small>
                        </div>

                        <div class="col-12 mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox"
                                    name="allow_order"
                                    value="1"
                                    class="form-check-input"
                                    id="allowOrder"
                                    {{ ($settings['allow_order'] ?? '1') == '1' ? 'checked' : '' }}>

                                <label class="form-check-label fw-semibold" for="allowOrder">
                                    Terima Pesanan Pelanggan
                                </label>
                            </div>
                            <small class="text-muted">
                                Nonaktifkan jika toko sementara tidak menerima pesanan.
                            </small>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="setting-label">Instruksi Pesanan</label>
                            <textarea name="order_instruction"
                                class="form-control"
                                rows="4"
                                placeholder="Contoh: Silakan tunjukkan kode pesanan saat mengambil barang.">{{ old('order_instruction', $settings['order_instruction'] ?? '') }}</textarea>
                        </div>

                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-danger setting-save">
                            <i class="bi bi-save me-1"></i> Simpan Pengaturan
                        </button>
                    </div>

                </form>
            </div>
        </div>


        {{-- ================================================= --}}
        {{-- AKUN ADMIN --}}
        {{-- ================================================= --}}
        <div class="tab-pane fade" id="tab-account">

            <div class="setting-card">

                <div class="setting-section">
                    <div class="setting-section-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    <div>
                        <h5>Akun Administrator</h5>
                        <small>Kelola informasi akun dan keamanan akses admin.</small>
                    </div>
                </div>

                <form action="{{ route('pengaturan.akun') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Nama Admin</label>
                            <input type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $admin->name ?? '') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Email Admin</label>
                            <input type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email', $admin->email ?? '') }}"
                                required>
                        </div>

                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-shield-lock me-2"></i>Ubah Password
                    </h6>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="setting-label">Password Saat Ini</label>
                            <input type="password"
                                name="current_password"
                                class="form-control"
                                autocomplete="current-password">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="setting-label">Password Baru</label>
                            <input type="password"
                                name="new_password"
                                class="form-control"
                                autocomplete="new-password">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="setting-label">Konfirmasi Password Baru</label>
                            <input type="password"
                                name="new_password_confirmation"
                                class="form-control"
                                autocomplete="new-password">
                        </div>

                    </div>

                    <div class="alert alert-warning small">
                        <i class="bi bi-info-circle me-1"></i>
                        Kosongkan bagian password jika tidak ingin mengubah password.
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-danger setting-save">
                            <i class="bi bi-save me-1"></i> Simpan Akun
                        </button>
                    </div>

                </form>
            </div>
        </div>


        {{-- ================================================= --}}
        {{-- PREFERENSI --}}
        {{-- ================================================= --}}
        <div class="tab-pane fade" id="tab-preference">

            <div class="setting-card">

                <div class="setting-section">
                    <div class="setting-section-icon">
                        <i class="bi bi-sliders"></i>
                    </div>
                    <div>
                        <h5>Preferensi Aplikasi</h5>
                        <small>Atur format dan perilaku aplikasi Quick Order.</small>
                    </div>
                </div>

                <form action="{{ route('pengaturan.preferensi') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Mata Uang</label>
                            <select name="currency" class="form-select">
                                <option value="IDR">Rupiah (IDR)</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Format Tanggal</label>
                            <select name="date_format" class="form-select">
                                <option value="d-m-Y"
                                    {{ ($settings['date_format'] ?? 'd-m-Y') == 'd-m-Y' ? 'selected' : '' }}>
                                    DD-MM-YYYY
                                </option>

                                <option value="Y-m-d"
                                    {{ ($settings['date_format'] ?? '') == 'Y-m-d' ? 'selected' : '' }}>
                                    YYYY-MM-DD
                                </option>

                                <option value="d/m/Y"
                                    {{ ($settings['date_format'] ?? '') == 'd/m/Y' ? 'selected' : '' }}>
                                    DD/MM/YYYY
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="setting-label">Tema Aplikasi</label>
                            <select name="theme" class="form-select">
                                <option value="light"
                                    {{ ($settings['theme'] ?? 'light') == 'light' ? 'selected' : '' }}>
                                    Light
                                </option>

                                <option value="dark"
                                    {{ ($settings['theme'] ?? '') == 'dark' ? 'selected' : '' }}>
                                    Dark
                                </option>

                                <option value="system"
                                    {{ ($settings['theme'] ?? '') == 'system' ? 'selected' : '' }}>
                                    Mengikuti Sistem
                                </option>
                            </select>
                        </div>

                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Notifikasi</h6>

                    <div class="form-check form-switch mb-3">
                        <input type="checkbox"
                            name="notification_order"
                            value="1"
                            class="form-check-input"
                            id="notificationOrder"
                            {{ ($settings['notification_order'] ?? '1') == '1' ? 'checked' : '' }}>

                        <label class="form-check-label" for="notificationOrder">
                            Notifikasi pesanan baru
                        </label>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input type="checkbox"
                            name="notification_stock"
                            value="1"
                            class="form-check-input"
                            id="notificationStock"
                            {{ ($settings['notification_stock'] ?? '1') == '1' ? 'checked' : '' }}>

                        <label class="form-check-label" for="notificationStock">
                            Notifikasi stok menipis
                        </label>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-danger setting-save">
                            <i class="bi bi-save me-1"></i> Simpan Preferensi
                        </button>
                    </div>

                </form>
            </div>
        </div>


        {{-- ================================================= --}}
        {{-- LOG AKTIVITAS --}}
        {{-- ================================================= --}}
        <div class="tab-pane fade" id="tab-logs">

            <div class="setting-card">

                <div class="setting-section">
                    <div class="setting-section-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h5>Log Aktivitas Admin</h5>
                        <small>Catatan aktivitas yang dilakukan administrator.</small>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table setting-table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Admin</th>
                                <th>Aktivitas</th>
                                <th>Modul</th>
                                <th>Deskripsi</th>
                                <th>IP Address</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($activityLogs ?? [] as $index => $log)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $log->admin_name ?? 'Admin dihapus' }}
                                    </td>

                                    <td>
                                        @if($log->action == 'create')
                                            <span class="badge bg-success">Tambah</span>
                                        @elseif($log->action == 'update')
                                            <span class="badge bg-primary">Ubah</span>
                                        @elseif($log->action == 'delete')
                                            <span class="badge bg-danger">Hapus</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($log->action) }}</span>
                                        @endif
                                    </td>

                                    <td>{{ $log->module ?? '-' }}</td>

                                    <td>{{ $log->description ?? '-' }}</td>

                                    <td>{{ $log->ip_address ?? '-' }}</td>

                                    <td class="text-nowrap">
                                        {{ \Carbon\Carbon::parse($log->created_at)->format('d-m-Y H:i') }}
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="setting-empty">
                                            <i class="bi bi-clock-history"></i>
                                            Belum ada aktivitas yang tercatat.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-muted small">
                    Menampilkan {{ count($activityLogs ?? []) }} dari
                    {{ $totalActivityLogs ?? 0 }} aktivitas terbaru.
                </div>

            </div>
        </div>

    </div>
</div>


{{-- ================================================= --}}
{{-- MODAL TAMBAH METODE PEMBAYARAN --}}
{{-- ================================================= --}}
<div class="modal fade" id="modalAddPayment" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('payment-methods.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Metode Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="setting-label">Kode Metode</label>
                        <input type="text"
                            name="code"
                            class="form-control"
                            placeholder="Contoh: CASH"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="setting-label">Nama Metode</label>
                        <input type="text"
                            name="name"
                            class="form-control"
                            placeholder="Contoh: Tunai"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="setting-label">Nama Bank</label>
                        <input type="text"
                            name="bank_name"
                            class="form-control"
                            placeholder="Opsional">
                    </div>

                    <div class="mb-3">
                        <label class="setting-label">Nama Pemilik Rekening</label>
                        <input type="text"
                            name="account_name"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="setting-label">Nomor Rekening</label>
                        <input type="text"
                            name="account_number"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="setting-label">Urutan Tampilan</label>
                        <input type="number"
                            name="sort_order"
                            class="form-control"
                            value="0"
                            min="0">
                    </div>

                    <div class="form-check form-switch">
                        <input type="checkbox"
                            name="is_active"
                            value="1"
                            class="form-check-input"
                            id="newPaymentActive"
                            checked>
                        <label class="form-check-label" for="newPaymentActive">
                            Aktifkan metode pembayaran
                        </label>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</main>
@endsection
