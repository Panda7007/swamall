<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{

    public function run(): void
    {
        DB::transaction(function () {

            $now = now();

            /*
            |--------------------------------------------------------------------------
            | 1. USERS
            |--------------------------------------------------------------------------
            | Menggunakan user admin pertama yang sudah tersedia.
            */

            $adminId = DB::table('users')->value('id');

            /*
            |--------------------------------------------------------------------------
            | 2. CATEGORIES
            |--------------------------------------------------------------------------
            */

            $categories = [
                [
                    'name' => 'Beras',
                    'slug' => 'beras',
                    'description' => 'Berbagai jenis beras',
                    'icon' => 'bi-basket',
                ],
                [
                    'name' => 'Minyak & Gula',
                    'slug' => 'minyak-gula',
                    'description' => 'Minyak goreng dan gula',
                    'icon' => 'bi-droplet',
                ],
                [
                    'name' => 'Mie & Makanan',
                    'slug' => 'mie-makanan',
                    'description' => 'Mie instan dan makanan',
                    'icon' => 'bi-egg-fried',
                ],
                [
                    'name' => 'Minuman',
                    'slug' => 'minuman',
                    'description' => 'Aneka minuman',
                    'icon' => 'bi-cup-straw',
                ],
                [
                    'name' => 'Kebutuhan Rumah',
                    'slug' => 'kebutuhan-rumah',
                    'description' => 'Kebutuhan rumah tangga',
                    'icon' => 'bi-house',
                ],
            ];

            foreach ($categories as $category) {
                DB::table('categories')->updateOrInsert(
                    ['slug' => $category['slug']],
                    array_merge($category, [
                        'status' => true,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ])
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. PRODUCTS
            |--------------------------------------------------------------------------
            */

            $productData = [
                [
                    'sku' => 'BR001',
                    'name' => 'Beras Premium 5 Kg',
                    'slug' => 'beras-premium-5-kg',
                    'category' => 'beras',
                    'unit' => 'karung',
                    'price' => 75000,
                    'stock' => 50,
                    'min_stock' => 10,
                ],
                [
                    'sku' => 'BR002',
                    'name' => 'Beras Medium 5 Kg',
                    'slug' => 'beras-medium-5-kg',
                    'category' => 'beras',
                    'unit' => 'karung',
                    'price' => 65000,
                    'stock' => 40,
                    'min_stock' => 10,
                ],
                [
                    'sku' => 'MG001',
                    'name' => 'Minyak Goreng 1 Liter',
                    'slug' => 'minyak-goreng-1-liter',
                    'category' => 'minyak-gula',
                    'unit' => 'botol',
                    'price' => 18000,
                    'stock' => 60,
                    'min_stock' => 15,
                ],
                [
                    'sku' => 'MG002',
                    'name' => 'Gula Pasir 1 Kg',
                    'slug' => 'gula-pasir-1-kg',
                    'category' => 'minyak-gula',
                    'unit' => 'pcs',
                    'price' => 17000,
                    'stock' => 45,
                    'min_stock' => 10,
                ],
                [
                    'sku' => 'MM001',
                    'name' => 'Indomie Goreng',
                    'slug' => 'indomie-goreng',
                    'category' => 'mie-makanan',
                    'unit' => 'pcs',
                    'price' => 3500,
                    'stock' => 100,
                    'min_stock' => 20,
                ],
                [
                    'sku' => 'MM002',
                    'name' => 'Telur Ayam 1 Kg',
                    'slug' => 'telur-ayam-1-kg',
                    'category' => 'mie-makanan',
                    'unit' => 'kg',
                    'price' => 29000,
                    'stock' => 30,
                    'min_stock' => 10,
                ],
                [
                    'sku' => 'MN001',
                    'name' => 'Air Mineral 600 ml',
                    'slug' => 'air-mineral-600-ml',
                    'category' => 'minuman',
                    'unit' => 'botol',
                    'price' => 4000,
                    'stock' => 80,
                    'min_stock' => 20,
                ],
                [
                    'sku' => 'KR001',
                    'name' => 'Sabun Cuci Piring',
                    'slug' => 'sabun-cuci-piring',
                    'category' => 'kebutuhan-rumah',
                    'unit' => 'botol',
                    'price' => 12000,
                    'stock' => 5,
                    'min_stock' => 10,
                ],
            ];

            $products = [];

            foreach ($productData as $product) {

                $categoryId = DB::table('categories')
                    ->where('slug', $product['category'])
                    ->value('id');

                $data = [
                    'category_id' => $categoryId,
                    'sku' => $product['sku'],
                    'name' => $product['name'],
                    'slug' => $product['slug'],
                    'unit' => $product['unit'],
                    'description' => 'Produk kebutuhan sehari-hari',
                    'image' => null,
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'min_stock' => $product['min_stock'],
                    'status' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ];

                DB::table('products')->updateOrInsert(
                    ['sku' => $product['sku']],
                    $data
                );

                $products[$product['sku']] = DB::table('products')
                    ->where('sku', $product['sku'])
                    ->value('id');
            }

            /*
            |--------------------------------------------------------------------------
            | 4. PAYMENT METHODS
            |--------------------------------------------------------------------------
            */

            $paymentMethods = [
                [
                    'code' => 'cash',
                    'name' => 'Tunai',
                    'bank_name' => null,
                    'account_name' => null,
                    'account_number' => null,
                    'sort_order' => 1,
                ],
                [
                    'code' => 'qris',
                    'name' => 'QRIS',
                    'bank_name' => null,
                    'account_name' => null,
                    'account_number' => null,
                    'sort_order' => 2,
                ],
                [
                    'code' => 'transfer',
                    'name' => 'Transfer Bank',
                    'bank_name' => 'BCA',
                    'account_name' => 'Toko Quick Order',
                    'account_number' => '1234567890',
                    'sort_order' => 3,
                ],
            ];

            foreach ($paymentMethods as $method) {
                DB::table('payment_methods')->updateOrInsert(
                    ['code' => $method['code']],
                    array_merge($method, [
                        'is_active' => true,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ])
                );
            }

            $cashId = DB::table('payment_methods')
                ->where('code', 'cash')->value('id');

            $qrisId = DB::table('payment_methods')
                ->where('code', 'qris')->value('id');

            $transferId = DB::table('payment_methods')
                ->where('code', 'transfer')->value('id');

            /*
            |--------------------------------------------------------------------------
            | 5. STORE SETTINGS
            |--------------------------------------------------------------------------
            */

            $settings = [
                'store_name' => 'Quick Order',
                'store_description' => 'Belanja kebutuhan harian lebih mudah',
                'store_address' => 'Jepara, Jawa Tengah',
                'store_phone' => '081234567890',
                'store_email' => 'admin@quickorder.test',
                'currency' => 'IDR',
                'timezone' => 'Asia/Jakarta',
                'order_code_prefix' => 'ORD',
                'pickup_code_expiry' => '24',
                'payment_timeout' => '30',
                'preparation_time' => '15',
                'max_daily_orders' => '100',
                'allow_guest_order' => '1',
                'auto_deduct_stock' => '1',
                'allow_order_cancellation' => '1',
                'order_notification' => '1',
            ];

            foreach ($settings as $key => $value) {
                DB::table('store_settings')->updateOrInsert(
                    ['setting_key' => $key],
                    [
                        'setting_value' => $value,
                        'setting_group' => 'general',
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 6. OPERATING HOURS
            |--------------------------------------------------------------------------
            | 0 = Minggu, 1 = Senin, ..., 6 = Sabtu
            */

            $hours = [
                ['day' => 0, 'open' => false],
                ['day' => 1, 'open' => true],
                ['day' => 2, 'open' => true],
                ['day' => 3, 'open' => true],
                ['day' => 4, 'open' => true],
                ['day' => 5, 'open' => true],
                ['day' => 6, 'open' => true],
            ];

            foreach ($hours as $hour) {
                DB::table('operating_hours')->updateOrInsert(
                    ['day_of_week' => $hour['day']],
                    [
                        'is_open' => $hour['open'],
                        'open_time' => $hour['open'] ? '08:00:00' : null,
                        'close_time' => $hour['open'] ? '21:00:00' : null,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 7. ORDERS, ORDER ITEMS, TRANSACTIONS
            |--------------------------------------------------------------------------
            */

            $orderSamples = [
                [
                    'order_code' => 'ORD-202612-0001',
                    'pickup_code' => 'A12345',
                    'customer_name' => 'Budi Santoso',
                    'customer_phone' => '081234567801',
                    'order_status' => 'new',
                    'payment_status' => 'pending',
                    'payment_method_id' => null,
                    'items' => [
                        ['sku' => 'BR001', 'qty' => 1],
                        ['sku' => 'MG001', 'qty' => 2],
                        ['sku' => 'MM001', 'qty' => 5],
                    ],
                    'created_at' => $now->copy()->subHours(2),
                ],
                [
                    'order_code' => 'ORD-202612-0002',
                    'pickup_code' => 'B23456',
                    'customer_name' => 'Siti Aminah',
                    'customer_phone' => '081234567802',
                    'order_status' => 'processing',
                    'payment_status' => 'paid',
                    'payment_method_id' => $qrisId,
                    'items' => [
                        ['sku' => 'BR002', 'qty' => 1],
                        ['sku' => 'MG002', 'qty' => 2],
                        ['sku' => 'MN001', 'qty' => 3],
                    ],
                    'created_at' => $now->copy()->subDay(),
                ],
                [
                    'order_code' => 'ORD-202612-0003',
                    'pickup_code' => 'C34567',
                    'customer_name' => 'Andi Pratama',
                    'customer_phone' => '081234567803',
                    'order_status' => 'completed',
                    'payment_status' => 'paid',
                    'payment_method_id' => $cashId,
                    'items' => [
                        ['sku' => 'BR001', 'qty' => 1],
                        ['sku' => 'KR001', 'qty' => 1],
                        ['sku' => 'MM002', 'qty' => 1],
                    ],
                    'created_at' => $now->copy()->subDays(2),
                ],
            ];

            foreach ($orderSamples as $index => $sample) {

                $orderId = DB::table('orders')
                    ->where('order_code', $sample['order_code'])
                    ->value('id');

                $items = [];
                $subtotal = 0;

                foreach ($sample['items'] as $item) {
                    $product = DB::table('products')
                        ->where('sku', $item['sku'])
                        ->first();

                    $lineTotal = $product->price * $item['qty'];
                    $subtotal += $lineTotal;

                    $items[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'unit' => $product->unit,
                        'price' => $product->price,
                        'quantity' => $item['qty'],
                        'subtotal' => $lineTotal,
                    ];
                }

                if (!$orderId) {
                    $orderId = DB::table('orders')->insertGetId([
                        'order_code' => $sample['order_code'],
                        'pickup_code' => $sample['pickup_code'],
                        'customer_name' => $sample['customer_name'],
                        'customer_phone' => $sample['customer_phone'],
                        'notes' => null,
                        'order_status' => $sample['order_status'],
                        'subtotal' => $subtotal,
                        'discount' => 0,
                        'total_amount' => $subtotal,
                        'expired_at' => $sample['created_at']->copy()->addHours(24),
                        'processed_at' => $index > 0 ? $sample['created_at'] : null,
                        'completed_at' => $index === 2 ? $sample['created_at'] : null,
                        'processed_by' => $adminId,
                        'created_at' => $sample['created_at'],
                        'updated_at' => $now,
                    ]);

                    foreach ($items as $item) {
                        DB::table('order_items')->insert(
                            array_merge($item, [
                                'order_id' => $orderId,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ])
                        );
                    }
                }

                $transactionCode = 'TRX-202612-' . str_pad(
                    $index + 1,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

                DB::table('transactions')->updateOrInsert(
                    ['transaction_code' => $transactionCode],
                    [
                        'order_id' => $orderId,
                        'payment_method_id' => $sample['payment_method_id'],
                        'cashier_id' => $adminId,
                        'subtotal' => $subtotal,
                        'discount' => 0,
                        'total_amount' => $subtotal,
                        'paid_amount' => $sample['payment_status'] === 'paid'
                            ? $subtotal : 0,
                        'change_amount' => 0,
                        'payment_status' => $sample['payment_status'],
                        'paid_at' => $sample['payment_status'] === 'paid'
                            ? $sample['created_at'] : null,
                        'notes' => null,
                        'created_at' => $sample['created_at'],
                        'updated_at' => $now,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 8. STOCK MOVEMENTS
            |--------------------------------------------------------------------------
            | Mencatat stok awal setiap produk.
            */

            foreach ($productData as $product) {

                $productId = $products[$product['sku']];

                $exists = DB::table('stock_movements')
                    ->where('reference_type', 'quick_order_seeder')
                    ->where('reference_id', $productId)
                    ->exists();

                if (!$exists) {
                    DB::table('stock_movements')->insert([
                        'product_id' => $productId,
                        'movement_type' => 'adjustment',
                        'quantity' => $product['stock'],
                        'stock_before' => 0,
                        'stock_after' => $product['stock'],
                        'reference_type' => 'quick_order_seeder',
                        'reference_id' => $productId,
                        'description' => 'Stok awal produk',
                        'created_by' => $adminId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 9. ADMIN ACTIVITY LOGS
            |--------------------------------------------------------------------------
            */

            if ($adminId) {
                $logs = [
                    [
                        'action' => 'create',
                        'module' => 'products',
                        'description' => 'Menambahkan data produk contoh',
                    ],
                    [
                        'action' => 'create',
                        'module' => 'categories',
                        'description' => 'Menambahkan kategori produk contoh',
                    ],
                    [
                        'action' => 'create',
                        'module' => 'orders',
                        'description' => 'Membuat data pesanan contoh',
                    ],
                ];

                foreach ($logs as $log) {
                    DB::table('admin_activity_logs')->insert([
                        'user_id' => $adminId,
                        'action' => $log['action'],
                        'module' => $log['module'],
                        'description' => $log['description'],
                        'ip_address' => '127.0.0.1',
                        'user_agent' => 'Database Seeder',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

        });
    }
}


