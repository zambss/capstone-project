@extends('layouts.app')

@section('title', 'Dashboard — ARKA FARM')
@section('page_title', 'Dashboard')

@section('content')
{{-- Header Sapaan & Filter Periode --}}
<div class="page-head">
    <div>
        <div class="page-title">Selamat siang, Azzam Abdurrohman.</div>
        <div class="page-desc">Berikut ringkasan aktivitas operasional ARKA Farm.</div>
    </div>

    <div class="period-chips" id="periodChips">
        <button type="button" class="p-chip active" onclick="selectPeriod(this)">Hari ini</button>
        <button type="button" class="p-chip" onclick="selectPeriod(this)">7 hari terakhir</button>
        <button type="button" class="p-chip" onclick="selectPeriod(this)">Bulan ini</button>
        <button type="button" class="p-chip" onclick="selectPeriod(this)">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                <line x1="16" x2="16" y1="2" y2="6" />
                <line x1="8" x2="8" y1="2" y2="6" />
                <line x1="3" x2="21" y1="10" y2="10" />
            </svg>
            <span>Pilih periode</span>
        </button>
    </div>
</div>

{{-- 4 Kartu KPI Utama --}}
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
        <div class="stat-value">149,5<span class="unit">kg</span></div>
        <div class="stat-foot">
            <span class="stat-period">Hari ini</span>
            <span class="delta">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                    <polyline points="16 17 22 17 22 11" />
                </svg>
                3,5%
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
        <div class="stat-value">1.145<span class="unit">butir</span></div>
        <div class="stat-foot">
            <span class="stat-period">Hari ini</span>
            <span class="delta">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                    <polyline points="16 17 22 17 22 11" />
                </svg>
                1,5%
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
        <div class="stat-value">69,5<span class="unit">kg</span></div>
        <div class="stat-foot">
            <span class="stat-period">Hari ini</span>
            <span class="delta">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                    <polyline points="16 17 22 17 22 11" />
                </svg>
                3,6%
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
        <div class="stat-value">2,15</div>
        <div class="stat-foot">
            <span class="stat-period">Hari ini · pakan ÷ berat telur</span>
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
                    <button type="button" class="active" onclick="selectChartTab(this)">Harian</button>
                    <button type="button" onclick="selectChartTab(this)">Mingguan</button>
                    <button type="button" onclick="selectChartTab(this)">Bulanan</button>
                </div>
            </div>

            <div class="chart-body">
                <svg class="chart-svg" viewBox="0 0 640 245" role="img" aria-label="Grafik Produksi Telur">
                    <defs>
                        <linearGradient id="limeBarGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#a3e635" />
                            <stop offset="100%" stop-color="#84cc16" />
                        </linearGradient>
                    </defs>

                    {{-- Garis Bantu Horizontal & Label Sumbu Y --}}
                    <line x1="56" y1="42" x2="624" y2="42" stroke="#e8eae2" stroke-dasharray="3 3" />
                    <text x="46" y="46" text-anchor="end" font-size="11" fill="#7d8a76">991,2</text>

                    <line x1="56" y1="100" x2="624" y2="100" stroke="#e8eae2" stroke-dasharray="3 3" />
                    <text x="46" y="104" text-anchor="end" font-size="11" fill="#7d8a76">660,8</text>

                    <line x1="56" y1="158" x2="624" y2="158" stroke="#e8eae2" stroke-dasharray="3 3" />
                    <text x="46" y="162" text-anchor="end" font-size="11" fill="#7d8a76">330,4</text>

                    <line x1="56" y1="216" x2="624" y2="216" stroke="#e8eae2" />
                    <text x="46" y="220" text-anchor="end" font-size="11" fill="#7d8a76">0</text>

                    {{-- 14 Batang Produksi Harian --}}
                    <rect x="64" y="56" width="28" height="160" rx="6" fill="#e4e7de" />
                    <rect x="104" y="64" width="28" height="152" rx="6" fill="#e4e7de" />
                    <rect x="144" y="54" width="28" height="162" rx="6" fill="#e4e7de" />
                    <rect x="184" y="60" width="28" height="156" rx="6" fill="#e4e7de" />
                    <rect x="224" y="168" width="28" height="48" rx="6" fill="#e4e7de" />
                    <rect x="264" y="64" width="28" height="152" rx="6" fill="#e4e7de" />
                    <rect x="304" y="52" width="28" height="164" rx="6" fill="#e4e7de" />
                    <rect x="344" y="168" width="28" height="48" rx="6" fill="#e4e7de" />
                    <rect x="384" y="64" width="28" height="152" rx="6" fill="#e4e7de" />
                    <rect x="424" y="64" width="28" height="152" rx="6" fill="#e4e7de" />

                    {{-- Batang Sorotan (Peak: 1.180 butir) --}}
                    <rect x="464" y="46" width="28" height="170" rx="6" fill="url(#limeBarGrad)" />
                    <rect x="441" y="12" width="74" height="24" rx="12" fill="#16290f" />
                    <text x="478" y="28" text-anchor="middle" font-size="11" font-weight="700" fill="#f2fbe4">1.180
                        butir</text>

                    <rect x="504" y="172" width="28" height="44" rx="6" fill="#e4e7de" />
                    <rect x="544" y="52" width="28" height="164" rx="6" fill="#e4e7de" />
                    <rect x="584" y="56" width="28" height="160" rx="6" fill="#e4e7de" />

                    {{-- Label Tanggal Sumbu X --}}
                    <text x="78" y="234" text-anchor="middle" font-size="10.5" fill="#7d8a76">06 Nov</text>
                    <text x="158" y="234" text-anchor="middle" font-size="10.5" fill="#7d8a76">08 Nov</text>
                    <text x="238" y="234" text-anchor="middle" font-size="10.5" fill="#7d8a76">10 Nov</text>
                    <text x="318" y="234" text-anchor="middle" font-size="10.5" fill="#7d8a76">12 Nov</text>
                    <text x="398" y="234" text-anchor="middle" font-size="10.5" fill="#7d8a76">14 Nov</text>
                    <text x="478" y="234" text-anchor="middle" font-size="10.5" font-weight="700" fill="#1c2a1c">16
                        Nov</text>
                    <text x="558" y="234" text-anchor="middle" font-size="10.5" fill="#7d8a76">18 Nov</text>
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

            <div>
                <div class="kdg-row">
                    <div class="kdg-thumb">01</div>
                    <div class="kdg-meta">
                        <div class="kdg-name">Kandang 01 — Blok Timur</div>
                        <div class="kdg-sub">Hari ini: 716 butir · 42,8 kg</div>
                    </div>
                    <span class="chip chip-green chip-dot">Aktif</span>
                </div>

                <div class="kdg-row">
                    <div class="kdg-thumb">02</div>
                    <div class="kdg-meta">
                        <div class="kdg-name">Kandang 02 — Blok Barat</div>
                        <div class="kdg-sub">Hari ini: 429 butir · 26,7 kg</div>
                    </div>
                    <span class="chip chip-green chip-dot">Aktif</span>
                </div>

                <div class="kdg-row">
                    <div class="kdg-thumb">03</div>
                    <div class="kdg-meta">
                        <div class="kdg-name">Kandang 03 — Blok Selatan</div>
                        <div class="kdg-sub">Hari ini: 0 butir · 0 kg</div>
                    </div>
                    <span class="chip chip-gray chip-dot">Nonaktif</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectPeriod(btn) {
    document.querySelectorAll('#periodChips .p-chip').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');
}

function selectChartTab(btn) {
    document.querySelectorAll('#chartToggle button').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');
}
</script>
@endpush