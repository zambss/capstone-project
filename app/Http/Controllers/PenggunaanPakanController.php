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
        if ($request->filled('from') && $request->filled('to') && $request->from > $request->to) {
            return redirect()->route('pakan.index')
                ->with('error', 'Rentang tanggal tidak valid: tanggal awal melebihi tanggal akhir.');
        }

        $kandangs = Kandang::orderBy('kode')->get();

        $pakans = PenggunaanPakan::with(['kandang', 'user'])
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

        $totalKg = (float) $pakans->sum('jumlah_kg');

        return view('pakan.index', compact('pakans', 'kandangs', 'totalKg'));
    }

    public function store(Request $request)
    {
        $validated = $request->validateWithBag('createPakan', [
            'tanggal'    => 'required|date',
            'kandang_id' => 'required|exists:kandangs,id',
            'jumlah_kg'  => 'required|numeric|min:0.01|max:100000',
            'keterangan' => 'nullable|string|max:200',
        ], [
            'tanggal.required'    => 'Tanggal wajib diisi.',
            'kandang_id.required' => 'Pilih kandang terlebih dahulu.',
            'kandang_id.exists'   => 'Kandang tidak valid.',
            'jumlah_kg.required'  => 'Jumlah pakan wajib diisi.',
            'jumlah_kg.numeric'   => 'Jumlah pakan harus berupa angka.',
            'jumlah_kg.min'       => 'Jumlah pakan harus lebih dari 0.',
            'jumlah_kg.max'       => 'Jumlah pakan tidak wajar (maks 100.000 kg).',
            'keterangan.max'      => 'Catatan maksimal 200 karakter.',
        ]);

        $operatorId = auth()->id()
            ?? User::where('role', 'Owner')->value('id')
            ?? User::value('id');

        PenggunaanPakan::create([
            'tanggal'     => $validated['tanggal'],
            'kandang_id'  => $validated['kandang_id'],
            'user_id'     => $operatorId,
            'jenis_pakan' => '-',
            'jumlah_kg'   => round((float) $validated['jumlah_kg'], 2),
            'keterangan'  => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('pakan.index')
            ->with('success', 'Penggunaan pakan berhasil dicatat.');
    }

    public function update(Request $request, PenggunaanPakan $pakan)
    {
        $validated = $request->validateWithBag('editPakan', [
            'tanggal'    => 'required|date',
            'kandang_id' => 'required|exists:kandangs,id',
            'jumlah_kg'  => 'required|numeric|min:0.01|max:100000',
            'keterangan' => 'nullable|string|max:200',
        ], [
            'tanggal.required'    => 'Tanggal wajib diisi.',
            'kandang_id.required' => 'Pilih kandang terlebih dahulu.',
            'kandang_id.exists'   => 'Kandang tidak valid.',
            'jumlah_kg.required'  => 'Jumlah pakan wajib diisi.',
            'jumlah_kg.numeric'   => 'Jumlah pakan harus berupa angka.',
            'jumlah_kg.min'       => 'Jumlah pakan harus lebih dari 0.',
            'jumlah_kg.max'       => 'Jumlah pakan tidak wajar (maks 100.000 kg).',
            'keterangan.max'      => 'Catatan maksimal 200 karakter.',
        ]);

        $pakan->update([
            'tanggal'    => $validated['tanggal'],
            'kandang_id' => $validated['kandang_id'],
            'jumlah_kg'  => round((float) $validated['jumlah_kg'], 2),
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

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