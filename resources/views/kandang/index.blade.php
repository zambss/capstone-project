@extends('layouts.app')

@section('title', 'Data Kandang — ARKA FARM')
@section('page_title', 'Data Kandang')

@section('content')
{{-- Page Header --}}
<div class="page-head">
    <div>
        <div class="page-title">Data Kandang</div>
        <div class="page-desc">Kelola daftar kandang ayam petelur beserta statusnya.</div>
    </div>
    <button type="button" class="btn btn-primary" onclick="openModalById('modalTambahKandang')">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14" />
            <path d="M12 5v14" />
        </svg>
        Tambah Kandang
    </button>
</div>

{{-- Card Utama: Toolbar Filter + Tabel --}}
<div class="card">
    <form method="GET" action="{{ route('kandang.index') }}" id="kdgFilterForm" class="toolbar">
        <div class="search-box">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input type="text" name="q" id="kdgQ" placeholder="Cari kode atau nama kandang…" value="{{ request('q') }}"
                autocomplete="off">
        </div>

        <select name="status" class="input" id="kdgStatus" style="width:auto" onchange="this.form.submit()">
            <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Nonaktif" {{ request('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>

        @if(request()->filled('q') || (request()->filled('status') && request('status') !== 'all'))
        <a href="{{ route('kandang.index') }}" class="btn btn-ghost btn-sm" title="Reset Filter">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                <path d="M21 3v5h-5" />
                <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                <path d="M8 16H3v5" />
            </svg>
            Reset
        </a>
        @endif

        <span class="spacer"></span>
        <span class="small muted" id="kdgCount">{{ $kandangs->count() }} kandang</span>
    </form>

    @if($kandangs->isEmpty())
    @php
    $isFiltered = request()->filled('q') || (request()->filled('status') && request('status') !== 'all');
    @endphp
    <div class="empty-state">
        <div class="empty-ico">
            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path
                    d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z" />
                <path d="M6 18h12" />
                <path d="M6 14h12" />
                <rect width="12" height="12" x="6" y="10" />
            </svg>
        </div>
        <div class="empty-title">
            {{ $isFiltered ? 'Tidak ada kandang yang cocok' : 'Belum ada data kandang' }}
        </div>
        <div class="empty-desc">
            {{ $isFiltered ? 'Coba ubah kata kunci atau filter status.' : 'Mulai dengan menambahkan kandang pertama Anda.' }}
        </div>
        <button type="button" class="btn btn-primary" onclick="openModalById('modalTambahKandang')">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="M12 5v14" />
            </svg>
            Tambah Kandang
        </button>
    </div>
    @else
    <div class="table-scroll">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kandang</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th class="num">Aksi</th>
                </tr>
            </thead>
            <tbody id="kdgTableBody">
                @foreach($kandangs as $k)
                @php
                $pakan30 = (float) ($k->pakan_30d ?? 0);
                $butir30 = (int) ($k->butir_30d ?? 0);
                $berat30 = (float) ($k->berat_30d ?? 0);
                $fcr30 = $berat30 > 0 ? round($pakan30 / $berat30, 2) : null;

                $kandangPayload = [
                'id' => $k->id,
                'kode' => $k->kode,
                'nama' => $k->nama,
                'kapasitas' => (int) ($k->kapasitas ?? 0),
                'keterangan' => $k->keterangan ?? '',
                'status' => $k->status,
                'dibuat' => $k->created_at ? $k->created_at->translatedFormat('d F Y') : '—',
                'pakan_30d' => $pakan30,
                'butir_30d' => $butir30,
                'berat_30d' => $berat30,
                'fcr_30d' => $fcr30,
                'pakan_count' => (int) ($k->penggunaan_pakans_count ?? 0),
                'telur_count' => (int) ($k->produksi_telurs_count ?? 0),
                'update_url' => route('kandang.update', $k),
                'destroy_url' => route('kandang.destroy', $k),
                ];
                @endphp
                <tr data-search="{{ strtolower($k->kode . ' ' . $k->nama) }}">
                    <td><span class="chip chip-lime">{{ $k->kode }}</span></td>
                    <td><span class="strong">{{ $k->nama }}</span></td>
                    <td>
                        <div class="clamp" title="{{ $k->keterangan }}">
                            @if($k->keterangan)
                            {{ $k->keterangan }}
                            @else
                            <span class="muted">—</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="chip {{ $k->status === 'Aktif' ? 'chip-green' : 'chip-gray' }} chip-dot">
                            {{ $k->status }}
                        </span>
                    </td>
                    <td>{{ $k->created_at ? $k->created_at->translatedFormat('d F Y') : '—' }}</td>
                    <td>
                        <div class="row-actions">
                            <button type="button" class="act-btn lime" title="Detail"
                                onclick='openKandangDetail(@json($kandangPayload))'>
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                            <button type="button" class="act-btn" title="Edit"
                                onclick='openKandangEdit(@json($kandangPayload))'>
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z" />
                                </svg>
                            </button>
                            <button type="button" class="act-btn danger" title="Hapus"
                                onclick='openKandangDelete(@json($kandangPayload))'>
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                    <line x1="10" x2="10" y1="11" y2="17" />
                                    <line x1="14" x2="14" y1="11" y2="17" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="tbl-note">
        Menampilkan {{ $kandangs->count() }} dari {{ $totalKandang }} kandang terdaftar.
    </div>
    @endif
</div>

{{-- ============================================================
         MODAL 1: TAMBAH KANDANG
         ============================================================ --}}
<div class="modal-overlay" id="modalTambahKandang" style="display:none"
    onclick="if(event.target === this) closeModalById('modalTambahKandang')">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-head">
            <div>
                <div class="modal-title">Tambah Kandang</div>
                <div class="modal-sub">Lengkapi informasi kandang baru</div>
            </div>
            <button type="button" class="modal-x" onclick="closeModalById('modalTambahKandang')" aria-label="Tutup">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form action="{{ route('kandang.store') }}" method="POST" novalidate>
            @csrf
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field {{ $errors->createKandang->has('kode') ? 'has-error' : '' }}">
                        <label>Kode Kandang <span class="req">*</span></label>
                        <input type="text" name="kode"
                            class="input {{ $errors->createKandang->has('kode') ? 'invalid' : '' }}"
                            placeholder="cth: KDG-04" value="{{ old('kode', $nextKode) }}" required>
                        <div class="field-error">{{ $errors->createKandang->first('kode') }}</div>
                    </div>

                    <div class="field {{ $errors->createKandang->has('status') ? 'has-error' : '' }}">
                        <label>Status Kandang</label>
                        <select name="status" class="input">
                            <option value="Aktif" {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="Nonaktif" {{ old('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                        <div class="field-error">{{ $errors->createKandang->first('status') }}</div>
                    </div>

                    <div class="field full {{ $errors->createKandang->has('nama') ? 'has-error' : '' }}">
                        <label>Nama Kandang <span class="req">*</span></label>
                        <input type="text" name="nama"
                            class="input {{ $errors->createKandang->has('nama') ? 'invalid' : '' }}"
                            placeholder="cth: Kandang 04 — Blok Selatan" value="{{ old('nama') }}" required>
                        <div class="field-error">{{ $errors->createKandang->first('nama') }}</div>
                    </div>

                    <div class="field full {{ $errors->createKandang->has('kapasitas') ? 'has-error' : '' }}">
                        <label>Kapasitas (Ekor)</label>
                        <input type="number" name="kapasitas" min="0" class="input" placeholder="cth: 1000"
                            value="{{ old('kapasitas') }}">
                        <div class="field-error">{{ $errors->createKandang->first('kapasitas') }}</div>
                    </div>

                    <div class="field full {{ $errors->createKandang->has('keterangan') ? 'has-error' : '' }}">
                        <label>Keterangan</label>
                        <textarea name="keterangan" maxlength="200"
                            class="input {{ $errors->createKandang->has('keterangan') ? 'invalid' : '' }}"
                            placeholder="Cth: populasi, fase produksi, catatan khusus…">{{ old('keterangan') }}</textarea>
                        <div class="form-hint">Maksimal 200 karakter.</div>
                        <div class="field-error">{{ $errors->createKandang->first('keterangan') }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-ghost"
                    onclick="closeModalById('modalTambahKandang')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                        <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                    </svg>
                    Simpan Kandang
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
         MODAL 2: UBAH DATA KANDANG
         ============================================================ --}}
<div class="modal-overlay" id="modalEditKandang" style="display:none"
    onclick="if(event.target === this) closeModalById('modalEditKandang')">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-head">
            <div>
                <div class="modal-title">Ubah Data Kandang</div>
                <div class="modal-sub" id="editKdgSub">KDG-01</div>
            </div>
            <button type="button" class="modal-x" onclick="closeModalById('modalEditKandang')" aria-label="Tutup">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form id="formEditKandang" action="{{ old('_edit_action', '#') }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" name="_edit_action" id="editActionHidden" value="{{ old('_edit_action') }}">

            <div class="modal-body">
                <div class="form-grid">
                    <div class="field {{ $errors->editKandang->has('kode') ? 'has-error' : '' }}">
                        <label>Kode Kandang <span class="req">*</span></label>
                        <input type="text" name="kode" id="editKode"
                            class="input {{ $errors->editKandang->has('kode') ? 'invalid' : '' }}"
                            value="{{ old('kode') }}" required>
                        <div class="field-error">{{ $errors->editKandang->first('kode') }}</div>
                    </div>

                    <div class="field {{ $errors->editKandang->has('status') ? 'has-error' : '' }}">
                        <label>Status Kandang</label>
                        <select name="status" id="editStatus" class="input">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                        <div class="field-error">{{ $errors->editKandang->first('status') }}</div>
                    </div>

                    <div class="field full {{ $errors->editKandang->has('nama') ? 'has-error' : '' }}">
                        <label>Nama Kandang <span class="req">*</span></label>
                        <input type="text" name="nama" id="editNama"
                            class="input {{ $errors->editKandang->has('nama') ? 'invalid' : '' }}"
                            value="{{ old('nama') }}" required>
                        <div class="field-error">{{ $errors->editKandang->first('nama') }}</div>
                    </div>

                    <div class="field full {{ $errors->editKandang->has('kapasitas') ? 'has-error' : '' }}">
                        <label>Kapasitas (Ekor)</label>
                        <input type="number" name="kapasitas" id="editKapasitas" min="0" class="input"
                            value="{{ old('kapasitas') }}">
                        <div class="field-error">{{ $errors->editKandang->first('kapasitas') }}</div>
                    </div>

                    <div class="field full {{ $errors->editKandang->has('keterangan') ? 'has-error' : '' }}">
                        <label>Keterangan</label>
                        <textarea name="keterangan" id="editKeterangan" maxlength="200"
                            class="input {{ $errors->editKandang->has('keterangan') ? 'invalid' : '' }}">{{ old('keterangan') }}</textarea>
                        <div class="form-hint">Maksimal 200 karakter.</div>
                        <div class="field-error">{{ $errors->editKandang->first('keterangan') }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalEditKandang')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                        <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
         MODAL 3: DETAIL KANDANG & PERFORMA 30 HARI TERAKHIR
         ============================================================ --}}
<div class="modal-overlay" id="modalDetailKandang" style="display:none"
    onclick="if(event.target === this) closeModalById('modalDetailKandang')">
    <div class="modal wide" role="dialog" aria-modal="true">
        <div class="modal-head">
            <div>
                <div class="modal-title">Detail Kandang</div>
                <div class="modal-sub" id="detKdgHeaderSub"></div>
            </div>
            <button type="button" class="modal-x" onclick="closeModalById('modalDetailKandang')" aria-label="Tutup">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <div class="modal-body">
            <div class="dl">
                <div class="dl-row"><span class="k">Nama Kandang</span><span class="v" id="detKdgNama">—</span></div>
                <div class="dl-row"><span class="k">Kode</span><span class="v" id="detKdgKode">—</span></div>
                <div class="dl-row"><span class="k">Status</span><span class="v" id="detKdgStatus">—</span></div>
                <div class="dl-row"><span class="k">Kapasitas</span><span class="v" id="detKdgKapasitas">—</span></div>
                <div class="dl-row"><span class="k">Keterangan</span><span class="v" id="detKdgKet"
                        style="max-width:300px;text-align:right">—</span></div>
                <div class="dl-row"><span class="k">Dibuat</span><span class="v" id="detKdgDibuat">—</span></div>
            </div>

            <div class="mt-16"
                style="font-size:12px;font-weight:700;color:var(--ink-3);letter-spacing:.07em;text-transform:uppercase">
                Performa 30 hari terakhir
            </div>
            <div class="mt-8" style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                <div class="card card-pad" style="padding:12px 14px;box-shadow:none">
                    <div class="stat-label">Pakan</div>
                    <div class="stat-value" style="font-size:19px"><span id="detPakan30">0</span> <span
                            class="unit">kg</span></div>
                </div>
                <div class="card card-pad" style="padding:12px 14px;box-shadow:none">
                    <div class="stat-label">Telur</div>
                    <div class="stat-value" style="font-size:19px"><span id="detButir30">0</span> <span
                            class="unit">butir</span></div>
                </div>
                <div class="card card-pad" style="padding:12px 14px;box-shadow:none">
                    <div class="stat-label">Berat Telur</div>
                    <div class="stat-value" style="font-size:19px"><span id="detBerat30">0</span> <span
                            class="unit">kg</span></div>
                </div>
                <div class="card card-pad" style="padding:12px 14px;box-shadow:none">
                    <div class="stat-label">FCR 30 hari</div>
                    <div class="stat-value" style="font-size:19px" id="detFcr30">—</div>
                </div>
            </div>
        </div>

        <div class="modal-foot">
            <button type="button" class="btn btn-ghost" onclick="closeModalById('modalDetailKandang')">Tutup</button>
            <button type="button" class="btn btn-primary" id="btnDetailToEdit">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z" />
                </svg>
                Ubah Kandang
            </button>
        </div>
    </div>
</div>

{{-- ============================================================
         MODAL 4: KONFIRMASI HAPUS KANDANG
         ============================================================ --}}
<div class="modal-overlay" id="modalHapusKandang" style="display:none"
    onclick="if(event.target === this) closeModalById('modalHapusKandang')">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-body" style="padding-top:22px">
            <div class="confirm-ico">
                <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18" />
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                    <line x1="10" x2="10" y1="11" y2="17" />
                    <line x1="14" x2="14" y1="11" y2="17" />
                </svg>
            </div>
            <div class="confirm-title" id="delKdgTitle">Hapus Kandang?</div>
            <div class="confirm-msg" id="delKdgMsg">Data kandang yang dihapus tidak dapat dikembalikan.</div>

            <form id="formDeleteKandang" action="#" method="POST" class="flex mt-20" style="justify-content:flex-end">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalHapusKandang')">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

{{-- Penanda Flash Message & Validasi Error (dibaca otomatis oleh public/js/modal.js) --}}
@php
$autoModal = '';
if ($errors->createKandang->any()) {
$autoModal = 'modalTambahKandang';
} elseif ($errors->editKandang->any()) {
$autoModal = 'modalEditKandang';
}
$flashType = session('error') ? 'error' : (session('success') ? 'success' : '');
$flashMsg = session('error') ?? session('success') ?? '';
@endphp
<div id="pageFlashData" data-modal="{{ $autoModal }}" data-toast-type="{{ $flashType }}"
    data-toast-msg="{{ $flashMsg }}" hidden></div>
@endsection

@push('scripts')
<script src="{{ asset('js/modal.js') }}"></script>
@endpush