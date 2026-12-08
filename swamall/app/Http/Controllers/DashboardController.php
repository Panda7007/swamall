<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Dashboard::getstats();

        $salesRaw = Dashboard::getsaleschart();

        $salesMap = [];

        foreach ($salesRaw as $item) {
            $salesMap[$item->tanggal] = $item;
        }

        $salesLabels = [];
        $salesData = [];
        $transactionData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');

            $salesLabels[] = $date->translatedFormat('d M');

            $salesData[] = isset($salesMap[$key])
                ? (float) $salesMap[$key]->total_penjualan
                : 0;

            $transactionData[] = isset($salesMap[$key])
                ? (int) $salesMap[$key]->total_transaksi
                : 0;
        }

        $orderChart = Dashboard::getorderchart();
        $paymentChart = Dashboard::getpaymentchart();
        $topProducts = Dashboard::gettopproducts(5);
        $recentOrders = Dashboard::getrecentorders(5);

        // dd($paymentChart);

        return view('admin.dashboard', compact(
            'stats',
            'salesLabels',
            'salesData',
            'transactionData',
            'orderChart',
            'paymentChart',
            'topProducts',
            'recentOrders'
        ));
    }
}
