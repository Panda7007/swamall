<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $limit = 10;
        $page = max((int) $request->get('page', 1), 1);
        $offset = ($page - 1) * $limit;

        $search = trim($request->get('search', ''));
        $status = $request->get('status', '');

        $total = Order::countorder($search, $status);
        $orders = Order::getorderpaginate(
            $limit,
            $offset,
            $search,
            $status
        );

        $stats = Order::getorderstats();

        $totalPages = max((int) ceil($total / $limit), 1);

        return view('admin.pesanan', compact(
            'orders',
            'stats',
            'search',
            'status',
            'page',
            'limit',
            'total',
            'totalPages'
        ));
    }

    public function detail($id)
    {
        $order = Order::getorderid($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan.'
            ], 404);
        }

        $items = Order::getorderitems($id);

        return response()->json([
            'success' => true,
            'order' => $order,
            'items' => $items
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:processing,completed,cancelled'
        ]);

        try {
            DB::transaction(function () use ($id, $request) {
                $order = DB::table('orders')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    throw new Exception('Pesanan tidak ditemukan.');
                }

                $transaction = DB::table('transactions')
                    ->where('order_id', $id)
                    ->lockForUpdate()
                    ->first();

                $newStatus = $request->order_status;

                if ($newStatus === 'completed') {
                    if (!$transaction || $transaction->payment_status !== 'paid') {
                        throw new Exception(
                            'Pesanan hanya dapat diselesaikan setelah pembayaran berhasil.'
                        );
                    }
                }

                if ($newStatus === 'cancelled') {
                    if ($transaction && $transaction->payment_status === 'paid') {
                        throw new Exception(
                            'Pesanan yang sudah dibayar tidak dapat dibatalkan melalui menu ini.'
                        );
                    }

                    if ($order->order_status === 'completed') {
                        throw new Exception('Pesanan yang sudah selesai tidak dapat dibatalkan.');
                    }

                    if ($transaction) {
                        DB::table('transactions')
                            ->where('id', $transaction->id)
                            ->update([
                                'payment_status' => 'cancelled',
                                'updated_at' => now()
                            ]);
                    }
                }

                if (
                    $order->order_status === 'cancelled' &&
                    $newStatus !== 'cancelled'
                ) {
                    throw new Exception('Pesanan yang sudah dibatalkan tidak dapat diaktifkan kembali.');
                }

                DB::table('orders')
                    ->where('id', $id)
                    ->update([
                        'order_status' => $newStatus,
                        'processed_at' => $newStatus === 'processing'
                            ? now()
                            : $order->processed_at,
                        'completed_at' => $newStatus === 'completed'
                            ? now()
                            : $order->completed_at,
                        'updated_at' => now()
                    ]);
            });

            return back()->with('success', 'Status pesanan berhasil diperbarui.');

        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function payment(Request $request, $id)
    {
        $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'paid_amount' => 'required|numeric|min:0'
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $order = DB::table('orders')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    throw new Exception('Pesanan tidak ditemukan.');
                }

                if ($order->order_status === 'cancelled') {
                    throw new Exception('Pesanan sudah dibatalkan.');
                }

                if ($order->order_status === 'completed') {
                    throw new Exception('Pesanan sudah selesai.');
                }

                $transaction = DB::table('transactions')
                    ->where('order_id', $id)
                    ->lockForUpdate()
                    ->first();

                if ($transaction && $transaction->payment_status === 'paid') {
                    throw new Exception('Pesanan ini sudah dibayar.');
                }

                if (
                    $transaction &&
                    in_array($transaction->payment_status, ['cancelled', 'failed'])
                ) {
                    throw new Exception('Transaksi tidak dapat dibayar. Periksa status transaksi terlebih dahulu.');
                }

                $method = DB::table('payment_methods')
                    ->where('id', $request->payment_method_id)
                    ->where('is_active', 1)
                    ->first();

                if (!$method) {
                    throw new Exception('Metode pembayaran tidak aktif atau tidak ditemukan.');
                }

                $total = (float) $order->total_amount;
                $paid = (float) $request->paid_amount;

                if ($paid < $total) {
                    throw new Exception('Jumlah pembayaran kurang dari total pesanan.');
                }

                $change = $paid - $total;

                /*
                 * Validasi dan kunci stok seluruh produk terlebih dahulu.
                 * Jika salah satu stok kurang, transaksi pembayaran dibatalkan.
                 */
                $items = DB::table('order_items')
                    ->where('order_id', $id)
                    ->get();

                if ($items->isEmpty()) {
                    throw new Exception('Detail produk pesanan tidak ditemukan.');
                }

                foreach ($items as $item) {
                    if (!$item->product_id) {
                        throw new Exception(
                            'Produk ' . $item->product_name . ' tidak memiliki referensi produk.'
                        );
                    }

                    $product = DB::table('products')
                        ->where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw new Exception(
                            'Produk ' . $item->product_name . ' tidak ditemukan.'
                        );
                    }

                    if ($product->stock < $item->quantity) {
                        throw new Exception(
                            'Stok ' . $item->product_name . ' tidak mencukupi. Stok tersedia: ' .
                            $product->stock
                        );
                    }
                }

                /*
                 * Buat atau perbarui transaksi menjadi paid.
                 */
                $transactionData = [
                    'payment_method_id' => $method->id,
                    'paid_amount' => $paid,
                    'change_amount' => $change,
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                    'updated_at' => now()
                ];

                if ($transaction) {
                    DB::table('transactions')
                        ->where('id', $transaction->id)
                        ->update($transactionData);
                } else {
                    DB::table('transactions')->insert(array_merge(
                        [
                            'transaction_code' => 'TRX-' . strtoupper(Str::random(10)),
                            'order_id' => $id,
                            'subtotal' => $order->subtotal,
                            'discount' => $order->discount,
                            'total_amount' => $order->total_amount,
                            'created_at' => now()
                        ],
                        $transactionData
                    ));
                }

                /*
                 * Kurangi stok dan catat pergerakannya.
                 */
                foreach ($items as $item) {
                    $product = DB::table('products')
                        ->where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    $stockBefore = $product->stock;
                    $stockAfter = $stockBefore - $item->quantity;

                    DB::table('products')
                        ->where('id', $product->id)
                        ->update([
                            'stock' => $stockAfter,
                            'updated_at' => now()
                        ]);

                    DB::table('stock_movements')->insert([
                        'product_id' => $product->id,
                        'movement_type' => 'out',
                        'quantity' => $item->quantity,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'reference_type' => 'order',
                        'reference_id' => $id,
                        'description' => 'Pengurangan stok pesanan ' . $order->order_code,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                DB::table('orders')
                    ->where('id', $id)
                    ->update([
                        'order_status' => 'processing',
                        'processed_at' => now(),
                        'updated_at' => now()
                    ]);
            });

            return back()->with(
                'success',
                'Pembayaran berhasil. Stok produk telah diperbarui.'
            );

        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
