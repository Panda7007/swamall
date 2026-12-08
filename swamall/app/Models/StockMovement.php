<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class StockMovement
{
    // Menampilkan riwayat pergerakan stok
    public static function getstockmovements($limit, $offset, $search = null, $type = null)
    {
        $where = [];
        $params = [];

        if ($search) {
            $where[] = "(p.name LIKE ? OR p.sku LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($type) {
            $where[] = "sm.movement_type = ?";
            $params[] = $type;
        }

        $whereSQL = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        return DB::select("
            SELECT
                sm.id,
                sm.product_id,
                p.name AS product_name,
                p.sku,
                p.unit,
                sm.movement_type,
                sm.quantity,
                sm.stock_before,
                sm.stock_after,
                sm.description,
                sm.created_at
            FROM stock_movements sm
            JOIN products p ON p.id = sm.product_id
            {$whereSQL}
            ORDER BY sm.created_at DESC, sm.id DESC
            LIMIT ? OFFSET ?
        ", array_merge($params, [$limit, $offset]));
    }

    // Menghitung riwayat stok
    public static function countstockmovements($search = null, $type = null)
    {
        $where = [];
        $params = [];

        if ($search) {
            $where[] = "(p.name LIKE ? OR p.sku LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($type) {
            $where[] = "sm.movement_type = ?";
            $params[] = $type;
        }

        $whereSQL = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $result = DB::select("
            SELECT COUNT(sm.id) AS total
            FROM stock_movements sm
            JOIN products p ON p.id = sm.product_id
            {$whereSQL}
        ", $params);

        return $result[0]->total ?? 0;
    }

    // Daftar produk untuk pilihan form
    public static function getproducts()
    {
        return DB::select("
            SELECT id, sku, name, unit, stock
            FROM products
            WHERE status = 1
            ORDER BY name ASC
        ");
    }

    // Detail stok produk
    public static function getproductstock($id)
    {
        return DB::select("
            SELECT id, name, sku, unit, stock
            FROM products
            WHERE id = ?
            LIMIT 1
        ", [$id]);
    }

    // Mencatat pergerakan stok
    public static function insertstockmovement($data)
    {
        return DB::insert("
            INSERT INTO stock_movements
                (product_id, movement_type, quantity, stock_before,
                 stock_after, reference_type, reference_id,
                 description, created_by, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ", [
            $data['product_id'],
            $data['movement_type'],
            $data['quantity'],
            $data['stock_before'],
            $data['stock_after'],
            $data['reference_type'],
            $data['reference_id'],
            $data['description'],
            $data['created_by'],
        ]);
    }

    // Statistik pergerakan stok
    public static function getstockstats()
    {
        $result = DB::select("
            SELECT
                COUNT(id) AS total_pergerakan,
                SUM(CASE WHEN movement_type = 'in' THEN 1 ELSE 0 END) AS total_masuk,
                SUM(CASE WHEN movement_type = 'out' THEN 1 ELSE 0 END) AS total_keluar,
                SUM(CASE WHEN movement_type = 'adjustment' THEN 1 ELSE 0 END) AS total_penyesuaian
            FROM stock_movements
        ");

        return $result[0];
    }
}
