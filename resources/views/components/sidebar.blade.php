@php
// Daftar menu utama yang disesuaikan dengan rute Laravel
$menus = [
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
[
'label' => 'Data Kandang',
'route' => 'kandang.index',
'pattern' => 'kandang.*',
'svg' => '
<path
    d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z" />
<path d="M6 18h12" />
<path d="M6 14h12" />
<rect width="12" height="12" x="6" y="10" />',
],
[
'label' => 'Penggunaan Pakan',
'route' => 'pakan.index',
'pattern' => 'pakan.*',
'svg' => '
<path d="M2 22 16 8" />
<path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
<path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
<path d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
<path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z" />',
],
[
'label' => 'Produksi Telur',
'route' => 'telur.index',
'pattern' => 'telur.*',
'svg' => '
<path d="M12 2C8 2 4 8.5 4 13.5a8 8 0 0 0 16 0C20 8.5 16 2 12 2Z" />',
],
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
];

// Mengambil user yang sedang login, atau fallback ke data default jika belum memakai Auth
$userName = auth()->user()->name ?? 'Denny Prasetyo';
$userRole = auth()->user()->role ?? 'Owner';
$initials = collect(explode(' ', trim($userName)))
->take(2)
->map(fn($word) => strtoupper(substr($word, 0, 1)))
->join('');
@endphp

<div class="overlay" id="overlay" onclick="toggleSidebar(false)"></div>

<aside class="sidebar" id="sidebar">
    {{-- Brand Header --}}
    <div class="sidebar-brand">
        <div class="brand-mark">
            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
            </svg>
        </div>
        <div>
            <div class="brand-name">ARKA FARM</div>
            <div class="brand-tag">Farm Operations</div>
        </div>
    </div>

    {{-- Navigasi Utama --}}
    <nav class="sidebar-nav">
        <div class="nav-section">Menu Utama</div>

        @foreach ($menus as $menu)
        @php $isActive = request()->routeIs($menu['pattern']); @endphp
        <a href="{{ route($menu['route']) }}" class="nav-item {{ $isActive ? 'active' : '' }}"
            onclick="toggleSidebar(false)">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                {!! $menu['svg'] !!}
            </svg>
            <span>{{ $menu['label'] }}</span>
            @if ($isActive)
            <span class="nav-dot"></span>
            @endif
        </a>
        @endforeach

        <div class="nav-section">Lainnya</div>

        <button type="button" class="nav-item" onclick="toggleSidebar(false); openModalById('modalProfile')">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path
                    d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <span>Pengaturan Profil</span>
        </button>

        <button type="button" class="nav-item" onclick="toggleSidebar(false); openModalById('modalBantuan')">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                <path d="M12 17h.01" />
            </svg>
            <span>Bantuan</span>
        </button>
    </nav>

    {{-- Profil Operator di Bagian Bawah --}}
    <div class="sidebar-foot">
        <button type="button" class="sidebar-user" onclick="toggleSidebar(false); openModalById('modalProfile')">
            <span class="avatar">{{ $initials }}</span>
            <span style="min-width:0">
                <span class="side-user-name" style="display:block">{{ $userName }}</span>
                <span class="side-user-role" style="display:block">{{ $userRole }}</span>
            </span>
        </button>
    </div>
</aside>