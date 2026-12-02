<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — ARKA FARM</title>

    <link rel="icon" type="image/png" href="{{ asset('icon-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body class="login-page">
    <div class="login-shell">
        {{-- Panel Kiri: Branding ARKA FARM --}}
        <aside class="login-aside">
            <div class="login-brand">
                <div class="login-brand-mark">
                    <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                    </svg>
                </div>
                <div>
                    <div class="login-brand-name">ARKA FARM</div>
                    <div class="login-brand-sub">Operasional Kandang Ayam</div>
                </div>
            </div>

            <div>
                <h1 class="login-hero-title">
                    Pantau pakan, panen telur, dan <span>FCR kandang</span> dalam satu sistem.
                </h1>
                <p class="login-hero-desc">
                    Pencatatan harian terintegrasi untuk memastikan efisiensi konversi pakan dan performa setiap blok
                    kandang selalu terukur.
                </p>
            </div>

            <div class="login-points">
                <div class="login-point">
                    <span class="login-point-dot">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </span>
                    <span>Rekap penggunaan pakan & hasil panen real-time</span>
                </div>
                <div class="login-point">
                    <span class="login-point-dot">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </span>
                    <span>Kalkulasi nilai FCR otomatis per periode & kandang</span>
                </div>
                <div class="login-point">
                    <span class="login-point-dot">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </span>
                    <span>Akses berbasis akun Owner dan Operator kandang</span>
                </div>
            </div>
        </aside>

        {{-- Panel Kanan: Form Login --}}
        <main class="login-main">
            <h2 class="login-heading">Masuk ke Akun</h2>
            <p class="login-subheading">Gunakan email dan password operator yang terdaftar.</p>

            @if (session('success'))
            <div class="login-alert success">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                <div>{{ session('success') }}</div>
            </div>
            @endif

            @if ($errors->any())
            <div class="login-alert error">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <div>{{ $errors->first() }}</div>
            </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="login-form" id="loginForm">
                @csrf

                <div class="field">
                    <label for="loginEmail">Alamat Email <span class="req">*</span></label>
                    <div class="input-icon-wrap">
                        <svg class="icon-sm in-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <input type="email" id="loginEmail" name="email" class="input" value="{{ old('email') }}"
                            placeholder="nama@arkafarm.id" autocomplete="email" required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="loginPassword">Password <span class="req">*</span></label>
                    <div class="input-icon-wrap">
                        <svg class="icon-sm in-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input type="password" id="loginPassword" name="password" class="input"
                            placeholder="Masukkan password" autocomplete="current-password" required>
                        <button type="button" class="pass-toggle" id="togglePasswordBtn"
                            aria-label="Tampilkan atau sembunyikan password">
                            <svg id="eyeOpenIcon" class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="eyeOffIcon" class="icon-sm" style="display:none" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                <path
                                    d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                <line x1="2" x2="22" y1="2" y2="22" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="login-row-opt">
                    <label class="check-label">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat sesi login saya</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block login-submit" id="loginSubmitBtn">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="login-foot-note">
                Belum punya akun? Minta Owner mendaftarkan akun melalui menu <b>Manajemen Pengguna</b>.
            </div>
        </main>
    </div>

    <script src="{{ asset('js/login.js') }}"></script>
</body>

</html>