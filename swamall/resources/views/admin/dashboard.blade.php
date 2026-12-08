@extends('admin.master')
@section('main-panel')
<!-- MAIN CONTENT -->
<main class="main-content">




    @section('title', 'Dashboard')
    @section('page-title', 'Dashboard')

    @section('main-panel')

    <div class="content-wrapper">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Dashboard</h4>
                <p class="text-muted mb-0">
                    Ringkasan aktivitas dan performa Quick Order.
                </p>
            </div>

            <div class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-2">Penjualan Hari Ini</p>
                                <h4 class="fw-bold mb-1">
                                    Rp {{ number_format($stats->penjualan_hari_ini ?? 0, 0, ',', '.') }}
                                </h4>
                                <small class="text-muted">Transaksi berhasil hari ini</small>
                            </div>
                            <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                                <i class="bi bi-cash-stack fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-2">Pesanan Hari Ini</p>
                                <h4 class="fw-bold mb-1">
                                    {{ number_format($stats->pesanan_hari_ini ?? 0) }}
                                </h4>
                                <small class="text-muted">Pesanan masuk hari ini</small>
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
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-2">Pesanan Baru</p>
                                <h4 class="fw-bold mb-1">
                                    {{ number_format($stats->pesanan_baru ?? 0) }}
                                </h4>
                                <small class="text-muted">Menunggu diproses</small>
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
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-2">Stok Perlu Perhatian</p>
                                <h4 class="fw-bold mb-1">
                                    {{ number_format(($stats->stok_menipis ?? 0) + ($stats->stok_habis ?? 0)) }}
                                </h4>
                                <small class="text-muted">
                                    {{ $stats->stok_menipis ?? 0 }} menipis ·
                                    {{ $stats->stok_habis ?? 0 }} habis
                                </small>
                            </div>
                            <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- GRAFIK PENJUALAN --}}
        <div class="row g-3 mb-4">

            <div class="col-12 col-xl-8">
                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-3 px-3">
                        <div>
                            <h6 class="fw-bold mb-1">Grafik Penjualan</h6>
                            <small class="text-muted">
                                Pendapatan dan jumlah transaksi selama 7 hari terakhir
                            </small>
                        </div>
                    </div>

                    <div class="card-body">
                        <div style="height: 300px; position: relative;">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>

                </div>
            </div>

            {{-- STATUS PESANAN --}}
            <div class="col-12 col-xl-4">
                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-3 px-3">
                        <h6 class="fw-bold mb-1">Status Pesanan</h6>
                        <small class="text-muted">
                            Distribusi seluruh pesanan
                        </small>
                    </div>

                    <div class="card-body">
                        <div style="height: 230px; position: relative;">
                            <canvas id="orderChart"></canvas>
                        </div>

                        <div class="mt-3">
                            @foreach($orderChart as $item)
                            @php
                            $statusLabels = [
                            'new' => 'Pesanan Baru',
                            'processing' => 'Diproses',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan'
                            ];
                            @endphp

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted">
                                    {{ $statusLabels[$item->order_status] ?? ucfirst($item->order_status) }}
                                </small>
                                <span class="fw-semibold small">
                                    {{ number_format($item->total) }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- PRODUK DAN METODE PEMBAYARAN --}}
        <div class="row g-3 mb-4">

            {{-- PRODUK TERLARIS --}}
            <div class="col-12 col-xl-7">
                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-3 px-3">
                        <h6 class="fw-bold mb-1">Produk Terlaris</h6>
                        <small class="text-muted">
                            Berdasarkan jumlah unit terjual dari transaksi berhasil
                        </small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No.</th>
                                    <th>Produk</th>
                                    <th>Terjual</th>
                                    <th class="text-end pe-3">Pendapatan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($topProducts as $index => $product)
                                <tr>
                                    <td class="ps-3">{{ $index + 1 }}</td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $product->product_name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $product->product_sku ?? '-' }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ number_format($product->total_terjual) }}
                                        {{ $product->unit }}
                                    </td>

                                    <td class="text-end pe-3 fw-semibold">
                                        Rp {{ number_format($product->total_pendapatan, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada data penjualan produk.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

            {{-- METODE PEMBAYARAN --}}
            <div class="col-12 col-xl-5">
                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-3 px-3">
                        <h6 class="fw-bold mb-1">Metode Pembayaran</h6>
                        <small class="text-muted">
                            Jumlah transaksi berdasarkan metode pembayaran
                        </small>
                    </div>

                    <div class="card-body">
                        <div style="height: 250px; position: relative;">
                            <canvas id="paymentChart"></canvas>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- PESANAN TERBARU --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-1">Pesanan Terbaru</h6>
                        <small class="text-muted">
                            Lima pesanan terakhir yang masuk
                        </small>
                    </div>

                    <a href="{{ route('pesanan.index') }}"
                        class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Tanggal</th>
                            <th>Status Pesanan</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td class="ps-3 fw-semibold">
                                {{ $order->order_code }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $order->customer_name }}
                                </div>
                                <small class="text-muted">
                                    {{ $order->customer_phone }}
                                </small>
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @php
                                $orderStatus = [
                                'new' => ['Baru', 'primary'],
                                'processing' => ['Diproses', 'warning'],
                                'completed' => ['Selesai', 'success'],
                                'cancelled' => ['Dibatalkan', 'secondary']
                                ];

                                $currentStatus = $orderStatus[$order->order_status]
                                ?? ['Tidak diketahui', 'secondary'];
                                @endphp

                                <span class="badge bg-{{ $currentStatus[1] }}-subtle text-{{ $currentStatus[1] }}">
                                    {{ $currentStatus[0] }}
                                </span>
                            </td>

                            <td>
                                @php
                                $paymentStatus = [
                                'paid' => ['Berhasil', 'success'],
                                'pending' => ['Pending', 'warning'],
                                'failed' => ['Gagal', 'danger'],
                                'cancelled' => ['Dibatalkan', 'secondary']
                                ];

                                $currentPayment = $paymentStatus[$order->payment_status ?? '']
                                ?? ['Belum Bayar', 'secondary'];
                                @endphp

                                <span class="badge bg-{{ $currentPayment[1] }}-subtle text-{{ $currentPayment[1] }}">
                                    {{ $currentPayment[0] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada pesanan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

    </div>





    <footer class="text-center text-muted small mt-4">
        © 2026 SwaMall. All Rights Reserved.
    </footer>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // DATA DARI DATABASE
        const salesLabels = @json($salesLabels);
        const salesData = @json($salesData);
        const transactionData = @json($transactionData);

        const orderRaw = @json($orderChart);
        const paymentRaw = @json($paymentChart);

        // FORMAT RUPIAH
        const formatRupiah = value => {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        };

        // GRAFIK METODE PEMBAYARAN
        const paymentCanvas = document.getElementById('paymentChart');

        // const paymentRaw = @json($paymentChart);

        console.log('Data metode pembayaran:', paymentRaw);

        if (paymentCanvas) {

            if (paymentRaw && paymentRaw.length > 0) {

                new Chart(paymentCanvas, {
                    type: 'doughnut',

                    data: {
                        labels: paymentRaw.map(item => item.metode),

                        datasets: [{
                            label: 'Jumlah Transaksi',
                            data: paymentRaw.map(item =>
                                Number(item.total_transaksi)
                            ),
                            borderWidth: 2
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%',

                        plugins: {
                            legend: {
                                position: 'bottom'
                            },

                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' +
                                            context.raw + ' transaksi';
                                    }
                                }
                            }
                        }
                    }
                });

            } else {

                paymentCanvas.parentElement.innerHTML = `
            <div class="d-flex flex-column justify-content-center
                        align-items-center h-100 text-muted">
                <i class="bi bi-pie-chart fs-1 mb-2"></i>
                <span>Belum ada data pembayaran.</span>
            </div>
                `;

            }
        }
        // GRAFIK PENJUALAN
        const salesCanvas = document.getElementById('salesChart');

        if (salesCanvas) {
            new Chart(salesCanvas, {
                type: 'line',
                data: {
                    labels: salesLabels,
                    datasets: [{
                            label: 'Pendapatan',
                            data: salesData,
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Jumlah Transaksi',
                            data: transactionData,
                            borderWidth: 2,
                            tension: 0.35,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    if (context.datasetIndex === 0) {
                                        return 'Pendapatan: ' +
                                            formatRupiah(context.raw);
                                    }

                                    return 'Transaksi: ' + context.raw;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            position: 'left',
                            ticks: {
                                callback: value => {
                                    return 'Rp ' +
                                        Number(value).toLocaleString('id-ID');
                                }
                            }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false
                            },
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        // GRAFIK STATUS PESANAN
        const orderLabels = {
            new: 'Pesanan Baru',
            processing: 'Diproses',
            completed: 'Selesai',
            cancelled: 'Dibatalkan'
        };

        const orderCanvas = document.getElementById('orderChart');

        if (orderCanvas) {
            new Chart(orderCanvas, {
                type: 'doughnut',
                data: {
                    labels: orderRaw.map(item =>
                        orderLabels[item.order_status] || item.order_status
                    ),
                    datasets: [{
                        data: orderRaw.map(item => Number(item.total))
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.raw;
                                }
                            }
                        }
                    }
                }
            });
        }


        


    });
</script>
@endsection