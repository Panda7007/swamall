<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Order
{
    public static function getorderpaginate($limit, $offset, $search = '', $status = '')
    {
        return DB::select("
            SELECT
                o.id,
                o.order_code,
                o.pickup_code,
                o.customer_name,
                o.customer_phone,
                o.order_status,
                o.total_amount,
                o.created_at,
                COALESCE(t.payment_status, 'pending') AS payment_status
            FROM orders o
            LEFT JOIN transactions t ON t.order_id = o.id
            WHERE (
                o.order_code LIKE ?
                OR o.pickup_code LIKE ?
                OR o.customer_name LIKE ?
                OR o.customer_phone LIKE ?
                
            )
            AND (? = '' OR o.order_status = ?)
            ORDER BY o.created_at DESC
            LIMIT ? OFFSET ?
        ", [
            "%{$search}%",
            "%{$search}%",
            "%{$search}%",
            "%{$search}%",
            $status,
            $status,
            $limit,
            $offset
        ]);
    }

    public static function countorder($search = '', $status = '')
    {
        $result = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM orders o
            WHERE (
                o.order_code LIKE ?
                OR o.pickup_code LIKE ?
                OR o.customer_name LIKE ?
                OR o.customer_phone LIKE ?
            )
            AND (? = '' OR o.order_status = ?)
        ", [
            "%{$search}%",
            "%{$search}%",
            "%{$search}%",
            "%{$search}%",
            $status,
            $status
        ]);

        return $result->total ?? 0;
    }

    public static function getorderid($id)
    {
        return DB::selectOne("
            SELECT
                o.*,
                COALESCE(t.payment_status, 'pending') AS payment_status,
                t.transaction_code,
                t.payment_method_id,
                t.paid_amount,
                t.change_amount,
                t.paid_at,
                pm.name AS payment_method_name
            FROM orders o
            LEFT JOIN transactions t ON t.order_id = o.id
            LEFT JOIN payment_methods pm ON pm.id = t.payment_method_id
            WHERE o.id = ?
        ", [$id]);
    }

    public static function getorderitems($orderId)
    {
        return DB::select("
            SELECT
                oi.id,
                oi.product_id,
                oi.product_name,
                oi.product_sku,
                oi.unit,
                oi.price,
                oi.quantity,
                oi.subtotal
            FROM order_items oi
            WHERE oi.order_id = ?
            ORDER BY oi.id ASC
        ", [$orderId]);
    }

    public static function getorderstats()
    {
        return DB::selectOne("
            SELECT
                COUNT(*) AS total_pesanan,
                SUM(CASE WHEN order_status = 'new' THEN 1 ELSE 0 END) AS pesanan_baru,
                SUM(CASE WHEN order_status = 'processing' THEN 1 ELSE 0 END) AS diproses,
                SUM(CASE WHEN order_status = 'completed' THEN 1 ELSE 0 END) AS selesai,
                SUM(CASE WHEN order_status = 'cancelled' THEN 1 ELSE 0 END) AS dibatalkan
            FROM orders
        ");
    }

    public static function getpaymentmethods()
    {
        return DB::select("
            SELECT id, code, name
            FROM payment_methods
            WHERE is_active = 1
            ORDER BY sort_order ASC, name ASC
        ");
    }

    public static function updateorderstatus($id, $status)
    {
        return DB::update("
            UPDATE orders
            SET order_status = ?, updated_at = NOW()
            WHERE id = ?
        ", [$status, $id]);
    }
}
