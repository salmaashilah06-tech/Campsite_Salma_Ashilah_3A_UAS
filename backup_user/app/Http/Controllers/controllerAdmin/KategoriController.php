<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Menampilkan daftar kategori
    public function index(Request $request)
    {
        $categories = Category::withCount('locations')
            ->when($request->filled('cari'), fn ($q) => $q->where('name', 'like', '%' . $request->cari . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('categories'));
    }

    // Menampilkan formulir tambah kategori
    public function create()
    {
        return view('admin.kategori.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Category::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Kategori ditambahkan.');
    }

    // Menampilkan formulir edit kategori
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.kategori.edit', compact('category'));
    }

    // Menyimpan perubahan kategori
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Kategori diperbarui.');
    }

    // Menghapus kategori (ditolak kalau masih dipakai lokasi)
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Migrasi locations memakai cascade, jadi menghapus kategori akan ikut menghapus lokasinya
        if ($category->locations()->exists()) {
            return back()->withErrors(['hapus' => 'Kategori masih dipakai oleh lokasi, tidak bisa dihapus.']);
        }

        $category->delete();

        return redirect()->route('admin.kategori.index')
            ->with('sukses', 'Kategori dihapus.');
    }
}