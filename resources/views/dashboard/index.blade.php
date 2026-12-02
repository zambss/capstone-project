@extends('layouts.app')

@section('title', 'Dashboard — ARKA FARM')
@section('page_title', 'Dashboard')

@section('content')
@php
$userName = auth()->user()->name;
$fmtInt = fn ($v) => number_format((int) $v, 0, ',', '.');
$fmtDec1 = fn ($v) => number_format((float) $v, 1, ',', '.');
$fmtDec2 = fn ($v) => number_format((float) $v, 2, ',', '.');

// Kalkulasi koordinat SVG grafik produksi telur
$maxVal = max(collect($eggChart)->max('value') ?? 0, 0);
$scaleMax = $maxVal > 0 ? $maxVal * 1.12 : 100;
$peakIdx = -1;
$peakVal = 0;
foreach ($eggChart as $idx => $b) {
if (($b['value'] ?? 0) > $peakVal) {
$peakVal = $b['value'];
$peakIdx = $idx;
}
}

$plotLeft = 56;
$plotRight = 624;
$plotWidth = $plotRight - $plotLeft;
$baseY = 216;
$topY = 42;
$plotHeight = $baseY - $topY;
$bucketCnt = max(count($eggChart), 1);
$slotW = $plotWidth / $bucketCnt;
$barW = min(28, max(12, (int) round($slotW * 0.68)));
$labelStep = $bucketCnt > 12 ? 2 : 1;
@endphp

{{-- Header Sapaan & Filter Periode --}}
<div class="page-head">
    <div>
        <div class="page-title">{{ $greeting }}, {{ $userName }}.</div>
        <div class="page-desc">Berikut ringkasan aktivitas operasional ARKA Farm.</div>
    </div>

    <div class="period-chips" id="periodChips">
        <button type="button" class="p-chip {{ $period === 'today' ? 'active' : '' }}"
            onclick="selectPeriod('today')">Hari ini</button>

        <button type="button" class="p-chip {{ $period === '7d' ? 'active' : '' }}" onclick="selectPeriod('7d')">7 hari
            terakhir</button>

        <button type="button" class="p-chip {{ $period === 'month' ? 'active' : '' }}"
            onclick="selectPeriod('month')">Bulan ini</button>

        <button type="button" class="p-chip {{ $period === 'custom' ? 'active' : '' }}"
            onclick="selectPeriod('custom')">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                <line x1="16" x2="16" y1="2" y2="6" />
                <line x1="8" x2="8" y1="2" y2="6" />
                <line x1="3" x2="21" y1="10" y2="10" />
            </svg>
            <span>{{ $period === 'custom' ? $periodLabel : 'Pilih periode' }}</span>
        </button>
    </div>
</div>

{{-- 4 Kartu KPI Utama (Real-Time) --}}
<div class="stat-grid">
    {{-- KPI 1: Total Penggunaan Pakan --}}
    <div class="card stat-card">
        <div class="stat-top">
            <span class="stat-label">Total Penggunaan Pakan</span>
            <span class="stat-icon lime">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 22 16 8" />
                    <path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                    <path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                    <path d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                    <path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z" />
                </svg>
            </span>
        </div>
        <div class="stat-value" id="kpiPakanVal">{{ $fmtDec1($totalPakan) }}<span class="unit">kg</span></div>
        <div class="stat-foot">
            <span class="stat-period" id="kpiPakanPeriod">{{ $periodLabel }}</span>
            <span class="delta" id="kpiPakanDelta" style="{{ $diffPakan === null ? 'display:none' : '' }}">
                @if($diffPakan !== null)
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @if($diffPakan >= 0)
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                    <polyline points="16 7 22 7 22 13" />
                    @else
                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                    <polyline points="16 17 22 17 22 11" />
                    @endif
                </svg>
                {{ $fmtDec1(abs($diffPakan)) }}%
                @endif
            </span>
        </div>
    </div>

    {{-- KPI 2: Total Produksi Telur --}}
    <div class="card stat-card">
        <div class="stat-top">
            <span class="stat-label">Total Produksi Telur</span>
            <span class="stat-icon dark">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2C8 2 4 8.5 4 13.5a8 8 0 0 0 16 0C20 8.5 16 2 12 2Z" />
                </svg>
            </span>
        </div>
        <div class="stat-value" id="kpiButirVal">{{ $fmtInt($totalButir) }}<span class="unit">butir</span></div>
        <div class="stat-foot">
            <span class="stat-period" id="kpiButirPeriod">{{ $periodLabel }}</span>
            <span class="delta" id="kpiButirDelta" style="{{ $diffButir === null ? 'display:none' : '' }}">
                @if($diffButir !== null)
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @if($diffButir >= 0)
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                    <polyline points="16 7 22 7 22 13" />
                    @else
                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                    <polyline points="16 17 22 17 22 11" />
                    @endif
                </svg>
                {{ $fmtDec1(abs($diffButir)) }}%
                @endif
            </span>
        </div>
    </div>

    {{-- KPI 3: Total Berat Telur --}}
    <div class="card stat-card">
        <div class="stat-top">
            <span class="stat-label">Total Berat Telur</span>
            <span class="stat-icon green">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path
                        d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                    <path d="m3.3 7 8.7 5 8.7-5" />
                    <path d="M12 22V12" />
                </svg>
            </span>
        </div>
        <div class="stat-value" id="kpiBeratVal">{{ $fmtDec1($totalBerat) }}<span class="unit">kg</span></div>
        <div class="stat-foot">
            <span class="stat-period" id="kpiBeratPeriod">{{ $periodLabel }}</span>
            <span class="delta" id="kpiBeratDelta" style="{{ $diffBerat === null ? 'display:none' : '' }}">
                @if($diffBerat !== null)
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @if($diffBerat >= 0)
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                    <polyline points="16 7 22 7 22 13" />
                    @else
                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                    <polyline points="16 17 22 17 22 11" />
                    @endif
                </svg>
                {{ $fmtDec1(abs($diffBerat)) }}%
                @endif
            </span>
        </div>
    </div>

    {{-- KPI 4: Nilai FCR --}}
    <div class="card stat-card">
        <div class="stat-top">
            <span class="stat-label">Nilai FCR</span>
            <span class="stat-icon plain">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                    <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                    <path d="M7 21h10" />
                    <path d="M12 3v18" />
                    <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" />
                </svg>
            </span>
        </div>
        <div class="stat-value" id="kpiFcrVal">{{ $nilaiFcr !== null ? $fmtDec2($nilaiFcr) : '—' }}</div>
        <div class="stat-foot">
            <span class="stat-period" id="kpiFcrPeriod">{{ $periodLabel }} · pakan ÷ berat telur</span>
        </div>
    </div>
</div>

{{-- Grid Konten Bawah: Grafik Kiri & Ringkasan Kandang Kanan --}}
<div class="dash-grid">
    {{-- Kolom Kiri: Grafik Produksi Telur --}}
    <div class="dash-main">
        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title">Grafik Produksi Telur</div>
                    <div class="card-sub">Jumlah butir telur yang dihasilkan</div>
                </div>
                <div class="chart-toggle" id="chartToggle">
                    <button type="button" class="{{ $eggMode === 'harian' ? 'active' : '' }}"
                        onclick="selectChartTab('harian')">Harian</button>
                    <button type="button" class="{{ $eggMode === 'mingguan' ? 'active' : '' }}"
                        onclick="selectChartTab('mingguan')">Mingguan</button>
                    <button type="button" class="{{ $eggMode === 'bulanan' ? 'active' : '' }}"
                        onclick="selectChartTab('bulanan')">Bulanan</button>
                </div>
            </div>

            <div class="chart-body">
                <svg class="chart-svg" id="dashEggChartSvg" viewBox="0 0 640 245" role="img"
                    aria-label="Grafik Produksi Telur">
                    <defs>
                        <linearGradient id="limeBarGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#a3e635" />
                            <stop offset="100%" stop-color="#84cc16" />
                        </linearGradient>
                    </defs>

                    {{-- Garis Bantu Horizontal & Label Sumbu Y --}}
                    <line x1="56" y1="42" x2="624" y2="42" stroke="#e8eae2" stroke-dasharray="3 3" />
                    <text x="46" y="46" text-anchor="end" font-size="11"
                        fill="#7d8a76">{{ $fmtDec1($scaleMax * 0.75) }}</text>

                    <line x1="56" y1="100" x2="624" y2="100" stroke="#e8eae2" stroke-dasharray="3 3" />
                    <text x="46" y="104" text-anchor="end" font-size="11"
                        fill="#7d8a76">{{ $fmtDec1($scaleMax * 0.50) }}</text>

                    <line x1="56" y1="158" x2="624" y2="158" stroke="#e8eae2" stroke-dasharray="3 3" />
                    <text x="46" y="162" text-anchor="end" font-size="11"
                        fill="#7d8a76">{{ $fmtDec1($scaleMax * 0.25) }}</text>

                    <line x1="56" y1="216" x2="624" y2="216" stroke="#e8eae2" />
                    <text x="46" y="220" text-anchor="end" font-size="11" fill="#7d8a76">0</text>

                    {{-- Batang Produksi Dinamis --}}
                    @foreach($eggChart as $idx => $b)
                    @php
                    $val = (int) ($b['value'] ?? 0);
                    $cx = $plotLeft + ($slotW * $idx) + ($slotW / 2);
                    $bx = (int) round($cx - ($barW / 2));
                    $rawH = $val > 0 ? max(6, (int) round(($val / $scaleMax) * $plotHeight)) : 0;
                    $by = $baseY - $rawH;
                    $isPeak = ($idx === $peakIdx && $val > 0);
                    @endphp

                    @if($rawH > 0)
                    <rect x="{{ $bx }}" y="{{ $by }}" width="{{ $barW }}" height="{{ $rawH }}" rx="6"
                        fill="{{ $isPeak ? 'url(#limeBarGrad)' : '#e4e7de' }}">
                        <title>{{ $b['label'] }}: {{ $fmtInt($val) }} butir</title>
                    </rect>
                    @endif

                    @if($isPeak)
                    @php
                    $badgeText = $fmtInt($val) . ' butir';
                    $badgeW = max(74, (int) round(strlen($badgeText) * 6.8 + 18));
                    $badgeX = max(56, min(624 - $badgeW, (int) round($cx - ($badgeW / 2))));
                    $badgeY = max(6, $by - 34);
                    @endphp
                    <rect x="{{ $badgeX }}" y="{{ $badgeY }}" width="{{ $badgeW }}" height="24" rx="12"
                        fill="#16290f" />
                    <text x="{{ (int) round($badgeX + ($badgeW / 2)) }}" y="{{ $badgeY + 16 }}" text-anchor="middle"
                        font-size="11" font-weight="700" fill="#f2fbe4">{{ $badgeText }}</text>
                    @endif

                    @if($isPeak || $idx % $labelStep === 0)
                    <text x="{{ (int) round($cx) }}" y="234" text-anchor="middle" font-size="10.5" @if($isPeak)
                        font-weight="700" fill="#1c2a1c" @else fill="#7d8a76" @endif>{{ $b['label'] }}</text>
                    @endif
                    @endforeach
                </svg>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Ringkasan Data Kandang --}}
    <div class="dash-side">
        <div class="card card-pad">
            <div class="flex" style="justify-content:space-between; margin-bottom:10px">
                <div class="card-title">Ringkasan Data Kandang</div>
                <a href="{{ route('kandang.index') }}" class="btn-link">Kelola</a>
            </div>

            <div id="dashKandangList">
                @forelse($kandangs as $k)
                @php
                $butirToday = (int) ($k->butir_hari_ini ?? 0);
                $beratToday = (float) ($k->berat_hari_ini ?? 0);
                @endphp
                <div class="kdg-row">
                    <div class="kdg-thumb">{{ $k->kode }}</div>
                    <div class="kdg-meta">
                        <div class="kdg-name">{{ $k->nama }}</div>
                        <div class="kdg-sub">
                            Hari ini: {{ $fmtInt($butirToday) }} butir ·
                            {{ $beratToday > 0 ? $fmtDec1($beratToday) : '0' }} kg
                        </div>
                    </div>
                    <span class="chip {{ $k->status === 'Aktif' ? 'chip-green' : 'chip-gray' }} chip-dot">
                        {{ $k->status }}
                    </span>
                </div>
                @empty
                <div class="muted small" style="padding:12px 0">Belum ada data kandang terdaftar.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     POP-UP MODAL: PILIH RENTANG PERIODE KUSTOM
     ============================================================ --}}
<div class="modal-overlay" id="modalPilihPeriode" style="display:none"
    onclick="if(event.target === this) closeModalById('modalPilihPeriode')">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-head">
            <div>
                <div class="modal-title">Pilih Periode Ringkasan</div>
                <div class="modal-sub">Tampilkan data operasional berdasarkan rentang tanggal tertentu</div>
            </div>
            <button type="button" class="modal-x" onclick="closeModalById('modalPilihPeriode')" aria-label="Tutup">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form id="formCustomPeriod" method="GET" action="{{ route('dashboard') }}">
            <input type="hidden" name="period" value="custom">
            <input type="hidden" name="egg_mode" value="{{ $eggMode }}">

            <div class="modal-body">
                <div class="form-grid">
                    <div class="field">
                        <label>Tanggal Awal <span class="req">*</span></label>
                        <input type="date" name="from" id="customPeriodFrom" class="input" value="{{ $from }}" required>
                    </div>
                    <div class="field">
                        <label>Tanggal Akhir <span class="req">*</span></label>
                        <input type="date" name="to" id="customPeriodTo" class="input" value="{{ $to }}" required>
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalPilihPeriode')">Batal</button>
                <button type="submit" class="btn btn-primary">Terapkan Periode</button>
            </div>
        </form>
    </div>
</div>

{{-- Penanda Flash Message (dibaca otomatis oleh public/js/modal.js) --}}
@php
$flashType = session('error') ? 'error' : (session('success') ? 'success' : '');
$flashMsg = session('error') ?? session('success') ?? '';
@endphp
<div id="pageFlashData" data-modal="" data-toast-type="{{ $flashType }}" data-toast-msg="{{ $flashMsg }}" hidden></div>
@endsection

@push('scripts')
<script src="{{ asset('js/modal.js') }}"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush