<?php

namespace App\Http\Controllers;

use App\Models\Kandang;
use App\Models\PenggunaanPakan;
use App\Models\ProduksiTelur;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekapOperasionalController extends Controller
{
    /**
     * Menampilkan halaman utama Rekap Operasional.
     */
    public function index(Request $request): View
    {
        $kandangList = Kandang::orderBy('kode')->get();

        $defaultFrom = now()->startOfMonth()->toDateString();
        $defaultTo   = now()->toDateString();

        $filters = [
            'kandang_id' => $request->input('kandang_id', 'all'),
            'from'       => $request->input('from', $defaultFrom),
            'to'         => $request->input('to', $defaultTo),
        ];

        $rekap = $this->buildRekapData(
            $filters['from'],
            $filters['to'],
            $filters['kandang_id']
        );

        return view('rekap.index', [
            'kandangList' => $kandangList,
            'filters'     => $filters,
            'rekap'       => $rekap,
        ]);
    }

    /**
     * Endpoint JSON untuk pembaruan filter secara dinamis (AJAX).
     */
    public function data(Request $request): JsonResponse
    {
        $from      = $request->input('from', now()->startOfMonth()->toDateString());
        $to        = $request->input('to', now()->toDateString());
        $kandangId = $request->input('kandang_id', 'all');

        if ($from && $to && $from > $to) {
            return response()->json([
                'valid'   => false,
                'message' => 'Rentang tanggal tidak valid — tanggal awal melebihi tanggal akhir.',
            ], 422);
        }

        $rekap = $this->buildRekapData($from, $to, $kandangId);

        return response()->json([
            'valid' => true,
            'data'  => $rekap,
        ]);
    }

    /**
     * Menyusun ringkasan agregat dan rincian harian operasional.
     */
    private function buildRekapData(?string $from, ?string $to, string $kandangId): array
    {
        $validDateRange = !($from && $to && $from > $to);
        if (!$validDateRange) {
            return [
                'valid'        => false,
                'errorMessage' => 'Rentang tanggal tidak valid — tanggal awal melebihi tanggal akhir.',
            ];
        }

        $feedQuery = PenggunaanPakan::query();
        $eggQuery  = ProduksiTelur::query();

        if ($from) {
            $feedQuery->whereDate('tanggal', '>=', $from);
            $eggQuery->whereDate('tanggal', '>=', $from);
        }
        if ($to) {
            $feedQuery->whereDate('tanggal', '<=', $to);
            $eggQuery->whereDate('tanggal', '<=', $to);
        }
        if ($kandangId !== 'all' && $kandangId !== '') {
            $feedQuery->where('kandang_id', $kandangId);
            $eggQuery->where('kandang_id', $kandangId);
        }

        $feeds = $feedQuery->get();
        $eggs  = $eggQuery->get();

        $totalPakan = round((float) $feeds->sum('jumlah_kg'), 2);
        $totalButir = (int) $eggs->sum('jumlah_butir');
        $totalBerat = round((float) $eggs->sum('berat_kg'), 2);
        $fcr        = $totalBerat > 0 ? round($totalPakan / $totalBerat, 2) : null;

        // Agregasi per tanggal (dailyBreakdown)
        $dailyMap = [];

        foreach ($feeds as $f) {
            $tgl = Carbon::parse($f->tanggal)->toDateString();
            if (!isset($dailyMap[$tgl])) {
                $dailyMap[$tgl] = ['tanggal' => $tgl, 'pakan' => 0.0, 'butir' => 0, 'berat' => 0.0];
            }
            $dailyMap[$tgl]['pakan'] += (float) $f->jumlah_kg;
        }

        foreach ($eggs as $e) {
            $tgl = Carbon::parse($e->tanggal)->toDateString();
            if (!isset($dailyMap[$tgl])) {
                $dailyMap[$tgl] = ['tanggal' => $tgl, 'pakan' => 0.0, 'butir' => 0, 'berat' => 0.0];
            }
            $dailyMap[$tgl]['butir'] += (int) $e->jumlah_butir;
            $dailyMap[$tgl]['berat'] += (float) $e->berat_kg;
        }

        // Urutkan tanggal terbaru ke terlama
        krsort($dailyMap);

        Carbon::setLocale('id');
        $daily = array_map(function ($row) {
            $carbon = Carbon::parse($row['tanggal']);
            $pakan  = round($row['pakan'], 2);
            $berat  = round($row['berat'], 2);

            return [
                'tanggal'      => $row['tanggal'],
                'tanggalLabel' => $carbon->translatedFormat('j F Y'),
                'hariLabel'    => $carbon->translatedFormat('l'),
                'pakan'        => $pakan,
                'butir'        => $row['butir'],
                'berat'        => $berat,
                'fcr'          => $berat > 0 ? round($pakan / $berat, 2) : null,
            ];
        }, array_values($dailyMap));

        $kandangLabel = 'Semua kandang';
        if ($kandangId !== 'all' && $kandangId !== '') {
            $kandang      = Kandang::find($kandangId);
            $kandangLabel = $kandang ? $kandang->nama : '(kandang terhapus)';
        }

        return [
            'valid'        => true,
            'kandangLabel' => $kandangLabel,
            'fromLabel'    => $from ? Carbon::parse($from)->translatedFormat('j F Y') : '-',
            'toLabel'      => $to ? Carbon::parse($to)->translatedFormat('j F Y') : '-',
            'summary'      => [
                'totalPakan' => $totalPakan,
                'totalButir' => $totalButir,
                'totalBerat' => $totalBerat,
                'fcr'        => $fcr,
                'nFeed'      => $feeds->count(),
                'nEggs'      => $eggs->count(),
                'nDays'      => count($daily),
            ],
            'daily' => $daily,
        ];
    }
}