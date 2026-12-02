<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = auth()->user()
            ?? User::where('role', 'Owner')->where('status', 'Aktif')->first()
            ?? User::first();

        if (!$user) {
            return back()->with('error', 'Akun operator tidak ditemukan.');
        }

        // Ubah otomatis ke huruf kecil sebelum validasi
        $request->merge([
            'username' => strtolower(trim($request->username)),
        ]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,' . auth()->id()],
            'username' => ['required', 'string', 'min:3', 'max:20', 'regex:/^[a-z0-9._-]+$/', 'unique:users,username,' . auth()->id()],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'username.regex' => 'Username hanya boleh berisi huruf kecil, angka, titik (.), garis bawah (_), atau strip (-).',
            'username.unique' => 'Username sudah digunakan akun lain.',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}