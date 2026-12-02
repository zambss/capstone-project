@extends('layouts.app')

@section('title', 'Rekap Operasional — ARKA FARM')
@section('topbar_title', 'Rekap Operasional')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/rekap-operasional.css') }}">
@endpush

@section('content')
<div class="rekap-page" id="rekapPage" data-endpoint="{{ route('rekap.data') }}"
    data-pakan-url="{{ url('/penggunaan-pakan') }}">

    {{-- Header Halaman --}}
    <div class="page-head">
        <div>
            <h1 class="page-title">Rekap Operasional</h1>
            <p class="page-desc">Rekapitulasi pencatatan pakan, produksi telur, berat telur, dan nilai FCR per tanggal.
            </p>
        </div>
    </div>

    {{-- Kartu Utama Filter + Ringkasan + Tabel --}}
    <div class="card mb-16">
        <form id="rekapFilterForm" class="toolbar" method="GET" action="{{ route('rekap.index') }}">
            <span class="filter-label">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg>
                Filter Rekap
            </span>

            <select class="input rk-select" name="kandang_id" id="rkKdg" aria-label="Pilih Kandang">
                <option value="all" {{ $filters['kandang_id'] === 'all' ? 'selected' : '' }}>Semua Kandang</option>
                @foreach ($kandangList as $k)
                <option value="{{ $k->id }}"
                    {{ (string) $filters['kandang_id'] === (string) $k->id ? 'selected' : '' }}>
                    {{ $k->kode }} · {{ $k->nama }}
                </option>
                @endforeach
            </select>

            <input type="date" class="input rk-date" name="from" id="rkFrom" value="{{ $filters['from'] }}"
                aria-label="Tanggal Awal">
            <span class="muted small">s.d.</span>
            <input type="date" class="input rk-date" name="to" id="rkTo" value="{{ $filters['to'] }}"
                aria-label="Tanggal Akhir">

            <button type="button" class="btn btn-ghost btn-sm" data-quick-days="7">7 hari</button>
            <button type="button" class="btn btn-ghost btn-sm" data-quick-days="30">30 hari</button>
            <button type="button" class="btn btn-ghost btn-sm" data-quick-month="1">Bulan ini</button>

            <span class="spacer"></span>

            <button type="submit" class="btn btn-primary btn-sm" id="btnApplyRekap">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                    <path d="M21 3v5h-5" />
                    <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                    <path d="M8 16H3v5" />
                </svg>
                Terapkan
            </button>
        </form>

        {{-- Kontainer Dinamis (SSR Awal + Diperbarui via JS) --}}
        <div id="rekapBody">
            @if (!($rekap['valid'] ?? true))
            <div class="card-pad">
                <div class="alert-error">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                    <span>{{ $rekap['errorMessage'] }}</span>
                </div>
            </div>
            @else
            @php $s = $rekap['summary']; @endphp

            {{-- 4 Kartu Ringkasan --}}
            <div class="card-pad pb-14">
                <div class="stat-grid rk-stat-grid">
                    <div class="card stat-card rk-mini-card">
                        <div class="stat-top">
                            <span class="stat-label">Rekap Penggunaan Pakan</span>
                            <span class="stat-icon lime">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M2 22 16 8" />
                                    <path
                                        d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                                    <path
                                        d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                                    <path
                                        d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                                    <path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z" />
                                </svg>
                            </span>
                        </div>
                        <div class="stat-value rk-mini-val">
                            {{ number_format($s['totalPakan'], fmod($s['totalPakan'], 1) > 0 ? 1 : 0, ',', '.') }} kg
                        </div>
                    </div>

                    <div class="card stat-card rk-mini-card">
                        <div class="stat-top">
                            <span class="stat-label">Rekap Produksi Telur</span>
                            <span class="stat-icon dark">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M12 2C8 2 4 8.5 4 13.5a8 8 0 0 0 16 0C20 8.5 16 2 12 2Z" />
                                </svg>
                            </span>
                        </div>
                        <div class="stat-value rk-mini-val">{{ number_format($s['totalButir'], 0, ',', '.') }} butir
                        </div>
                    </div>

                    <div class="card stat-card rk-mini-card">
                        <div class="stat-top">
                            <span class="stat-label">Rekap Berat Telur</span>
                            <span class="stat-icon green">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path
                                        d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                    <path d="M12 22V12" />
                                </svg>
                            </span>
                        </div>
                        <div class="stat-value rk-mini-val">
                            {{ number_format($s['totalBerat'], fmod($s['totalBerat'], 1) > 0 ? 1 : 0, ',', '.') }} kg
                        </div>
                    </div>

                    <div class="card stat-card rk-mini-card">
                        <div class="stat-top">
                            <span class="stat-label">Rekap Nilai FCR</span>
                            <span class="stat-icon plain">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                                    <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                                    <path d="M7 21h10" />
                                    <path d="M12 3v18" />
                                    <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" />
                                </svg>
                            </span>
                        </div>
                        <div class="stat-value rk-mini-val">
                            {{ $s['fcr'] !== null ? number_format($s['fcr'], 2, ',', '.') : '—' }}</div>
                    </div>
                </div>
            </div>

            {{-- Tabel atau Empty State --}}
            @if (empty($rekap['daily']))
            <div class="empty-state">
                <div class="empty-ico">
                    <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                        <path d="M12 11h4" />
                        <path d="M12 16h4" />
                        <path d="M8 11h.01" />
                        <path d="M8 16h.01" />
                    </svg>
                </div>
                <div class="empty-title">Belum ada data operasional</div>
                <div class="empty-desc">
                    Tidak ada catatan untuk {{ $rekap['kandangLabel'] }} pada rentang {{ $rekap['fromLabel'] }} –
                    {{ $rekap['toLabel'] }}. Coba ubah filter atau tambahkan catatan baru.
                </div>
                <a href="{{ url('/penggunaan-pakan') }}" class="btn btn-primary">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    Catat Pakan
                </a>
            </div>
            @else
            <div class="table-scroll">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th class="num">Penggunaan Pakan</th>
                            <th class="num">Produksi Telur</th>
                            <th class="num">Berat Telur</th>
                            <th class="num">Nilai FCR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekap['daily'] as $row)
                        <tr>
                            <td>
                                <span class="strong">{{ $row['tanggalLabel'] }}</span>
                                <div class="cell-sub">{{ $row['hariLabel'] }}</div>
                            </td>
                            <td class="num">
                                {{ number_format($row['pakan'], fmod($row['pakan'], 1) > 0 ? 1 : 0, ',', '.') }} kg</td>
                            <td class="num">{{ number_format($row['butir'], 0, ',', '.') }} butir</td>
                            <td class="num">
                                {{ number_format($row['berat'], fmod($row['berat'], 1) > 0 ? 1 : 0, ',', '.') }} kg</td>
                            <td class="num">
                                @if ($row['fcr'] !== null)
                                <span class="chip chip-lime">{{ number_format($row['fcr'], 2, ',', '.') }}</span>
                                @else
                                <span class="chip chip-gray">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total Periode</td>
                            <td class="num">{{ number_format($s['totalPakan'], 1, ',', '.') }} kg</td>
                            <td class="num">{{ number_format($s['totalButir'], 0, ',', '.') }} butir</td>
                            <td class="num">{{ number_format($s['totalBerat'], 1, ',', '.') }} kg</td>
                            <td class="num">{{ $s['fcr'] !== null ? number_format($s['fcr'], 2, ',', '.') : '—' }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="tbl-note">
                Rekap untuk {{ $rekap['kandangLabel'] }} · {{ $s['nDays'] }} hari dengan catatan · {{ $s['nFeed'] }}
                catatan pakan &amp; {{ $s['nEggs'] }} catatan produksi.
            </div>
            @endif
            @endif
        </div>
    </div>

    {{-- Catatan Penutup --}}
    <div class="tbl-note rk-bottom-note">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 16v-4" />
            <path d="M12 8h.01" />
        </svg>
        Halaman ini hanya menampilkan rekapitulasi data yang telah dicatat — tanpa laporan keuangan atau transaksi
        penjualan.
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/rekap-operasional.js') }}" defer></script>
@endpush