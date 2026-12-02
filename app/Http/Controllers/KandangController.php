<?php

namespace App\Http\Controllers;

use App\Models\Kandang;
use Illuminate\Http\Request;

class KandangController extends Controller
{
    public function index(Request $request)
    {
        $from30 = now()->subDays(29)->toDateString();
        $today  = now()->toDateString();

        $kandangs = Kandang::query()
            ->withCount(['penggunaanPakans', 'produksiTelurs'])
            ->withSum(['penggunaanPakans as pakan_30d' => fn ($q) => $q->whereBetween('tanggal', [$from30, $today])], 'jumlah_kg')
            ->withSum(['produksiTelurs as butir_30d' => fn ($q) => $q->whereBetween('tanggal', [$from30, $today])], 'jumlah_butir')
            ->withSum(['produksiTelurs as berat_30d' => fn ($q) => $q->whereBetween('tanggal', [$from30, $today])], 'berat_kg')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode', 'like', "%{$q}%")
                        ->orWhere('nama', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('status') && $request->status !== 'all', function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->orderBy('kode')
            ->get();

        $totalKandang = Kandang::count();

        // Hitung otomatis saran kode kandang berikutnya (cth: KDG-04)
        $maxNumber = Kandang::pluck('kode')
            ->map(fn ($kode) => (int) preg_replace('/\D/', '', $kode))
            ->max() ?? 0;
        $nextKode = 'KDG-' . str_pad($maxNumber + 1, 2, '0', STR_PAD_LEFT);

        return view('kandang.index', compact('kandangs', 'totalKandang', 'nextKode'));
    }

    public function store(Request $request)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->kode))]);

        $validated = $request->validateWithBag('createKandang', [
            'kode'       => 'required|string|max:20|unique:kandangs,kode',
            'nama'       => 'required|string|max:100',
            'kapasitas'  => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string|max:200',
            'status'     => 'required|in:Aktif,Nonaktif',
        ], [
            'kode.required'       => 'Kode kandang wajib diisi.',
            'kode.unique'         => 'Kode kandang sudah digunakan.',
            'nama.required'       => 'Nama kandang wajib diisi.',
            'keterangan.max'      => 'Keterangan maksimal 200 karakter.',
        ]);

        $validated['kapasitas'] = $validated['kapasitas'] ?? 0;

        Kandang::create($validated);

        return redirect()->route('kandang.index')
            ->with('success', 'Kandang baru berhasil ditambahkan.');
    }

    public function update(Request $request, Kandang $kandang)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->kode))]);

        $validated = $request->validateWithBag('editKandang', [
            'kode'       => 'required|string|max:20|unique:kandangs,kode,' . $kandang->id,
            'nama'       => 'required|string|max:100',
            'kapasitas'  => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string|max:200',
            'status'     => 'required|in:Aktif,Nonaktif',
        ], [
            'kode.required'       => 'Kode kandang wajib diisi.',
            'kode.unique'         => 'Kode kandang sudah digunakan.',
            'nama.required'       => 'Nama kandang wajib diisi.',
            'keterangan.max'      => 'Keterangan maksimal 200 karakter.',
        ]);

        $validated['kapasitas'] = $validated['kapasitas'] ?? 0;

        $kandang->update($validated);

        return redirect()->route('kandang.index')
            ->with('success', 'Data kandang berhasil diperbarui.');
    }

    public function destroy(Kandang $kandang)
    {
        // Hapus catatan pakan & telur terkait agar aman dari constraint foreign key
        $kandang->penggunaanPakans()->delete();
        $kandang->produksiTelurs()->delete();
        $kandang->delete();

        return redirect()->route('kandang.index')
            ->with('success', 'Kandang berhasil dihapus.');
    }
}