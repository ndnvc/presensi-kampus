@extends('layouts.admin')

@section('content')
    <h1 class="text-dark fw-bold mb-3">{{ $title }}</h1>

    @if ($hariLibur)
        <div class="alert-banner alert-banner-warning d-flex align-items-center gap-2 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                width="20" height="20" style="flex-shrink:0">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
            <div>
                <strong>Hari Libur:</strong> {{ $hariLibur->keterangan }}
                — Absensi tidak dapat dilakukan hari ini.
            </div>
        </div>
    @else
        <div class="alert-banner alert-banner-info d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" width="18" height="18" style="flex-shrink:0;opacity:.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                </svg>
                <span class="small">
                    Hari aktif &mdash; <strong>{{ now()->translatedFormat('l, d F Y') }}</strong>
                </span>
            </div>
            <div class="d-flex gap-3 small">
                <span class="d-flex align-items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="16" height="16" style="color:#4264d0">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Masuk: <strong>{{ $pengaturan?->jam_masuk ? \Carbon\Carbon::createFromTimeString($pengaturan->jam_masuk)->format('H:i') : '-' }}</strong>
                </span>
                <span class="d-flex align-items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="16" height="16" style="color:#e05252">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Pulang: <strong>{{ $pengaturan?->jam_pulang ? \Carbon\Carbon::createFromTimeString($pengaturan->jam_pulang)->format('H:i') : '-' }}</strong>
                </span>
            </div>
        </div>
    @endif

    {{-- ── Stat Cards Master ─────────────────────────────────────────────────── --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-1">
        <div class="col">
            <a href="{{ route('mata-kuliah.index') }}" class="stat-card stat-card-blue">
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="22" height="22">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                </div>
                <div class="stat-card-body">
                    <p class="stat-card-label">Mata Kuliah</p>
                    <h3 class="stat-card-value count-up">{{ $jumlahMataKuliah }}</h3>
                </div>
                <svg class="stat-card-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('dosen.index') }}" class="stat-card stat-card-violet">
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="22" height="22">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </div>
                <div class="stat-card-body">
                    <p class="stat-card-label">Dosen</p>
                    <h3 class="stat-card-value count-up">{{ $jumlahDosen }}</h3>
                </div>
                <svg class="stat-card-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('mahasiswa.index') }}" class="stat-card stat-card-teal">
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="22" height="22">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                </div>
                <div class="stat-card-body">
                    <p class="stat-card-label">Mahasiswa</p>
                    <h3 class="stat-card-value count-up">{{ $jumlahMahasiswa }}</h3>
                </div>
                <svg class="stat-card-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
        <div class="col">
            <a href="#" class="stat-card stat-card-orange">
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="22" height="22">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </div>
                <div class="stat-card-body">
                    <p class="stat-card-label">Admin</p>
                    <h3 class="stat-card-value count-up">{{ $jumlahAdmin }}</h3>
                </div>
                <svg class="stat-card-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>

    {{-- ── Kehadiran Hari Ini ────────────────────────────────────────────────── --}}
    <h6 class="section-label mt-4 mb-3">Kehadiran Hari Ini</h6>
    <div class="row row-cols-2 row-cols-lg-4 g-3">
        <div class="col">
            <div class="attendance-card attendance-hadir">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="attendance-label">Hadir</p>
                        <h3 class="attendance-value count-up">{{ $totalHadir }}</h3>
                        <p class="attendance-pct">{{ $pctHadir }}% dari total</p>
                    </div>
                    <div class="attendance-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" width="20" height="20">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="attendance-bar mt-3">
                    <div class="attendance-bar-fill" style="width:{{ $pctHadir }}%"></div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="attendance-card attendance-izin">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="attendance-label">Izin</p>
                        <h3 class="attendance-value count-up">{{ $totalIzin }}</h3>
                        <p class="attendance-pct">{{ $totalAbsen > 0 ? round(($totalIzin / $totalAbsen) * 100) : 0 }}% dari total</p>
                    </div>
                    <div class="attendance-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" width="20" height="20">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                </div>
                <div class="attendance-bar mt-3">
                    <div class="attendance-bar-fill" style="width:{{ $totalAbsen > 0 ? round(($totalIzin / $totalAbsen) * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="attendance-card attendance-sakit">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="attendance-label">Sakit</p>
                        <h3 class="attendance-value count-up">{{ $totalSakit }}</h3>
                        <p class="attendance-pct">{{ $totalAbsen > 0 ? round(($totalSakit / $totalAbsen) * 100) : 0 }}% dari total</p>
                    </div>
                    <div class="attendance-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" width="20" height="20">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                </div>
                <div class="attendance-bar mt-3">
                    <div class="attendance-bar-fill" style="width:{{ $totalAbsen > 0 ? round(($totalSakit / $totalAbsen) * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="attendance-card attendance-alfa">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="attendance-label">Alfa</p>
                        <h3 class="attendance-value count-up">{{ $totalAlfa }}</h3>
                        <p class="attendance-pct">{{ $totalAbsen > 0 ? round(($totalAlfa / $totalAbsen) * 100) : 0 }}% dari total</p>
                    </div>
                    <div class="attendance-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" width="20" height="20">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="attendance-bar mt-3">
                    <div class="attendance-bar-fill" style="width:{{ $totalAbsen > 0 ? round(($totalAlfa / $totalAbsen) * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Grafik + Sering Alfa ─────────────────────────────────────────────── --}}
    <div class="row g-3 mt-1">
        <div class="col-12 col-lg-8">
            <div class="card border-0 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-1" style="color:#1a1f36">Kehadiran 7 Hari Terakhir</h6>
                    <p class="text-muted small mb-3">Tren kehadiran mahasiswa per hari</p>
                    <canvas id="grafikKehadiran" height="110"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-1" style="color:#1a1f36">Sering Alfa Bulan Ini</h6>
                    <p class="text-muted small mb-3">{{ now()->translatedFormat('F Y') }}</p>
                    @forelse ($mahasiswaSeringAlfa as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2 py-1">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#fee2e2,#fecaca);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <span style="font-size:.72rem;font-weight:700;color:#dc2626">
                                        {{ strtoupper(substr($item->mahasiswa->nama ?? '?', 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="mb-0 fw-semibold" style="font-size:.82rem;color:#1a1f36">{{ $item->mahasiswa->nama ?? '-' }}</p>
                                    <p class="mb-0 text-muted" style="font-size:.72rem">{{ $item->mahasiswa->mataKuliah->nama_mata_kuliah ?? '-' }}</p>
                                </div>
                            </div>
                            <span class="badge rounded-pill px-2 py-1" style="background:#fee2e2;color:#dc2626;font-size:.75rem">{{ $item->total_alfa }}x</span>
                        </div>
                        @if (!$loop->last)
                            <hr class="my-1" style="border-color:#f3f4f6">
                        @endif
                    @empty
                        <div class="text-center py-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="#d1d5db" width="36" height="36" class="mb-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <p class="text-muted small mb-0">Tidak ada data alfa bulan ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── Kelas Kehadiran Terendah + Scanner ──────────────────────────────── --}}
    <div class="row g-3 mt-1">
        <div class="col-12 col-lg-8">
            <div class="card border-0 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-1" style="color:#1a1f36">Mata Kuliah Kehadiran Terendah</h6>
                    <p class="text-muted small mb-3">Berdasarkan data absensi hari ini</p>
                    @if ($kelasList->isEmpty())
                        <div class="text-center py-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="#d1d5db" width="36" height="36" class="mb-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 0 0-1.883 2.542l.857 6a2.25 2.25 0 0 0 2.227 1.932H19.05a2.25 2.25 0 0 0 2.227-1.932l.857-6a2.25 2.25 0 0 0-1.883-2.542m-16.5 0V6A2.25 2.25 0 0 1 6 3.75h3.879a1.5 1.5 0 0 1 1.06.44l2.122 2.12a1.5 1.5 0 0 0 1.06.44H18A2.25 2.25 0 0 1 20.25 9v.776" />
                            </svg>
                            <p class="text-muted small mb-0">Belum ada data absensi hari ini.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0" style="font-size:.875rem">
                                <thead>
                                    <tr style="background:#f8f9ff">
                                        <th class="border-0 py-2 ps-0 text-muted fw-semibold" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px">Kelas</th>
                                        <th class="border-0 py-2 text-center text-muted fw-semibold" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px">Hadir</th>
                                        <th class="border-0 py-2 text-center text-muted fw-semibold" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px">Total</th>
                                        <th class="border-0 py-2 text-muted fw-semibold" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px">Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kelasList as $k)
                                        <tr style="border-color:#f3f4f6">
                                            <td class="ps-0 fw-semibold py-2" style="color:#1a1f36">{{ $k['nama'] }}</td>
                                            <td class="text-center py-2">{{ $k['hadir'] }}</td>
                                            <td class="text-center py-2 text-muted">{{ $k['total_mahasiswa'] }}</td>
                                            <td style="min-width:140px" class="py-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="flex-fill rounded-pill" style="height:6px;background:#f3f4f6;overflow:hidden">
                                                        <div class="rounded-pill" style="height:100%;width:{{ $k['pct'] }}%;background:{{ $k['pct'] >= 80 ? '#22c55e' : ($k['pct'] >= 60 ? '#f59e0b' : '#ef4444') }};transition:width .6s ease"></div>
                                                    </div>
                                                    <span class="fw-semibold" style="font-size:.8rem;color:{{ $k['pct'] >= 80 ? '#16a34a' : ($k['pct'] >= 60 ? '#d97706' : '#dc2626') }};min-width:36px">{{ $k['pct'] }}%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#4264d0 0%,#6a82e8 100%)">
                <div class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-2 py-5 px-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-2"
                        style="width:64px;height:64px;background:rgba(255,255,255,0.18)">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="white" width="28" height="28">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                        </svg>
                    </div>
                    <h6 class="fw-bold mb-1 text-white">Halaman Scanner</h6>
                    <p class="small mb-4" style="color:rgba(255,255,255,0.75);line-height:1.5">Tampilkan di depan kelas sebagai layar presensi QR Code.</p>
                    <a href="{{ route('scanner') }}" target="_blank"
                        class="btn d-flex align-items-center gap-2 fw-semibold"
                        style="background:white;color:#4264d0;border-radius:10px;padding:10px 20px;font-size:.875rem">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" width="16" height="16">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                        Buka Scanner
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('addon-script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Count-up animation
        document.querySelectorAll('.count-up').forEach(el => {
            const target = parseInt(el.textContent.replace(/\D/g, ''), 10);
            if (isNaN(target) || target === 0) return;
            let start = 0;
            const duration = 800;
            const step = Math.ceil(target / (duration / 16));
            const timer = setInterval(() => {
                start = Math.min(start + step, target);
                el.textContent = start.toLocaleString('id-ID');
                if (start >= target) clearInterval(timer);
            }, 16);
        });

        // Chart
        const grafik = @json($grafik);
        new Chart(document.getElementById('grafikKehadiran'), {
            type: 'bar',
            data: {
                labels: grafik.map(d => d.label),
                datasets: [{
                    label: 'Hadir',
                    data: grafik.map(d => d.hadir),
                    backgroundColor: 'rgba(34,197,94,0.85)',
                    borderRadius: 5,
                    borderSkipped: false,
                }, {
                    label: 'Izin',
                    data: grafik.map(d => d.izin),
                    backgroundColor: 'rgba(66,100,208,0.75)',
                    borderRadius: 5,
                    borderSkipped: false,
                }, {
                    label: 'Sakit',
                    data: grafik.map(d => d.sakit),
                    backgroundColor: 'rgba(245,158,11,0.8)',
                    borderRadius: 5,
                    borderSkipped: false,
                }, {
                    label: 'Alfa',
                    data: grafik.map(d => d.alfa),
                    backgroundColor: 'rgba(239,68,68,0.8)',
                    borderRadius: 5,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, padding: 16, font: { size: 12 } }
                    },
                    tooltip: { mode: 'index', intersect: false },
                },
                scales: {
                    x: { stacked: false, grid: { display: false }, border: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 11 } },
                        grid: { color: '#f3f4f6' },
                        border: { display: false }
                    },
                },
            }
        });
    </script>
@endpush
