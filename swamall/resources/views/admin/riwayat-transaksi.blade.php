
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

   

<div class="content-wrapper">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Transaksi</h4>
            <p class="text-muted mb-0">
                Lihat dan pantau seluruh transaksi pembayaran.
            </p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Total Transaksi</p>
                            <h4 class="fw-bold mb-0">
                                {{ number_format($stats->total_transaksi ?? 0) }}
                            </h4>
                        </div>
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Transaksi Berhasil</p>
                            <h4 class="fw-bold text-success mb-0">
                                {{ number_format($stats->transaksi_berhasil ?? 0) }}
                            </h4>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Transaksi Pending</p>
                            <h4 class="fw-bold text-warning mb-0">
                                {{ number_format($stats->transaksi_pending ?? 0) }}
                            </h4>
                        </div>
                        <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Total Pendapatan</p>
                            <h4 class="fw-bold text-success mb-0">
                                Rp {{ number_format($stats->total_pendapatan ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('riwayat-transaksi.index') }}" method="GET">

                <div class="row g-3">

                    <div class="col-12 col-lg-4">
                        <label class="form-label small fw-semibold">
                            Pencarian
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Kode transaksi, pesanan, pelanggan..."
                                value="{{ $search }}"
                            >
                        </div>
                    </div>

                    <div class="col-6 col-lg-2">
                        <label class="form-label small fw-semibold">
                            Dari Tanggal
                        </label>
                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ $startDate }}"
                        >
                    </div>

                    <div class="col-6 col-lg-2">
                        <label class="form-label small fw-semibold">
                            Sampai Tanggal
                        </label>
                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ $endDate }}"
                        >
                    </div>

                    <div class="col-6 col-lg-2">
                        <label class="form-label small fw-semibold">
                            Metode Pembayaran
                        </label>
                        <select name="payment_method_id" class="form-select">
                            <option value="">Semua Metode</option>

                            @foreach($paymentMethods as $method)
                                <option
                                    value="{{ $method->id }}"
                                    {{ (string) $paymentMethodId === (string) $method->id ? 'selected' : '' }}
                                >
                                    {{ $method->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-lg-2">
                        <label class="form-label small fw-semibold">
                            Status
                        </label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>
                                Berhasil
                            </option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>
                                Gagal
                            </option>
                            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>
                                Dibatalkan
                            </option>
                        </select>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2">
                        <a href="{{ route('riwayat-transaksi.index') }}"
                           class="btn btn-light border">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i>
                            Filter
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-0">Daftar Transaksi</h6>
                    <small class="text-muted">
                        Menampilkan {{ $transactions->total() }} transaksi
                    </small>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No.</th>
                        <th>Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Metode Pembayaran</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $index => $transaction)

                        <tr>
                            <td class="ps-3">
                                {{ $transactions->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $transaction->transaction_code }}
                                </div>
                                <small class="text-muted">
                                    {{ $transaction->order_code ?? '-' }}
                                </small>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $transaction->customer_name ?? '-' }}
                                </div>
                                <small class="text-muted">
                                    {{ $transaction->customer_phone ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $transaction->payment_method ?? '-' }}
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                <div>
                                    {{ \Carbon\Carbon::parse($transaction->paid_at ?? $transaction->created_at)->format('d/m/Y') }}
                                </div>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($transaction->paid_at ?? $transaction->created_at)->format('H:i') }}
                                </small>
                            </td>

                            <td>
                                @if($transaction->payment_status === 'paid')
                                    <span class="badge bg-success-subtle text-success">
                                        Berhasil
                                    </span>
                                @elseif($transaction->payment_status === 'pending')
                                    <span class="badge bg-warning-subtle text-warning">
                                        Pending
                                    </span>
                                @elseif($transaction->payment_status === 'failed')
                                    <span class="badge bg-danger-subtle text-danger">
                                        Gagal
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary btn-detail"
                                    data-id="{{ $transaction->id }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailTransactionModal"
                                >
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </button>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-receipt text-muted fs-1"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Belum ada transaksi ditemukan.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="card-body border-top">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <small class="text-muted">
                    Menampilkan
                    {{ $transactions->firstItem() ?? 0 }}
                    -
                    {{ $transactions->lastItem() ?? 0 }}
                    dari
                    {{ $transactions->total() }} transaksi
                </small>

                {{ $transactions->links('pagination::bootstrap-5') }}

            </div>
        </div>

    </div>

</div>

{{-- MODAL DETAIL TRANSAKSI --}}
<div class="modal fade" id="detailTransactionModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">Detail Transaksi</h5>
                    <small class="text-muted" id="detailTransactionCode">
                        Memuat transaksi...
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="transactionDetailContent">

                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                    <p class="text-muted mt-2 mb-0">Memuat data transaksi...</p>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-light border"
                        data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>


    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const detailUrl = @json(url('/riwayat-transaksi'));
    const detailContent = document.getElementById('transactionDetailContent');
    const detailCode = document.getElementById('detailTransactionCode');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function rupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function statusBadge(status) {
        const statuses = {
            paid: ['Berhasil', 'success'],
            pending: ['Pending', 'warning'],
            failed: ['Gagal', 'danger'],
            cancelled: ['Dibatalkan', 'secondary']
        };

        const item = statuses[status] || ['Tidak diketahui', 'secondary'];

        return `<span class="badge bg-${item[1]}-subtle text-${item[1]}">
                    ${item[0]}
                </span>`;
    }

    document.querySelectorAll('.btn-detail').forEach(button => {

        button.addEventListener('click', async function () {

            const id = this.dataset.id;

            detailContent.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                    <p class="text-muted mt-2">Memuat data transaksi...</p>
                </div>
            `;

            try {

                const response = await fetch(
                    `${detailUrl}/${id}/detail`,
                    {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal mengambil transaksi.');
                }

                const t = result.transaction;
                const items = result.items || [];

                detailCode.textContent = t.transaction_code || '-';

                const itemRows = items.map((item, index) => `
                    <tr>
                        <td>${index + 1}</td>
                        <td>
                            <div class="fw-semibold">
                                ${escapeHtml(item.product_name)}
                            </div>
                            <small class="text-muted">
                                ${escapeHtml(item.product_sku || '-')}
                            </small>
                        </td>
                        <td class="text-center">
                            ${escapeHtml(item.quantity)} ${escapeHtml(item.unit || '')}
                        </td>
                        <td class="text-end">
                            ${rupiah(item.price)}
                        </td>
                        <td class="text-end fw-semibold">
                            ${rupiah(item.subtotal)}
                        </td>
                    </tr>
                `).join('');

                detailContent.innerHTML = `

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <small class="text-muted">Informasi Pelanggan</small>
                                <h6 class="fw-bold mt-2 mb-1">
                                    ${escapeHtml(t.customer_name || '-')}
                                </h6>
                                <div class="text-muted small">
                                    ${escapeHtml(t.customer_phone || '-')}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <small class="text-muted">Informasi Pembayaran</small>
                                <h6 class="fw-bold mt-2 mb-1">
                                    ${escapeHtml(t.payment_method || '-')}
                                </h6>
                                <div class="small">
                                    ${statusBadge(t.payment_status)}
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                        <div>
                            <small class="text-muted">Kode Pesanan</small>
                            <div class="fw-semibold">
                                ${escapeHtml(t.order_code || '-')}
                            </div>
                        </div>

                        <div class="text-md-end">
                            <small class="text-muted">Tanggal Pembayaran</small>
                            <div class="fw-semibold">
                                ${escapeHtml(t.paid_at || t.created_at || '-')}
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3">Item Pesanan</h6>

                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Produk</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${itemRows || `
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            Tidak ada item pesanan.
                                        </td>
                                    </tr>
                                `}
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-md-7">

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal</span>
                                <span>${rupiah(t.subtotal)}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Diskon</span>
                                <span>${rupiah(t.discount)}</span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Total Pembayaran</span>
                                <span class="text-primary">${rupiah(t.total_amount)}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Uang Diterima</span>
                                <span>${rupiah(t.paid_amount)}</span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Kembalian</span>
                                <span class="text-success fw-semibold">
                                    ${rupiah(t.change_amount)}
                                </span>
                            </div>

                        </div>
                    </div>

                    ${t.notes ? `
                        <div class="alert alert-light border mt-4 mb-0">
                            <small class="text-muted d-block mb-1">Catatan Transaksi</small>
                            ${escapeHtml(t.notes)}
                        </div>
                    ` : ''}

                `;

            } catch (error) {

                detailCode.textContent = 'Gagal memuat transaksi';

                detailContent.innerHTML = `
                    <div class="alert alert-danger mb-0">
                        ${escapeHtml(error.message)}
                    </div>
                `;

            }

        });

    });

});
</script>
   @endsection