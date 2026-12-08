<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class PaymentMethod
{
    // Menampilkan metode pembayaran
    public static function getpaymentmethodpaginate($limit, $offset, $search = null)
    {
        $where = "";
        $params = [];

        if ($search) {
            $where = "WHERE pm.name LIKE ? OR pm.code LIKE ? OR pm.bank_name LIKE ?";
            $params = [
                "%{$search}%",
                "%{$search}%",
                "%{$search}%"
            ];
        }

        return DB::select("
            SELECT
                pm.id,
                pm.code,
                pm.name,
                pm.bank_name,
                pm.account_name,
                pm.account_number,
                pm.is_active,
                pm.sort_order,
                pm.created_at,
                (
                    SELECT COUNT(t.id)
                    FROM transactions t
                    WHERE t.payment_method_id = pm.id
                ) AS total_transaksi
            FROM payment_methods pm
            {$where}
            ORDER BY pm.sort_order ASC, pm.created_at DESC
            LIMIT ? OFFSET ?
        ", array_merge($params, [$limit, $offset]));
    }

    // Menghitung jumlah metode pembayaran
    public static function countpaymentmethod($search = null)
    {
        $where = "";
        $params = [];

        if ($search) {
            $where = "WHERE name LIKE ? OR code LIKE ? OR bank_name LIKE ?";
            $params = [
                "%{$search}%",
                "%{$search}%",
                "%{$search}%"
            ];
        }

        $result = DB::select("
            SELECT COUNT(id) AS total
            FROM payment_methods
            {$where}
        ", $params);

        return $result[0]->total ?? 0;
    }

    // Mengambil detail berdasarkan ID
    public static function getpaymentmethodid($id)
    {
        return DB::select("
            SELECT *
            FROM payment_methods
            WHERE id = ?
            LIMIT 1
        ", [$id]);
    }

    // Memeriksa kode metode pembayaran
    public static function getpaymentmethodcode($code, $id = null)
    {
        return DB::select("
            SELECT id
            FROM payment_methods
            WHERE code = ?
            AND (? IS NULL OR id != ?)
            LIMIT 1
        ", [$code, $id, $id]);
    }

    // Menambahkan metode pembayaran
    public static function insertpaymentmethod($data)
    {
        return DB::insert("
            INSERT INTO payment_methods
                (code, name, bank_name, account_name, account_number,
                 is_active, sort_order, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ", [
            $data['code'],
            $data['name'],
            $data['bank_name'],
            $data['account_name'],
            $data['account_number'],
            $data['is_active'],
            $data['sort_order']
        ]);
    }

    // Mengubah metode pembayaran
    public static function updatepaymentmethod($id, $data)
    {
        return DB::update("
            UPDATE payment_methods
            SET
                code = ?,
                name = ?,
                bank_name = ?,
                account_name = ?,
                account_number = ?,
                is_active = ?,
                sort_order = ?,
                updated_at = NOW()
            WHERE id = ?
        ", [
            $data['code'],
            $data['name'],
            $data['bank_name'],
            $data['account_name'],
            $data['account_number'],
            $data['is_active'],
            $data['sort_order'],
            $id
        ]);
    }

    // Menghitung transaksi yang menggunakan metode pembayaran
    public static function counttransaction($id)
    {
        $result = DB::select("
            SELECT COUNT(id) AS total
            FROM transactions
            WHERE payment_method_id = ?
        ", [$id]);

        return $result[0]->total ?? 0;
    }

    // Menghapus metode pembayaran
    public static function deletepaymentmethod($id)
    {
        return DB::delete("
            DELETE FROM payment_methods
            WHERE id = ?
        ", [$id]);
    }
}
