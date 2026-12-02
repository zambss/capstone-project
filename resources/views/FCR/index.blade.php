@extends('layouts.app')

@section('title', 'Perhitungan FCR — ARKA FARM')
@section('page_title', 'Perhitungan FCR')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/fcr.css') }}">
@endpush

@section('content')
{{-- Header Halaman & Tombol Simulasi --}}
<div class="fcr-page-head">
    <div>
        <h1 class="fcr-page-title">Analisis & Perhitungan FCR</h1>
        <p class="fcr-page-desc">
            Mengukur berapa kilogram pakan yang dibutuhkan untuk menghasilkan 1 kilogram telur pada
            <b>{{ $selectedKandang }}</b>.
        </p>
    </div>

    <div class="fcr-head-actions">
        <button type="button" class="btn btn-ghost" onclick="openModalById('modalSimulasiFcr'); updateFcrSimulation();">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect width="16" height="20" x="4" y="2" rx="2" />
                <line x1="8" x2="16" y1="6" y2="6" />
                <path d="M8 10h.01" />
                <path d="M12 10h.01" />
                <path d="M16 10h.01" />
                <path d="M8 14h.01" />
                <path d="M12 14h.01" />
                <path d="M16 14h.01" />
                <path d="M8 18h.01" />
                <path d="M12 18h.01" />
                <path d="M16 18h.01" />
            </svg>
            <span>Simulasi Hitung FCR</span>
        </button>
    </div>
</div>

{{-- Peringatan Jika Rentang Tanggal Terbalik --}}
@if ($invalidRange)
<div class="alert-warn">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10" />
        <line x1="12" x2="12" y1="8" y2="12" />
        <line x1="12" x2="12.01" y1="16" y2="16" />
    </svg>
    <span>Rentang tanggal tidak valid: tanggal awal tidak boleh melebihi tanggal akhir.</span>
</div>
@endif

{{-- 4 Kartu KPI Utama yang Mudah Dipahami --}}
<div class="stat-grid">
    {{-- KPI 1: Nilai FCR Utama + Status Efisiensi --}}
    <div class="card stat-card highlight">
        <div class="stat-top">
            <span class="stat-label">Nilai FCR Periode Ini</span>
            <span class="stat-icon lime">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                    <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                    <path d="M7 21h10" />
                    <path d="M12 3v18" />
                    <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" />
                </svg>
            </span>
        </div>
        <div class="stat-value">
            {{ $nilaiFcr !== null ? number_format($nilaiFcr, 2, ',', '.') : '—' }}
        </div>
        <div class="stat-foot">
            <span class="chip {{ $fcrStatus['chip'] }}">{{ $fcrStatus['label'] }}</span>
            <span>
                @if ($nilaiFcr !== null)
                {{ number_format($nilaiFcr, 2, ',', '.') }} kg pakan / 1 kg telur
                @else
                Butuh data pakan & telur
                @endif
            </span>
        </div>
    </div>

    {{-- KPI 2: Total Pakan Terpakai --}}
    <div class="card stat-card">
        <div class="stat-top">
            <span class="stat-label">Total Pakan Terpakai</span>
            <span class="stat-icon dark">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M2 22 16 8" />
                    <path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                    <path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                    <path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z" />
                </svg>
            </span>
        </div>
        <div class="stat-value">
            {{ number_format($totalPakan, 1, ',', '.') }}<span class="unit">kg</span>
        </div>
        <div class="stat-foot">
            <span>{{ $countPakan }} catatan pakan</span>
            <span>Rata-rata {{ number_format($rataPakanHarian, 1, ',', '.') }} kg/hari</span>
        </div>
    </div>

    {{-- KPI 3: Total Berat Telur Dihasilkan --}}
    <div class="card stat-card">
        <div class="stat-top">
            <span class="stat-label">Total Berat Telur</span>
            <span class="stat-icon green">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 2C8 2 4 8.5 4 13.5a8 8 0 0 0 16 0C20 8.5 16 2 12 2Z" />
                </svg>
            </span>
        </div>
        <div class="stat-value">
            {{ number_format($totalBerat, 1, ',', '.') }}<span class="unit">kg</span>
        </div>
        <div class="stat-foot">
            <span>{{ number_format($totalButir, 0, ',', '.') }} butir panen</span>
            <span>{{ $rataGramButir > 0 ? number_format($rataGramButir, 1, ',', '.') . ' g/butir' : '—' }}</span>
        </div>
    </div>

    {{-- KPI 4: Perbandingan Terhadap Target Standar --}}
    <div class="card stat-card">
        <div class="stat-top">
            <span class="stat-label">Target Standar</span>
            <span class="stat-icon plain">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <circle cx="12" cy="12" r="6" />
                    <circle cx="12" cy="12" r="2" />
                </svg>
            </span>
        </div>
        <div class="stat-value">
            {{ number_format($targetFcr, 2, ',', '.') }}<span class="unit">ideal</span>
        </div>
        <div class="stat-foot">
            @if ($selisihTarget !== null)
            @if ($selisihTarget <= 0) <span class="chip chip-green">
                {{ number_format(abs($selisihTarget), 2, ',', '.') }} lebih hemat
                </span>
                @else
                <span class="chip chip-amber">
                    +{{ number_format($selisihTarget, 2, ',', '.') }} di atas target
                </span>
                @endif
                @else
                <span>Rentang ideal 2,00 – 2,20</span>
                @endif
        </div>
    </div>
</div>

{{-- Panduan Singkat Rumus & Skala Warna FCR --}}
<div class="card fcr-guide-card">
    <div class="fcr-formula-box">
        <span class="fcr-formula-badge">Rumus FCR</span>
        <div class="fcr-formula-text">
            <b>Total Pakan (kg) ÷ Total Berat Telur (kg)</b> — Semakin kecil angkanya, semakin efisien penggunaan pakan.
        </div>
    </div>

    <div class="fcr-legend">
        <span class="chip chip-green">&lt; 2,00 Sangat Efisien</span>
        <span class="chip chip-green">2,00 – 2,20 Ideal</span>
        <span class="chip chip-amber">2,21 – 2,40 Evaluasi</span>
        <span class="chip chip-red">&gt; 2,40 Boros</span>
    </div>
</div>

{{-- Ringkasan Perbandingan FCR Per Kandang (Muncul saat melihat Semua Kandang) --}}
@if ($kandangId === 'all' && $kandangStats->isNotEmpty())
<div class="card" style="margin-bottom: 20px;">
    <div class="card-head">
        <div>
            <h2 class="card-title">Perbandingan Efisiensi FCR per Kandang</h2>
            <p class="card-sub">Memudahkan identifikasi kandang paling hemat maupun yang perlu pengecekan pakan.</p>
        </div>
        <span class="muted" style="font-size: 12.5px;">{{ $kandangStats->count() }} kandang terdaftar</span>
    </div>

    <div class="kandang-fcr-grid">
        @foreach ($kandangStats as $ks)
        <div class="kdg-fcr-item">
            <div class="kdg-fcr-top">
                <span class="kdg-fcr-code">
                    <span class="kdg-fcr-pill">{{ $ks['kode'] }}</span>
                    <span>{{ $ks['nama'] }}</span>
                </span>
                <span class="chip {{ $ks['chip_class'] }}">{{ $ks['status_label'] }}</span>
            </div>

            <div class="kdg-fcr-metrics">
                <div class="kdg-fcr-val">
                    {{ $ks['fcr'] !== null ? number_format($ks['fcr'], 2, ',', '.') : '—' }}
                </div>
                <div class="kdg-fcr-sub">
                    Pakan {{ number_format($ks['pakan'], 1, ',', '.') }} kg · Telur
                    {{ number_format($ks['berat'], 1, ',', '.') }} kg
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Kartu Utama: Filter Periode & Tabel Rincian FCR Harian --}}
<div class="card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Rincian Perhitungan FCR Harian</h2>
            <p class="card-sub">Perbandingan harian antara pakan keluar dan berat bersih panen telur.</p>
        </div>

        <div class="preset-group">
            <button type="button" class="preset-btn" onclick="applyFcrPreset('7d')">7 Hari</button>
            <button type="button" class="preset-btn" onclick="applyFcrPreset('30d')">30 Hari</button>
            <button type="button" class="preset-btn" onclick="applyFcrPreset('month')">Bulan Ini</button>
        </div>
    </div>

    {{-- Baris Filter Server-Side & Live Filter --}}
    <form method="GET" action="{{ route('fcr.index') }}" class="filter-bar" id="fcrFilterForm">
        <select name="kandang_id" class="select" aria-label="Filter Kandang">
            <option value="all" {{ $kandangId === 'all' ? 'selected' : '' }}>Semua Kandang</option>
            @foreach ($kandangs as $k)
            <option value="{{ $k->id }}" {{ (string) $kandangId === (string) $k->id ? 'selected' : '' }}>
                {{ $k->kode }} — {{ $k->nama }}
            </option>
            @endforeach
        </select>

        <input type="date" name="from" id="fcrFrom" class="input" style="width: auto;" value="{{ $from }}"
            aria-label="Tanggal Awal">
        <span class="muted">s/d</span>
        <input type="date" name="to" id="fcrTo" class="input" style="width: auto;" value="{{ $to }}"
            aria-label="Tanggal Akhir">

        <button type="submit" class="btn btn-primary">Terapkan</button>

        @if ($kandangId !== 'all' || request()->has('from') || request()->has('to'))
        <a href="{{ route('fcr.index') }}" class="btn btn-ghost">Reset</a>
        @endif

        <div style="flex: 1; min-width: 180px;"></div>

        {{-- Filter Cepat di Tabel --}}
        <div class="search-box" style="min-width: 190px;">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input type="text" id="fcrSearchInput" placeholder="Cari tanggal / hari...">
        </div>

        <select id="fcrStatusFilter" class="select" aria-label="Filter Status Efisiensi">
            <option value="all">Semua Status FCR</option>
            <option value="efisien">Sangat Efisien (&lt; 2,00)</option>
            <option value="ideal">Ideal (2,00 – 2,20)</option>
            <option value="waspada">Perlu Evaluasi (2,21 – 2,40)</option>
            <option value="boros">Boros Pakan (&gt; 2,40)</option>
        </select>
    </form>

    {{-- Tabel Rincian Harian --}}
    @if ($dailyRows->isEmpty())
    <div class="empty-state">
        <div class="empty-ico">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                <path d="M7 21h10" />
                <path d="M12 3v18" />
            </svg>
        </div>
        <div class="empty-title">Belum ada data operasional pada periode ini</div>
        <div class="empty-sub">
            Pastikan catatan <b>Penggunaan Pakan</b> dan <b>Produksi Telur</b> sudah diinput pada rentang tanggal yang
            dipilih.
        </div>
        <div style="display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('pakan.index') }}" class="btn btn-ghost">Input Pakan</a>
            <a href="{{ route('telur.index') }}" class="btn btn-primary">Input Produksi Telur</a>
        </div>
    </div>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pakan Terpakai</th>
                    <th>Produksi Telur</th>
                    <th>Berat Telur</th>
                    <th>Nilai FCR</th>
                    <th>Status Efisiensi</th>
                </tr>
            </thead>
            <tbody id="fcrDailyBody">
                @foreach ($dailyRows as $row)
                <tr data-search="{{ strtolower($row['tanggal_fmt'] . ' ' . $row['hari_fmt'] . ' ' . $row['status_label']) }}"
                    data-status="{{ $row['status_code'] }}">
                    <td>
                        <div style="font-weight: 700;">{{ $row['tanggal_fmt'] }}</div>
                        <div class="muted" style="font-size: 12px;">{{ $row['hari_fmt'] }}</div>
                    </td>
                    <td>
                        <b>{{ number_format($row['pakan'], 1, ',', '.') }} kg</b>
                    </td>
                    <td>
                        {{ number_format($row['butir'], 0, ',', '.') }} butir
                    </td>
                    <td>
                        <b>{{ number_format($row['berat'], 1, ',', '.') }} kg</b>
                    </td>
                    <td>
                        <span style="font-size: 15px; font-weight: 800;">
                            {{ $row['fcr'] !== null ? number_format($row['fcr'], 2, ',', '.') : '—' }}
                        </span>
                    </td>
                    <td>
                        <span class="chip {{ $row['chip_class'] }}">{{ $row['status_label'] }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-head" style="border-top: 1px solid var(--border); border-bottom: none; padding: 12px 20px;">
        <span class="muted" id="fcrRowCount" style="font-size: 12.5px;">
            {{ $dailyRows->count() }} hari ditampilkan
        </span>
        <span style="font-size: 12.5px; font-weight: 600;">
            Total Periode: {{ number_format($totalPakan, 1, ',', '.') }} kg pakan ÷
            {{ number_format($totalBerat, 1, ',', '.') }} kg telur
        </span>
    </div>
    @endif
</div>

{{-- POP-UP MODAL: KALKULATOR SIMULASI HITUNG FCR --}}
<div class="modal-overlay" id="modalSimulasiFcr" style="display: none;"
    onclick="if (event.target === this) closeModalById('modalSimulasiFcr')">
    <div class="modal">
        <div class="modal-head">
            <div>
                <div class="modal-title">Simulasi Hitung FCR</div>
                <div class="modal-sub">Uji estimasi rasio FCR tanpa mengubah data database.</div>
            </div>
            <button type="button" class="icon-btn" onclick="closeModalById('modalSimulasiFcr')" aria-label="Tutup">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <div class="modal-body">
            <div class="form-grid">
                <div class="field">
                    <label for="simPakanKg">Total Pakan (kg)</label>
                    <input type="number" step="0.1" min="0" id="simPakanKg" class="input"
                        value="{{ $totalPakan > 0 ? $totalPakan : 150 }}" placeholder="Contoh: 150">
                </div>

                <div class="field">
                    <label for="simBeratKg">Total Berat Telur (kg)</label>
                    <input type="number" step="0.1" min="0" id="simBeratKg" class="input"
                        value="{{ $totalBerat > 0 ? $totalBerat : 72 }}" placeholder="Contoh: 72">
                </div>
            </div>

            <div class="sim-result-box">
                <div>
                    <div class="muted" style="font-size: 12px; font-weight: 600;">Estimasi Nilai FCR</div>
                    <div class="sim-result-val" id="simFcrVal">—</div>
                    <div class="sim-result-desc" id="simFcrDesc">Masukkan jumlah pakan dan berat telur.</div>
                </div>
                <span class="chip chip-gray" id="simFcrBadge">Belum Terhitung</span>
            </div>
        </div>

        <div class="modal-foot">
            <button type="button" class="btn btn-primary" onclick="closeModalById('modalSimulasiFcr')">Selesai</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/fcr.js') }}"></script>
@endpush