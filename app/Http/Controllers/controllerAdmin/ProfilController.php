<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    // Menampilkan profil admin
    public function index(Request $request)
    {
        $user = $request->user();

        return view('admin.profil.index', compact('user'));
    }

    // Menampilkan formulir edit profil admin
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('admin.profil.edit', compact('user'));
    }

    // Memperbarui profil admin, password hanya diganti jika diisi
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password'         => ['nullable', 'min:8', 'confirmed'],
        ], [
            'current_password.required_with' => 'Password lama wajib diisi untuk mengganti password.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];

        if (! empty($data['password'])) {
            $user->password = $data['password']; // di-hash otomatis oleh casts() di model User
        }

        $user->save();

        return redirect()->route('admin.profil.index')
            ->with('sukses', 'Profil berhasil diperbarui.');
    }
}
