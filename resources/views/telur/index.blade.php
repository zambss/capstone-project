@extends('layouts.app')

@section('title', 'Produksi Telur — ARKA FARM')
@section('page_title', 'Produksi Telur')

@section('content')
<div class="card">
    {{-- Header Kartu --}}
    <div class="card-head">
        <div>
            <h2 class="card-title">Catatan Produksi Telur</h2>
            <p class="card-sub" id="egSummary">
                Total: {{ number_format($totalButir, 0, ',', '.') }} butir ·
                {{ rtrim(rtrim(number_format($totalBerat, 2, ',', '.'), '0'), ',') }} kg
            </p>
        </div>
        <div class="flex" style="gap:8px; flex-wrap:wrap">
            <button type="button" class="btn btn-primary" onclick="openModalById('modalTambahTelur')">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                Catat Produksi Telur
            </button>
        </div>
    </div>

    {{-- Bar Filter & Pencarian --}}
    <form method="GET" action="{{ route('telur.index') }}" class="filter-bar">
        <div class="search-box" style="flex:1; min-width:210px">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input type="text" id="egQ" name="q" value="{{ request('q') }}"
                placeholder="Cari kandang atau catatan panen..." autocomplete="off">
        </div>

        <select name="kandang_id" class="select" aria-label="Filter Kandang">
            <option value="all" {{ request('kandang_id', 'all') === 'all' ? 'selected' : '' }}>Semua Kandang</option>
            @foreach ($kandangs as $k)
            <option value="{{ $k->id }}" {{ (string) request('kandang_id') === (string) $k->id ? 'selected' : '' }}>
                {{ $k->nama }} ({{ $k->kode }})
            </option>
            @endforeach
        </select>

        <input type="date" name="from" value="{{ request('from') }}" class="input" style="width:auto"
            aria-label="Dari tanggal">
        <span class="muted" style="font-size:12.5px">s/d</span>
        <input type="date" name="to" value="{{ request('to') }}" class="input" style="width:auto"
            aria-label="Sampai tanggal">

        <button type="submit" class="btn btn-ghost">Terapkan</button>

        @if (request()->hasAny(['q', 'kandang_id', 'from', 'to']) && (request('q') || (request('kandang_id') &&
        request('kandang_id') !== 'all') || request('from') || request('to')))
        <a href="{{ route('telur.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    {{-- Tabel Data Produksi Telur --}}
    @if ($telurs->isEmpty())
    <div class="empty-state">
        <div class="empty-ico">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 2C8 2 4 8.5 4 13.5a8 8 0 0 0 16 0C20 8.5 16 2 12 2Z" />
            </svg>
        </div>
        <div class="empty-title">Belum ada catatan produksi telur</div>
        <p class="empty-sub">Catat hasil panen telur harian per kandang untuk memantau bobot dan perhitungan FCR.</p>
        <button type="button" class="btn btn-primary" onclick="openModalById('modalTambahTelur')">
            Catat Produksi Pertama
        </button>
    </div>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kandang</th>
                    <th style="text-align:right">Jumlah Butir</th>
                    <th style="text-align:right">Berat Bersih</th>
                    <th style="text-align:right">Telur Rusak</th>
                    <th>Catatan</th>
                    <th>Dicatat Oleh</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody id="egTableBody">
                @foreach ($telurs as $row)
                @php
                $butirFmt = number_format($row->jumlah_butir, 0, ',', '.');
                $beratFmt = rtrim(rtrim(number_format((float) $row->berat_kg, 2, ',', '.'), '0'), ',');
                $rusakFmt = number_format((int) $row->telur_rusak, 0, ',', '.');
                $kdgNama = $row->kandang->nama ?? 'Kandang Terhapus';
                $kdgKode = $row->kandang->kode ?? '-';
                $tglFull = $row->tanggal->locale('id')->translatedFormat('d M Y');
                $tglIso = $row->tanggal->toDateString();
                $pencatat = $row->user->name ?? 'Operator';
                $waktuCat = $row->created_at ? $row->created_at->locale('id')->translatedFormat('d M Y, H:i') : '—';

                $payload = [
                'id' => $row->id,
                'tanggal_full' => $tglFull,
                'tanggal_iso' => $tglIso,
                'kandang_id' => $row->kandang_id,
                'kandang_nama' => $kdgNama . ' (' . $kdgKode . ')',
                'jumlah_butir' => (int) $row->jumlah_butir,
                'butir_fmt' => $butirFmt,
                'berat_kg' => (float) $row->berat_kg,
                'berat_fmt' => $beratFmt,
                'telur_rusak' => (int) $row->telur_rusak,
                'rusak_fmt' => $rusakFmt,
                'keterangan' => $row->keterangan ?? '',
                'pencatat' => $pencatat,
                'waktu_catat' => $waktuCat,
                'update_url' => route('telur.update', $row->id),
                'destroy_url' => route('telur.destroy', $row->id),
                ];
                @endphp
                <tr data-search="{{ strtolower($kdgNama . ' ' . $kdgKode . ' ' . ($row->keterangan ?? '') . ' ' . $tglFull) }}"
                    data-butir="{{ (int) $row->jumlah_butir }}" data-berat="{{ (float) $row->berat_kg }}">
                    <td style="font-weight:600; white-space:nowrap">{{ $tglFull }}</td>
                    <td>
                        <span style="font-weight:600">{{ $kdgNama }}</span>
                        <span class="muted" style="font-size:12px">({{ $kdgKode }})</span>
                    </td>
                    <td style="text-align:right; font-weight:700; white-space:nowrap">
                        {{ $butirFmt }} butir
                    </td>
                    <td style="text-align:right; font-weight:600; white-space:nowrap">
                        {{ $beratFmt }} kg
                    </td>
                    <td style="text-align:right; white-space:nowrap">
                        @if ((int) $row->telur_rusak > 0)
                        <span class="chip chip-amber">{{ $rusakFmt }} butir</span>
                        @else
                        <span class="muted">0</span>
                        @endif
                    </td>
                    <td class="muted">{{ $row->keterangan ?: '—' }}</td>
                    <td class="muted" style="white-space:nowrap">{{ $pencatat }}</td>
                    <td>
                        <div class="row-actions">
                            {{-- Tombol Detail --}}
                            <button type="button" class="icon-btn" title="Detail" data-egg='@json($payload)'
                                onclick="openTelurDetail(JSON.parse(this.dataset.egg))">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>

                            {{-- Tombol Edit --}}
                            <button type="button" class="icon-btn" title="Edit" data-egg='@json($payload)'
                                onclick="openTelurEdit(JSON.parse(this.dataset.egg))">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                </svg>
                            </button>

                            {{-- Tombol Hapus --}}
                            <button type="button" class="icon-btn danger" title="Hapus" data-egg='@json($payload)'
                                onclick="openTelurDelete(JSON.parse(this.dataset.egg))">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- ============================================================
         MODAL 1: TAMBAH PRODUKSI TELUR
         ============================================================ --}}
<div id="modalTambahTelur" class="modal-overlay" style="display:none"
    onclick="if(event.target===this) closeModalById('modalTambahTelur')">
    <div class="modal-card">
        <div class="modal-head">
            <div>
                <div class="modal-title">Catat Produksi Telur</div>
                <div class="modal-sub">Input hasil panen telur harian per kandang</div>
            </div>
            <button type="button" class="icon-btn" onclick="closeModalById('modalTambahTelur')" aria-label="Tutup">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('telur.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field">
                        <label class="label" for="addTelurTanggal">Tanggal Panen <span class="req">*</span></label>
                        <input type="date" id="addTelurTanggal" name="tanggal" class="input"
                            value="{{ old('tanggal', now()->toDateString()) }}" required>
                        @error('tanggal', 'createTelur')
                        <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="addTelurKandang">Kandang <span class="req">*</span></label>
                        <select id="addTelurKandang" name="kandang_id" class="select" required>
                            <option value="">— Pilih Kandang —</option>
                            @foreach ($kandangs as $k)
                            <option value="{{ $k->id }}"
                                {{ (string) old('kandang_id') === (string) $k->id ? 'selected' : '' }}>
                                {{ $k->nama }} ({{ $k->kode }})
                            </option>
                            @endforeach
                        </select>
                        @error('kandang_id', 'createTelur')
                        <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid" style="margin-top:12px">
                    <div class="field">
                        <label class="label" for="addTelurButir">Jumlah Butir <span class="req">*</span></label>
                        <input type="number" id="addTelurButir" name="jumlah_butir" class="input" min="1" step="1"
                            placeholder="Contoh: 720" value="{{ old('jumlah_butir') }}" required>
                        @error('jumlah_butir', 'createTelur')
                        <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="addTelurBerat">Berat Bersih (kg) <span class="req">*</span></label>
                        <input type="number" id="addTelurBerat" name="berat_kg" class="input" min="0.01" step="0.01"
                            placeholder="Contoh: 43.2" value="{{ old('berat_kg') }}" required>
                        @error('berat_kg', 'createTelur')
                        <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="muted" id="addTelurAvgHint" style="font-size:12px; margin-top:6px">
                    Rata-rata bobot otomatis dihitung dari jumlah butir &amp; berat bersih.
                </div>

                <div class="field" style="margin-top:12px">
                    <label class="label" for="addTelurRusak">Telur Rusak / Retak (butir)</label>
                    <input type="number" id="addTelurRusak" name="telur_rusak" class="input" min="0" step="1"
                        placeholder="0" value="{{ old('telur_rusak', 0) }}">
                    @error('telur_rusak', 'createTelur')
                    <div class="err-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field" style="margin-top:12px">
                    <label class="label" for="addTelurCatatan">Catatan (opsional)</label>
                    <input type="text" id="addTelurCatatan" name="keterangan" class="input" maxlength="200"
                        placeholder="Contoh: Panen pagi & sore, kualitas cangkang baik" value="{{ old('keterangan') }}">
                    @error('keterangan', 'createTelur')
                    <div class="err-msg">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalTambahTelur')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Catatan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
         MODAL 2: DETAIL PRODUKSI TELUR
         ============================================================ --}}
<div id="modalDetailTelur" class="modal-overlay" style="display:none"
    onclick="if(event.target===this) closeModalById('modalDetailTelur')">
    <div class="modal-card">
        <div class="modal-head">
            <div>
                <div class="modal-title">Detail Produksi Telur</div>
                <div class="modal-sub" id="detTelurSub">—</div>
            </div>
            <button type="button" class="icon-btn" onclick="closeModalById('modalDetailTelur')" aria-label="Tutup">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <div class="modal-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-k">Tanggal Panen</div>
                    <div class="detail-v" id="detTelurTanggal">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-k">Kandang</div>
                    <div class="detail-v" id="detTelurKandang">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-k">Jumlah Butir</div>
                    <div class="detail-v" id="detTelurButir">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-k">Berat Bersih</div>
                    <div class="detail-v" id="detTelurBerat">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-k">Rata-rata per Butir</div>
                    <div class="detail-v" id="detTelurRata">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-k">Telur Rusak</div>
                    <div class="detail-v" id="detTelurRusak">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-k">Dicatat Oleh</div>
                    <div class="detail-v" id="detTelurUser">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-k">Waktu Input</div>
                    <div class="detail-v" id="detTelurWaktu">—</div>
                </div>
                <div class="detail-item" style="grid-column:1 / -1">
                    <div class="detail-k">Catatan</div>
                    <div class="detail-v" id="detTelurCatatan" style="font-weight:500">—</div>
                </div>
            </div>
        </div>

        <div class="modal-foot">
            <button type="button" class="btn btn-ghost" onclick="closeModalById('modalDetailTelur')">Tutup</button>
            <button type="button" class="btn btn-primary" id="btnDetailTelurToEdit">Ubah Catatan</button>
        </div>
    </div>
</div>

{{-- ============================================================
         MODAL 3: EDIT PRODUKSI TELUR
         ============================================================ --}}
<div id="modalEditTelur" class="modal-overlay" style="display:none"
    onclick="if(event.target===this) closeModalById('modalEditTelur')">
    <div class="modal-card">
        <div class="modal-head">
            <div>
                <div class="modal-title">Ubah Produksi Telur</div>
                <div class="modal-sub" id="editTelurSub">—</div>
            </div>
            <button type="button" class="icon-btn" onclick="closeModalById('modalEditTelur')" aria-label="Tutup">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form id="formEditTelur" method="POST" action="{{ old('_edit_action', '') }}">
            @csrf
            @method('PUT')
            <input type="hidden" id="editTelurActionHidden" name="_edit_action" value="{{ old('_edit_action', '') }}">

            <div class="modal-body">
                <div class="form-grid">
                    <div class="field">
                        <label class="label" for="editTelurTanggal">Tanggal Panen <span class="req">*</span></label>
                        <input type="date" id="editTelurTanggal" name="tanggal" class="input"
                            value="{{ old('tanggal') }}" required>
                        @error('tanggal', 'editTelur')
                        <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="editTelurKandang">Kandang <span class="req">*</span></label>
                        <select id="editTelurKandang" name="kandang_id" class="select" required>
                            <option value="">— Pilih Kandang —</option>
                            @foreach ($kandangs as $k)
                            <option value="{{ $k->id }}"
                                {{ (string) old('kandang_id') === (string) $k->id ? 'selected' : '' }}>
                                {{ $k->nama }} ({{ $k->kode }})
                            </option>
                            @endforeach
                        </select>
                        @error('kandang_id', 'editTelur')
                        <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid" style="margin-top:12px">
                    <div class="field">
                        <label class="label" for="editTelurButir">Jumlah Butir <span class="req">*</span></label>
                        <input type="number" id="editTelurButir" name="jumlah_butir" class="input" min="1" step="1"
                            value="{{ old('jumlah_butir') }}" required>
                        @error('jumlah_butir', 'editTelur')
                        <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="editTelurBerat">Berat Bersih (kg) <span class="req">*</span></label>
                        <input type="number" id="editTelurBerat" name="berat_kg" class="input" min="0.01" step="0.01"
                            value="{{ old('berat_kg') }}" required>
                        @error('berat_kg', 'editTelur')
                        <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="muted" id="editTelurAvgHint" style="font-size:12px; margin-top:6px">
                    Rata-rata bobot otomatis dihitung dari jumlah butir &amp; berat bersih.
                </div>

                <div class="field" style="margin-top:12px">
                    <label class="label" for="editTelurRusak">Telur Rusak / Retak (butir)</label>
                    <input type="number" id="editTelurRusak" name="telur_rusak" class="input" min="0" step="1"
                        value="{{ old('telur_rusak', 0) }}">
                    @error('telur_rusak', 'editTelur')
                    <div class="err-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field" style="margin-top:12px">
                    <label class="label" for="editTelurCatatan">Catatan (opsional)</label>
                    <input type="text" id="editTelurCatatan" name="keterangan" class="input" maxlength="200"
                        value="{{ old('keterangan') }}">
                    @error('keterangan', 'editTelur')
                    <div class="err-msg">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalEditTelur')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
         MODAL 4: KONFIRMASI HAPUS PRODUKSI TELUR
         ============================================================ --}}
<div id="modalHapusTelur" class="modal-overlay" style="display:none"
    onclick="if(event.target===this) closeModalById('modalHapusTelur')">
    <div class="modal-card" style="max-width:420px">
        <div class="modal-head">
            <div>
                <div class="modal-title">Hapus Catatan Produksi?</div>
                <div class="modal-sub">Tindakan ini tidak dapat dibatalkan</div>
            </div>
            <button type="button" class="icon-btn" onclick="closeModalById('modalHapusTelur')" aria-label="Tutup">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form id="formDeleteTelur" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="modal-body">
                <p id="delTelurMsg" style="margin:0; font-size:13.5px; line-height:1.55; color:var(--ink-2)">
                    Catatan produksi telur yang dipilih akan dihapus permanen.
                </p>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalHapusTelur')">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

{{-- Penanda Flash & Error Bag untuk dibaca otomatis oleh public/js/modal.js --}}
@php
$autoModal = '';
if ($errors->createTelur->any()) {
$autoModal = 'modalTambahTelur';
} elseif ($errors->editTelur->any()) {
$autoModal = 'modalEditTelur';
}
$flashType = session('error') ? 'error' : (session('success') ? 'success' : '');
$flashMsg = session('error') ?? session('success') ?? '';
@endphp

<div id="pageFlashData" data-modal="{{ $autoModal }}" data-toast-type="{{ $flashType }}"
    data-toast-msg="{{ $flashMsg }}" hidden></div>
@endsection

@push('scripts')
<script src="{{ asset('js/modal.js') }}"></script>
<script src="{{ asset('js/telur.js') }}"></script>
@endpush