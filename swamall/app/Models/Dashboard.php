<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Dashboard
{
    public static function getstats()
    {
        return DB::selectOne("
            SELECT
                (
                    SELECT COALESCE(SUM(total_amount), 0)
                    FROM transactions
                    WHERE payment_status = 'paid'
                    AND DATE(paid_at) = CURDATE()
                ) AS penjualan_hari_ini,

                (
                    SELECT COUNT(id)
                    FROM orders
                    WHERE DATE(created_at) = CURDATE()
                ) AS pesanan_hari_ini,

                (
                    SELECT COUNT(id)
                    FROM orders
                    WHERE order_status = 'new'
                ) AS pesanan_baru,

                (
                    SELECT COUNT(id)
                    FROM products
                    WHERE status = 1
                    AND stock > 0
                    AND stock <= min_stock
                ) AS stok_menipis,

                (
                    SELECT COUNT(id)
                    FROM products
                    WHERE status = 1
                    AND stock = 0
                ) AS stok_habis,

                (
                    SELECT COUNT(id)
                    FROM products
                    WHERE status = 1
                ) AS total_produk
        ");
    }

    public static function getsaleschart()
    {
        return DB::select("
            SELECT
                DATE(paid_at) AS tanggal,
                SUM(total_amount) AS total_penjualan,
                COUNT(id) AS total_transaksi
            FROM transactions
            WHERE payment_status = 'paid'
            AND paid_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            AND paid_at < DATE_ADD(CURDATE(), INTERVAL 1 DAY)
            GROUP BY DATE(paid_at)
            ORDER BY tanggal ASC
        ");
    }

    public static function getorderchart()
    {
        return DB::select("
            SELECT
                order_status,
                COUNT(id) AS total
            FROM orders
            GROUP BY order_status
        ");
    }

    public static function getpaymentchart()
    {
        return DB::select("
            SELECT
                pm.name AS metode,
                COUNT(t.id) AS total_transaksi,
                SUM(t.total_amount) AS total_penjualan
            FROM transactions t
            LEFT JOIN payment_methods pm
                ON pm.id = t.payment_method_id
            WHERE t.payment_status = 'paid'
            GROUP BY t.payment_method_id, pm.name
            ORDER BY total_transaksi DESC
        ");
    }

    public static function gettopproducts($limit = 5)
    {
        return DB::select("
            SELECT
                oi.product_name,
                oi.product_sku,
                oi.unit,
                SUM(oi.quantity) AS total_terjual,
                SUM(oi.subtotal) AS total_pendapatan
            FROM order_items oi
            INNER JOIN orders o
                ON o.id = oi.order_id
            INNER JOIN transactions t
                ON t.order_id = o.id
            WHERE t.payment_status = 'paid'
            GROUP BY
                oi.product_name,
                oi.product_sku,
                oi.unit
            ORDER BY total_terjual DESC
            LIMIT ?
        ", [(int) $limit]);
    }

    public static function getrecentorders($limit = 5)
    {
        return DB::select("
            SELECT
                o.id,
                o.order_code,
                o.customer_name,
                o.customer_phone,
                o.order_status,
                o.total_amount,
                o.created_at,
                t.payment_status
            FROM orders o
            LEFT JOIN transactions t
                ON t.order_id = o.id
            ORDER BY o.created_at DESC, o.id DESC
            LIMIT ?
        ", [(int) $limit]);
    }
}
