<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    // Menampilkan halaman manajemen stok
    public function index(Request $request)
    {
        $perPage = 10;

        $search = $request->query('search');
        $type = $request->query('type');

        $total = StockMovement::countstockmovements($search, $type);

        $currentPage = max(1, (int) $request->query('page', 1));
        $lastPage = max(1, (int) ceil($total / $perPage));

        $currentPage = min($currentPage, $lastPage);
        $offset = ($currentPage - 1) * $perPage;

        $stockMovements = StockMovement::getstockmovements(
            $perPage,
            $offset,
            $search,
            $type
        );

        $products = StockMovement::getproducts();
        $stats = StockMovement::getstockstats();

        return view('admin.stok', compact(
            'stockMovements',
            'products',
            'stats',
            'total',
            'perPage',
            'currentPage',
            'lastPage',
            'search',
            'type'
        ));
    }

    // Menyimpan pergerakan stok
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'movement_type' => 'required|in:in,out,adjustment',
            'quantity' => 'required_if:movement_type,in,out|nullable|integer|min:1',
            'stock_target' => 'required_if:movement_type,adjustment|nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($request) {

            // Kunci baris produk agar tidak terjadi perubahan stok bersamaan
            $product = DB::table('products')
                ->where('id', $request->product_id)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw new \Exception('Produk tidak ditemukan.');
            }

            $stockBefore = (int) $product->stock;
            $type = $request->movement_type;

            if ($type === 'in') {
                $quantity = (int) $request->quantity;
                $stockAfter = $stockBefore + $quantity;
            } elseif ($type === 'out') {
                $quantity = (int) $request->quantity;

                if ($quantity > $stockBefore) {
                    throw new \Exception('Stok keluar melebihi stok yang tersedia.');
                }

                $stockAfter = $stockBefore - $quantity;
            } else {
                $stockAfter = (int) $request->stock_target;
                $quantity = abs($stockAfter - $stockBefore);

                if ($quantity === 0) {
                    throw new \Exception('Stok fisik sama dengan stok sistem. Tidak ada perubahan.');
                }
            }

            // Perbarui stok produk
            DB::table('products')
                ->where('id', $product->id)
                ->update([
                    'stock' => $stockAfter,
                    'updated_at' => now(),
                ]);

            // Catat riwayat pergerakan stok
            StockMovement::insertstockmovement([
                'product_id' => $product->id,
                'movement_type' => $type,
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => 'manual',
                'reference_id' => null,
                'description' => $request->description,
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.stok.index')
            ->with('success', 'Pergerakan stok berhasil disimpan.');
    }
}
