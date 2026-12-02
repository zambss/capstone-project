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
        if ($request->filled('from') && $request->filled('to') && $request->from > $request->to) {
            return redirect()->route('telur.index')
                ->with('error', 'Rentang tanggal tidak valid: tanggal awal melebihi tanggal akhir.');
        }

        $kandangs = Kandang::orderBy('kode')->get();

        $telurs = ProduksiTelur::with(['kandang', 'user'])
            ->when($request->filled('kandang_id') && $request->kandang_id !== 'all', function ($query) use ($request) {
                $query->where('kandang_id', $request->kandang_id);
            })
            ->when($request->filled('from'), function ($query) use ($request) {
                $query->whereDate('tanggal', '>=', $request->from);
            })
            ->when($request->filled('to'), function ($query) use ($request) {
                $query->whereDate('tanggal', '<=', $request->to);
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('keterangan', 'like', "%{$q}%")
                        ->orWhereHas('kandang', function ($k) use ($q) {
                            $k->where('nama', 'like', "%{$q}%")
                              ->orWhere('kode', 'like', "%{$q}%");
                        });
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->get();

        $totalButir = (int) $telurs->sum('jumlah_butir');
        $totalBerat = (float) $telurs->sum('berat_kg');
        $totalRusak = (int) $telurs->sum('telur_rusak');

        return view('telur.index', compact('telurs', 'kandangs', 'totalButir', 'totalBerat', 'totalRusak'));
    }

    public function store(Request $request)
    {
        $validated = $request->validateWithBag('createTelur', [
            'tanggal'      => 'required|date',
            'kandang_id'   => 'required|exists:kandangs,id',
            'jumlah_butir' => 'required|integer|min:1|max:1000000',
            'berat_kg'     => 'required|numeric|min:0.01|max:100000',
            'telur_rusak'  => 'nullable|integer|min:0|lte:jumlah_butir',
            'keterangan'   => 'nullable|string|max:200',
        ], [
            'tanggal.required'      => 'Tanggal panen wajib diisi.',
            'kandang_id.required'   => 'Pilih kandang terlebih dahulu.',
            'kandang_id.exists'     => 'Kandang tidak valid.',
            'jumlah_butir.required' => 'Jumlah butir wajib diisi.',
            'jumlah_butir.integer'  => 'Jumlah butir harus berupa bilangan bulat.',
            'jumlah_butir.min'      => 'Jumlah butir minimal 1 butir.',
            'berat_kg.required'     => 'Berat telur wajib diisi.',
            'berat_kg.numeric'      => 'Berat telur harus berupa angka.',
            'berat_kg.min'          => 'Berat telur harus lebih dari 0 kg.',
            'berat_kg.max'          => 'Berat telur tidak wajar (maks 100.000 kg).',
            'telur_rusak.integer'   => 'Jumlah telur rusak harus berupa bilangan bulat.',
            'telur_rusak.min'       => 'Jumlah telur rusak minimal 0.',
            'telur_rusak.lte'       => 'Telur rusak tidak boleh melebihi jumlah butir.',
            'keterangan.max'        => 'Catatan maksimal 200 karakter.',
        ]);

        $operatorId = auth()->id()
            ?? User::where('role', 'Owner')->value('id')
            ?? User::value('id');

        ProduksiTelur::create([
            'tanggal'      => $validated['tanggal'],
            'kandang_id'   => $validated['kandang_id'],
            'user_id'      => $operatorId,
            'jumlah_butir' => (int) $validated['jumlah_butir'],
            'berat_kg'     => round((float) $validated['berat_kg'], 2),
            'telur_rusak'  => (int) ($validated['telur_rusak'] ?? 0),
            'keterangan'   => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('telur.index')
            ->with('success', 'Produksi telur berhasil dicatat.');
    }

    public function update(Request $request, ProduksiTelur $telur)
    {
        $validated = $request->validateWithBag('editTelur', [
            'tanggal'      => 'required|date',
            'kandang_id'   => 'required|exists:kandangs,id',
            'jumlah_butir' => 'required|integer|min:1|max:1000000',
            'berat_kg'     => 'required|numeric|min:0.01|max:100000',
            'telur_rusak'  => 'nullable|integer|min:0|lte:jumlah_butir',
            'keterangan'   => 'nullable|string|max:200',
        ], [
            'tanggal.required'      => 'Tanggal panen wajib diisi.',
            'kandang_id.required'   => 'Pilih kandang terlebih dahulu.',
            'kandang_id.exists'     => 'Kandang tidak valid.',
            'jumlah_butir.required' => 'Jumlah butir wajib diisi.',
            'jumlah_butir.integer'  => 'Jumlah butir harus berupa bilangan bulat.',
            'jumlah_butir.min'      => 'Jumlah butir minimal 1 butir.',
            'berat_kg.required'     => 'Berat telur wajib diisi.',
            'berat_kg.numeric'      => 'Berat telur harus berupa angka.',
            'berat_kg.min'          => 'Berat telur harus lebih dari 0 kg.',
            'berat_kg.max'          => 'Berat telur tidak wajar (maks 100.000 kg).',
            'telur_rusak.integer'   => 'Jumlah telur rusak harus berupa bilangan bulat.',
            'telur_rusak.min'       => 'Jumlah telur rusak minimal 0.',
            'telur_rusak.lte'       => 'Telur rusak tidak boleh melebihi jumlah butir.',
            'keterangan.max'        => 'Catatan maksimal 200 karakter.',
        ]);

        $telur->update([
            'tanggal'      => $validated['tanggal'],
            'kandang_id'   => $validated['kandang_id'],
            'jumlah_butir' => (int) $validated['jumlah_butir'],
            'berat_kg'     => round((float) $validated['berat_kg'], 2),
            'telur_rusak'  => (int) ($validated['telur_rusak'] ?? 0),
            'keterangan'   => $validated['keterangan'] ?? null,
        ]);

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