<?php

namespace App\Http\Controllers;

use App\Models\Kandang;
use App\Models\ProduksiTelur;
use App\Models\User;
use Illuminate\Http\Request;

class ProduksiTelurController extends Controller
{
    public function index(Request $request)
    {
        if ($request->from && $request->to && $request->from > $request->to) {
            return redirect()->route('telur.index')
                ->with('error', 'Rentang tanggal tidak valid: tanggal awal melebihi tanggal akhir.');
        }

        $telurs = ProduksiTelur::with(['kandang', 'user'])
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('keterangan', 'like', "%{$q}%")
                        ->orWhereHas('kandang', fn ($k) => $k->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%"));
                });
            })
            ->when($request->kandang_id && $request->kandang_id !== 'all', function ($query) use ($request) {
                $query->where('kandang_id', $request->kandang_id);
            })
            ->when($request->from, fn ($query, $from) => $query->whereDate('tanggal', '>=', $from))
            ->when($request->to, fn ($query, $to) => $query->whereDate('tanggal', '<=', $to))
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->get();

        $totalButir = (int) $telurs->sum('jumlah_butir');
        $totalBerat = (float) $telurs->sum('berat_kg');
        $kandangs   = Kandang::orderBy('kode')->get();

        return view('telur.index', compact('telurs', 'totalButir', 'totalBerat', 'kandangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'      => 'required|date',
            'kandang_id'   => 'required|exists:kandangs,id',
            'jumlah_butir' => 'required|integer|min:1',
            'berat_kg'     => 'required|numeric|gt:0|max:100000',
            'telur_rusak'  => 'nullable|integer|min:0',
            'keterangan'   => 'nullable|string|max:200',
        ]);

        $validated['telur_rusak'] = $validated['telur_rusak'] ?? 0;
        $validated['user_id']     = auth()->id() ?? User::where('status', 'Aktif')->value('id');

        ProduksiTelur::create($validated);

        return redirect()->route('telur.index')
            ->with('success', 'Produksi telur berhasil dicatat.');
    }

    public function update(Request $request, ProduksiTelur $telur)
    {
        $validated = $request->validate([
            'tanggal'      => 'required|date',
            'kandang_id'   => 'required|exists:kandangs,id',
            'jumlah_butir' => 'required|integer|min:1',
            'berat_kg'     => 'required|numeric|gt:0|max:100000',
            'telur_rusak'  => 'nullable|integer|min:0',
            'keterangan'   => 'nullable|string|max:200',
        ]);

        $validated['telur_rusak'] = $validated['telur_rusak'] ?? 0;

        $telur->update($validated);

        return redirect()->route('telur.index')
            ->with('success', 'Catatan produksi telur berhasil diperbarui.');
    }

    public function destroy(ProduksiTelur $telur)
    {
        $telur->delete();

        return redirect()->route('telur.index')
            ->with('success', 'Catatan produksi telur berhasil dihapus.');
    }
}