
   @extends('admin.master')
   @section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

   
    <?php var_dump($products) ?>


<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Produk</h4>
            <p class="text-muted mb-0">Kelola produk, harga, dan stok Quick Order.</p>
        </div>

        <button class="btn btn-danger" data-bs-toggle="modal"
            data-bs-target="#modalTambahProduk">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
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
                    <small class="text-muted">Total Produk</small>
                    <h3 class="fw-bold mb-0">{{ $total }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Produk Aktif</small>
                    <h3 class="fw-bold text-success mb-0">
                        {{ collect($products)->where('status', 1)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Stok Menipis</small>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ collect($products)->where('stock', '>', 0)->filter(fn($p) => $p->stock <= $p->min_stock)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Stok Habis</small>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ collect($products)->where('stock', 0)->count() }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form action="{{ route('produk.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari nama produk atau SKU..."
                            value="{{ $search }}">
                    </div>

                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $category == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="1" {{ $status === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $status === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-danger flex-fill">
                            <i class="bi bi-search"></i> Cari
                        </button>
                        <a href="{{ route('produk.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABEL PRODUK --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Daftar Produk</h6>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="55">No</th>
                        <th>Produk</th>
                        <th>SKU</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $index => $product)
                        <tr>
                            <td>{{ ($currentPage - 1) * $perPage + $index + 1 }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                            width="48" height="48"
                                            class="rounded border"
                                            style="object-fit:cover">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                            style="width:48px;height:48px">
                                            <i class="bi bi-image text-muted fs-4"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <div class="fw-semibold">{{ $product->name }}</div>
                                        <small class="text-muted">{{ $product->unit }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->kategori ?? '-' }}</td>

                            <td class="fw-semibold">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($product->stock == 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif($product->stock <= $product->min_stock)
                                    <span class="badge bg-warning text-dark">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($product->status)
                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary btn-edit"
                                        data-id="{{ $product->id }}"
                                        data-category="{{ $product->category_id }}"
                                        data-name="{{ $product->name }}"
                                        data-sku="{{ $product->sku }}"
                                        data-unit="{{ $product->unit }}"
                                        data-description="{{ $product->description }}"
                                        data-price="{{ $product->price }}"
                                        data-stock="{{ $product->stock }}"
                                        data-min-stock="{{ $product->min_stock }}"
                                        data-status="{{ $product->status }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger btn-delete"
                                        data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                                Data produk tidak ditemukan.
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
                    –
                    {{ min($currentPage * $perPage, $total) }}
                    dari {{ $total }} produk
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

    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>
{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambahProduk" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('produk.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">SKU / Kode Produk</label>
                            <input type="text" name="sku" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="unit" class="form-control"
                                placeholder="pcs, kg, liter, karung" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Harga</label>
                            <input type="number" name="price" class="form-control"
                                min="0" step="0.01" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stock" class="form-control"
                                min="0" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Stok Minimum</label>
                            <input type="number" name="min_stock" class="form-control"
                                min="0" value="5" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Foto Produk</label>
                            <input type="file" name="image" class="form-control"
                                accept="image/png,image/jpeg,image/webp">
                            <small class="text-muted">Maksimal 2 MB.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="1" selected>Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control"
                                rows="3"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan Produk</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal fade" id="modalEditProduk" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="formEditProduk" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="name" id="edit_name"
                                class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">SKU / Kode Produk</label>
                            <input type="text" name="sku" id="edit_sku"
                                class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" id="edit_category"
                                class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="unit" id="edit_unit"
                                class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Harga</label>
                            <input type="number" name="price" id="edit_price"
                                class="form-control" min="0" step="0.01" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stock" id="edit_stock"
                                class="form-control" min="0" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Stok Minimum</label>
                            <input type="number" name="min_stock" id="edit_min_stock"
                                class="form-control" min="0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Foto Produk Baru</label>
                            <input type="file" name="image" class="form-control"
                                accept="image/png,image/jpeg,image/webp">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status"
                                class="form-select" required>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" id="edit_description"
                                class="form-control" rows="3"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS --}}
<div class="modal fade" id="modalHapusProduk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formHapusProduk" method="POST">
            @csrf
            @method('DELETE')

            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-circle text-danger display-4"></i>
                    <h5 class="fw-bold mt-3">Hapus Produk?</h5>
                    <p class="text-muted mb-0" id="hapusProdukText"></p>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // EDIT PRODUK
    document.querySelectorAll('.btn-edit').forEach(function (button) {
        button.addEventListener('click', function () {

            const data = this.dataset;

            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_sku').value = data.sku;
            document.getElementById('edit_category').value = data.category;
            document.getElementById('edit_unit').value = data.unit;
            document.getElementById('edit_description').value = data.description || '';
            document.getElementById('edit_price').value = data.price;
            document.getElementById('edit_stock').value = data.stock;
            document.getElementById('edit_min_stock').value = data.minStock;
            document.getElementById('edit_status').value = data.status;

            document.getElementById('formEditProduk').action =
                "{{ url('produk') }}/" + data.id;

            new bootstrap.Modal(
                document.getElementById('modalEditProduk')
            ).show();
        });
    });

    // HAPUS PRODUK
    document.querySelectorAll('.btn-delete').forEach(function (button) {
        button.addEventListener('click', function () {

            const id = this.dataset.id;
            const name = this.dataset.name;

            document.getElementById('hapusProdukText').innerText =
                'Apakah Anda yakin ingin menghapus produk ' + name + '?';

            document.getElementById('formHapusProduk').action =
                "{{ url('produk') }}/" + id;

            new bootstrap.Modal(
                document.getElementById('modalHapusProduk')
            ).show();
        });
    });

});
</script>

@endsection



