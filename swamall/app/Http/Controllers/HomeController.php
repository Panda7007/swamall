<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $products = DB::select("
            SELECT
                p.id,
                p.category_id,
                p.sku,
                p.name,
                p.unit,
                p.description,
                p.image,
                p.price,
                p.stock,
                c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.status = 1
            ORDER BY p.name ASC
        ");

        $categories = DB::select("
            SELECT id, name, slug, icon
            FROM categories
            WHERE status = 1
            ORDER BY name ASC
        ");

        $settingRows = DB::select("
            SELECT setting_key, setting_value
            FROM store_settings
        ");

        $settings = [];

        foreach ($settingRows as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }

        $today = Carbon::now();

        $operating = DB::selectOne("
            SELECT *
            FROM operating_hours
            WHERE day_of_week = ?
            LIMIT 1
        ", [$today->dayOfWeek]);

        $storeOpen = false;
        $storeStatusText = 'Jam operasional belum diatur';

        if ($operating) {
            if (!$operating->is_open) {
                $storeStatusText = 'Toko tutup hari ini';
            } else {
                $openTime = Carbon::parse($operating->open_time);
                $closeTime = Carbon::parse($operating->close_time);

                $currentTime = $today->format('H:i:s');

                $storeOpen = $currentTime >= $openTime->format('H:i:s')
                    && $currentTime <= $closeTime->format('H:i:s');

                $storeStatusText = $storeOpen
                    ? 'Toko sedang buka'
                    : 'Toko sedang tutup';
            }
        }

        // Pengaturan menerima pesanan
        $allowOrder = ($settings['allow_order'] ?? '1') == '1';

        // Hari operasional belum diatur: tampilkan status sesuai konfigurasi pesanan.
        if (!$operating) {
            $storeOpen = $allowOrder;
        }

        $canOrder = $storeOpen && $allowOrder;

        if (!$allowOrder) {
            $storeStatusText = 'Pesanan sementara tidak tersedia';
        }

        return view('home', compact(
            'products',
            'categories',
            'settings',
            'operating',
            'storeOpen',
            'storeStatusText',
            'canOrder'
        ));
    }
}
