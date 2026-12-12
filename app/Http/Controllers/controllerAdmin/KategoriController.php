<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class KategoriController extends Controller
{
    // Menampilkan seluruh kategori dan jumlah pesanan
    public function index(Request $request)
    {
        $categories = Category::withCount([
            'locations as bookings_count' => function ($query) {
                $query->join(
                    'bookings',
                    'bookings.location_id',
                    '=',
                    'locations.id'
                );
            }
        ])
            ->when($request->filled('cari'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->cari . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('categories'));
    }

    // Menampilkan halaman tambah kategori
    public function create()
    {
        return view('admin.kategori.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan halaman edit kategori
    public function edit(int $id)
    {
        $category = Category::findOrFail($id);

        return view('admin.kategori.edit', compact('category'));
    }

    // Memperbarui kategori
    public function update(Request $request, int $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
        ]);

        $category->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(int $id)
    {
        $category = Category::findOrFail($id);

        // Memeriksa apakah kategori masih digunakan oleh lokasi
        if ($category->locations()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->withErrors([
                    'hapus' => 'Kategori tidak bisa dihapus karena masih digunakan oleh lokasi.'
                ]);
        }

        try {
            $category->delete();

            return redirect()->route('admin.kategori.index')
                ->with('sukses', 'Kategori berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('admin.kategori.index')
                ->withErrors([
                    'hapus' => 'Kategori gagal dihapus karena masih terhubung dengan data lain.'
                ]);
        }
    }
}
