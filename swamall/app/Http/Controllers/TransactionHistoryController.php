<?php

namespace App\Http\Controllers;

use App\Models\TransactionHistory;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class TransactionHistoryController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'payment_method_id' => 'nullable|integer',
            'status' => 'nullable|in:paid,pending,failed,cancelled',
            'page' => 'nullable|integer|min:1',
        ]);

        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $search = $request->search;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $paymentMethodId = $request->payment_method_id;
        $status = $request->status;

        $total = TransactionHistory::counttransactionhistory(
            $search,
            $startDate,
            $endDate,
            $paymentMethodId,
            $status
        );

        $transactions = TransactionHistory::gettransactionpaginate(
            $perPage,
            ($page - 1) * $perPage,
            $search,
            $startDate,
            $endDate,
            $paymentMethodId,
            $status
        );

        $transactions = new LengthAwarePaginator(
            $transactions,
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $stats = TransactionHistory::gettransactionstats(
            $startDate,
            $endDate,
            $paymentMethodId
        );

        $paymentMethods = TransactionHistory::getpaymentmethods();

        return view('admin.riwayat-transaksi', compact(
            'transactions',
            'stats',
            'paymentMethods',
            'search',
            'startDate',
            'endDate',
            'paymentMethodId',
            'status'
        ));
    }

    public function detail($id)
    {
        $transaction = TransactionHistory::gettransactiondetail($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }

        $items = TransactionHistory::gettransactionitems(
            $transaction->order_id
        );

        return response()->json([
            'success' => true,
            'transaction' => $transaction,
            'items' => $items
        ]);
    }
}
