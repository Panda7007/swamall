<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class TransactionHistory
{
    private static function getFilter(
        $search = null,
        $startDate = null,
        $endDate = null,
        $paymentMethodId = null,
        $status = null
    ) {
        $where = [];
        $bindings = [];

        if (!empty($search)) {
            $where[] = "(
                t.transaction_code LIKE ?
                OR o.order_code LIKE ?
                OR o.customer_name LIKE ?
                OR o.customer_phone LIKE ?
            )";

            $keyword = "%{$search}%";

            $bindings[] = $keyword;
            $bindings[] = $keyword;
            $bindings[] = $keyword;
            $bindings[] = $keyword;
        }

        if (!empty($startDate)) {
            $where[] = "DATE(COALESCE(t.paid_at, t.created_at)) >= ?";
            $bindings[] = $startDate;
        }

        if (!empty($endDate)) {
            $where[] = "DATE(COALESCE(t.paid_at, t.created_at)) <= ?";
            $bindings[] = $endDate;
        }

        if (!empty($paymentMethodId)) {
            $where[] = "t.payment_method_id = ?";
            $bindings[] = $paymentMethodId;
        }

        if (!empty($status)) {
            $where[] = "t.payment_status = ?";
            $bindings[] = $status;
        }

        $sql = count($where) > 0
            ? "WHERE " . implode(" AND ", $where)
            : "";

        return [
            'sql' => $sql,
            'bindings' => $bindings
        ];
    }

    public static function gettransactionpaginate(
        $limit,
        $offset,
        $search = null,
        $startDate = null,
        $endDate = null,
        $paymentMethodId = null,
        $status = null
    ) {
        $filter = self::getFilter(
            $search,
            $startDate,
            $endDate,
            $paymentMethodId,
            $status
        );

        return DB::select("
            SELECT
                t.id,
                t.transaction_code,
                t.order_id,
                t.payment_method_id,
                t.subtotal,
                t.discount,
                t.total_amount,
                t.paid_amount,
                t.change_amount,
                t.payment_status,
                t.paid_at,
                t.created_at,

                o.order_code,
                o.customer_name,
                o.customer_phone,

                pm.name AS payment_method

            FROM transactions t

            LEFT JOIN orders o
                ON o.id = t.order_id

            LEFT JOIN payment_methods pm
                ON pm.id = t.payment_method_id

            {$filter['sql']}

            ORDER BY
                COALESCE(t.paid_at, t.created_at) DESC,
                t.id DESC

            LIMIT ? OFFSET ?
        ", array_merge(
            $filter['bindings'],
            [(int) $limit, (int) $offset]
        ));
    }

    public static function counttransactionhistory(
        $search = null,
        $startDate = null,
        $endDate = null,
        $paymentMethodId = null,
        $status = null
    ) {
        $filter = self::getFilter(
            $search,
            $startDate,
            $endDate,
            $paymentMethodId,
            $status
        );

        $result = DB::selectOne("
            SELECT COUNT(t.id) AS total
            FROM transactions t

            LEFT JOIN orders o
                ON o.id = t.order_id

            {$filter['sql']}
        ", $filter['bindings']);

        return (int) $result->total;
    }

    public static function gettransactionstats(
        $startDate = null,
        $endDate = null,
        $paymentMethodId = null
    ) {
        $where = [];
        $bindings = [];

        if (!empty($startDate)) {
            $where[] = "DATE(COALESCE(paid_at, created_at)) >= ?";
            $bindings[] = $startDate;
        }

        if (!empty($endDate)) {
            $where[] = "DATE(COALESCE(paid_at, created_at)) <= ?";
            $bindings[] = $endDate;
        }

        if (!empty($paymentMethodId)) {
            $where[] = "payment_method_id = ?";
            $bindings[] = $paymentMethodId;
        }

        $whereSql = count($where) > 0
            ? "WHERE " . implode(" AND ", $where)
            : "";

        return DB::selectOne("
            SELECT
                COUNT(id) AS total_transaksi,

                SUM(
                    CASE
                        WHEN payment_status = 'paid' THEN 1
                        ELSE 0
                    END
                ) AS transaksi_berhasil,

                SUM(
                    CASE
                        WHEN payment_status = 'pending' THEN 1
                        ELSE 0
                    END
                ) AS transaksi_pending,

                SUM(
                    CASE
                        WHEN payment_status IN ('failed', 'cancelled') THEN 1
                        ELSE 0
                    END
                ) AS transaksi_gagal,

                SUM(
                    CASE
                        WHEN payment_status = 'paid'
                        THEN total_amount
                        ELSE 0
                    END
                ) AS total_pendapatan

            FROM transactions

            {$whereSql}
        ", $bindings);
    }

    public static function gettransactiondetail($id)
    {
        return DB::selectOne("
            SELECT
                t.*,

                o.order_code,
                o.customer_name,
                o.customer_phone,
                o.notes AS order_notes,
                o.order_status,

                pm.name AS payment_method,
                pm.code AS payment_method_code

            FROM transactions t

            LEFT JOIN orders o
                ON o.id = t.order_id

            LEFT JOIN payment_methods pm
                ON pm.id = t.payment_method_id

            WHERE t.id = ?

            LIMIT 1
        ", [$id]);
    }

    public static function gettransactionitems($orderId)
    {
        return DB::select("
            SELECT
                id,
                product_id,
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

    public static function getpaymentmethods()
    {
        return DB::select("
            SELECT id, name
            FROM payment_methods
            ORDER BY name ASC
        ");
    }
}
