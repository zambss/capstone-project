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
        $period = $request->get('period', 'today');
        $eggMode = $request->get('egg_mode', 'harian');
        $today = now()->toDateString();

        // 1. Validasi & tentukan rentang tanggal aktif
        if ($period === 'custom') {
            $from = $request->get('from', now()->subDays(6)->toDateString());
            $to = $request->get('to', $today);

            if ($from > $to) {
                if ($request->wantsJson()) {
                    return response()->json(['message' => 'Tanggal awal tidak boleh melebihi tanggal akhir.'], 422);
                }

                return redirect()->route('dashboard')
                    ->with('error', 'Rentang tanggal tidak valid: tanggal awal melebihi tanggal akhir.');
            }
        } else {
            [$from, $to] = match ($period) {
                '7d' => [now()->subDays(6)->toDateString(), $today],
                'month' => [now()->startOfMonth()->toDateString(), $today],
                default => [$today, $today], // 'today'
            };
        }

        $periodLabel = match ($period) {
            '7d' => '7 hari terakhir',
            'month' => 'Bulan ini',
            'custom' => Carbon::parse($from)->locale('id')->translatedFormat('d M Y') . ' – ' . Carbon::parse($to)->locale('id')->translatedFormat('d M Y'),
            default => 'Hari ini',
        };

        // 2. Hitung 4 metrik KPI real-time dari database
        $totalPakan = (float) PenggunaanPakan::whereBetween('tanggal', [$from, $to])->sum('jumlah_kg');
        $totalButir = (int) ProduksiTelur::whereBetween('tanggal', [$from, $to])->sum('jumlah_butir');
        $totalBerat = (float) ProduksiTelur::whereBetween('tanggal', [$from, $to])->sum('berat_kg');
        $nilaiFcr = $totalBerat > 0 ? round($totalPakan / $totalBerat, 2) : null;

        // 3. Hitung periode pembanding sebelumnya untuk badge persentase (delta)
        $spanDays = max(1, Carbon::parse($from)->diffInDays(Carbon::parse($to)) + 1);
        $prevTo = Carbon::parse($from)->subDay()->toDateString();
        $prevFrom = Carbon::parse($prevTo)->subDays($spanDays - 1)->toDateString();

        $prevPakan = (float) PenggunaanPakan::whereBetween('tanggal', [$prevFrom, $prevTo])->sum('jumlah_kg');
        $prevButir = (int) ProduksiTelur::whereBetween('tanggal', [$prevFrom, $prevTo])->sum('jumlah_butir');
        $prevBerat = (float) ProduksiTelur::whereBetween('tanggal', [$prevFrom, $prevTo])->sum('berat_kg');

        $diffPakan = $prevPakan > 0 ? round((($totalPakan - $prevPakan) / $prevPakan) * 100, 1) : null;
        $diffButir = $prevButir > 0 ? round((($totalButir - $prevButir) / $prevButir) * 100, 1) : null;
        $diffBerat = $prevBerat > 0 ? round((($totalBerat - $prevBerat) / $prevBerat) * 100, 1) : null;

        // 4. Data grafik Produksi Telur (Harian / Mingguan / Bulanan)
        $eggChart = $this->buildEggChartBuckets($eggMode);

        // 5. Ringkasan Data Kandang & produksi hari ini per kandang
        $kandangs = Kandang::query()
            ->withSum([
                'produksiTelurs as butir_hari_ini' => function ($q) use ($today) {
                    $q->whereDate('tanggal', $today);
                }
            ], 'jumlah_butir')
            ->withSum([
                'produksiTelurs as berat_hari_ini' => function ($q) use ($today) {
                    $q->whereDate('tanggal', $today);
                }
            ], 'berat_kg')
            ->orderBy('kode')
            ->get();

        // 6. Jika request berasal dari auto-sync JS (Accept: application/json), kirim data JSON terbaru
        if ($request->wantsJson()) {
            return response()->json([
                'period' => $period,
                'periodLabel' => $periodLabel,
                'from' => $from,
                'to' => $to,
                'eggMode' => $eggMode,
                'kpi' => [
                    'pakan_fmt' => number_format($totalPakan, 1, ',', '.'),
                    'butir_fmt' => number_format($totalButir, 0, ',', '.'),
                    'berat_fmt' => number_format($totalBerat, 1, ',', '.'),
                    'fcr_fmt' => $nilaiFcr !== null ? number_format($nilaiFcr, 2, ',', '.') : '—',
                    'diff_pakan' => $diffPakan,
                    'diff_butir' => $diffButir,
                    'diff_berat' => $diffBerat,
                ],
                'eggChart' => $eggChart,
                'kandangs' => $kandangs->map(fn($k) => [
                    'kode' => $k->kode,
                    'nama' => $k->nama,
                    'status' => $k->status,
                    'butir_hari_ini' => (int) ($k->butir_hari_ini ?? 0),
                    'berat_hari_ini' => (float) ($k->berat_hari_ini ?? 0),
                ])->values(),
            ]);
        }

        // Sapaan waktu dinamis
        $hour = now('Asia/Jakarta')->hour;
        $greeting = match (true) {
            $hour >= 4 && $hour < 11 => 'Selamat Pagi',
            $hour >= 11 && $hour < 15 => 'Selamat Siang',
            $hour >= 15 && $hour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };

        return view('dashboard.index', compact(
            'greeting',
            'period',
            'periodLabel',
            'from',
            'to',
            'eggMode',
            'totalPakan',
            'totalButir',
            'totalBerat',
            'nilaiFcr',
            'diffPakan',
            'diffButir',
            'diffBerat',
            'eggChart',
            'kandangs'
        ));
    }

    private function buildEggChartBuckets(string $mode): array
    {
        $buckets = [];

        if ($mode === 'mingguan') {
            $monday = now()->startOfWeek(Carbon::MONDAY);
            for ($i = 9; $i >= 0; $i--) {
                $start = $monday->copy()->subWeeks($i);
                $end = $start->copy()->endOfWeek(Carbon::SUNDAY);
                $val = (int) ProduksiTelur::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
                    ->sum('jumlah_butir');

                $buckets[] = [
                    'label' => $start->locale('id')->translatedFormat('d M'),
                    'value' => $val,
                ];
            }
        } elseif ($mode === 'bulanan') {
            for ($i = 11; $i >= 0; $i--) {
                $month = now()->startOfMonth()->subMonths($i);
                $val = (int) ProduksiTelur::whereYear('tanggal', $month->year)
                    ->whereMonth('tanggal', $month->month)
                    ->sum('jumlah_butir');

                $buckets[] = [
                    'label' => $month->locale('id')->translatedFormat('M y'),
                    'value' => $val,
                ];
            }
        } else {
            // Default: 'harian' (14 hari terakhir)
            for ($i = 13; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $val = (int) ProduksiTelur::whereDate('tanggal', $date->toDateString())
                    ->sum('jumlah_butir');

                $buckets[] = [
                    'label' => $date->locale('id')->translatedFormat('d M'),
                    'value' => $val,
                ];
            }
        }

        return $buckets;
    }
}