
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Quick Order</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #ef4444;
            --primary-dark: #dc2626;
            --accent: #f97316;
            --sidebar: #1f2937;
            --background: #f8fafc;
            --text: #1e293b;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar);
            color: white;
            padding: 24px 16px;
            z-index: 1000;
            transition: .3s;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .brand span {
            color: #fb923c;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 15px;
            margin-bottom: 6px;
            border-radius: 9px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
        }

        .sidebar-label {
            color: #64748b;
            font-size: 11px;
            font-weight: bold;
            margin: 25px 12px 10px;
            text-transform: uppercase;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px 22px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            border: 1px solid #f1f5f9;
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 700;
            margin-top: 15px;
        }

        .panel {
            background: white;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid #f1f5f9;
            height: 100%;
        }

        .table thead th {
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            background: #f8fafc;
            padding: 14px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 14px;
            vertical-align: middle;
            font-size: 13px;
        }

        .badge-status {
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-new {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-process {
            background: #ffedd5;
            color: #c2410c;
        }

        .status-done {
            background: #dcfce7;
            color: #15803d;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 15px;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: white;
        }

        .menu-toggle {
            display: none;
            border: none;
            background: transparent;
            font-size: 24px;
        }

        @media(max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>

<body>
<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <i class="bi bi-shop-window text-warning"></i>
        Quick<span>Order</span>
    </div>

    <div class="sidebar-label">Menu Utama</div>

    <nav class="nav flex-column">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        {{-- Pesanan --}}
        <a href="{{ route('pesanan.index') }}"
           class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Pesanan
            <span class="badge bg-danger ms-auto">5</span>
        </a>

        {{-- Produk --}}
        <a href="{{ route('produk.index') }}"
           class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Produk
        </a>

        {{-- Kategori --}}
        <a href="{{ route('categories.index') }}"
           class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Kategori
        </a>

        {{-- Manajemen Stok --}}
        <a href="{{ route('stok.index') }}"
           class="nav-link {{ request()->routeIs('stok.*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i> Manajemen Stok
        </a>

        <div class="sidebar-label">Laporan</div>

        {{-- Penjualan --}}
        <a href="{{ route('penjualan.index') }}"
           class="nav-link {{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i> Penjualan
        </a>

        {{-- Riwayat Transaksi --}}
        <a href="{{ route('penjualan.index') }}"
           class="nav-link {{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Riwayat Transaksi
        </a>

        <div class="sidebar-label">Pengaturan</div>

        {{-- Pengaturan --}}
        <a href="{{ route('pengaturan') }}"
           class="nav-link {{ request()->routeIs('pengaturan') || request()->routeIs('payment-methods.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Pengaturan
        </a>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link w-100 text-start border-0">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>

    </nav>
</aside>

@yield('main-panel')


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }

    // Grafik Penjualan
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            datasets: [{
                label: 'Penjualan',
                data: [850000, 1200000, 950000, 1600000, 1300000, 1800000, 850000],
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239,68,68,0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp' + (value / 1000000).toFixed(1) + 'jt'
                    }
                }
            }
        }
    });

    // Grafik Status Pesanan
    new Chart(document.getElementById('orderChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pesanan Baru', 'Diproses', 'Selesai'],
            datasets: [{
                data: [15, 12, 98],
                backgroundColor: ['#3b82f6', '#f59e0b', '#22c55e'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>

</body>
</html>
