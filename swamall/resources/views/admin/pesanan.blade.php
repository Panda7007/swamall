
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

 

<div class="main-panel">
    <div class="content-wrapper">

        {{-- NOTIFICATION --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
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

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Manajemen Pesanan</h4>
                <p class="text-muted mb-0">Kelola pesanan dan pembayaran pelanggan.</p>
            </div>
        </div>

        {{-- STATISTICS --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Total Pesanan</small>
                        <h3 class="fw-bold mb-0">{{ $stats->total_pesanan ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Pesanan Baru</small>
                        <h3 class="fw-bold text-primary mb-0">{{ $stats->pesanan_baru ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Diproses</small>
                        <h3 class="fw-bold text-warning mb-0">{{ $stats->diproses ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Selesai</small>
                        <h3 class="fw-bold text-success mb-0">{{ $stats->selesai ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Dibatalkan</small>
                        <h3 class="fw-bold text-danger mb-0">{{ $stats->dibatalkan ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('pesanan.index') }}">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Cari kode, nama, atau nomor HP..."
                                   value="{{ $search }}">
                        </div>

                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="new" {{ $status == 'new' ? 'selected' : '' }}>Pesanan Baru</option>
                                <option value="processing" {{ $status == 'processing' ? 'selected' : '' }}>Diproses</option>
                                <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button class="btn btn-primary flex-fill">
                                <i class="bi bi-search"></i> Cari
                            </button>
                            <a href="{{ route('pesanan.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Kode Pickup</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $index => $order)
                                <tr>
                                    <td>{{ $offset = (($page - 1) * $limit) + $index + 1 }}</td>

                                    <td>
                                        <span class="fw-semibold">{{ $order->order_code }}</span>
                                    </td>

                                    <td>
                                        <div class="fw-semibold">{{ $order->customer_name }}</div>
                                        <small class="text-muted">{{ $order->customer_phone }}</small>
                                    </td>

                                    <td>
                                        <span class="badge bg-dark">{{ $order->pickup_code }}</span>
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="fw-semibold">
                                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if($order->payment_status == 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif($order->payment_status == 'pending')
                                            <span class="badge bg-warning text-dark">Belum Bayar</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($order->payment_status) }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($order->order_status == 'new')
                                            <span class="badge bg-primary">Baru</span>
                                        @elseif($order->order_status == 'processing')
                                            <span class="badge bg-warning text-dark">Diproses</span>
                                        @elseif($order->order_status == 'completed')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                onclick="showOrderDetail({{ $order->id }})">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        Belum ada data pesanan.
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
                        - {{ min($page * $limit, $total) }} dari {{ $total }} pesanan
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

{{-- DETAIL MODAL --}}
<div class="modal fade" id="orderDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">Detail Pesanan</h5>
                    <small class="text-muted" id="detailOrderCode">Memuat...</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="orderDetailContent" class="text-center py-4">
                    <div class="spinner-border text-primary"></div>
                </div>

                <div id="orderActionContent" class="d-none">
                    <hr>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <form id="paymentForm" method="POST">
                                @csrf

                                <h6 class="fw-bold mb-3">Proses Pembayaran</h6>

                                <label class="form-label">Metode Pembayaran</label>
                                <select name="payment_method_id" id="paymentMethod"
                                        class="form-select mb-2" required>
                                    @foreach(\App\Models\Order::getpaymentmethods() as $method)
                                        <option value="{{ $method->id }}">
                                            {{ $method->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <label class="form-label">Jumlah Dibayar</label>
                                <input type="number" name="paid_amount" id="paidAmount"
                                       class="form-control mb-2" min="0" step="1" required>

                                <button type="submit" id="paymentButton"
                                        class="btn btn-success w-100">
                                    <i class="bi bi-cash-coin"></i> Konfirmasi Pembayaran
                                </button>
                            </form>
                        </div>

                        <div class="col-md-6">
                            <form id="statusForm" method="POST">
                                @csrf

                                <h6 class="fw-bold mb-3">Status Pesanan</h6>

                                <select name="order_status" id="orderStatus"
                                        class="form-select mb-2" required>
                                    <option value="processing">Diproses</option>
                                    <option value="completed">Selesai</option>
                                    <option value="cancelled">Dibatalkan</option>
                                </select>

                                <button type="submit" class="btn btn-primary w-100">
                                    Simpan Status
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const orderDetailUrl = "{{ url('pesanan') }}";
const paymentUrl = "{{ url('pesanan') }}";

async function showOrderDetail(id) {
    const modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
    const content = document.getElementById('orderDetailContent');
    const actions = document.getElementById('orderActionContent');

    content.innerHTML = `
        <div class="spinner-border text-primary"></div>
        <p class="text-muted mt-2">Memuat detail pesanan...</p>
    `;

    actions.classList.add('d-none');
    modal.show();

    try {
        const response = await fetch(`${orderDetailUrl}/${id}/detail`, {
            headers: {
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil detail pesanan.');
        }

        const order = result.order;
        const items = result.items;

        document.getElementById('detailOrderCode').textContent = order.order_code;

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
                    <td class="text-end fw-semibold">Rp${formatRupiah(item.subtotal)}</td>
                </tr>
            `;
        });

        content.innerHTML = `
            <div class="row g-3 mb-3 text-start">
                <div class="col-md-6">
                    <small class="text-muted">Nama Pelanggan</small>
                    <div class="fw-semibold">${escapeHtml(order.customer_name)}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Nomor Telepon</small>
                    <div class="fw-semibold">${escapeHtml(order.customer_phone)}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Kode Pickup</small>
                    <div class="fw-bold text-primary">${escapeHtml(order.pickup_code)}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Status Pembayaran</small>
                    <div class="fw-semibold">${escapeHtml(order.payment_status)}</div>
                </div>
                <div class="col-12">
                    <small class="text-muted">Catatan</small>
                    <div>${escapeHtml(order.notes || '-')}</div>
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

            <div class="text-end">
                <small class="text-muted">Total Pembayaran</small>
                <h4 class="fw-bold text-primary">
                    Rp${formatRupiah(order.total_amount)}
                </h4>
            </div>
        `;

        document.getElementById('paymentForm').action =
            `${paymentUrl}/${id}/pembayaran`;

        document.getElementById('statusForm').action =
            `${orderDetailUrl}/${id}/status`;

        document.getElementById('orderStatus').value = order.order_status;
        document.getElementById('paidAmount').value = order.total_amount;

        const isPaid = order.payment_status === 'paid';
        const isClosed = ['completed', 'cancelled'].includes(order.order_status);

        document.getElementById('paymentButton').disabled = isPaid || isClosed;
        document.getElementById('paymentButton').textContent = isPaid
            ? 'Pembayaran Sudah Lunas'
            : 'Konfirmasi Pembayaran';

        document.getElementById('paymentMethod').disabled = isPaid || isClosed;
        document.getElementById('paidAmount').disabled = isPaid || isClosed;

        document.getElementById('orderStatus').disabled = isClosed;
        document.querySelector('#statusForm button[type="submit"]').disabled = isClosed;

        actions.classList.remove('d-none');

    } catch (error) {
        content.innerHTML = `
            <div class="alert alert-danger mb-0">
                ${escapeHtml(error.message)}
            </div>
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
        }[char];
    });
}
</script>



    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>


   @endsection