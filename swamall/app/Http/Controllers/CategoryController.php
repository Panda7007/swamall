<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Menampilkan halaman kategori

    public function index(Request $request)
    {
        $perPage = 5;

        $total = Category::countkategori();

        $currentPage = max(1, (int) $request->query('page', 1));

        $lastPage = max(1, (int) ceil($total / $perPage));

        $currentPage = min($currentPage, $lastPage);

        $offset = ($currentPage - 1) * $perPage;

        $categories = Category::getkategoripaginate(
            $perPage,
            $offset
        );

        return view('admin.kategori', compact(
            'categories',
            'total',
            'perPage',
            'currentPage',
            'lastPage'
        ));
    }


    // Menambahkan kategori
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'status' => 'required|boolean',
        ]);

        $slug = Str::slug($request->name);

        $request->validate([
            'name' => [
                Rule::unique('categories', 'name'),
            ],
        ]);

        // Pastikan slug belum digunakan
        $slugExists = Category::getslug($slug);

        if ($slugExists) {
            return back()
                ->withInput()
                ->with('error', 'Slug kategori sudah digunakan.');
        }

        Category::insertkategori([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'icon' => $request->icon,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Mengubah kategori
    public function update(Request $request, $id)
    {
        $category = Category::getkategoriid($id);

        if (empty($category)) {
            return back()->with('error', 'Kategori tidak ditemukan.');
        }

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($id),
            ],
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'status' => 'required|boolean',
        ]);

        $slug = Str::slug($request->name);

        if (Category::getslug($slug, $id)) {
            return back()
                ->withInput()
                ->with('error', 'Slug kategori sudah digunakan.');
        }

        Category::updatekategori($id, [
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'icon' => $request->icon,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy($id)
    {
        $category = Category::getkategoriid($id);

        if (empty($category)) {
            return back()->with('error', 'Kategori tidak ditemukan.');
        }

        if (Category::countproduk($id) > 0) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih memiliki produk.'
            );
        }

        Category::deletekategori($id);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
