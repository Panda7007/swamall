<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Category
{
    // Menampilkan seluruh kategori

    public static function getkategoripaginate($limit, $offset)
    {
        return DB::select("
        SELECT
            c.id,
            c.name,
            c.slug,
            c.description,
            c.icon,
            c.status,
            c.created_at,
            (
                SELECT COUNT(p.id)
                FROM products p
                WHERE p.category_id = c.id
            ) AS total_produk
        FROM categories c
        ORDER BY c.created_at DESC
        LIMIT ? OFFSET ?
    ", [$limit, $offset]);
    }

    public static function countkategori()
    {
        $result = DB::select("
        SELECT COUNT(id) AS total
        FROM categories
    ");

        return $result[0]->total ?? 0;
    }


    // Menampilkan kategori berdasarkan ID
    public static function getkategoriid($id)
    {
        return DB::select("
            SELECT
                id,
                name,
                slug,
                description,
                icon,
                status
            FROM categories
            WHERE id = ?
            LIMIT 1
        ", [$id]);
    }

    // Menambahkan kategori
    public static function insertkategori($data)
    {
        return DB::insert("
            INSERT INTO categories
                (name, slug, description, icon, status, created_at, updated_at)
            VALUES
                (?, ?, ?, ?, ?, NOW(), NOW())
        ", [
            $data['name'],
            $data['slug'],
            $data['description'],
            $data['icon'],
            $data['status']
        ]);
    }

    // Mengubah kategori
    public static function updatekategori($id, $data)
    {
        return DB::update("
            UPDATE categories
            SET
                name = ?,
                slug = ?,
                description = ?,
                icon = ?,
                status = ?,
                updated_at = NOW()
            WHERE id = ?
        ", [
            $data['name'],
            $data['slug'],
            $data['description'],
            $data['icon'],
            $data['status'],
            $id
        ]);
    }

    // Menghitung produk pada kategori
    public static function countproduk($id)
    {
        $result = DB::select("
            SELECT COUNT(id) AS total
            FROM products
            WHERE category_id = ?
        ", [$id]);

        return $result[0]->total ?? 0;
    }

    // Menghapus kategori
    public static function deletekategori($id)
    {
        return DB::delete("
            DELETE FROM categories
            WHERE id = ?
        ", [$id]);
    }


    public static function getslug($slug, $id = null)
    {
        return DB::select("
        SELECT id
        FROM categories
        WHERE slug = ?
        AND (? IS NULL OR id != ?)
        LIMIT 1
    ", [$slug, $id, $id]);
    }
}
