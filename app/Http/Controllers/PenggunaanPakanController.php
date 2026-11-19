<?php

namespace App\Http\Controllers;

use App\Models\Kandang;
use App\Models\PenggunaanPakan;
use App\Models\User;
use Illuminate\Http\Request;

class PenggunaanPakanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->from && $request->to && $request->from > $request->to) {
            return redirect()->route('pakan.index')
                ->with('error', 'Rentang tanggal tidak valid: tanggal awal melebihi tanggal akhir.');
        }

        $pakans = PenggunaanPakan::with(['kandang', 'user'])
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('keterangan', 'like', "%{$q}%")
                        ->orWhere('jenis_pakan', 'like', "%{$q}%")
                        ->orWhereHas('kandang', fn($k) => $k->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%"));
                });
            })
            ->when($request->kandang_id && $request->kandang_id !== 'all', function ($query) use ($request) {
                $query->where('kandang_id', $request->kandang_id);
            })
            ->when($request->from, fn($query, $from) => $query->whereDate('tanggal', '>=', $from))
            ->when($request->to, fn($query, $to) => $query->whereDate('tanggal', '<=', $to))
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->get();

        $totalPakan = (float) $pakans->sum('jumlah_kg');
        $kandangs = Kandang::orderBy('kode')->get();

        return view('pakan.index', compact('pakans', 'totalPakan', 'kandangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kandang_id' => 'required|exists:kandangs,id',
            'jenis_pakan' => 'nullable|string|max:100',
            'jumlah_kg' => 'required|numeric|gt:0|max:100000',
            'keterangan' => 'nullable|string|max:200',
        ]);

        $validated['jenis_pakan'] = $validated['jenis_pakan'] ?: 'Pakan Layer';
        $validated['user_id'] = auth()->id() ?? User::where('status', 'Aktif')->value('id');

        PenggunaanPakan::create($validated);

        return redirect()->route('pakan.index')
            ->with('success', 'Penggunaan pakan berhasil dicatat.');
    }

    public function update(Request $request, PenggunaanPakan $pakan)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kandang_id' => 'required|exists:kandangs,id',
            'jenis_pakan' => 'nullable|string|max:100',
            'jumlah_kg' => 'required|numeric|gt:0|max:100000',
            'keterangan' => 'nullable|string|max:200',
        ]);

        $validated['jenis_pakan'] = $validated['jenis_pakan'] ?: 'Pakan Layer';

        $pakan->update($validated);

        return redirect()->route('pakan.index')
            ->with('success', 'Catatan pakan berhasil diperbarui.');
    }

    public function destroy(PenggunaanPakan $pakan)
    {
        $pakan->delete();

        return redirect()->route('pakan.index')
            ->with('success', 'Catatan pakan berhasil dihapus.');
    }
}