
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['store_name'] ?? 'SWAMALL Drive Thru' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #dc3545;
            --secondary: #fd7e14;
            --dark: #252525;
            --muted: #777;
            --soft: #fff5f3;
        }

        body {
            background: #f8f9fb;
            color: var(--dark);
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #eee;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
        }

        .brand span {
            color: var(--dark);
        }

        .hero {
            background: linear-gradient(120deg, #dc3545, #fd7e14);
            border-radius: 22px;
            color: #fff;
            padding: 55px 45px;
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: clamp(30px, 4vw, 48px);
            font-weight: 800;
            line-height: 1.15;
        }

        .hero p {
            opacity: .92;
            max-width: 550px;
        }

        .hero-icon {
            font-size: 150px;
            opacity: .18;
            position: absolute;
            right: 55px;
            bottom: -25px;
        }

        .section-title {
            font-weight: 800;
            font-size: 23px;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .category-btn {
            background: #fff;
            border: 1px solid #eee;
            color: #555;
            border-radius: 30px;
            padding: 9px 18px;
            white-space: nowrap;
            font-size: 13px;
        }

        .category-btn.active,
        .category-btn:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .product-card {
            height: 100%;
            border: 1px solid #eee;
            border-radius: 15px;
            background: #fff;
            overflow: hidden;
            transition: .2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,.07);
        }

        .product-image {
            height: 175px;
            background: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-placeholder {
            font-size: 55px;
            color: #ccc;
        }

        .product-info {
            padding: 15px;
        }

        .product-name {
            font-weight: 700;
            font-size: 15px;
            min-height: 40px;
        }

        .product-price {
            color: var(--primary);
            font-size: 17px;
            font-weight: 800;
        }

        .product-stock {
            color: #888;
            font-size: 12px;
        }

        .btn-primary-custom {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            border-radius: 9px;
        }

        .btn-primary-custom:hover {
            background: #bb2d3b;
            color: #fff;
        }

        .cart-button {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--secondary);
            color: #fff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 13px;
            padding: 20px;
            height: 100%;
        }

        .info-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--soft);
            color: var(--primary);
            border-radius: 12px;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .status-open {
            color: #198754;
            background: #e8f7ee;
        }

        .status-closed {
            color: #dc3545;
            background: #fff0f0;
        }

        .footer {
            background: #252525;
            color: #ddd;
            padding: 35px 0;
            margin-top: 60px;
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px;
            color: #999;
        }

        .empty-state i {
            font-size: 55px;
            display: block;
            margin-bottom: 12px;
        }

        .receipt-card {
            max-width: 720px;
            margin: 30px auto;
            background: #fff;
            border-radius: 18px;
            border: 1px solid #eee;
            padding: 30px;
        }

        .qr-wrapper {
            display: inline-flex;
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff;
        }

        .pickup-code {
            font-size: 27px;
            letter-spacing: 4px;
            font-weight: 800;
            color: var(--primary);
        }

        .receipt-line {
            border-bottom: 1px dashed #ddd;
            padding: 9px 0;
        }

        @media(max-width: 767px) {
            .hero {
                padding: 35px 25px;
            }

            .hero-icon {
                font-size: 90px;
                right: 10px;
            }

            .product-image {
                height: 135px;
            }

            .receipt-card {
                padding: 20px;
                margin: 15px auto;
            }
        }

        @media print {
            body * {
                visibility: hidden !important;
            }

            #receiptPrint,
            #receiptPrint * {
                visibility: visible !important;
            }

            #receiptPrint {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none;
                box-shadow: none;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container py-2">

        <a href="{{ route('home') }}" class="brand">
            <i class="bi bi-shop-window"></i>
            SWA<span>MALL</span> Drive Thru
        </a>

        <div class="d-flex align-items-center gap-2 ms-auto">

            @if(!isset($order))
                <button class="btn btn-outline-danger cart-button"
                    data-bs-toggle="modal"
                    data-bs-target="#cartModal">
                    <i class="bi bi-cart3"></i>
                    <span class="d-none d-sm-inline">Keranjang</span>
                    <span class="cart-count" id="cartCount">0</span>
                </button>
            @endif

            <a href="{{ url('/login') }}" class="btn btn-dark btn-sm">
                <i class="bi bi-person-lock me-1"></i>
                Login Admin
            </a>

        </div>
    </div>
</nav>


@if(isset($order))

{{-- ===================================================== --}}
{{-- HALAMAN BUKTI PESANAN --}}
{{-- ===================================================== --}}

<div class="container py-4">

    <div class="receipt-card" id="receiptPrint">

        <div class="text-center mb-4">
            <div class="text-danger fs-1 mb-2">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <h3 class="fw-bold">Pesanan Berhasil Dibuat!</h3>

            <p class="text-muted mb-0">
                Simpan bukti ini dan tunjukkan kepada petugas Drive Thru.
            </p>
        </div>

        <div class="text-center mb-4">
            <div class="qr-wrapper">
                <div id="orderQr"></div>
            </div>

            <div class="small text-muted mt-2">
                QR Code Identitas Pesanan
            </div>
        </div>

        <div class="text-center mb-4">
            <div class="small text-muted">Kode Pengambilan</div>
            <div class="pickup-code">{{ $order->pickup_code }}</div>
            <div class="small text-muted">Tunjukkan kode ini saat tiba di toko.</div>
        </div>

        <hr>

        <div class="receipt-line d-flex justify-content-between">
            <span class="text-muted">Kode Pesanan</span>
            <strong>{{ $order->order_code }}</strong>
        </div>

        <div class="receipt-line d-flex justify-content-between">
            <span class="text-muted">Nama Pemesan</span>
            <strong>{{ $order->customer_name }}</strong>
        </div>

        <div class="receipt-line d-flex justify-content-between">
            <span class="text-muted">Nomor Telepon</span>
            <strong>{{ $order->customer_phone }}</strong>
        </div>

        <div class="receipt-line d-flex justify-content-between">
            <span class="text-muted">Tanggal Pesanan</span>
            <strong>{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i') }}</strong>
        </div>

        <div class="receipt-line d-flex justify-content-between">
            <span class="text-muted">Status Pesanan</span>

            @if($order->order_status == 'new')
                <span class="badge bg-warning text-dark">Pesanan Masuk</span>
            @elseif($order->order_status == 'processing')
                <span class="badge bg-primary">Diproses</span>
            @elseif($order->order_status == 'completed')
                <span class="badge bg-success">Selesai</span>
            @else
                <span class="badge bg-secondary">{{ ucfirst($order->order_status) }}</span>
            @endif
        </div>

        <div class="receipt-line d-flex justify-content-between">
            <span class="text-muted">Status Pembayaran</span>

            @if($transaction && $transaction->payment_status == 'paid')
                <span class="badge bg-success">Sudah Dibayar</span>
            @else
                <span class="badge bg-warning text-dark">Belum Dibayar</span>
            @endif
        </div>

        <h6 class="fw-bold mt-4 mb-3">Rincian Produk</h6>

        @foreach($orderItems as $item)
            <div class="d-flex justify-content-between gap-3 mb-2">
                <div>
                    <div class="fw-semibold">{{ $item->product_name }}</div>
                    <small class="text-muted">
                        {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                    </small>
                </div>

                <strong class="text-nowrap">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </strong>
            </div>
        @endforeach

        <hr>

        <div class="d-flex justify-content-between fs-5 fw-bold">
            <span>Total</span>
            <span class="text-danger">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>

        @if($order->expired_at)
            <div class="alert alert-warning small mt-4 mb-0">
                <i class="bi bi-clock me-1"></i>
                Batas waktu pengambilan:
                <strong>{{ \Carbon\Carbon::parse($order->expired_at)->format('d-m-Y H:i') }}</strong>
            </div>
        @endif

        <div class="alert alert-info small mt-3">
            <strong>Petunjuk pengambilan:</strong>
            Datang ke lokasi Drive Thru, tunjukkan QR Code atau kode pengambilan kepada petugas,
            kemudian lakukan pembayaran sesuai metode yang tersedia di toko.
        </div>

    </div>

    <div class="text-center no-print mt-4">
        <button onclick="window.print()" class="btn btn-danger me-2">
            <i class="bi bi-printer me-1"></i> Cetak Bukti
        </button>

        <button onclick="downloadQr()" class="btn btn-outline-dark me-2">
            <i class="bi bi-download me-1"></i> Simpan QR
        </button>

        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
            <i class="bi bi-house me-1"></i> Kembali ke Home
        </a>
    </div>

</div>

@else

{{-- ===================================================== --}}
{{-- HALAMAN HOME PEMBELI --}}
{{-- ===================================================== --}}

<div class="container py-4">

    {{-- HERO --}}
    <section class="hero mb-4">
        <div class="position-relative" style="z-index:1">
            <span class="badge bg-light text-danger mb-3">
                <i class="bi bi-lightning-fill me-1"></i> Belanja Lebih Praktis
            </span>

            <h1>
                Belanja Sembako,<br>
                Ambil Tanpa Antre.
            </h1>

            <p class="mt-3">
                Pesan kebutuhan sehari-hari dari rumah, pilih produk,
                checkout, lalu ambil pesanan melalui layanan Drive Thru.
            </p>

            <a href="#produk" class="btn btn-light text-danger fw-bold mt-2">
                Mulai Belanja <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <i class="bi bi-basket2-fill hero-icon"></i>
    </section>


    {{-- INFORMASI TOKO --}}
    <div class="row g-3 mb-5">

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="bi bi-shop"></i>
                </div>

                <div class="fw-bold">
                    {{ $settings['store_name'] ?? 'SWAMALL Drive Thru Store' }}
                </div>

                <small class="text-muted">
                    {{ $settings['store_address'] ?? 'Alamat toko belum diatur.' }}
                </small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="bi bi-clock"></i>
                </div>

                <div class="fw-bold mb-1">Status Operasional</div>

                <span class="badge {{ $canOrder ? 'status-open' : 'status-closed' }}">
                    <i class="bi bi-circle-fill me-1" style="font-size:7px"></i>
                    {{ $storeStatusText }}
                </span>

                @if($operating && $operating->is_open)
                    <div class="small text-muted mt-2">
                        {{ substr($operating->open_time, 0, 5) }} -
                        {{ substr($operating->close_time, 0, 5) }}
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="bi bi-telephone"></i>
                </div>

                <div class="fw-bold">Hubungi Toko</div>

                <div class="small text-muted">
                    {{ $settings['store_phone'] ?? 'Nomor telepon belum tersedia' }}
                </div>

                <div class="small text-muted">
                    {{ $settings['store_email'] ?? '' }}
                </div>
            </div>
        </div>

    </div>


    {{-- PRODUK --}}
    <section id="produk">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">
            <div>
                <h3 class="section-title mb-1">Produk Pilihan</h3>
                <div class="section-subtitle">
                    Temukan kebutuhan sembako yang kamu perlukan.
                </div>
            </div>

            <div style="min-width:220px">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                        class="form-control"
                        id="productSearch"
                        placeholder="Cari produk...">
                </div>
            </div>
        </div>


        {{-- KATEGORI --}}
        <div class="d-flex gap-2 overflow-auto pb-3 mb-3" id="categoryFilters">
            <button class="category-btn active" data-category="all">
                Semua Produk
            </button>

            @foreach($categories as $category)
                <button class="category-btn" data-category="{{ $category->id }}">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>


        {{-- DAFTAR PRODUK --}}
        <div class="row g-3" id="productList">

            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3 product-item"
                    data-id="{{ $product->id }}"
                    data-category="{{ $product->category_id }}"
                    data-name="{{ strtolower($product->name) }}">

                    <div class="product-card">

                        <div class="product-image">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy">
                            @else
                                <i class="bi bi-image product-placeholder"></i>
                            @endif
                        </div>

                        <div class="product-info">

                            <div class="small text-muted mb-1">
                                {{ $product->category_name ?? 'Umum' }}
                            </div>

                            <div class="product-name">
                                {{ $product->name }}
                            </div>

                            <div class="product-price mt-2">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <div class="product-stock mb-3">
                                Stok: {{ $product->stock }} {{ $product->unit }}
                            </div>

                            @if($canOrder && $product->stock > 0)
                                <button class="btn btn-primary-custom w-100 btn-sm add-cart"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-stock="{{ $product->stock }}"
                                    data-unit="{{ $product->unit }}">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah
                                </button>
                            @else
                                <button class="btn btn-secondary w-100 btn-sm" disabled>
                                    {{ $product->stock <= 0 ? 'Stok Habis' : 'Tidak Tersedia' }}
                                </button>
                            @endif

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-basket"></i>
                        Belum ada produk tersedia.
                    </div>
                </div>
            @endforelse

        </div>

        <div id="noProductResult" class="empty-state d-none">
            <i class="bi bi-search"></i>
            Produk tidak ditemukan.
        </div>

    </section>


    {{-- CARA BELANJA --}}
    <section class="mt-5">
        <div class="text-center mb-4">
            <h3 class="section-title">Cara Belanja</h3>
            <p class="section-subtitle">Empat langkah mudah menggunakan SWAMALL Drive Thru.</p>
        </div>

        <div class="row g-3">

            <div class="col-6 col-md-3">
                <div class="info-card text-center">
                    <div class="info-icon mx-auto">
                        <i class="bi bi-basket"></i>
                    </div>
                    <div class="fw-bold">1. Pilih Produk</div>
                    <small class="text-muted">Pilih kebutuhan sembako.</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="info-card text-center">
                    <div class="info-icon mx-auto">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <div class="fw-bold">2. Checkout</div>
                    <small class="text-muted">Isi nama dan nomor telepon.</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="info-card text-center">
                    <div class="info-icon mx-auto">
                        <i class="bi bi-qr-code"></i>
                    </div>
                    <div class="fw-bold">3. Simpan Kode</div>
                    <small class="text-muted">Dapatkan QR dan kode pengambilan.</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="info-card text-center">
                    <div class="info-icon mx-auto">
                        <i class="bi bi-car-front"></i>
                    </div>
                    <div class="fw-bold">4. Ambil Pesanan</div>
                    <small class="text-muted">Datang dan bayar di Drive Thru.</small>
                </div>
            </div>

        </div>
    </section>

</div>


{{-- ===================================================== --}}
{{-- MODAL KERANJANG --}}
{{-- ===================================================== --}}
<div class="modal fade" id="cartModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-cart3 text-danger me-2"></i>Keranjang Belanja
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div id="cartEmpty" class="empty-state">
                    <i class="bi bi-cart-x"></i>
                    Keranjang masih kosong.
                </div>

                <div class="table-responsive" id="cartTableWrapper">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th style="width:130px">Jumlah</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="cartItems"></tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between border-top pt-3">
                    <span class="fw-bold">Total Belanja</span>
                    <strong class="text-danger fs-5" id="cartTotal">Rp 0</strong>
                </div>

                <div class="small text-muted mt-2">
                    Minimal transaksi:
                    Rp {{ number_format((float)($settings['minimum_order'] ?? 0), 0, ',', '.') }}
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Lanjut Belanja
                </button>

                <button type="button" class="btn btn-danger" id="checkoutButton" disabled>
                    Lanjut Checkout <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>

        </div>
    </div>
</div>


{{-- ===================================================== --}}
{{-- MODAL CHECKOUT --}}
{{-- ===================================================== --}}
<div class="modal fade" id="checkoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Informasi Pemesan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Isi informasi berikut untuk membuat pesanan.
                        Pembayaran dilakukan saat pengambilan barang.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap *</label>
                        <input type="text"
                            name="customer_name"
                            class="form-control"
                            maxlength="150"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon *</label>
                        <input type="tel"
                            name="customer_phone"
                            class="form-control"
                            maxlength="30"
                            placeholder="08xxxxxxxxxx"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Pesanan</label>
                        <textarea name="notes"
                            class="form-control"
                            rows="3"
                            maxlength="1000"
                            placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>

                    <div id="checkoutItems"></div>

                    <div class="d-flex justify-content-between border-top pt-3">
                        <strong>Total Pembayaran</strong>
                        <strong class="text-danger" id="checkoutTotal">Rp 0</strong>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Kembali
                    </button>

                    <button type="submit" class="btn btn-danger" id="submitOrder">
                        <i class="bi bi-check-circle me-1"></i> Buat Pesanan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endif


{{-- FOOTER --}}
<footer class="footer">
    <div class="container">
        <div class="row g-3">

            <div class="col-md-6">
                <h5 class="text-white fw-bold">
                    <i class="bi bi-shop-window text-danger"></i>
                    SWAMALL Drive Thru
                </h5>

                <p class="small mb-0">
                    {{ $settings['store_description'] ?? 'Belanja kebutuhan sehari-hari lebih praktis melalui layanan Drive Thru.' }}
                </p>
            </div>

            <div class="col-md-6 text-md-end">
                <div class="fw-bold text-white">
                    {{ $settings['store_name'] ?? 'SWAMALL Drive Thru Store' }}
                </div>

                <div class="small">{{ $settings['store_address'] ?? '' }}</div>
                <div class="small">{{ $settings['store_phone'] ?? '' }}</div>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="small text-center">
            &copy; {{ date('Y') }} SWAMALL Drive Thru. All Rights Reserved.
        </div>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@if(isset($order))

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    const qrPayload = JSON.stringify({
        order_code: @json($order->order_code),
        pickup_code: @json($order->pickup_code)
    });

    const qrElement = document.getElementById('orderQr');

    if (qrElement && window.QRCode) {
        new QRCode(qrElement, {
            text: qrPayload,
            width: 190,
            height: 190,
            colorDark: '#222222',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
    }

    function downloadQr() {
        const canvas = document.querySelector('#orderQr canvas');
        const image = document.querySelector('#orderQr img');

        let url = null;

        if (canvas) {
            url = canvas.toDataURL('image/png');
        } else if (image) {
            url = image.src;
        }

        if (!url) {
            alert('QR Code belum tersedia.');
            return;
        }

        const link = document.createElement('a');
        link.href = url;
        link.download = 'QR-{{ $order->order_code }}.png';
        link.click();
    }
</script>

@else

<script>
    const cart = {};

    const minimumOrder = Number(@json((float)($settings['minimum_order'] ?? 0)));

    const rupiah = value => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(value);

    function cartSummary() {
        let total = 0;
        let count = 0;

        Object.values(cart).forEach(item => {
            total += item.price * item.quantity;
            count += item.quantity;
        });

        return { total, count };
    }

    function updateCart() {
        const summary = cartSummary();

        document.getElementById('cartCount').textContent = summary.count;
        document.getElementById('cartTotal').textContent = rupiah(summary.total);
        document.getElementById('checkoutTotal').textContent = rupiah(summary.total);

        const cartItems = document.getElementById('cartItems');
        const cartEmpty = document.getElementById('cartEmpty');
        const cartTable = document.getElementById('cartTableWrapper');
        const checkoutButton = document.getElementById('checkoutButton');

        cartItems.innerHTML = '';

        const items = Object.values(cart);

        cartEmpty.classList.toggle('d-none', items.length > 0);
        cartTable.classList.toggle('d-none', items.length === 0);

        items.forEach(item => {
            const subtotal = item.price * item.quantity;

            const row = document.createElement('tr');

            const nameCell = document.createElement('td');
            const name = document.createElement('div');
            name.className = 'fw-semibold';
            name.textContent = item.name;
            const unit = document.createElement('small');
            unit.className = 'text-muted';
            unit.textContent = item.unit;
            nameCell.append(name, unit);

            const priceCell = document.createElement('td');
            priceCell.textContent = rupiah(item.price);

            const qtyCell = document.createElement('td');
            const qtyInput = document.createElement('input');
            qtyInput.type = 'number';
            qtyInput.min = '1';
            qtyInput.max = String(item.stock);
            qtyInput.value = String(item.quantity);
            qtyInput.className = 'form-control form-control-sm';
            qtyInput.addEventListener('change', () => {
                setQuantity(item.id, qtyInput.value);
            });
            qtyCell.appendChild(qtyInput);

            const subtotalCell = document.createElement('td');
            subtotalCell.className = 'fw-semibold text-nowrap';
            subtotalCell.textContent = rupiah(subtotal);

            const actionCell = document.createElement('td');
            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn btn-sm btn-outline-danger';
            removeButton.innerHTML = '<i class="bi bi-trash"></i>';
            removeButton.addEventListener('click', () => removeCart(item.id));
            actionCell.appendChild(removeButton);

            row.append(nameCell, priceCell, qtyCell, subtotalCell, actionCell);
            cartItems.appendChild(row);
        });

        checkoutButton.disabled = items.length === 0 || summary.total < minimumOrder;
    }

    function addCart(button) {
        const id = button.dataset.id;
        const stock = Number(button.dataset.stock);

        if (cart[id]) {
            if (cart[id].quantity >= stock) {
                alert('Jumlah sudah mencapai batas stok.');
                return;
            }

            cart[id].quantity++;
        } else {
            cart[id] = {
                id: id,
                name: button.dataset.name,
                price: Number(button.dataset.price),
                stock: stock,
                unit: button.dataset.unit,
                quantity: 1
            };
        }

        updateCart();
    }

    function setQuantity(id, quantity) {
        quantity = parseInt(quantity);

        if (!Number.isInteger(quantity) || quantity < 1) {
            removeCart(id);
            return;
        }

        if (quantity > cart[id].stock) {
            quantity = cart[id].stock;
            alert('Jumlah melebihi stok yang tersedia.');
        }

        cart[id].quantity = quantity;
        updateCart();
    }

    function removeCart(id) {
        delete cart[id];
        updateCart();
    }

    document.querySelectorAll('.add-cart').forEach(button => {
        button.addEventListener('click', () => addCart(button));
    });

    // FILTER KATEGORI
    document.querySelectorAll('.category-btn').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.category-btn').forEach(item => {
                item.classList.remove('active');
            });

            button.classList.add('active');
            filterProducts();
        });
    });

    // SEARCH PRODUK
    document.getElementById('productSearch').addEventListener('input', filterProducts);

    function filterProducts() {
        const keyword = document.getElementById('productSearch').value.toLowerCase();
        const activeCategory = document.querySelector('.category-btn.active').dataset.category;

        let visible = 0;

        document.querySelectorAll('.product-item').forEach(item => {
            const matchName = item.dataset.name.includes(keyword);
            const matchCategory = activeCategory === 'all' ||
                item.dataset.category === activeCategory;

            const show = matchName && matchCategory;

            item.classList.toggle('d-none', !show);

            if (show) visible++;
        });

        document.getElementById('noProductResult').classList.toggle('d-none', visible > 0);
    }

    // PINDAH KE CHECKOUT
    document.getElementById('checkoutButton').addEventListener('click', () => {
        const summary = cartSummary();

        if (summary.total < minimumOrder) {
            alert('Minimal transaksi adalah ' + rupiah(minimumOrder));
            return;
        }

        const checkoutItems = document.getElementById('checkoutItems');
        checkoutItems.innerHTML = '';

        Object.values(cart).forEach(item => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'items[' + item.id + ']';
            input.value = item.quantity;
            checkoutItems.appendChild(input);
        });

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('cartModal')
        ).hide();

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('checkoutModal')
        ).show();
    });

    // CEGAH DOUBLE SUBMIT
    document.getElementById('checkoutForm').addEventListener('submit', function() {
        const button = document.getElementById('submitOrder');

        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';
    });

    updateCart();
</script>

@endif

</body>
</html>
