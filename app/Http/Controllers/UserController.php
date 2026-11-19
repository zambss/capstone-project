<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when($request->role && $request->role !== 'all', function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->orderBy('created_at')
            ->get();

        $totalUsers = User::count();

        return view('pengguna.index', compact('users', 'totalUsers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:Owner,Operator',
            'status'   => 'nullable|in:Aktif,Nonaktif',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'status'   => $validated['status'] ?? 'Aktif',
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Akun ' . $validated['name'] . ' berhasil dibuat.');
    }

    public function update(Request $request, User $pengguna)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $pengguna->id,
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:Owner,Operator',
            'status'   => 'nullable|in:Aktif,Nonaktif',
        ]);

        if ($pengguna->role === 'Owner' && $validated['role'] !== 'Owner') {
            $activeOwners = User::where('role', 'Owner')->where('status', 'Aktif')->where('id', '!=', $pengguna->id)->count();
            if ($activeOwners === 0) {
                return redirect()->route('pengguna.index')
                    ->with('error', 'Minimal harus ada satu akun Owner yang aktif.');
            }
        }

        $data = [
            'name'   => $validated['name'],
            'email'  => strtolower(trim($validated['email'])),
            'role'   => $validated['role'],
            'status' => $validated['status'] ?? $pengguna->status,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(User $pengguna)
    {
        if ($pengguna->status === 'Aktif' && $pengguna->role === 'Owner') {
            $activeOwners = User::where('role', 'Owner')->where('status', 'Aktif')->where('id', '!=', $pengguna->id)->count();
            if ($activeOwners === 0) {
                return redirect()->route('pengguna.index')
                    ->with('error', 'Minimal harus ada satu akun Owner yang aktif.');
            }
        }

        $newStatus = $pengguna->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $pengguna->update(['status' => $newStatus]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Status akun ' . $pengguna->name . ' diubah menjadi ' . $newStatus . '.');
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->role === 'Owner' && User::where('role', 'Owner')->count() <= 1) {
            return redirect()->route('pengguna.index')
                ->with('error', 'Minimal harus ada satu akun Owner pada sistem.');
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}