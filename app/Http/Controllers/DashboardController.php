<?php

namespace App\Http\Controllers;

use App\Models\Kandang;
use App\Models\PenggunaanPakan;
use App\Models\ProduksiTelur;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period   = $request->get('period', '7d');
        $eggMode  = $request->get('egg_mode', 'harian');
        $feedMode = $request->get('feed_mode', 'harian');
        $today    = now()->toDateString();

        // 1. Tentukan rentang tanggal aktif
        [$from, $to] = match ($period) {
            'today'  => [$today, $today],
            'month'  => [now()->startOfMonth()->toDateString(), $today],
            'custom' => [
                $request->get('from', now()->subDays(6)->toDateString()),
                $request->get('to', $today),
            ],
            default  => [now()->subDays(6)->toDateString(), $today], // '7d'
        };

        $periodLabel = match ($period) {
            'today'  => 'Hari ini',
            '7d'     => '7 hari terakhir',
            'month'  => 'Bulan ini',
            'custom' => Carbon::parse($from)->translatedFormat('d M Y') . ' – ' . Carbon::parse($to)->translatedFormat('d M Y'),
            default  => '7 hari terakhir',
        };

        // 2. Hitung metrik periode aktif
        $totalPakan = (float) PenggunaanPakan::whereBetween('tanggal', [$from, $to])->sum('jumlah_kg');
        $totalButir = (int) ProduksiTelur::whereBetween('tanggal', [$from, $to])->sum('jumlah_butir');
        $totalBerat = (float) ProduksiTelur::whereBetween('tanggal', [$from, $to])->sum('berat_kg');
        $nilaiFcr   = $totalBerat > 0 ? round($totalPakan / $totalBerat, 2) : null;

        // 3. Hitung metrik periode pembanding (prevRange) untuk badge delta %
        $spanDays = max(1, Carbon::parse($from)->diffInDays(Carbon::parse($to)) + 1);
        $prevTo   = Carbon::parse($from)->subDay()->toDateString();
        $prevFrom = Carbon::parse($prevTo)->subDays($spanDays - 1)->toDateString();

        $prevPakan = (float) PenggunaanPakan::whereBetween('tanggal', [$prevFrom, $prevTo])->sum('jumlah_kg');
        $prevButir = (int) ProduksiTelur::whereBetween('tanggal', [$prevFrom, $prevTo])->sum('jumlah_butir');
        $prevBerat = (float) ProduksiTelur::whereBetween('tanggal', [$prevFrom, $prevTo])->sum('berat_kg');

        $diffPakan = $prevPakan > 0 ? round((($totalPakan - $prevPakan) / $prevPakan) * 100, 1) : null;
        $diffButir = $prevButir > 0 ? round((($totalButir - $prevButir) / $prevButir) * 100, 1) : null;
        $diffBerat = $prevBerat > 0 ? round((($totalBerat - $prevBerat) / $prevBerat) * 100, 1) : null;

        // 4. Data grafik Produksi Telur & Penggunaan Pakan
        $eggChart  = $this->buildChartBuckets('egg', $eggMode);
        $feedChart = $this->buildChartBuckets('feed', $feedMode);

        // 5. Ringkasan produksi hari ini per kandang
        $kandangs = Kandang::withSum(['produksiTelurs as butir_hari_ini' => function ($q) use ($today) {
                $q->whereDate('tanggal', $today);
            }], 'jumlah_butir')
            ->withSum(['produksiTelurs as berat_hari_ini' => function ($q) use ($today) {
                $q->whereDate('tanggal', $today);
            }], 'berat_kg')
            ->orderBy('kode')
            ->get();

        // 6. Gabungan 5 aktivitas terbaru dari pencatatan pakan & telur
        $recentEggs = ProduksiTelur::with(['kandang', 'user'])->latest()->take(5)->get()->map(fn ($r) => [
            'type' => 'egg',
            'user' => $r->user->name ?? 'Operator',
            'msg'  => 'mencatat produksi ' . number_format($r->jumlah_butir, 0, ',', '.') . ' butir di ' . ($r->kandang->nama ?? 'Kandang'),
            'time' => $r->created_at,
        ]);

        $recentFeeds = PenggunaanPakan::with(['kandang', 'user'])->latest()->take(5)->get()->map(fn ($r) => [
            'type' => 'feed',
            'user' => $r->user->name ?? 'Operator',
            'msg'  => 'mencatat penggunaan pakan ' . number_format($r->jumlah_kg, 1, ',', '.') . ' kg di ' . ($r->kandang->nama ?? 'Kandang'),
            'time' => $r->created_at,
        ]);

        $activities = $recentEggs->concat($recentFeeds)->sortByDesc('time')->take(5)->values();

        return view('dashboard.index', compact(
            'period',
            'periodLabel',
            'from',
            'to',
            'eggMode',
            'feedMode',
            'totalPakan',
            'totalButir',
            'totalBerat',
            'nilaiFcr',
            'diffPakan',
            'diffButir',
            'diffBerat',
            'eggChart',
            'feedChart',
            'kandangs',
            'activities'
        ));
    }

    private function buildChartBuckets(string $type, string $mode): array
    {
        $buckets = [];

        if ($mode === 'harian') {
            for ($i = 13; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $key  = $date->toDateString();
                $val  = $type === 'egg'
                    ? (int) ProduksiTelur::whereDate('tanggal', $key)->sum('jumlah_butir')
                    : (float) PenggunaanPakan::whereDate('tanggal', $key)->sum('jumlah_kg');

                $buckets[] = [
                    'label' => $date->translatedFormat('d M'),
                    'value' => $val,
                ];
            }
        } elseif ($mode === 'mingguan') {
            $monday = now()->startOfWeek(Carbon::MONDAY);
            for ($i = 9; $i >= 0; $i--) {
                $start = $monday->copy()->subWeeks($i);
                $end   = $start->copy()->endOfWeek(Carbon::SUNDAY);
                $val   = $type === 'egg'
                    ? (int) ProduksiTelur::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])->sum('jumlah_butir')
                    : (float) PenggunaanPakan::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])->sum('jumlah_kg');

                $buckets[] = [
                    'label' => $start->translatedFormat('d M'),
                    'value' => $val,
                ];
            }
        } else {
            for ($i = 11; $i >= 0; $i--) {
                $month = now()->startOfMonth()->subMonths($i);
                $val   = $type === 'egg'
                    ? (int) ProduksiTelur::whereYear('tanggal', $month->year)->whereMonth('tanggal', $month->month)->sum('jumlah_butir')
                    : (float) PenggunaanPakan::whereYear('tanggal', $month->year)->whereMonth('tanggal', $month->month)->sum('jumlah_kg');

                $buckets[] = [
                    'label' => $month->translatedFormat('M y'),
                    'value' => $val,
                ];
            }
        }

        return $buckets;
    }
}