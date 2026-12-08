<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SaleController extends Controller
{
    private function getPeriod(Request $request)
    {
        $period = $request->get('period', 'month');

        switch ($period) {
            case 'today':
                $startDate = now()->toDateString();
                $endDate = now()->toDateString();
                break;

            case '7days':
                $startDate = now()->subDays(6)->toDateString();
                $endDate = now()->toDateString();
                break;

            case 'year':
                $startDate = now()->startOfYear()->toDateString();
                $endDate = now()->endOfYear()->toDateString();
                break;

            case 'custom':
                $request->validate([
                    'start_date' => 'required|date',
                    'end_date' => 'required|date|after_or_equal:start_date'
                ]);

                $startDate = $request->start_date;
                $endDate = $request->end_date;
                break;

            case 'month':
            default:
                $startDate = now()->startOfMonth()->toDateString();
                $endDate = now()->toDateString();
                $period = 'month';
                break;
        }

        return [$period, $startDate, $endDate];
    }

    public function index(Request $request)
    {
        [$period, $startDate, $endDate] = $this->getPeriod($request);

        $limit = 10;
        $page = max((int) $request->get('page', 1), 1);
        $offset = ($page - 1) * $limit;
        $search = trim($request->get('search', ''));

        $stats = Sale::getsalestats($startDate, $endDate);
        $salesChart = Sale::getsaleschart($startDate, $endDate);
        $salesCategory = Sale::getsalescategory($startDate, $endDate);
        $topProducts = Sale::getsalestopproduct($startDate, $endDate);

        $total = Sale::countsales($startDate, $endDate, $search);

        $sales = Sale::getsalespaginate(
            $limit,
            $offset,
            $startDate,
            $endDate,
            $search
        );

        $totalPages = max((int) ceil($total / $limit), 1);

        return view('admin.penjualan', compact(
            'period',
            'startDate',
            'endDate',
            'stats',
            'salesChart',
            'salesCategory',
            'topProducts',
            'sales',
            'search',
            'page',
            'limit',
            'total',
            'totalPages'
        ));
    }

    public function detail($id)
    {
        $sale = Sale::getsaledetail($id);

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi penjualan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'sale' => $sale,
            'items' => Sale::getsaledetailitems($sale->order_id)
        ]);
    }

    public function export(Request $request)
    {
        [$period, $startDate, $endDate] = $this->getPeriod($request);

        $sales = Sale::getsalespaginate(
            100000,
            0,
            $startDate,
            $endDate,
            trim($request->get('search', ''))
        );

        $filename = 'laporan-penjualan-' . $startDate . '-sampai-' . $endDate . '.csv';

        return response()->streamDownload(function () use ($sales) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca dengan baik di Excel.
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Kode Transaksi',
                'Kode Pesanan',
                'Pelanggan',
                'Nomor HP',
                'Tanggal Pembayaran',
                'Metode Pembayaran',
                'Total Penjualan',
                'Jumlah Dibayar'
            ], ';');

            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale->transaction_code,
                    $sale->order_code,
                    $sale->customer_name,
                    $sale->customer_phone,
                    $sale->paid_at,
                    $sale->payment_method,
                    $sale->total_amount,
                    $sale->paid_amount
                ], ';');
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8'
        ]);
    }
}
