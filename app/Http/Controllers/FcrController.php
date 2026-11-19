<?php

namespace App\Http\Controllers;

use App\Models\Kandang;
use App\Models\PenggunaanPakan;
use App\Models\ProduksiTelur;
use Illuminate\Http\Request;

class FcrController extends Controller
{
    public function index(Request $request)
    {
        $kandangId = $request->get('kandang_id', 'all');
        $from      = $request->get('from', now()->subDays(29)->toDateString());
        $to        = $request->get('to', now()->toDateString());
        $kandangs  = Kandang::orderBy('kode')->get();

        $invalidRange = $from > $to;
        $totalPakan   = 0.0;
        $totalButir   = 0;
        $totalBerat   = 0.0;
        $countPakan   = 0;
        $countTelur   = 0;
        $nilaiFcr     = null;
        $dailyRows    = collect();

        if (!$invalidRange) {
            $feedQuery = PenggunaanPakan::whereBetween('tanggal', [$from, $to]);
            $eggQuery  = ProduksiTelur::whereBetween('tanggal', [$from, $to]);

            if ($kandangId !== 'all') {
                $feedQuery->where('kandang_id', $kandangId);
                $eggQuery->where('kandang_id', $kandangId);
            }

            $feeds = $feedQuery->get();
            $eggs  = $eggQuery->get();

            $totalPakan = (float) $feeds->sum('jumlah_kg');
            $totalButir = (int) $eggs->sum('jumlah_butir');
            $totalBerat = (float) $eggs->sum('berat_kg');
            $countPakan = $feeds->count();
            $countTelur = $eggs->count();
            $nilaiFcr   = $totalBerat > 0 ? round($totalPakan / $totalBerat, 2) : null;

            // Pengelompokan harian (dailyBreakdown)
            $dates = $feeds->pluck('tanggal')->map->toDateString()
                ->merge($eggs->pluck('tanggal')->map->toDateString())
                ->unique()
                ->sortDesc()
                ->values();

            $dailyRows = $dates->map(function ($tgl) use ($feeds, $eggs) {
                $pakan = (float) $feeds->filter(fn ($f) => $f->tanggal->toDateString() === $tgl)->sum('jumlah_kg');
                $butir = (int) $eggs->filter(fn ($e) => $e->tanggal->toDateString() === $tgl)->sum('jumlah_butir');
                $berat = (float) $eggs->filter(fn ($e) => $e->tanggal->toDateString() === $tgl)->sum('berat_kg');

                return [
                    'tanggal' => $tgl,
                    'pakan'   => $pakan,
                    'butir'   => $butir,
                    'berat'   => $berat,
                    'fcr'     => $berat > 0 ? round($pakan / $berat, 2) : null,
                ];
            });
        }

        $selectedKandang = $kandangId === 'all'
            ? 'Semua Kandang'
            : ($kandangs->firstWhere('id', $kandangId)?->nama ?? 'Semua Kandang');

        return view('fcr.index', compact(
            'kandangs',
            'kandangId',
            'selectedKandang',
            'from',
            'to',
            'invalidRange',
            'totalPakan',
            'totalButir',
            'totalBerat',
            'countPakan',
            'countTelur',
            'nilaiFcr',
            'dailyRows'
        ));
    }
}