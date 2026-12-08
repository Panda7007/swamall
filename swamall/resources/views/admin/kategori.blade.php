@extends('admin.master')
@section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">

    <?php var_dump($categories) ?>



    <div class="container-fluid py-3">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Manajemen Kategori</h4>
                <p class="text-muted mb-0">
                    Kelola kategori produk Quick Order.
                </p>
            </div>

            <button class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#modalTambahKategori">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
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
            <strong>Periksa kembali input Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- SUMMARY -->
        <div class="row g-3 mb-4">

            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted">Total Kategori</small>
                                <h3 class="fw-bold mt-2 mb-0">{{ count($categories) }}</h3>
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
                                <h3 class="fw-bold mt-2 mb-0">{{ collect($categories)->where('status', 1)->count() }}</h3>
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
                                <h3 class="fw-bold mt-2 mb-0">{{ collect($categories)->where('status', 0)->count() }}</h3>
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
                                <small class="text-muted">Produk Terdaftar (Bleum Realtime)</small>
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
                            <input type="text" id="searchKategori"
                                class="form-control"
                                placeholder="Cari kategori...">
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
                    <table class="table table-hover align-middle mb-0" id="tableKategori">
                        <thead class="table-light">
                            <tr>
                                <th width="60">No</th>
                                <th>Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Produk</th>
                                <th>Status</th>
                                <th width="140">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($categories as $index => $category)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded bg-light p-2">
                                            <i class="bi {{ $category->icon ?: 'bi-grid' }} fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $category->name }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $category->description ?: '-' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $category->slug }}</td>

                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $category->total_produk }} Produk
                                    </span>
                                </td>

                                <td>
                                    @if($category->status)
                                    <span class="badge bg-success-subtle text-success">
                                        Aktif
                                    </span>
                                    @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        Nonaktif
                                    </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-edit"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}"
                                            data-description="{{ $category->description }}"
                                            data-icon="{{ $category->icon }}"
                                            data-status="{{ $category->status }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-delete"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}"
                                            data-total="{{ $category->total_produk }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


                <!-- PAGINATION -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                    <small class="text-muted">
                        Menampilkan
                        {{ $total > 0 ? (($currentPage - 1) * $perPage) + 1 : 0 }}
                        –
                        {{ min($currentPage * $perPage, $total) }}
                        dari {{ $total }} kategori
                    </small>

                    <nav>
                        <ul class="pagination pagination-sm mb-0">

                            {{-- PREVIOUS --}}
                            <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                                <a class="page-link"
                                    href="{{ $currentPage > 1 ? request()->fullUrlWithQuery(['page' => $currentPage - 1]) : '#' }}">
                                    Previous
                                </a>
                            </li>

                            {{-- NOMOR HALAMAN --}}
                            @for($i = 1; $i <= $lastPage; $i++)
                                <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">
                                <a class="page-link {{ $currentPage == $i ? 'bg-danger border-danger' : '' }}"
                                    href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">
                                    {{ $i }}
                                </a>
                                </li>
                                @endfor

                                {{-- NEXT --}}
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

    {{-- MODAL TAMBAH --}}
    <div class="modal fade" id="modalTambahKategori" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Kategori</h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Contoh: Beras" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control"
                                rows="3" placeholder="Deskripsi kategori"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Icon Bootstrap</label>
                            <input type="text" name="icon" class="form-control"
                                placeholder="Contoh: bi-basket">
                            <small class="text-muted">
                                Gunakan nama icon Bootstrap Icons tanpa awalan bi.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="1" selected>Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            Simpan Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div class="modal fade" id="modalEditKategori" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditKategori" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Kategori</h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="name" id="edit_name"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" id="edit_description"
                                class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Icon Bootstrap</label>
                            <input type="text" name="icon" id="edit_icon"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status"
                                class="form-select" required>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL HAPUS --}}
    <div class="modal fade" id="modalHapusKategori" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formHapusKategori" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-content border-0 shadow">
                    <div class="modal-body text-center p-4">
                        <i class="bi bi-exclamation-circle text-danger display-4"></i>
                        <h5 class="fw-bold mt-3">Hapus Kategori?</h5>
                        <p class="text-muted mb-0" id="hapusKategoriText"></p>
                    </div>

                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            Ya, Hapus
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>




    <footer class="text-center text-muted small mt-4">
        © 2026 QuickOrder. All Rights Reserved.
    </footer>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Pencarian kategori
        document.getElementById('searchKategori')
            .addEventListener('keyup', function() {

                let keyword = this.value.toLowerCase();

                document.querySelectorAll('#tableKategori tbody tr')
                    .forEach(function(row) {
                        row.style.display = row.innerText
                            .toLowerCase().includes(keyword) ? '' : 'none';
                    });
            });

        // Edit kategori
        document.querySelectorAll('.btn-edit').forEach(function(button) {
            button.addEventListener('click', function() {

                let id = this.dataset.id;

                document.getElementById('edit_name').value =
                    this.dataset.name;

                document.getElementById('edit_description').value =
                    this.dataset.description || '';

                document.getElementById('edit_icon').value =
                    this.dataset.icon || '';

                document.getElementById('edit_status').value =
                    this.dataset.status;

                document.getElementById('formEditKategori').action =
                    "{{ url('categories') }}/" + id;

                new bootstrap.Modal(
                    document.getElementById('modalEditKategori')
                ).show();
            });
        });

        // Hapus kategori
        document.querySelectorAll('.btn-delete').forEach(function(button) {
            button.addEventListener('click', function() {

                let id = this.dataset.id;
                let name = this.dataset.name;
                let total = parseInt(this.dataset.total || 0);

                document.getElementById('hapusKategoriText').innerText =
                    total > 0 ?
                    'Kategori ' + name + ' masih memiliki ' + total +
                    ' produk dan tidak dapat dihapus.' :
                    'Apakah Anda yakin ingin menghapus kategori ' + name + '?';

                let submitButton = document.querySelector(
                    '#formHapusKategori button[type="submit"]'
                );

                submitButton.disabled = total > 0;

                document.getElementById('formHapusKategori').action =
                    "{{ url('categories') }}/" + id;

                new bootstrap.Modal(
                    document.getElementById('modalHapusKategori')
                ).show();
            });
        });

    });
</script>
@endsection