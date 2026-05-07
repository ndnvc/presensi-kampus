<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa | PRESENSI</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <style>
        .register-left {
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

        .register-left::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            top: -100px;
            right: -100px;
        }

        .register-left::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            bottom: -80px;
            left: -80px;
        }

        .register-left-inner {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
        }

        .register-left-inner h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .register-left-inner p {
            font-size: 0.95rem;
            opacity: 0.82;
            max-width: 320px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .register-right {
            background-color: #f5f7ff;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 2.5rem 1rem;
            min-height: 100vh;
            overflow-y: auto;
        }

        .register-card {
            width: 100%;
            max-width: 520px;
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

        .register-logo {
            width: 56px;
            height: 56px;
            object-fit: contain;
            margin-bottom: 1.25rem;
        }

        .register-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1f36;
            margin-bottom: 0.3rem;
        }

        .register-subtitle {
            color: #6b7280;
            font-size: 0.88rem;
            margin-bottom: 1.75rem;
        }

        .register-card .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.35rem;
        }

        .register-card .form-control,
        .register-card .form-select {
            background-color: #f0f4ff;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            padding: 0.6rem 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .register-card .form-control:focus,
        .register-card .form-select:focus {
            border-color: #4264d0;
            box-shadow: 0 0 0 3px rgba(66, 100, 208, 0.12);
            background-color: #fff;
        }

        .register-card .input-group .form-control {
            border-right: none;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .register-card .input-group .btn-outline-secondary {
            background-color: #f0f4ff;
            border: 1.5px solid #e2e8f0;
            border-left: none;
            border-radius: 0 10px 10px 0 !important;
            color: #9ca3af;
            padding: 0 0.9rem;
            transition: color 0.2s;
        }

        .register-card .input-group .btn-outline-secondary:hover {
            color: #4264d0;
            background-color: #f0f4ff;
        }

        .register-card .input-group:focus-within .btn-outline-secondary,
        .register-card .input-group:focus-within .form-control {
            border-color: #4264d0;
        }

        .section-divider {
            font-size: 0.75rem;
            font-weight: 700;
            color: #9ca3af;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border-bottom: 1.5px solid #e5e7eb;
            padding-bottom: 0.4rem;
            margin: 1.25rem 0 1rem;
        }

        .btn-register {
            background: linear-gradient(135deg, #4264d0, #6a82e8) !important;
            border: none !important;
            border-radius: 10px !important;
            height: 48px;
            font-size: 0.93rem;
            font-weight: 600;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn-register:hover:not(:disabled) {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            font-size: 0.85rem;
            color: #6b7280;
            margin-top: 1.25rem;
        }

        .login-link a {
            color: #4264d0;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .register-footer-text {
            text-align: center;
            font-size: 0.78rem;
            color: #9ca3af;
            margin-top: 1.5rem;
        }

        .foto-preview {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e2e8f0;
            display: none;
        }
    </style>
</head>

@php $sekolah = App\Models\Pengaturan::first(); @endphp

<body style="background-color: #f5f7ff;">
    <div class="container-fluid p-0">
        <div class="row g-0">

            {{-- Panel Kiri --}}
            <div class="col-md-5 col-lg-4 d-none d-md-flex register-left">
                <div class="register-left-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"
                        style="width:220px;max-width:80%;margin:0 auto 2rem;opacity:.92;display:block" fill="none">
                        <circle cx="100" cy="70" r="30" fill="rgba(255,255,255,0.15)"
                            stroke="rgba(255,255,255,0.3)" stroke-width="2" />
                        <circle cx="100" cy="62" r="14" fill="rgba(255,255,255,0.25)" />
                        <path d="M68 110 Q100 96 132 110 L136 148 H64 Z" fill="rgba(255,255,255,0.15)"
                            stroke="rgba(255,255,255,0.3)" stroke-width="2" />
                        <rect x="50" y="155" width="100" height="8" rx="4"
                            fill="rgba(255,255,255,0.2)" />
                        <rect x="65" y="169" width="70" height="6" rx="3"
                            fill="rgba(255,255,255,0.15)" />
                    </svg>
                    <h1>Daftar Mahasiswa</h1>
                    <p>Buat akun untuk mulai memantau kehadiran perkuliahan Anda secara digital.</p>
                </div>
            </div>

            {{-- Panel Kanan: Form --}}
            <div class="col-12 col-md-7 col-lg-8 register-right">
                <div class="register-card">

                    @if ($sekolah?->logo)
                    <img src="{{ asset('storage/' . $sekolah->logo) }}" alt="Logo" class="register-logo">
                    @else
                    <div class="mb-3 d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#4264d0,#6a82e8);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="white" width="24" height="24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                    </div>
                    @endif

                    <h2 class="register-title">Buat Akun Mahasiswa</h2>
                    <p class="register-subtitle">Isi data diri Anda untuk mendaftar ke sistem presensi</p>

                    @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 mb-4" style="border-radius:10px;font-size:0.85rem;">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('mahasiswa.register') }}" method="POST" enctype="multipart/form-data"
                        id="registerForm">
                        @csrf

                        <p class="section-divider">Akun Login</p>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="email" class="form-label">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="email@kampus.ac.id" required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="password" class="form-label">Password <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Min. 8 karakter" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                        tabindex="-1">
                                        <i class="bx bx-show" id="toggleIcon"></i>
                                    </button>
                                </div>
                                @error('password')
                                <div class="text-danger" style="font-size:0.8rem;margin-top:0.25rem">{{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password <span
                                        class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" placeholder="Ulangi password" required>
                            </div>
                        </div>

                        <p class="section-divider">Data Diri</p>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="nim" class="form-label">NIM <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nim" id="nim"
                                    class="form-control @error('nim') is-invalid @enderror"
                                    value="{{ old('nim') }}" placeholder="Nomor Induk Mahasiswa" required>
                                @error('nim')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="nama" class="form-label">Nama Lengkap <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nama" id="nama"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    value="{{ old('nama') }}" placeholder="Nama sesuai KTP" required>
                                @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="mata_kuliah_id" class="form-label">Mata Kuliah <span
                                        class="text-danger">*</span></label>
                                <select name="mata_kuliah_id" id="mata_kuliah_id"
                                    class="form-select @error('mata_kuliah_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Mata Kuliah --</option>
                                    @foreach ($mataKuliah as $mk)
                                    <option value="{{ $mk->id }}"
                                        {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                                        {{ $mk->nama_mata_kuliah }}
                                        — {{ $mk->tahunAjaran->tahun_ajaran }} Sem. {{ $mk->tahunAjaran->semester }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('mata_kuliah_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir"
                                    class="form-control @error('tempat_lahir') is-invalid @enderror"
                                    value="{{ old('tempat_lahir') }}" placeholder="Kota kelahiran" required>
                                @error('tempat_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                    class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                    value="{{ old('tanggal_lahir') }}" required>
                                @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jenis_kelamin" id="jenis_kelamin"
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki"
                                        {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan"
                                        {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="foto" class="form-label">Foto Profil</label>
                                <div class="d-flex align-items-center gap-3">
                                    <img id="fotoPreview" src="#" alt="Preview" class="foto-preview">
                                    <input type="file" name="foto" id="foto"
                                        class="form-control @error('foto') is-invalid @enderror"
                                        accept="image/jpg,image/jpeg,image/png">
                                </div>
                                @error('foto')
                                <div class="text-danger" style="font-size:0.8rem;margin-top:0.25rem">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat <span
                                        class="text-danger">*</span></label>
                                <textarea name="alamat" id="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror"
                                    placeholder="Alamat lengkap" required>{{ old('alamat') }}</textarea>
                                @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary justify-content-center btn-register w-100"
                                id="btnRegister">
                                Daftar Sekarang
                            </button>
                        </div>
                    </form>

                    <p class="login-link">
                        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                    </p>

                    <p class="register-footer-text">
                        &copy; {{ date('Y') }} {{ $sekolah->nama_kampus ?? 'Presensi Kampus' }}. Hak cipta
                        dilindungi.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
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

        document.getElementById('foto').addEventListener('change', function() {
            const preview = document.getElementById('fotoPreview');
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        document.getElementById('registerForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnRegister');
            btn.disabled = true;
            btn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Mendaftarkan...';
        });
    </script>
</body>

</html>