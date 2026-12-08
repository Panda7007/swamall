<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Sale
{
    public static function getsalestats($startDate, $endDate)
    {
        return DB::selectOne("
            SELECT
                COALESCE(SUM(t.total_amount), 0) AS total_pendapatan,
                COUNT(t.id) AS total_transaksi,
                COALESCE(AVG(t.total_amount), 0) AS rata_transaksi,
                COALESCE((
                    SELECT SUM(oi.quantity)
                    FROM order_items oi
                    INNER JOIN transactions tx ON tx.order_id = oi.order_id
                    WHERE tx.payment_status = 'paid'
                    AND DATE(tx.paid_at) BETWEEN ? AND ?
                ), 0) AS produk_terjual
            FROM transactions t
            WHERE t.payment_status = 'paid'
            AND DATE(t.paid_at) BETWEEN ? AND ?
        ", [
            $startDate,
            $endDate,
            $startDate,
            $endDate
        ]);
    }

    public static function getsaleschart($startDate, $endDate)
    {
        return DB::select("
            SELECT
                DATE(t.paid_at) AS tanggal,
                SUM(t.total_amount) AS pendapatan,
                COUNT(t.id) AS total_transaksi
            FROM transactions t
            WHERE t.payment_status = 'paid'
            AND DATE(t.paid_at) BETWEEN ? AND ?
            GROUP BY DATE(t.paid_at)
            ORDER BY tanggal ASC
        ", [$startDate, $endDate]);
    }

    public static function getsalescategory($startDate, $endDate)
    {
        return DB::select("
            SELECT
                COALESCE(c.name, 'Tanpa Kategori') AS kategori,
                SUM(oi.quantity) AS jumlah_terjual,
                SUM(oi.subtotal) AS total_penjualan
            FROM order_items oi
            INNER JOIN transactions t ON t.order_id = oi.order_id
            LEFT JOIN products p ON p.id = oi.product_id
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE t.payment_status = 'paid'
            AND DATE(t.paid_at) BETWEEN ? AND ?
            GROUP BY c.id, c.name
            ORDER BY total_penjualan DESC
        ", [$startDate, $endDate]);
    }

    public static function getsalestopproduct($startDate, $endDate)
    {
        return DB::select("
            SELECT
                oi.product_id,
                oi.product_name,
                oi.product_sku,
                oi.unit,
                SUM(oi.quantity) AS jumlah_terjual,
                SUM(oi.subtotal) AS total_penjualan
            FROM order_items oi
            INNER JOIN transactions t ON t.order_id = oi.order_id
            WHERE t.payment_status = 'paid'
            AND DATE(t.paid_at) BETWEEN ? AND ?
            GROUP BY
                oi.product_id,
                oi.product_name,
                oi.product_sku,
                oi.unit
            ORDER BY jumlah_terjual DESC
            LIMIT 10
        ", [$startDate, $endDate]);
    }

    public static function getsalespaginate($limit, $offset, $startDate, $endDate, $search = '')
    {
        return DB::select("
            SELECT
                t.id,
                t.transaction_code,
                t.order_id,
                t.total_amount,
                t.paid_amount,
                t.payment_status,
                t.paid_at,
                o.order_code,
                o.customer_name,
                o.customer_phone,
                pm.name AS payment_method
            FROM transactions t
            INNER JOIN orders o ON o.id = t.order_id
            LEFT JOIN payment_methods pm ON pm.id = t.payment_method_id
            WHERE t.payment_status = 'paid'
            AND DATE(t.paid_at) BETWEEN ? AND ?
            AND (
                t.transaction_code LIKE ?
                OR o.order_code LIKE ?
                OR o.customer_name LIKE ?
                OR o.customer_phone LIKE ?
            )
            ORDER BY t.paid_at DESC
            LIMIT ? OFFSET ?
        ", [
            $startDate,
            $endDate,
            "%{$search}%",
            "%{$search}%",
            "%{$search}%",
            "%{$search}%",
            $limit,
            $offset
        ]);
    }

    public static function countsales($startDate, $endDate, $search = '')
    {
        $result = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM transactions t
            INNER JOIN orders o ON o.id = t.order_id
            WHERE t.payment_status = 'paid'
            AND DATE(t.paid_at) BETWEEN ? AND ?
            AND (
                t.transaction_code LIKE ?
                OR o.order_code LIKE ?
                OR o.customer_name LIKE ?
                OR o.customer_phone LIKE ?
            )
        ", [
            $startDate,
            $endDate,
            "%{$search}%",
            "%{$search}%",
            "%{$search}%",
            "%{$search}%"
        ]);

        return $result->total ?? 0;
    }

    public static function getsaledetail($id)
    {
        return DB::selectOne("
            SELECT
                t.*,
                o.order_code,
                o.pickup_code,
                o.customer_name,
                o.customer_phone,
                o.notes,
                pm.name AS payment_method
            FROM transactions t
            INNER JOIN orders o ON o.id = t.order_id
            LEFT JOIN payment_methods pm ON pm.id = t.payment_method_id
            WHERE t.id = ?
        ", [$id]);
    }

    public static function getsaledetailitems($orderId)
    {
        return DB::select("
            SELECT
                product_name,
                product_sku,
                unit,
                price,
                quantity,
                subtotal
            FROM order_items
            WHERE order_id = ?
            ORDER BY id ASC
        ", [$orderId]);
    }
}
