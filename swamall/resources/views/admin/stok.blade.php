
   @extends('admin.master')
   @section('main-panel')

<main class="main-content">
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Stok</h4>
            <p class="text-muted mb-0">Kelola stok masuk, stok keluar, dan penyesuaian stok produk.</p>
        </div>

        <button class="btn btn-danger" data-bs-toggle="modal"
            data-bs-target="#modalTambahStok">
            <i class="bi bi-plus-lg me-1"></i> Pergerakan Stok
        </button>
    </div>

    {{-- ALERT --}}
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

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Total Pergerakan</small>
                    <h3 class="fw-bold mb-0">{{ $stats->total_pergerakan ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Stok Masuk</small>
                    <h3 class="fw-bold text-success mb-0">{{ $stats->total_masuk ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Stok Keluar</small>
                    <h3 class="fw-bold text-danger mb-0">{{ $stats->total_keluar ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Penyesuaian</small>
                    <h3 class="fw-bold text-warning mb-0">{{ $stats->total_penyesuaian ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form action="{{ route('stok.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari nama produk atau SKU..."
                            value="{{ $search }}">
                    </div>

                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="">Semua Pergerakan</option>
                            <option value="in" {{ $type === 'in' ? 'selected' : '' }}>Stok Masuk</option>
                            <option value="out" {{ $type === 'out' ? 'selected' : '' }}>Stok Keluar</option>
                            <option value="adjustment" {{ $type === 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-danger flex-fill">
                            <i class="bi bi-search"></i> Cari
                        </button>
                        <a href="{{ route('stok.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- RIWAYAT STOK --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Riwayat Pergerakan Stok</h6>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Stok Sebelum</th>
                        <th>Stok Sesudah</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($stockMovements as $index => $movement)
                        <tr>
                            <td>{{ ($currentPage - 1) * $perPage + $index + 1 }}</td>

                            <td>
                                <div class="fw-semibold">{{ $movement->product_name }}</div>
                                <small class="text-muted">{{ $movement->sku }}</small>
                            </td>

                            <td>
                                @if($movement->movement_type === 'in')
                                    <span class="badge bg-success-subtle text-success">Stok Masuk</span>
                                @elseif($movement->movement_type === 'out')
                                    <span class="badge bg-danger-subtle text-danger">Stok Keluar</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning">Penyesuaian</span>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $movement->quantity }} {{ $movement->unit }}
                            </td>

                            <td>{{ $movement->stock_before }}</td>
                            <td>{{ $movement->stock_after }}</td>
                            <td>{{ $movement->description ?: '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($movement->created_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                                Belum ada riwayat pergerakan stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <small class="text-muted">
                    Menampilkan
                    {{ $total > 0 ? (($currentPage - 1) * $perPage) + 1 : 0 }}
                    – {{ min($currentPage * $perPage, $total) }}
                    dari {{ $total }} pergerakan stok
                </small>

                <nav>
                    <ul class="pagination pagination-sm mb-0">

                        <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                            <a class="page-link"
                                href="{{ $currentPage > 1 ? request()->fullUrlWithQuery(['page' => $currentPage - 1]) : '#' }}">
                                Previous
                            </a>
                        </li>

                        @for($i = 1; $i <= $lastPage; $i++)
                            <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">
                                <a class="page-link {{ $currentPage == $i ? 'bg-danger border-danger' : '' }}"
                                    href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        <li class="page-item {{ $currentPage >= $lastPage ? 'disabled' : '' }}">
                            <a class="page-link"
                                href="{{ $currentPage < $lastPage ? request()->fullUrlWithQuery(['page' => $currentPage + 1]) : '#' }}">
                                Next
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
        </div>
    </div>

</div>

{{-- MODAL TAMBAH PERGERAKAN STOK --}}
<div class="modal fade" id="modalTambahStok" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('stok.store') }}" method="POST">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Pergerakan Stok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Produk</label>
                        <select name="product_id" id="stock_product"
                            class="form-select" required>
                            <option value="">Pilih Produk</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    data-stock="{{ $product->stock }}"
                                    data-unit="{{ $product->unit }}">
                                    {{ $product->name }} ({{ $product->sku }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Pergerakan</label>
                        <select name="movement_type" id="stock_type"
                            class="form-select" required>
                            <option value="in">Stok Masuk</option>
                            <option value="out">Stok Keluar</option>
                            <option value="adjustment">Penyesuaian Stok</option>
                        </select>
                    </div>

                    <div class="alert alert-light border">
                        <small class="text-muted">Stok saat ini</small>
                        <div class="fw-bold fs-5" id="current_stock">-</div>
                    </div>

                    <div class="mb-3" id="quantity_group">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="quantity" id="stock_quantity"
                            class="form-control" min="1">
                    </div>

                    <div class="mb-3 d-none" id="target_group">
                        <label class="form-label">Jumlah Stok Fisik</label>
                        <input type="number" name="stock_target" id="stock_target"
                            class="form-control" min="0">
                        <small class="text-muted">
                            Masukkan jumlah stok fisik hasil penghitungan.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control"
                            rows="3" placeholder="Contoh: Pembelian barang dari supplier"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan Pergerakan</button>
                </div>
            </div>
        </form>
    </div>
</div>

</main>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const productSelect = document.getElementById('stock_product');
    const typeSelect = document.getElementById('stock_type');

    const currentStock = document.getElementById('current_stock');
    const quantityGroup = document.getElementById('quantity_group');
    const targetGroup = document.getElementById('target_group');

    const quantityInput = document.getElementById('stock_quantity');
    const targetInput = document.getElementById('stock_target');

    function updateStockForm() {
        const selected = productSelect.options[productSelect.selectedIndex];
        const stock = selected ? selected.dataset.stock : null;
        const unit = selected ? selected.dataset.unit : '';

        currentStock.textContent = stock !== null && stock !== ''
            ? stock + ' ' + unit
            : '-';

        const isAdjustment = typeSelect.value === 'adjustment';

        quantityGroup.classList.toggle('d-none', isAdjustment);
        targetGroup.classList.toggle('d-none', !isAdjustment);

        quantityInput.required = !isAdjustment;
        quantityInput.disabled = isAdjustment;

        targetInput.required = isAdjustment;
        targetInput.disabled = !isAdjustment;
    }

    productSelect.addEventListener('change', updateStockForm);
    typeSelect.addEventListener('change', updateStockForm);

    updateStockForm();
});
</script>

@endsection
