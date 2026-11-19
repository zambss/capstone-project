<?php

namespace App\Http\Controllers;

use App\Models\Kandang;
use Illuminate\Http\Request;

class KandangController extends Controller
{
    public function index(Request $request)
    {
        $from30 = now()->subDays(29)->toDateString();
        $today = now()->toDateString();

        $kandangs = Kandang::query()
            ->withSum(['penggunaanPakans as pakan_30d' => fn($q) => $q->whereBetween('tanggal', [$from30, $today])], 'jumlah_kg')
            ->withSum(['produksiTelurs as butir_30d' => fn($q) => $q->whereBetween('tanggal', [$from30, $today])], 'jumlah_butir')
            ->withSum(['produksiTelurs as berat_30d' => fn($q) => $q->whereBetween('tanggal', [$from30, $today])], 'berat_kg')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode', 'like', "%{$q}%")
                        ->orWhere('nama', 'like', "%{$q}%");
                });
            })
            ->when($request->status && $request->status !== 'all', function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->orderBy('kode')
            ->get();

        $totalKandang = Kandang::count();

        return view('kandang.index', compact('kandangs', 'totalKandang'));
    }

    public function store(Request $request)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->kode))]);

        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:kandangs,kode',
            'nama' => 'required|string|max:100',
            'kapasitas' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string|max:200',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $validated['kapasitas'] = $validated['kapasitas'] ?? 0;

        Kandang::create($validated);

        return redirect()->route('kandang.index')
            ->with('success', 'Kandang baru berhasil ditambahkan.');
    }

    public function update(Request $request, Kandang $kandang)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->kode))]);

        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:kandangs,kode,' . $kandang->id,
            'nama' => 'required|string|max:100',
            'kapasitas' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string|max:200',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $validated['kapasitas'] = $validated['kapasitas'] ?? 0;

        $kandang->update($validated);

        return redirect()->route('kandang.index')
            ->with('success', 'Data kandang berhasil diperbarui.');
    }

    public function destroy(Kandang $kandang)
    {
        $kandang->delete();

        return redirect()->route('kandang.index')
            ->with('success', 'Kandang berhasil dihapus.');
    }
}