<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | PRESENSI</title>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <style>
        .login-left {
            background: linear-gradient(135deg, #2d4fc4 0%, #4264d0 40%, #6a82e8 100%);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
        }

        .login-left::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            top: -100px;
            right: -100px;
        }

        .login-left::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            bottom: -80px;
            left: -80px;
        }

        .login-left-inner {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
        }

        .login-left-inner .illustration {
            width: 260px;
            max-width: 80%;
            margin: 0 auto 2rem;
            opacity: 0.92;
        }

        .login-left-inner h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .login-left-inner p {
            font-size: 0.95rem;
            opacity: 0.82;
            max-width: 320px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .login-dots {
            display: flex;
            gap: 6px;
            justify-content: center;
            margin-top: 1.5rem;
        }

        .login-dots span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
        }

        .login-dots span.active {
            background: white;
            width: 24px;
            border-radius: 4px;
        }

        .login-right {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f7ff;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2rem;
            animation: fadeSlideUp 0.5s ease both;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-logo {
            width: 64px;
            height: 64px;
            object-fit: contain;
            margin-bottom: 1.25rem;
        }

        .login-title {
            font-size: 1.65rem;
            font-weight: 700;
            color: #1a1f36;
            margin-bottom: 0.4rem;
        }

        .login-subtitle {
            color: #6b7280;
            font-size: 0.92rem;
            margin-bottom: 2rem;
        }

        .login-card .form-floating label {
            color: #9ca3af;
            font-size: 0.9rem;
        }

        .login-card .form-floating .form-control {
            background-color: #f0f4ff !important;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px !important;
            padding: 1rem 1rem 0.25rem;
            height: 56px;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .login-card .form-floating .form-control:focus {
            border-color: #4264d0 !important;
            box-shadow: 0 0 0 3px rgba(66, 100, 208, 0.12) !important;
            background-color: #fff !important;
        }

        .login-card .input-group .form-control {
            border-right: none;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .login-card .input-group .btn-outline-secondary {
            background-color: #f0f4ff !important;
            border: 1.5px solid #e2e8f0;
            border-left: none;
            border-radius: 0 12px 12px 0 !important;
            color: #9ca3af;
            padding: 0 1rem;
            min-height: unset;
            height: 56px;
            transition: color 0.2s;
        }

        .login-card .input-group .btn-outline-secondary:hover {
            color: #4264d0;
            background-color: #f0f4ff !important;
        }

        .login-card .input-group:focus-within .btn-outline-secondary {
            border-color: #4264d0 !important;
        }

        .login-card .input-group:focus-within .form-control {
            border-color: #4264d0 !important;
            box-shadow: none !important;
        }

        .btn-login {
            background: linear-gradient(135deg, #4264d0, #6a82e8) !important;
            border: none !important;
            border-radius: 12px !important;
            height: 52px;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: opacity 0.2s, transform 0.15s;
            justify-content: center;
        }

        .btn-login:hover:not(:disabled) {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-login:active:not(:disabled) {
            transform: translateY(0);
        }

        .divider-text {
            text-align: center;
            position: relative;
            color: #d1d5db;
            font-size: 0.8rem;
            margin: 1.5rem 0;
        }

        .divider-text::before,
        .divider-text::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #e5e7eb;
        }

        .divider-text::before { left: 0; }
        .divider-text::after { right: 0; }

        .login-footer-text {
            text-align: center;
            font-size: 0.8rem;
            color: #9ca3af;
            margin-top: 2rem;
        }

        .form-floating-password {
            position: relative;
        }

        .form-floating-password .form-control {
            border-radius: 12px 0 0 12px !important;
        }
    </style>
</head>

@php
    $sekolah = App\Models\Pengaturan::first();
@endphp

<body style="background-color: #f5f7ff;">
    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">

            {{-- Panel Kiri: Gradient --}}
            <div class="col-md-5 col-lg-6 d-none d-md-flex login-left">
                <div class="login-left-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="illustration" fill="none">
                        <rect x="20" y="40" width="160" height="120" rx="16" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.3)" stroke-width="2"/>
                        <rect x="36" y="60" width="60" height="8" rx="4" fill="rgba(255,255,255,0.5)"/>
                        <rect x="36" y="76" width="40" height="6" rx="3" fill="rgba(255,255,255,0.3)"/>
                        <rect x="36" y="96" width="128" height="6" rx="3" fill="rgba(255,255,255,0.25)"/>
                        <rect x="36" y="108" width="100" height="6" rx="3" fill="rgba(255,255,255,0.2)"/>
                        <rect x="36" y="120" width="80" height="6" rx="3" fill="rgba(255,255,255,0.15)"/>
                        <circle cx="148" cy="68" r="20" fill="rgba(255,255,255,0.15)" stroke="rgba(255,255,255,0.3)" stroke-width="2"/>
                        <path d="M140 68 L146 74 L156 62" stroke="rgba(255,255,255,0.8)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="36" y="138" width="50" height="12" rx="6" fill="rgba(255,255,255,0.25)"/>
                    </svg>

                    <h1>Sistem Presensi Kampus</h1>
                    <p>Kelola kehadiran mahasiswa dan dosen secara digital, cepat, dan akurat.</p>

                    <div class="login-dots">
                        <span class="active"></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>

            {{-- Panel Kanan: Form Login --}}
            <div class="col-12 col-md-7 col-lg-6 login-right">
                <div class="login-card">

                    @if ($sekolah?->logo)
                        <img src="{{ asset('storage/' . $sekolah->logo) }}" alt="{{ $sekolah->nama_kampus ?? 'Logo' }}" class="login-logo">
                    @else
                        <div class="mb-3 d-flex align-items-center justify-content-center"
                            style="width:56px;height:56px;border-radius:14px;background:linear-gradient(135deg,#4264d0,#6a82e8);">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="white" width="28" height="28">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                            </svg>
                        </div>
                    @endif

                    <h2 class="login-title">Selamat Datang</h2>
                    <p class="login-subtitle">Masuk ke akun Anda untuk melanjutkan</p>

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 py-2 px-3" role="alert"
                            style="border-radius:10px;font-size:0.88rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="18" height="18" style="flex-shrink:0">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            {{ session('error') }}
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="font-size:0.75rem;padding:0.5rem"></button>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="post" id="loginForm">
                        @csrf

                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="email@kampus.ac.id" required autofocus>
                                <label for="email">Alamat Email</label>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="input-group">
                                <div class="form-floating flex-fill form-floating-password">
                                    <input type="password" name="password" id="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Password" required>
                                    <label for="password">Password</label>
                                </div>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                    tabindex="-1" aria-label="Tampilkan/sembunyikan password">
                                    <i class="bx bx-show fs-5" id="toggleIcon"></i>
                                </button>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn-primary btn-login w-100" type="submit" id="btnLogin">
                            Masuk
                        </button>
                    </form>

                    <p style="text-align:center;font-size:0.85rem;color:#6b7280;margin-top:1rem;">
                        Mahasiswa baru? <a href="{{ route('mahasiswa.register') }}" style="color:#4264d0;font-weight:600;text-decoration:none;">Daftar di sini</a>
                    </p>

                    <p class="login-footer-text">
                        &copy; {{ date('Y') }} {{ $sekolah->nama_kampus ?? 'Presensi Kampus' }}. Hak cipta dilindungi.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bx-show', 'bx-hide');
            } else {
                input.type = 'password';
                icon.classList.replace('bx-hide', 'bx-show');
            }
        });

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('btnLogin');
            btn.disabled = true;
            btn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Memproses...';
        });
    </script>
</body>

</html>
