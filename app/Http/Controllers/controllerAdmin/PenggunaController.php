<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    // Menampilkan daftar pengguna, bisa dicari
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = $request->cari;

                $q->where(function ($qq) use ($cari) {
                    $qq->where('name', 'like', "%{$cari}%")
                       ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', compact('users'));
    }

    // Menampilkan detail satu pengguna
    public function show(int $id)
    {
        $user = User::findOrFail($id);

        return view('admin.pengguna.show', compact('user'));
    }

    // Menampilkan formulir edit pengguna
    public function edit(int $id)
    {
        $user = User::findOrFail($id);

        return view('admin.pengguna.edit', compact('user'));
    }

    // Menyimpan perubahan data pengguna
    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'  => ['required', Rule::in(['admin', 'user'])],
        ]);

        $user->update($data);

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', 'Data pengguna diperbarui.');
    }

    // Menghapus pengguna
    public function destroy(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        // Admin tidak boleh menghapus akunnya sendiri
        if ($user->id === $request->user()->id) {
            return back()->withErrors([
                'hapus' => 'Kamu tidak bisa menghapus akunmu sendiri.'
            ]);
        }

        // Pengguna yang punya riwayat pemesanan tidak dihapus
        if (Booking::where('user_id', $user->id)->exists()) {
            return back()->withErrors([
                'hapus' => 'Pengguna ini punya riwayat pemesanan, tidak bisa dihapus.'
            ]);
        }

        $user->delete();

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', 'Pengguna dihapus.');
    }
}
