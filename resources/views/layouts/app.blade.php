<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ARKA FARM — Sistem Informasi Operasional Kandang Ayam')</title>

    <link rel="icon" type="image/png" href="{{ asset('icon-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS Universal ARKA FARM --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kandang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/telur.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fcr.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rekap-operasional.css') }}">
    <link rel="stylesheet" href="{{ asset('css/manajemen-pengguna.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    @stack('styles')
</head>

@php
$authUser = auth()->user();
$uName = $authUser->nama ?? $authUser->name ?? 'Operator';
$uEmail = $authUser->email ?? '';
$uUser = $authUser->username ?? '';
$uRole = $authUser->role ?? 'Operator';
$uInit = collect(explode(' ', trim($uName)))
->filter()
->take(2)
->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
->join('') ?: '?';
@endphp

<body data-profile-url="{{ route('profil.update') }}" data-operator-id="{{ $authUser->id ?? '' }}"
    data-operator-nama="{{ $uName }}" data-operator-email="{{ $uEmail }}" data-operator-username="{{ $uUser }}"
    data-operator-role="{{ $uRole }}">

    {{-- Container Toast Notifikasi (Session & AJAX) --}}
    <div class="toast-wrap" id="arkaToastWrap">
        @if (session('success') || session('error'))
        <div class="toast {{ session('error') ? 'error' : 'success' }}">
            <span class="t-ico">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    @if (session('error'))
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                    @else
                    <circle cx="12" cy="12" r="10" />
                    <path d="m9 12 2 2 4-4" />
                    @endif
                </svg>
            </span>
            <div class="t-msg">{{ session('error') ?? session('success') }}</div>
            <button type="button" class="t-close" onclick="this.closest('.toast').remove()" aria-label="Tutup">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
        @endif
    </div>

    <div class="shell">
        {{-- Sidebar Global --}}
        <x-sidebar />

        <div class="main">
            {{-- Topbar Global --}}
            <header class="topbar">
                {{-- Tombol Hamburger untuk Layar Mobile --}}
                <button type="button" class="menu-btn" onclick="toggleSidebar(true)" aria-label="Buka Menu">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" x2="20" y1="6" y2="6" />
                        <line x1="4" x2="20" y1="12" y2="12" />
                        <line x1="4" x2="20" y1="18" y2="18" />
                    </svg>
                </button>

                <div>
                    <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
                    <div class="topbar-sub">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>

                <div class="topbar-spacer"></div>

                {{-- Tombol Profil di Topbar Pojok Kanan Atas (membuka pop-up #modalProfile) --}}
                <button type="button" class="topbar-user" onclick="openModalById('modalProfile')"
                    title="Pengaturan Profil">
                    <span class="avatar" data-operator-initials>{{ $uInit }}</span>
                    <span class="tb-user-meta" style="text-align:left">
                        <span class="tb-user-name" style="display:block" data-operator-name>{{ $uName }}</span>
                        <span class="tb-user-role" style="display:block" data-operator-role>{{ $uRole }}</span>
                    </span>
                </button>
            </header>

            {{-- Area Konten Dinamis Tiap Halaman --}}
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Wadah Modal Dinamis (untuk Tambah/Edit Pengguna & Dialog Konfirmasi) --}}
    <div id="arkaModalRoot"></div>

    {{-- POP-UP 1: PENGATURAN PROFIL (Terintegrasi Topbar Kanan Atas & Sidebar Kiri) --}}
    <div class="modal-overlay" id="modalProfile" style="display:none"
        onclick="if(event.target === this) closeModalById('modalProfile')">
        <div class="modal">
            <div class="modal-head">
                <div>
                    <div class="modal-title">Pengaturan Profil</div>
                    <div class="modal-sub">Perbarui informasi akun operator yang sedang aktif.</div>
                </div>
                <button type="button" class="modal-x" onclick="closeModalById('modalProfile')" aria-label="Tutup">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <form id="globalProfileForm" novalidate>
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field full">
                            <label for="gpNama">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" class="input" id="gpNama" value="{{ $uName }}" required>
                            <div class="field-error" id="errGpNama"></div>
                        </div>
                        <div class="field">
                            <label for="gpEmail">Email <span class="req">*</span></label>
                            <input type="email" class="input" id="gpEmail" value="{{ $uEmail }}" required>
                            <div class="field-error" id="errGpEmail"></div>
                        </div>
                        <div class="field">
                            <label for="gpUsername">Username <span class="req">*</span></label>
                            <input type="text" class="input" id="gpUsername" value="{{ $uUser }}"
                                oninput="this.value = this.value.toLowerCase()" required>
                            <div class="field-error" id="errGpUsername"></div>
                        </div>
                        <div class="field">
                            <label for="gpRole">Peran / Role</label>
                            <input type="text" class="input" id="gpRole" value="{{ $uRole }}" disabled>
                        </div>
                        <div class="field">
                            <label for="gpPassword">Password Baru</label>
                            <input type="password" class="input" id="gpPassword" placeholder="Kosongkan jika tetap">
                            <div class="field-error" id="errGpPassword"></div>
                        </div>
                        <div class="field full">
                            <label for="gpPasswordConfirm">Konfirmasi Password Baru</label>
                            <input type="password" class="input" id="gpPasswordConfirm"
                                placeholder="Ulangi password baru">
                        </div>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-ghost" onclick="closeModalById('modalProfile')">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSaveGlobalProfile">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- POP-UP 2: BANTUAN --}}
    <div class="modal-overlay" id="modalBantuan" style="display:none"
        onclick="if(event.target === this) closeModalById('modalBantuan')">
        <div class="modal wide">
            <div class="modal-head">
                <div>
                    <div class="modal-title">Pusat Bantuan — ARKA FARM</div>
                    <div class="modal-sub">Panduan singkat alur pencatatan operasional kandang.</div>
                </div>
                <button type="button" class="modal-x" onclick="closeModalById('modalBantuan')" aria-label="Tutup">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <div class="modal-body">
                <div class="dl">
                    <div class="dl-row">
                        <span class="k">1. Data Kandang</span>
                        <span class="v">Daftarkan kode kandang aktif terlebih dahulu sebelum input harian.</span>
                    </div>
                    <div class="dl-row">
                        <span class="k">2. Penggunaan Pakan</span>
                        <span class="v">Catat total pakan keluar (kg) per kandang setiap hari.</span>
                    </div>
                    <div class="dl-row">
                        <span class="k">3. Produksi Telur</span>
                        <span class="v">Input jumlah butir dan berat bersih telur (kg) hasil panen.</span>
                    </div>
                    <div class="dl-row">
                        <span class="k">4. Rumus FCR</span>
                        <span class="v">Total Pakan (kg) ÷ Total Berat Telur (kg).</span>
                    </div>
                </div>

                <div class="alert-info mt-16">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>
                    <div>Kendala teknis atau lupa akses akun? Hubungi admin operasional di <b>support@arkafarm.id</b>.
                    </div>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" class="btn btn-dark" onclick="closeModalById('modalBantuan')">Mengerti</button>
            </div>
        </div>
    </div>

    {{-- Handler Sidebar Mobile & Submit Pop-up #modalProfile --}}
    <script>
    function toggleSidebar(force) {
        const sb = document.getElementById('sidebar');
        const ov = document.getElementById('overlay');
        if (!sb || !ov) return;
        const open = typeof force === 'boolean' ? force : !sb.classList.contains('open');
        sb.classList.toggle('open', open);
        ov.classList.toggle('open', open);
        document.body.style.overflow = open ? 'hidden' : '';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const profForm = document.getElementById('globalProfileForm');
        if (!profForm) return;

        profForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSaveGlobalProfile');
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const url = document.body.dataset.profileUrl;

            ['errGpNama', 'errGpEmail', 'errGpUsername', 'errGpPassword'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.textContent = '';
                    el.style.display = 'none';
                }
            });

            btn.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        nama: document.getElementById('gpNama').value.trim(),
                        email: document.getElementById('gpEmail').value.trim()
                            .toLowerCase(),
                        username: document.getElementById('gpUsername').value.trim()
                            .toLowerCase(),
                        password: document.getElementById('gpPassword').value ||
                            null,
                        password_confirmation: document.getElementById(
                            'gpPasswordConfirm').value || null,
                    }),
                });

                const json = await res.json();
                if (!res.ok || !json.valid) {
                    const errs = json.errors || {};
                    const map = {
                        nama: 'errGpNama',
                        email: 'errGpEmail',
                        username: 'errGpUsername',
                        password: 'errGpPassword'
                    };
                    Object.entries(map).forEach(([key, elId]) => {
                        if (errs[key]) {
                            const box = document.getElementById(elId);
                            if (box) {
                                box.textContent = errs[key][0];
                                box.style.display = 'block';
                            }
                        }
                    });
                    return;
                }

                // Sinkronkan nama, inisial, dan role di Topbar & Sidebar kiri
                const op = json.operator;
                if (op) {
                    document.querySelectorAll('[data-operator-initials]').forEach(el => el
                        .textContent = op.initials);
                    document.querySelectorAll('[data-operator-name]').forEach(el => el.textContent =
                        op.nama);
                    document.querySelectorAll('[data-operator-role]').forEach(el => el.textContent =
                        op.role);
                }

                document.getElementById('gpPassword').value = '';
                document.getElementById('gpPasswordConfirm').value = '';
                if (typeof closeModalById === 'function') {
                    closeModalById('modalProfile');
                } else {
                    document.getElementById('modalProfile').style.display = 'none';
                }

                // Refresh tabel Manajemen Pengguna jika sedang aktif dibuka
                document.getElementById('usQ')?.dispatchEvent(new Event('input'));
            } catch (err) {
                console.error('Gagal menyimpan profil:', err);
            } finally {
                btn.disabled = false;
            }
        });
    });
    </script>

    {{-- JS Global (Sidebar & Modal) --}}
    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/login.js') }}"></script>
    <script src="{{ asset('js/dashboardd.js') }}"></script>
    @stack('scripts')
</body>

</html>