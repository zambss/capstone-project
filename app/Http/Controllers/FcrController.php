<?php

namespace App\Http\Controllers;

use App\Models\Kandang;
use App\Models\PenggunaanPakan;
use App\Models\ProduksiTelur;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FcrController extends Controller
{
    public function index(Request $request)
    {
        $kandangId = $request->get('kandang_id', 'all');
        $from      = $request->get('from', now()->subDays(29)->toDateString());
        $to        = $request->get('to', now()->toDateString());
        $kandangs  = Kandang::orderBy('kode')->get();

        // Standar acuan FCR ayam petelur (ideal: 2,00 - 2,20)
        $targetFcr    = 2.10;
        $invalidRange = $from > $to;

        $totalPakan   = 0.0;
        $totalButir   = 0;
        $totalBerat   = 0.0;
        $countPakan   = 0;
        $countTelur   = 0;
        $nilaiFcr     = null;
        $selisihTarget = null;
        $dailyRows    = collect();
        $kandangStats = collect();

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

            if ($totalBerat > 0) {
                $nilaiFcr      = round($totalPakan / $totalBerat, 2);
                $selisihTarget = round($nilaiFcr - $targetFcr, 2);
            }

            // 1. Rincian FCR Harian (diurutkan dari tanggal terbaru)
            $dates = $feeds->pluck('tanggal')->map(fn ($d) => Carbon::parse($d)->toDateString())
                ->merge($eggs->pluck('tanggal')->map(fn ($d) => Carbon::parse($d)->toDateString()))
                ->unique()
                ->sortDesc()
                ->values();

            $dailyRows = $dates->map(function ($tgl) use ($feeds, $eggs) {
                $pakan = (float) $feeds->filter(fn ($f) => Carbon::parse($f->tanggal)->toDateString() === $tgl)->sum('jumlah_kg');
                $butir = (int) $eggs->filter(fn ($e) => Carbon::parse($e->tanggal)->toDateString() === $tgl)->sum('jumlah_butir');
                $berat = (float) $eggs->filter(fn ($e) => Carbon::parse($e->tanggal)->toDateString() === $tgl)->sum('berat_kg');
                $fcr   = $berat > 0 ? round($pakan / $berat, 2) : null;
                $meta  = $this->classifyFcr($fcr);

                return [
                    'tanggal'      => $tgl,
                    'tanggal_fmt'  => Carbon::parse($tgl)->locale('id')->translatedFormat('d M Y'),
                    'hari_fmt'     => Carbon::parse($tgl)->locale('id')->translatedFormat('l'),
                    'pakan'        => $pakan,
                    'butir'        => $butir,
                    'berat'        => $berat,
                    'fcr'          => $fcr,
                    'status_label' => $meta['label'],
                    'status_code'  => $meta['code'],
                    'chip_class'   => $meta['chip'],
                ];
            });

            // 2. Ringkasan Perbandingan FCR per Kandang
            $kandangStats = $kandangs->map(function ($k) use ($feeds, $eggs) {
                $pakan = (float) $feeds->where('kandang_id', $k->id)->sum('jumlah_kg');
                $butir = (int) $eggs->where('kandang_id', $k->id)->sum('jumlah_butir');
                $berat = (float) $eggs->where('kandang_id', $k->id)->sum('berat_kg');
                $fcr   = $berat > 0 ? round($pakan / $berat, 2) : null;
                $meta  = $this->classifyFcr($fcr);

                return [
                    'id'           => $k->id,
                    'kode'         => $k->kode,
                    'nama'         => $k->nama,
                    'status'       => $k->status,
                    'pakan'        => $pakan,
                    'butir'        => $butir,
                    'berat'        => $berat,
                    'fcr'          => $fcr,
                    'status_label' => $meta['label'],
                    'chip_class'   => $meta['chip'],
                ];
            });
        }

        $fcrStatus = $this->classifyFcr($nilaiFcr);
        $jumlahHariAktif = max(1, $dailyRows->count());
        $rataPakanHarian = $totalPakan > 0 ? round($totalPakan / $jumlahHariAktif, 1) : 0;
        $rataGramButir   = $totalButir > 0 ? round(($totalBerat * 1000) / $totalButir, 1) : 0;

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
            'targetFcr',
            'totalPakan',
            'totalButir',
            'totalBerat',
            'countPakan',
            'countTelur',
            'nilaiFcr',
            'selisihTarget',
            'fcrStatus',
            'rataPakanHarian',
            'rataGramButir',
            'dailyRows',
            'kandangStats'
        ));
    }

    private function classifyFcr(?float $fcr): array
    {
        if ($fcr === null || $fcr <= 0) {
            return [
                'code'  => 'empty',
                'label' => 'Belum Ada Data',
                'desc'  => 'Menunggu catatan pakan & berat telur',
                'chip'  => 'chip-gray',
            ];
        }

        if ($fcr < 2.00) {
            return [
                'code'  => 'efisien',
                'label' => 'Sangat Efisien',
                'desc'  => 'Konversi pakan ke telur sangat hemat',
                'chip'  => 'chip-green',
            ];
        }

        if ($fcr <= 2.20) {
            return [
                'code'  => 'ideal',
                'label' => 'Ideal / Normal',
                'desc'  => 'Sesuai standar performa ayam petelur',
                'chip'  => 'chip-green',
            ];
        }

        if ($fcr <= 2.40) {
            return [
                'code'  => 'waspada',
                'label' => 'Perlu Evaluasi',
                'desc'  => 'Konsumsi pakan mulai tinggi dibanding hasil telur',
                'chip'  => 'chip-amber',
            ];
        }

        return [
            'code'  => 'boros',
            'label' => 'Boros Pakan',
            'desc'  => 'Rasio pakan tinggi, cek kesehatan & takaran pakan',
            'chip'  => 'chip-red',
        ];
    }
}