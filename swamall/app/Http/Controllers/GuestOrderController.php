<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class GuestOrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:30',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*' => 'required|integer|min:1',
        ]);

        $orderId = null;
        $orderCode = null;

        DB::transaction(function () use ($validated, &$orderId, &$orderCode) {

            // Ambil konfigurasi toko
            $settingRows = DB::select("
                SELECT setting_key, setting_value
                FROM store_settings
            ");

            $settings = [];

            foreach ($settingRows as $row) {
                $settings[$row->setting_key] = $row->setting_value;
            }

            if (($settings['allow_order'] ?? '1') != '1') {
                throw ValidationException::withMessages([
                    'items' => 'Toko sedang tidak menerima pesanan.'
                ]);
            }

            $minimumOrder = (float) ($settings['minimum_order'] ?? 0);
            $expiredMinutes = (int) ($settings['pickup_expired_minutes'] ?? 60);
            $prefix = preg_replace(
                '/[^A-Z0-9]/',
                '',
                strtoupper($settings['order_code_prefix'] ?? 'QO')
            );

            if ($prefix === '') {
                $prefix = 'QO';
            }

            // Pastikan toko sedang beroperasi
            $now = Carbon::now();

            $operating = DB::selectOne("
                SELECT *
                FROM operating_hours
                WHERE day_of_week = ?
                LIMIT 1
            ", [$now->dayOfWeek]);

            if ($operating) {
                if (!$operating->is_open) {
                    throw ValidationException::withMessages([
                        'items' => 'Toko sedang tutup.'
                    ]);
                }

                $currentTime = $now->format('H:i:s');

                if (
                    $currentTime < $operating->open_time ||
                    $currentTime > $operating->close_time
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Pesanan hanya dapat dibuat pada jam operasional toko.'
                    ]);
                }
            }

            // Ambil dan kunci data produk
            $productIds = array_map('intval', array_keys($validated['items']));
            $productIds = array_values(array_unique($productIds));

            $placeholders = implode(',', array_fill(0, count($productIds), '?'));

            $products = DB::select("
                SELECT id, sku, name, unit, price, stock, status
                FROM products
                WHERE id IN ($placeholders)
                FOR UPDATE
            ", $productIds);

            $productMap = [];

            foreach ($products as $product) {
                $productMap[$product->id] = $product;
            }

            $subtotal = 0;
            $orderItems = [];

            foreach ($validated['items'] as $productId => $quantity) {
                $productId = (int) $productId;
                $quantity = (int) $quantity;

                if (!isset($productMap[$productId])) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu produk tidak ditemukan.'
                    ]);
                }

                $product = $productMap[$productId];

                if (!$product->status) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk ' . $product->name . ' tidak tersedia.'
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok ' . $product->name . ' tidak mencukupi. Stok tersedia: ' . $product->stock
                    ]);
                }

                $lineTotal = (float) $product->price * $quantity;
                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit' => $product->unit,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $lineTotal,
                ];
            }

            if ($subtotal < $minimumOrder) {
                throw ValidationException::withMessages([
                    'items' => 'Minimal transaksi adalah Rp ' .
                        number_format($minimumOrder, 0, ',', '.')
                ]);
            }

            // Buat kode pesanan unik
            do {
                $orderCode = $prefix . '-' . now()->format('ymd') . '-' .
                    strtoupper(Str::random(6));

                $exists = DB::selectOne(
                    "SELECT id FROM orders WHERE order_code = ? LIMIT 1",
                    [$orderCode]
                );
            } while ($exists);

            // Buat kode pengambilan unik
            do {
                $pickupCode = strtoupper(Str::random(3)) .
                    random_int(100, 999);

                $exists = DB::selectOne(
                    "SELECT id FROM orders WHERE pickup_code = ? LIMIT 1",
                    [$pickupCode]
                );
            } while ($exists);

            $discount = 0;
            $total = $subtotal - $discount;

            $expiredAt = now()->addMinutes(max(5, min(1440, $expiredMinutes)));

            DB::insert("
                INSERT INTO orders (
                    order_code,
                    pickup_code,
                    customer_name,
                    customer_phone,
                    notes,
                    order_status,
                    subtotal,
                    discount,
                    total_amount,
                    expired_at,
                    created_at,
                    updated_at
                ) VALUES (?, ?, ?, ?, ?, 'new', ?, ?, ?, ?, NOW(), NOW())
            ", [
                $orderCode,
                $pickupCode,
                $validated['customer_name'],
                $validated['customer_phone'],
                $validated['notes'] ?? null,
                $subtotal,
                $discount,
                $total,
                $expiredAt
            ]);

            $orderId = DB::getPdo()->lastInsertId();

            foreach ($orderItems as $item) {
                DB::insert("
                    INSERT INTO order_items (
                        order_id,
                        product_id,
                        product_name,
                        product_sku,
                        unit,
                        price,
                        quantity,
                        subtotal,
                        created_at,
                        updated_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                ", [
                    $orderId,
                    $item['product_id'],
                    $item['product_name'],
                    $item['product_sku'],
                    $item['unit'],
                    $item['price'],
                    $item['quantity'],
                    $item['subtotal']
                ]);
            }
        });

        return redirect()->route('home.order', [
            'order_code' => $orderCode
        ])->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show($orderCode)
    {
        $order = DB::selectOne("
            SELECT *
            FROM orders
            WHERE order_code = ?
            LIMIT 1
        ", [$orderCode]);

        abort_if(!$order, 404);

        $items = DB::select("
            SELECT *
            FROM order_items
            WHERE order_id = ?
            ORDER BY id ASC
        ", [$order->id]);

        $transaction = DB::selectOne("
            SELECT
                t.*,
                pm.name AS payment_method
            FROM transactions t
            LEFT JOIN payment_methods pm ON pm.id = t.payment_method_id
            WHERE t.order_id = ?
            LIMIT 1
        ", [$order->id]);

        $settingRows = DB::select("
            SELECT setting_key, setting_value
            FROM store_settings
        ");

        $settings = [];

        foreach ($settingRows as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }

        return view('home', [
            'products' => [],
            'categories' => [],
            'settings' => $settings,
            'operating' => null,
            'storeOpen' => false,
            'storeStatusText' => '',
            'canOrder' => false,
            'order' => $order,
            'orderItems' => $items,
            'transaction' => $transaction,
        ]);
    }
}
