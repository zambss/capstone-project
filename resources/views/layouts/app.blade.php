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
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    @stack('styles')
</head>

<body>
    {{-- Container Toast Notifikasi --}}
    <div class="toast-wrap" id="toastWrap">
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
                <div>
                    <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
                    <div class="topbar-sub">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>

                <div class="topbar-spacer"></div>

                {{-- Tombol Profil di Topbar (membuka pop-up #modalProfile) --}}
                <button type="button" class="topbar-user" onclick="openModalById('modalProfile')">
                    @php
                    $uName = 'Denny Prasetyo';
                    $uRole = 'Owner';
                    $uInit = 'DP';
                    @endphp
                    <span class="avatar">{{ $uInit }}</span>
                    <span class="tb-user-meta" style="text-align:left">
                        <span class="tb-user-name" style="display:block">{{ $uName }}</span>
                        <span class="tb-user-role" style="display:block">{{ $uRole }}</span>
                    </span>
                </button>
            </header>

            {{-- Area Konten Dinamis Tiap Halaman --}}
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- POP-UP 1: PENGATURAN PROFIL --}}
    <div class="modal-overlay" id="modalProfile" style="display:none"
        onclick="if(event.target === this) closeModalById('modalProfile')">
        <div class="modal">
            <div class="modal-head">
                <div>
                    <div class="modal-title">Pengaturan Profil</div>
                    <div class="modal-sub">Informasi akun operator yang sedang aktif.</div>
                </div>
                <button type="button" class="modal-x" onclick="closeModalById('modalProfile')" aria-label="Tutup">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-grid">
                    <div class="field full">
                        <label>Nama Lengkap <span class="req">*</span></label>
                        <input type="text" class="input" value="Denny Prasetyo">
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" class="input" value="denny@arkafarm.id">
                    </div>
                    <div class="field">
                        <label>Peran / Role</label>
                        <input type="text" class="input" value="Owner" disabled>
                    </div>
                    <div class="field full">
                        <label>Password Baru <span class="muted small">(kosongkan jika tidak diubah)</span></label>
                        <input type="password" class="input" placeholder="••••••••">
                    </div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModalById('modalProfile')">Batal</button>
                <button type="button" class="btn btn-primary" onclick="closeModalById('modalProfile')">Simpan
                    Perubahan</button>
            </div>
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

    {{-- JS Global (Sidebar & Modal) --}}
    <script src="{{ asset('js/modal.js') }}"></script>
    @stack('scripts')
</body>

</html>