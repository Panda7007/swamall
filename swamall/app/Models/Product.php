<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Product
{
    // Menampilkan produk dengan pagination dan filter
    public static function getprodukspaginate($limit, $offset, $search = null, $category = null, $status = null)
    {
        $where = [];
        $params = [];

        if ($search) {
            $where[] = "(p.name LIKE ? OR p.sku LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($category) {
            $where[] = "p.category_id = ?";
            $params[] = $category;
        }

        if ($status !== null && $status !== '') {
            $where[] = "p.status = ?";
            $params[] = $status;
        }

        $whereSQL = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        return DB::select("
            SELECT
                p.id,
                p.category_id,
                c.name AS kategori,
                p.sku,
                p.name,
                p.slug,
                p.unit,
                p.description,
                p.image,
                p.price,
                p.stock,
                p.min_stock,
                p.status,
                p.created_at
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            {$whereSQL}
            ORDER BY p.created_at DESC
            LIMIT ? OFFSET ?
        ", array_merge($params, [$limit, $offset]));
    }

    // Menghitung produk berdasarkan filter
    public static function countproduk($search = null, $category = null, $status = null)
    {
        $where = [];
        $params = [];

        if ($search) {
            $where[] = "(name LIKE ? OR sku LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($category) {
            $where[] = "category_id = ?";
            $params[] = $category;
        }

        if ($status !== null && $status !== '') {
            $where[] = "status = ?";
            $params[] = $status;
        }

        $whereSQL = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $result = DB::select("
            SELECT COUNT(id) AS total
            FROM products
            {$whereSQL}
        ", $params);

        return $result[0]->total ?? 0;
    }

    // Detail produk
    public static function getprodukid($id)
    {
        return DB::select("
            SELECT *
            FROM products
            WHERE id = ?
            LIMIT 1
        ", [$id]);
    }

    // Memeriksa SKU
    public static function getsku($sku, $id = null)
    {
        return DB::select("
            SELECT id
            FROM products
            WHERE sku = ?
            AND (? IS NULL OR id != ?)
            LIMIT 1
        ", [$sku, $id, $id]);
    }

    // Menambahkan produk
    public static function insertproduk($data)
    {
        return DB::table('products')->insertGetId([
            'category_id' => $data['category_id'],
            'sku' => $data['sku'],
            'name' => $data['name'],
            'slug' => $data['slug'],
            'unit' => $data['unit'],
            'description' => $data['description'],
            'image' => $data['image'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'min_stock' => $data['min_stock'],
            'status' => $data['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Mengubah produk
    public static function updateproduk($id, $data)
    {
        return DB::table('products')
            ->where('id', $id)
            ->update([
                'category_id' => $data['category_id'],
                'sku' => $data['sku'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'unit' => $data['unit'],
                'description' => $data['description'],
                'image' => $data['image'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'min_stock' => $data['min_stock'],
                'status' => $data['status'],
                'updated_at' => now(),
            ]);
    }

    // Mencatat perubahan stok
    public static function insertstockmovement($data)
    {
        return DB::insert("
            INSERT INTO stock_movements
                (product_id, movement_type, quantity, stock_before,
                 stock_after, reference_type, reference_id,
                 description, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ", [
            $data['product_id'],
            $data['movement_type'],
            $data['quantity'],
            $data['stock_before'],
            $data['stock_after'],
            $data['reference_type'],
            $data['reference_id'],
            $data['description'],
        ]);
    }

    // Menghitung riwayat stok
    public static function countstockmovement($id)
    {
        $result = DB::select("
            SELECT COUNT(id) AS total
            FROM stock_movements
            WHERE product_id = ?
        ", [$id]);

        return $result[0]->total ?? 0;
    }

    // Menghapus produk
    public static function deleteproduk($id)
    {
        return DB::delete("
            DELETE FROM products
            WHERE id = ?
        ", [$id]);
    }
}
