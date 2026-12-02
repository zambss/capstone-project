<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManajemenPenggunaController extends Controller
{
    /**
     * Menentukan operator aktif saat ini (mendukung Laravel Auth maupun mode tanpa login).
     */
    private function resolveActiveOperator(): ?User
    {
        if (Auth::check()) {
            return Auth::user();
        }

        return User::where('role', 'Owner')->where('aktif', true)->orderBy('created_at')->first()
            ?? User::where('aktif', true)->orderBy('created_at')->first()
            ?? User::orderBy('created_at')->first();
    }

    /**
     * Halaman utama Manajemen Pengguna.
     */
    public function index(Request $request): View
    {
        $operator = $this->resolveActiveOperator();
        $filters = [
            'q'    => $request->input('q', ''),
            'role' => $request->input('role', 'all'),
        ];

        $users = $this->queryUsers($filters['q'], $filters['role'], $operator?->id);

        return view('pengguna.index', [
            'users'      => $users,
            'totalUsers' => User::count(),
            'operator'   => $operator,
            'filters'    => $filters,
        ]);
    }

    /**
     * Endpoint JSON untuk filter dinamis dan sinkronisasi tabel pengguna.
     */
    public function data(Request $request): JsonResponse
    {
        $operator = $this->resolveActiveOperator();
        $q        = (string) $request->input('q', '');
        $role     = (string) $request->input('role', 'all');

        $users = $this->queryUsers($q, $role, $operator?->id);

        return response()->json([
            'valid'      => true,
            'totalUsers' => User::count(),
            'operator'   => $operator ? $this->formatUserPayload($operator, true) : null,
            'users'      => $users,
        ]);
    }

    /**
     * Menyimpan akun pengguna baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nama'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'username' => ['required', 'regex:/^[a-z0-9._-]{3,20}$/', Rule::unique('users', 'username')],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['required', Rule::in(['Owner', 'Admin'])],
        ], [
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah digunakan akun lain.',
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'role.in'           => 'Role tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid'  => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::create([
            'nama'     => trim($request->nama),
            'email'    => strtolower(trim($request->email)),
            'username' => strtolower(trim($request->username)),
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'aktif'    => true,
        ]);

        return response()->json([
            'valid'   => true,
            'message' => "Akun {$user->nama} berhasil dibuat.",
            'user'    => $this->formatUserPayload($user, false),
        ]);
    }

    /**
     * Memperbarui data pengguna dari tabel Manajemen Pengguna.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $operator = $this->resolveActiveOperator();
        $isSelf   = $operator && $operator->id === $user->id;

        $rules = [
            'nama'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'username' => ['required', 'regex:/^[a-z0-9._-]{3,20}$/', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
        ];

        if (!$isSelf) {
            $rules['role'] = ['required', Rule::in(['Owner', 'Admin'])];
        }

        $validator = Validator::make($request->all(), $rules, [
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah digunakan akun lain.',
            'username.unique'=> 'Username sudah digunakan akun lain.',
            'password.min'   => 'Password baru minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid'  => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Proteksi jika menurunkan role Owner terakhir yang aktif
        if (!$isSelf && $user->role === 'Owner' && $user->aktif && $request->role !== 'Owner') {
            $otherActiveOwners = User::where('role', 'Owner')
                ->where('aktif', true)
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherActiveOwners === 0) {
                return response()->json([
                    'valid'   => false,
                    'message' => 'Minimal harus ada satu akun Owner yang aktif pada sistem.',
                ], 422);
            }
        }

        $payload = [
            'nama'     => trim($request->nama),
            'email'    => strtolower(trim($request->email)),
            'username' => strtolower(trim($request->username)),
        ];

        if (!$isSelf && $request->filled('role')) {
            $payload['role'] = $request->role;
        }

        if ($request->filled('password')) {
            $payload['password'] = Hash::make($request->password);
        }

        $user->update($payload);
        $freshOperator = $this->resolveActiveOperator();

        return response()->json([
            'valid'    => true,
            'message'  => 'Data pengguna berhasil diperbarui.',
            'isSelf'   => $isSelf,
            'user'     => $this->formatUserPayload($user->fresh(), $isSelf),
            'operator' => $freshOperator ? $this->formatUserPayload($freshOperator, true) : null,
        ]);
    }

    /**
     * Mengaktifkan atau menonaktifkan akun pengguna.
     */
    public function toggleStatus(User $user): JsonResponse
    {
        $operator = $this->resolveActiveOperator();

        if ($operator && $operator->id === $user->id) {
            return response()->json([
                'valid'   => false,
                'message' => 'Anda tidak dapat menonaktifkan akun sendiri.',
            ], 422);
        }

        if ($user->aktif && $user->role === 'Owner') {
            $otherActiveOwners = User::where('role', 'Owner')
                ->where('aktif', true)
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherActiveOwners === 0) {
                return response()->json([
                    'valid'   => false,
                    'message' => 'Minimal harus ada satu akun Owner yang aktif.',
                ], 422);
            }
        }

        $user->update(['aktif' => !$user->aktif]);

        return response()->json([
            'valid'   => true,
            'message' => "Akun {$user->nama} " . ($user->aktif ? 'diaktifkan.' : 'dinonaktifkan.'),
            'user'    => $this->formatUserPayload($user, false),
        ]);
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(User $user): JsonResponse
    {
        $operator = $this->resolveActiveOperator();

        if ($operator && $operator->id === $user->id) {
            return response()->json([
                'valid'   => false,
                'message' => 'Anda tidak dapat menghapus akun sendiri.',
            ], 422);
        }

        if ($user->role === 'Owner' && User::where('role', 'Owner')->count() <= 1) {
            return response()->json([
                'valid'   => false,
                'message' => 'Minimal harus ada satu akun Owner pada sistem.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'valid'   => true,
            'message' => 'Akun berhasil dihapus.',
        ]);
    }

    /**
     * Memperbarui profil operator aktif dari pop-up pojok kanan atas / sidebar kiri.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $me = $this->resolveActiveOperator();
        if (!$me) {
            return response()->json([
                'valid'   => false,
                'message' => 'Data operator aktif tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama'                  => ['required', 'string', 'max:120'],
            'email'                 => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($me->id)],
            'username'              => ['required', 'regex:/^[a-z0-9._-]{3,20}$/', Rule::unique('users', 'username')->ignore($me->id)],
            'password'              => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'nama.required'         => 'Nama wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah digunakan akun lain.',
            'username.unique'       => 'Username sudah digunakan akun lain.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak sama.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid'  => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = [
            'nama'     => trim($request->nama),
            'email'    => strtolower(trim($request->email)),
            'username' => strtolower(trim($request->username)),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $me->update($data);
        $updated = $me->fresh();

        return response()->json([
            'valid'    => true,
            'message'  => 'Profil berhasil diperbarui.',
            'operator' => $this->formatUserPayload($updated, true),
        ]);
    }

    /**
     * Query & format daftar pengguna.
     */
    private function queryUsers(string $q, string $role, ?int $selfId): array
    {
        $query = User::query()->orderBy('created_at');

        if ($role !== 'all' && $role !== '') {
            $query->where('role', $role);
        }

        if (trim($q) !== '') {
            $term = '%' . strtolower(trim($q)) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(nama) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(username) LIKE ?', [$term]);
            });
        }

        return $query->get()
            ->map(fn (User $u) => $this->formatUserPayload($u, $selfId !== null && $u->id === $selfId))
            ->values()
            ->all();
    }

    private function formatUserPayload(User $u, bool $isSelf): array
    {
        Carbon::setLocale('id');
        $words    = preg_split('/\s+/', trim($u->nama)) ?: ['?'];
        $initials = collect($words)->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

        return [
            'id'           => $u->id,
            'nama'         => $u->nama,
            'initials'     => $initials ?: '?',
            'email'        => $u->email,
            'username'     => $u->username,
            'role'         => $u->role,
            'roleLabel'    => $u->role === 'Owner' ? 'Owner' : 'Admin/Asisten',
            'aktif'        => (bool) $u->aktif,
            'isSelf'       => $isSelf,
            'createdLabel' => $u->created_at ? $u->created_at->translatedFormat('j F Y') : '-',
        ];
    }
}