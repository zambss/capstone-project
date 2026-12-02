@php
    $navSections = [
        [
            'sec' => 'Utama',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard',
                    'pattern' => 'dashboard',
                    'svg' => '
    <rect width="7" height="9" x="3" y="3" rx="1" />
    <rect width="7" height="5" x="14" y="3" rx="1" />
    <rect width="7" height="9" x="14" y="12" rx="1" />
    <rect width="7" height="5" x="3" y="16" rx="1" />',
                ],
            ],
        ],
        [
            'sec' => 'Operasional',
            'items' => [
                [
                    'label' => 'Data Kandang',
                    'route' => 'kandang.index',
                    'pattern' => 'kandang.*',
                    'svg' => '
    <path d="M18 21V10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v11" />
    <path
        d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 1.132-1.803l7.95-3.974a2 2 0 0 1 1.837 0l7.948 3.974A2 2 0 0 1 22 8z" />
    <path d="M6 13h12" />
    <path d="M6 17h12" />',
                ],
                [
                    'label' => 'Penggunaan Pakan',
                    'route' => 'pakan.index',
                    'pattern' => 'pakan.*',
                    'svg' => '
    <path
        d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
    <path d="M12 22V12" />
    <polyline points="3.29 7 12 12 20.71 7" />
    <path d="m7.5 4.27 9 5.15" />',
                ],
                [
                    'label' => 'Produksi Telur',
                    'route' => 'telur.index',
                    'pattern' => 'telur.*',
                    'svg' => '
    <path d="M12 2C8 2 4 8.5 4 14a8 8 0 0 0 16 0c0-6-4-12-8-12Z" />',
                ],
            ],
        ],
        [
            'sec' => 'Analitik',
            'items' => [
                [
                    'label' => 'Perhitungan FCR',
                    'route' => 'fcr.index',
                    'pattern' => 'fcr.*',
                    'svg' => '
    <rect width="16" height="20" x="4" y="2" rx="2" />
    <line x1="8" x2="16" y1="6" y2="6" />
    <line x1="16" x2="16" y1="14" y2="18" />
    <path d="M16 10h.01" />
    <path d="M12 10h.01" />
    <path d="M8 10h.01" />
    <path d="M12 14h.01" />
    <path d="M8 14h.01" />
    <path d="M12 18h.01" />
    <path d="M8 18h.01" />',
                ],
                [
                    'label' => 'Rekap Operasional',
                    'route' => 'rekap.index',
                    'pattern' => 'rekap.*',
                    'svg' => '
    <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
    <path d="M12 11h4" />
    <path d="M12 16h4" />
    <path d="M8 11h.01" />
    <path d="M8 16h.01" />',
                ],
            ],
        ],
        [
            'sec' => 'Sistem',
            'items' => [
                [
                    'label' => 'Manajemen Pengguna',
                    'route' => 'pengguna.index',
                    'pattern' => 'pengguna.*',
                    'svg' => '
    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
    <circle cx="9" cy="7" r="4" />
    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
    <path d="M16 3.13a4 4 0 0 1 0 7.75" />',
                ],
            ],
        ],
    ];

    $sbUser = auth()->user();
    $userName = $sbUser->nama ?? $sbUser->name ?? 'Operator';
    $userRole = $sbUser->role ?? 'Operator';
    $initials = collect(explode(' ', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->join('') ?: '?';
@endphp

<div class="overlay" id="overlay" onclick="toggleSidebar(false)"></div>

<aside class="sidebar" id="sidebar" aria-label="Menu utama">
    {{-- Brand Header --}}
    <div class="brand">
        <div class="brand-mark">
            <svg class="ic-lg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14.086 18.412A2 2 0 0112.67 19H5v-7.672a2 2 0 01.586-1.414L11.75 3.75a6 6 0 118.49 8.49z" />
                <path d="M16 8 2 22" />
                <path d="M17.488 15H9" />
            </svg>
        </div>
        <div style="flex:1; min-width:0">
            <div class="brand-name">ARKA FARM</div>
            <div class="brand-sub">Peternakan Ayam Petelur</div>
        </div>
        <button type="button" class="sidebar-close-mobile" onclick="toggleSidebar(false)" aria-label="Tutup Menu">
            <svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
        </button>
    </div>

    {{-- Navigasi Per Kategori --}}
    <nav class="nav" id="nav">
        @foreach ($navSections as $section)
            <div class="nav-sec">{{ $section['sec'] }}</div>
            @foreach ($section['items'] as $item)
                @php $isActive = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}" class="nav-item {{ $isActive ? 'active' : '' }}"
                    onclick="toggleSidebar(false)">
                    <svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! $item['svg'] !!}
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        @endforeach

        <div class="nav-sec">Lainnya</div>
        <button type="button" class="nav-item" onclick="toggleSidebar(false); openModalById('modalBantuan')">
            <svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                <path d="M12 17h.01" />
            </svg>
            <span>Bantuan</span>
        </button>
    </nav>

    {{-- Footer User & Logout --}}
    <div class="sidebar-foot">
        <button type="button" class="sidebar-user" onclick="toggleSidebar(false); openModalById('modalProfile')">
            <span class="avatar" data-operator-initials>{{ $initials }}</span>
            <span style="min-width:0; flex:1; text-align:left">
                <span class="side-user-name" style="display:block" data-operator-name>{{ $userName }}</span>
                <span class="side-user-role" style="display:block" data-operator-role>{{ $userRole }}</span>
            </span>
        </button>

        <form method="POST" action="{{ route('logout') }}" style="margin-top:10px">
            @csrf
            <button type="submit" class="btn btn-soft-danger btn-sm btn-block">
                <svg class="ic-sm" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" x2="9" y1="12" y2="12" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>