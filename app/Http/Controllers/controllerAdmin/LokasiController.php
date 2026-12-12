<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LokasiController extends Controller
{
    private function aturan(): array
    {
        return [
            'category_id'     => ['required', 'exists:categories,id'],
            'name'            => ['required', 'string', 'max:150'],
            'description'     => ['required', 'string'],
            'address'         => ['required', 'string', 'max:255'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'capacity'        => ['required', 'integer', 'min:1'],
            'total_slots'     => ['required', 'integer', 'min:1'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index(Request $request)
    {
        $query = Location::with('category')->latest();

        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        $locations = $query->get();

        return view('admin.lokasi.index', compact('locations'));
    }

    public function show(int $id)
    {
        $lokasi = Location::with('category', 'availabilities')
            ->findOrFail($id);

        return view('admin.lokasi.show', compact('lokasi'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.lokasi.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('lokasi', 'public');
        }

        Location::create($data);

        return redirect()->route('admin.lokasi.index')
            ->with('sukses', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $lokasi = Location::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('admin.lokasi.edit', compact('lokasi', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $lokasi = Location::findOrFail($id);

        $data = $request->validate($this->aturan());

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($lokasi->image) {
                Storage::disk('public')->delete($lokasi->image);
            }

            $data['image'] = $request->file('image')
                ->store('lokasi', 'public');
        } else {
            unset($data['image']);
        }

        $lokasi->update($data);

        return redirect()->route('admin.lokasi.index')
            ->with('sukses', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $lokasi = Location::findOrFail($id);

        if ($lokasi->image) {
            Storage::disk('public')->delete($lokasi->image);
        }

        $lokasi->delete();

        return redirect()->route('admin.lokasi.index')
            ->with('sukses', 'Lokasi berhasil dihapus.');
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }
}
