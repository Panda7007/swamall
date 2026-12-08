<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $perPage = 5;

        $search = $request->query('search');
        $category = $request->query('category');
        $status = $request->query('status');

        $total = Product::countproduk($search, $category, $status);

        $currentPage = max(1, (int) $request->query('page', 1));
        $lastPage = max(1, (int) ceil($total / $perPage));

        $currentPage = min($currentPage, $lastPage);
        $offset = ($currentPage - 1) * $perPage;

        $products = Product::getprodukspaginate(
            $perPage,
            $offset,
            $search,
            $category,
            $status
        );

        $categories = DB::select("
            SELECT id, name
            FROM categories
            WHERE status = 1
            ORDER BY name ASC
        ");

        return view('admin.produk', compact(
            'products',
            'categories',
            'total',
            'perPage',
            'currentPage',
            'lastPage',
            'search',
            'category',
            'status'
        ));
    }

    // Menambahkan produk
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:100|unique:products,sku',
            'name' => 'required|string|max:150',
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('products', 'public');
        }

        $slug = Str::slug($request->name . '-' . $request->sku);

        DB::transaction(function () use ($request, $image, $slug) {

            $productId = Product::insertproduk([
                'category_id' => $request->category_id,
                'sku' => $request->sku,
                'name' => $request->name,
                'slug' => $slug,
                'unit' => $request->unit,
                'description' => $request->description,
                'image' => $image,
                'price' => $request->price,
                'stock' => $request->stock,
                'min_stock' => $request->min_stock,
                'status' => $request->status,
            ]);

            if ((int) $request->stock > 0) {
                Product::insertstockmovement([
                    'product_id' => $productId,
                    'movement_type' => 'adjustment',
                    'quantity' => $request->stock,
                    'stock_before' => 0,
                    'stock_after' => $request->stock,
                    'reference_type' => 'product_creation',
                    'reference_id' => $productId,
                    'description' => 'Stok awal produk',
                ]);
            }
        });

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Mengubah produk
    public function update(Request $request, $id)
    {
        $product = Product::getprodukid($id);

        if (empty($product)) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        $product = $product[0];

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($id),
            ],
            'name' => 'required|string|max:150',
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image = $product->image;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('products', 'public');
        }

        $slug = Str::slug($request->name . '-' . $request->sku);

        DB::transaction(function () use ($request, $id, $product, $image, $slug) {

            $stockBefore = (int) $product->stock;
            $stockAfter = (int) $request->stock;
            $difference = abs($stockAfter - $stockBefore);

            Product::updateproduk($id, [
                'category_id' => $request->category_id,
                'sku' => $request->sku,
                'name' => $request->name,
                'slug' => $slug,
                'unit' => $request->unit,
                'description' => $request->description,
                'image' => $image,
                'price' => $request->price,
                'stock' => $stockAfter,
                'min_stock' => $request->min_stock,
                'status' => $request->status,
            ]);

            if ($stockBefore != $stockAfter) {
                Product::insertstockmovement([
                    'product_id' => $id,
                    'movement_type' => 'adjustment',
                    'quantity' => $difference,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => 'product_update',
                    'reference_id' => $id,
                    'description' => 'Penyesuaian stok melalui edit produk',
                ]);
            }
        });

        if ($request->hasFile('image') && $product->image) {
            Storage::disk('public')->delete($product->image);
        }

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy($id)
    {
        $product = Product::getprodukid($id);

        if (empty($product)) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        if (Product::countstockmovement($id) > 0) {
            return back()->with(
                'error',
                'Produk memiliki riwayat stok dan tidak dapat dihapus. Nonaktifkan produk sebagai gantinya.'
            );
        }

        $product = $product[0];

        Product::deleteproduk($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
