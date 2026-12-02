@extends('layouts.app')

@section('title', 'Penggunaan Pakan — ARKA FARM')
@section('page_title', 'Penggunaan Pakan')

@section('content')
@php
$fmtKg = fn ($val) => rtrim(rtrim(number_format((float) $val, 2, ',', '.'), '0'), ',');
$isFiltered = request()->filled('q')
|| (request()->filled('kandang_id') && request('kandang_id') !== 'all')
|| request()->filled('from')
|| request()->filled('to');
@endphp

{{-- Page Header --}}
<div class="page-head">
    <div>
        <div class="page-title">Penggunaan Pakan</div>
        <div class="page-desc">Pencatatan pakan harian per kandang — menjadi komponen perhitungan FCR.</div>
    </div>
    <button type="button" class="btn btn-primary" onclick="openModalById('modalTambahPakan')">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14" />
            <path d="M12 5v14" />
        </svg>
        Tambah Penggunaan Pakan
    </button>
</div>

{{-- Card Utama: Toolbar Filter + Tabel --}}
<div class="card">
    <form method="GET" action="{{ route('pakan.index') }}" id="fdFilterForm" class="toolbar">
        <div class="search-box">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input type="text" name="q" id="fdQ" placeholder="Cari catatan / kandang…" value="{{ request('q') }}"
                autocomplete="off">
        </div>

        <select name="kandang_id" class="input" id="fdKdg" style="width:auto;max-width:220px"
            onchange="this.form.submit()">
            <option value="all" {{ request('kandang_id', 'all') === 'all' ? 'selected' : '' }}>Semua Kandang</option>
            @foreach($kandangs as $k)
            <option value="{{ $k->id }}" {{ (string) request('kandang_id') === (string) $k->id ? 'selected' : '' }}>
                {{ $k->kode }} · {{ $k->nama }}
            </option>
            @endforeach
        </select>

        <input type="date" name="from" id="fdFrom" class="input" style="width:auto" value="{{ request('from') }}"
            title="Tanggal awal" onchange="this.form.submit()">

        <span class="muted small">s.d.</span>

        <input type="date" name="to" id="fdTo" class="input" style="width:auto" value="{{ request('to') }}"
            title="Tanggal akhir" onchange="this.form.submit()">

        @if($isFiltered)
        <a href="{{ route('pakan.index') }}" class="btn btn-ghost btn-sm" title="Reset Filter">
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
        <span class="small muted" id="fdSummary">Total: {{ $fmtKg($totalKg) }} kg</span>
    </form>

    @if($pakans->isEmpty())
    <div class="empty-state">
        <div class="empty-ico">
            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 22 16 8" />
                <path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                <path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                <path d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
                <path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z" />
            </svg>
        </div>
        <div class="empty-title">Belum ada catatan penggunaan pakan</div>
        <div class="empty-desc">
            {{ $isFiltered
                        ? 'Tidak ada data yang cocok dengan filter saat ini.'
                        : 'Catat penggunaan pakan pertama Anda agar dapat dihitung FCR-nya.' }}
        </div>
        <button type="button" class="btn btn-primary" onclick="openModalById('modalTambahPakan')">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="M12 5v14" />
            </svg>
            Tambah Penggunaan Pakan
        </button>
    </div>
    @else
    <div class="table-scroll">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kandang</th>
                    <th class="num">Jumlah Pakan</th>
                    <th>Catatan</th>
                    <th class="num">Aksi</th>
                </tr>
            </thead>
            <tbody id="fdTableBody">
                @foreach($pakans as $r)
                @php
                $tglObj = $r->tanggal->copy()->locale('id');
                $tglNoday = $tglObj->translatedFormat('d F Y');
                $tglHari = $tglObj->translatedFormat('l');
                $tglFull = $tglHari . ', ' . $tglNoday;
                $kandangNama = $r->kandang ? $r->kandang->nama : '(kandang terhapus)';
                $kandangKode = $r->kandang ? $r->kandang->kode : '';
                $jumlahFmt = $fmtKg($r->jumlah_kg);

                $pakanPayload = [
                'id' => $r->id,
                'tanggal_iso' => $r->tanggal->format('Y-m-d'),
                'tanggal_full' => $tglFull,
                'kandang_id' => $r->kandang_id,
                'kandang_nama' => $kandangNama,
                'jumlah_kg' => (float) $r->jumlah_kg,
                'jumlah_fmt' => $jumlahFmt,
                'keterangan' => $r->keterangan ?? '',
                'pencatat' => $r->user ? $r->user->name : '—',
                'waktu_catat' => $r->created_at ? $r->created_at->copy()->locale('id')->translatedFormat('d M, H:i') :
                '—',
                'update_url' => route('pakan.update', $r),
                'destroy_url' => route('pakan.destroy', $r),
                ];
                @endphp
                <tr data-search="{{ strtolower(($r->keterangan ?? '') . ' ' . $kandangNama . ' ' . $kandangKode) }}"
                    data-kg="{{ (float) $r->jumlah_kg }}">
                    <td>
                        <span class="strong">{{ $tglNoday }}</span>
                        <div class="cell-sub">{{ $tglHari }}</div>
                    </td>
                    <td>{{ $kandangNama }}</td>
                    <td class="num">
                        <span class="strong">{{ $jumlahFmt }} kg</span>
                    </td>
                    <td>
                        <div class="clamp" title="{{ $r->keterangan }}">
                            @if($r->keterangan)
                            {{ $r->keterangan }}
                            @else
                            <span class="muted">—</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="row-actions">
                            <button type="button" class="act-btn lime" title="Detail"
                                onclick='openPakanDetail(@json($pakanPayload))'>
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                            <button type="button" class="act-btn" title="Edit"
                                onclick='openPakanEdit(@json($pakanPayload))'>
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z" />
                                </svg>
                            </button>
                            <button type="button" class="act-btn danger" title="Hapus"
                                onclick='openPakanDelete(@json($pakanPayload))'>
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
        Menampilkan {{ $pakans->count() }} catatan · total {{ $fmtKg($totalKg) }} kg pakan. Data ini otomatis menjadi
        komponen perhitungan FCR.
    </div>
    @endif
</div>

{{-- ============================================================
         MODAL 1: TAMBAH PENGGUNAAN PAKAN
         ============================================================ --}}
<div class="modal-overlay" id="modalTambahPakan" style="display:none"
    onclick="if(event.target === this) closeModalById('modalTambahPakan')">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-head">
            <div>
                <div class="modal-title">Tambah Penggunaan Pakan</div>
                <div class="modal-sub">Catat pakan yang digunakan hari ini</div>
            </div>
            <button type="button" class="modal-x" onclick="closeModalById('modalTambahPakan')" aria-label="Tutup">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form action="{{ route('pakan.store') }}" method="POST" novalidate>
            @csrf
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field {{ $errors->createPakan->has('tanggal') ? 'has-error' : '' }}">
                        <label>Tanggal Penggunaan <span class="req">*</span></label>
                        <input type="date" name="tanggal"
                            class="input {{ $errors->createPakan->has('tanggal') ? 'invalid' : '' }}"
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}" required>
                        <div class="field-error">{{ $errors->createPakan->first('tanggal') }}</div>
                    </div>

                    <div class="field {{ $errors->createPakan->has('kandang_id') ? 'has-error' : '' }}">
                        <label>Kandang <span class="req">*</span></label>
                        <select name="kandang_id"
                            class="input {{ $errors->createPakan->has('kandang_id') ? 'invalid' : '' }}" required>
                            <option value="">— Pilih kandang —</option>
                            @foreach($kandangs as $k)
                            <option value="{{ $k->id }}"
                                {{ (string) old('kandang_id') === (string) $k->id ? 'selected' : '' }}>
                                {{ $k->kode }} · {{ $k->nama }}
                            </option>
                            @endforeach
                        </select>
                        <div class="field-error">{{ $errors->createPakan->first('kandang_id') }}</div>
                    </div>

                    <div class="field {{ $errors->createPakan->has('jumlah_kg') ? 'has-error' : '' }}">
                        <label>Jumlah Pakan (kg) <span class="req">*</span></label>
                        <input type="number" name="jumlah_kg" min="0.01" step="0.01"
                            class="input {{ $errors->createPakan->has('jumlah_kg') ? 'invalid' : '' }}"
                            placeholder="cth: 120" value="{{ old('jumlah_kg') }}" required>
                        <div class="form-hint">Satuan kilogram (kg) — dipakai untuk perhitungan FCR.</div>
                        <div class="field-error">{{ $errors->createPakan->first('jumlah_kg') }}</div>
                    </div>

                    <div class="field {{ $errors->createPakan->has('keterangan') ? 'has-error' : '' }}">
                        <label>Catatan Tambahan</label>
                        <textarea name="keterangan" maxlength="200"
                            class="input {{ $errors->createPakan->has('keterangan') ? 'invalid' : '' }}"
                            placeholder="Opsional — cth: pakan diganti batch baru…">{{ old('keterangan') }}</textarea>
                        <div class="field-error">{{ $errors->createPakan->first('keterangan') }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalTambahPakan')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                        <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                    </svg>
                    Simpan Catatan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
         MODAL 2: UBAH CATATAN PAKAN
         ============================================================ --}}
<div class="modal-overlay" id="modalEditPakan" style="display:none"
    onclick="if(event.target === this) closeModalById('modalEditPakan')">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-head">
            <div>
                <div class="modal-title">Ubah Catatan Pakan</div>
                <div class="modal-sub" id="editPakanSub">—</div>
            </div>
            <button type="button" class="modal-x" onclick="closeModalById('modalEditPakan')" aria-label="Tutup">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form id="formEditPakan" action="{{ old('_edit_action', '#') }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" name="_edit_action" id="editPakanActionHidden" value="{{ old('_edit_action') }}">

            <div class="modal-body">
                <div class="form-grid">
                    <div class="field {{ $errors->editPakan->has('tanggal') ? 'has-error' : '' }}">
                        <label>Tanggal Penggunaan <span class="req">*</span></label>
                        <input type="date" name="tanggal" id="editPakanTanggal"
                            class="input {{ $errors->editPakan->has('tanggal') ? 'invalid' : '' }}"
                            value="{{ old('tanggal') }}" required>
                        <div class="field-error">{{ $errors->editPakan->first('tanggal') }}</div>
                    </div>

                    <div class="field {{ $errors->editPakan->has('kandang_id') ? 'has-error' : '' }}">
                        <label>Kandang <span class="req">*</span></label>
                        <select name="kandang_id" id="editPakanKandang"
                            class="input {{ $errors->editPakan->has('kandang_id') ? 'invalid' : '' }}" required>
                            <option value="">— Pilih kandang —</option>
                            @foreach($kandangs as $k)
                            <option value="{{ $k->id }}"
                                {{ (string) old('kandang_id') === (string) $k->id ? 'selected' : '' }}>
                                {{ $k->kode }} · {{ $k->nama }}
                            </option>
                            @endforeach
                        </select>
                        <div class="field-error">{{ $errors->editPakan->first('kandang_id') }}</div>
                    </div>

                    <div class="field {{ $errors->editPakan->has('jumlah_kg') ? 'has-error' : '' }}">
                        <label>Jumlah Pakan (kg) <span class="req">*</span></label>
                        <input type="number" name="jumlah_kg" id="editPakanJumlah" min="0.01" step="0.01"
                            class="input {{ $errors->editPakan->has('jumlah_kg') ? 'invalid' : '' }}"
                            value="{{ old('jumlah_kg') }}" required>
                        <div class="form-hint">Satuan kilogram (kg) — dipakai untuk perhitungan FCR.</div>
                        <div class="field-error">{{ $errors->editPakan->first('jumlah_kg') }}</div>
                    </div>

                    <div class="field {{ $errors->editPakan->has('keterangan') ? 'has-error' : '' }}">
                        <label>Catatan Tambahan</label>
                        <textarea name="keterangan" id="editPakanCatatan" maxlength="200"
                            class="input {{ $errors->editPakan->has('keterangan') ? 'invalid' : '' }}">{{ old('keterangan') }}</textarea>
                        <div class="field-error">{{ $errors->editPakan->first('keterangan') }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalEditPakan')">Batal</button>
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
         MODAL 3: DETAIL PENGGUNAAN PAKAN
         ============================================================ --}}
<div class="modal-overlay" id="modalDetailPakan" style="display:none"
    onclick="if(event.target === this) closeModalById('modalDetailPakan')">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-head">
            <div>
                <div class="modal-title">Detail Penggunaan Pakan</div>
                <div class="modal-sub" id="detPakanSub">—</div>
            </div>
            <button type="button" class="modal-x" onclick="closeModalById('modalDetailPakan')" aria-label="Tutup">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <div class="modal-body">
            <div class="dl">
                <div class="dl-row"><span class="k">Tanggal</span><span class="v" id="detPakanTanggal">—</span></div>
                <div class="dl-row"><span class="k">Kandang</span><span class="v" id="detPakanKandang">—</span></div>
                <div class="dl-row"><span class="k">Jumlah Pakan</span><span class="v" id="detPakanJumlah">—</span>
                </div>
                <div class="dl-row"><span class="k">Catatan</span><span class="v" id="detPakanCatatan"
                        style="max-width:280px;text-align:right">—</span></div>
                <div class="dl-row"><span class="k">Dicatat oleh</span><span class="v" id="detPakanUser">—</span></div>
                <div class="dl-row"><span class="k">Waktu catat</span><span class="v" id="detPakanWaktu">—</span></div>
            </div>
        </div>

        <div class="modal-foot">
            <button type="button" class="btn btn-ghost" onclick="closeModalById('modalDetailPakan')">Tutup</button>
            <button type="button" class="btn btn-primary" id="btnDetailPakanToEdit">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z" />
                </svg>
                Ubah
            </button>
        </div>
    </div>
</div>

{{-- ============================================================
         MODAL 4: KONFIRMASI HAPUS CATATAN PAKAN
         ============================================================ --}}
<div class="modal-overlay" id="modalHapusPakan" style="display:none"
    onclick="if(event.target === this) closeModalById('modalHapusPakan')">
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
            <div class="confirm-title">Hapus catatan pakan?</div>
            <div class="confirm-msg" id="delPakanMsg">Catatan pakan akan dihapus dan nilai FCR akan dihitung ulang.
            </div>

            <form id="formDeletePakan" action="#" method="POST" class="flex mt-20" style="justify-content:flex-end">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalHapusPakan')">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

{{-- Penanda Flash Message & Validasi Error (dibaca otomatis oleh public/js/modal.js) --}}
@php
$autoModal = '';
if ($errors->createPakan->any()) {
$autoModal = 'modalTambahPakan';
} elseif ($errors->editPakan->any()) {
$autoModal = 'modalEditPakan';
}
$flashType = session('error') ? 'error' : (session('success') ? 'success' : '');
$flashMsg = session('error') ?? session('success') ?? '';
@endphp
<div id="pageFlashData" data-modal="{{ $autoModal }}" data-toast-type="{{ $flashType }}"
    data-toast-msg="{{ $flashMsg }}" hidden></div>
@endsection

@push('scripts')
<script src="{{ asset('js/modal.js') }}"></script>
<script src="{{ asset('js/pakan.js') }}"></script>
@endpush