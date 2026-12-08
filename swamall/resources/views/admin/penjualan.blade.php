@extends('admin.master')
@section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">




    <div class="main-panel">
        <div class="content-wrapper">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Laporan Penjualan</h4>
                    <p class="text-muted mb-0">Pantau pendapatan dan performa penjualan toko.</p>
                </div>

                <a href="{{ route('penjualan.export', request()->query()) }}"
                    class="btn btn-success">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                    Export CSV
                </a>
            </div>

            {{-- FILTER PERIODE --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('penjualan.index') }}">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Periode Laporan</label>
                                <select name="period" id="periodFilter" class="form-select">
                                    <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Hari Ini</option>
                                    <option value="7days" {{ $period == '7days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                    <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                                    <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                                    <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Periode Khusus</option>
                                </select>
                            </div>

                            <div class="col-md-3 custom-date-field {{ $period == 'custom' ? '' : 'd-none' }}">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control"
                                    value="{{ $period == 'custom' ? $startDate : '' }}">
                            </div>

                            <div class="col-md-3 custom-date-field {{ $period == 'custom' ? '' : 'd-none' }}">
                                <label class="form-label">Tanggal Akhir</label>
                                <input type="date" name="end_date" class="form-control"
                                    value="{{ $period == 'custom' ? $endDate : '' }}">
                            </div>

                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-filter"></i> Terapkan Filter
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="mt-2">
                        <small class="text-muted">
                            Periode:
                            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
                            -
                            {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                        </small>
                    </div>
                </div>
            </div>

            {{-- STATISTICS --}}
            <div class="row g-3 mb-4">
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">Total Pendapatan</small>
                                <i class="bi bi-wallet2 text-success fs-5"></i>
                            </div>
                            <h4 class="fw-bold mt-2 mb-0">
                                Rp{{ number_format($stats->total_pendapatan ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">Total Transaksi</small>
                                <i class="bi bi-receipt text-primary fs-5"></i>
                            </div>
                            <h4 class="fw-bold mt-2 mb-0">
                                {{ number_format($stats->total_transaksi ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">Rata-rata Transaksi</small>
                                <i class="bi bi-graph-up text-warning fs-5"></i>
                            </div>
                            <h4 class="fw-bold mt-2 mb-0">
                                Rp{{ number_format($stats->rata_transaksi ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">Produk Terjual</small>
                                <i class="bi bi-basket text-danger fs-5"></i>
                            </div>
                            <h4 class="fw-bold mt-2 mb-0">
                                {{ number_format($stats->produk_terjual ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CHARTS --}}
            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="fw-bold mb-1">Grafik Pendapatan</h6>
                                <small class="text-muted">Pendapatan berdasarkan tanggal pembayaran.</small>
                            </div>
                            <div style="height: 300px;">
                                <canvas id="salesRevenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="fw-bold mb-1">Penjualan per Kategori</h6>
                                <small class="text-muted">Distribusi nilai penjualan.</small>
                            </div>
                            <div style="height: 300px;">
                                <canvas id="salesCategoryChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOP PRODUCTS --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-1">Produk Terlaris</h6>
                    <p class="text-muted small mb-3">10 produk dengan jumlah penjualan tertinggi.</p>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">No</th>
                                    <th>Produk</th>
                                    <th>SKU</th>
                                    <th>Terjual</th>
                                    <th class="text-end">Total Penjualan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topProducts as $index => $product)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $product->product_name }}</td>
                                    <td>{{ $product->product_sku }}</td>
                                    <td>
                                        {{ number_format($product->jumlah_terjual, 0, ',', '.') }}
                                        {{ $product->unit }}
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp{{ number_format($product->total_penjualan, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada penjualan pada periode ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- SALES TRANSACTIONS --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold mb-1">Detail Penjualan</h6>
                            <small class="text-muted">Daftar transaksi yang sudah dibayar.</small>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('penjualan.index') }}" class="mb-3">
                        <input type="hidden" name="period" value="{{ $period }}">
                        @if($period == 'custom')
                        <input type="hidden" name="start_date" value="{{ $startDate }}">
                        <input type="hidden" name="end_date" value="{{ $endDate }}">
                        @endif

                        <div class="row g-2">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari kode transaksi, pesanan, atau pelanggan..."
                                    value="{{ $search }}">
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-outline-primary w-100">
                                    <i class="bi bi-search"></i> Cari Transaksi
                                </button>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('penjualan.index', ['period' => $period, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                                    class="btn btn-outline-secondary w-100">
                                    Reset Pencarian
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Transaksi</th>
                                    <th>Kode Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Metode</th>
                                    <th class="text-end">Total</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($sales as $index => $sale)
                                <tr>
                                    <td>{{ (($page - 1) * $limit) + $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $sale->transaction_code }}</td>
                                    <td>{{ $sale->order_code }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $sale->customer_name }}</div>
                                        <small class="text-muted">{{ $sale->customer_phone }}</small>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($sale->paid_at)->format('d/m/Y H:i') }}
                                    </td>
                                    <td>{{ $sale->payment_method ?? '-' }}</td>
                                    <td class="text-end fw-semibold">
                                        Rp{{ number_format($sale->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td><span class="badge bg-success">Lunas</span></td>
                                    <td class="text-center">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            onclick="showSaleDetail({{ $sale->id }})">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        Tidak ada transaksi penjualan.
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                        <small class="text-muted">
                            Menampilkan {{ $total > 0 ? (($page - 1) * $limit) + 1 : 0 }}
                            - {{ min($page * $limit, $total) }} dari {{ $total }} transaksi
                        </small>

                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item {{ $page <= 1 ? 'disabled' : '' }}">
                                    <a class="page-link"
                                        href="{{ request()->fullUrlWithQuery(['page' => max(1, $page - 1)]) }}">
                                        Previous
                                    </a>
                                </li>

                                @for($i = 1; $i <= $totalPages; $i++)
                                    <li class="page-item {{ $page == $i ? 'active' : '' }}">
                                    <a class="page-link"
                                        href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">
                                        {{ $i }}
                                    </a>
                                    </li>
                                    @endfor

                                    <li class="page-item {{ $page >= $totalPages ? 'disabled' : '' }}">
                                        <a class="page-link"
                                            href="{{ request()->fullUrlWithQuery(['page' => min($totalPages, $page + 1)]) }}">
                                            Next
                                        </a>
                                    </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    {{-- DETAIL MODAL --}}
    <div class="modal fade" id="saleDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Detail Penjualan</h5>
                        <small class="text-muted" id="saleTransactionCode"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="saleDetailContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('periodFilter').addEventListener('change', function() {
            document.querySelectorAll('.custom-date-field').forEach(field => {
                field.classList.toggle('d-none', this.value !== 'custom');
            });
        });

        // DATA GRAFIK DARI LARAVEL
        const revenueData = @json($salesChart);
        const categoryData = @json($salesCategory);

        const revenueLabels = revenueData.map(item => item.tanggal);
        const revenueValues = revenueData.map(item => Number(item.pendapatan));

        new Chart(document.getElementById('salesRevenueChart'), {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Pendapatan',
                    data: revenueValues,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.10)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: context => 'Rp' + formatRupiah(context.raw)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => 'Rp' + formatRupiah(value)
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('salesCategoryChart'), {
            type: 'doughnut',
            data: {
                labels: categoryData.map(item => item.kategori),
                datasets: [{
                    data: categoryData.map(item => Number(item.total_penjualan))
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: context =>
                                context.label + ': Rp' + formatRupiah(context.raw)
                        }
                    }
                }
            }
        });

        async function showSaleDetail(id) {
            const modal = new bootstrap.Modal(document.getElementById('saleDetailModal'));
            const content = document.getElementById('saleDetailContent');

            content.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary"></div>
            <p class="text-muted mt-2">Memuat detail transaksi...</p>
        </div>
    `;

            modal.show();

            try {
                const response = await fetch(`{{ url('penjualan') }}/${id}/detail`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal mengambil detail transaksi.');
                }

                const sale = result.sale;
                const items = result.items;

                document.getElementById('saleTransactionCode').textContent =
                    sale.transaction_code;

                let rows = '';

                items.forEach(item => {
                    rows += `
                <tr>
                    <td>
                        <div class="fw-semibold">${escapeHtml(item.product_name)}</div>
                        <small class="text-muted">${escapeHtml(item.product_sku ?? '')}</small>
                    </td>
                    <td class="text-center">${item.quantity} ${escapeHtml(item.unit ?? '')}</td>
                    <td class="text-end">Rp${formatRupiah(item.price)}</td>
                    <td class="text-end">Rp${formatRupiah(item.subtotal)}</td>
                </tr>
            `;
                });

                content.innerHTML = `
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <small class="text-muted">Pelanggan</small>
                    <div class="fw-semibold">${escapeHtml(sale.customer_name)}</div>
                    <small>${escapeHtml(sale.customer_phone)}</small>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Kode Pesanan</small>
                    <div class="fw-semibold">${escapeHtml(sale.order_code)}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Kode Pickup</small>
                    <div class="fw-semibold">${escapeHtml(sale.pickup_code)}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Metode Pembayaran</small>
                    <div class="fw-semibold">${escapeHtml(sale.payment_method ?? '-')}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Tanggal Pembayaran</small>
                    <div>${escapeHtml(sale.paid_at ?? '-')}</div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>

            <div class="ms-auto" style="max-width: 320px;">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span>Rp${formatRupiah(sale.subtotal)}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Diskon</span>
                    <span>Rp${formatRupiah(sale.discount)}</span>
                </div>
                <div class="d-flex justify-content-between mb-2 fw-bold">
                    <span>Total</span>
                    <span>Rp${formatRupiah(sale.total_amount)}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Dibayar</span>
                    <span>Rp${formatRupiah(sale.paid_amount)}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Kembalian</span>
                    <span>Rp${formatRupiah(sale.change_amount)}</span>
                </div>
            </div>
        `;

            } catch (error) {
                content.innerHTML = `
            <div class="alert alert-danger">${escapeHtml(error.message)}</div>
        `;
            }
        }

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID').format(Number(value || 0));
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char];
            });
        }
    </script>




    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>
@endsection