@extends('layouts.admin')

@section('content')
    <h1 class="text-dark fw-bold mb-1">{{ $title }}</h1>
    <p class="text-secondary mb-4">Selamat datang, <strong>{{ $mahasiswa->nama }}</strong> — {{ $mahasiswa->mataKuliah->nama_mata_kuliah }}</p>

    {{-- ── Scan Button ─────────────────────────────────────────────────────── --}}
    <div class="mb-4">
        <a href="{{ route('mahasiswa.scan') }}"
            class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2"
            style="border-radius:12px;font-weight:600;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
            </svg>
            Scan QR Presensi
        </a>
    </div>

    {{-- ── Stat Cards ───────────────────────────────────────────────────────── --}}
    @php $total = array_sum($stats); @endphp
    <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small mb-1">Hadir</p>
                            <h3 class="fw-bold text-success mb-0">{{ $stats['hadir'] }}</h3>
                            <p class="text-muted small mb-0">{{ $total > 0 ? round(($stats['hadir'] / $total) * 100) : 0 }}% dari total</p>
                        </div>
                        <span class="text-success bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="22" height="22">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="progress mt-2" style="height:4px">
                        <div class="progress-bar bg-success"
                            style="width:{{ $total > 0 ? round(($stats['hadir'] / $total) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small mb-1">Sakit</p>
                            <h3 class="fw-bold text-warning mb-0">{{ $stats['sakit'] }}</h3>
                            <p class="text-muted small mb-0">{{ $total > 0 ? round(($stats['sakit'] / $total) * 100) : 0 }}% dari total</p>
                        </div>
                        <span class="text-warning bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="22" height="22">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="progress mt-2" style="height:4px">
                        <div class="progress-bar bg-warning"
                            style="width:{{ $total > 0 ? round(($stats['sakit'] / $total) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small mb-1">Izin</p>
                            <h3 class="fw-bold text-primary mb-0">{{ $stats['izin'] }}</h3>
                            <p class="text-muted small mb-0">{{ $total > 0 ? round(($stats['izin'] / $total) * 100) : 0 }}% dari total</p>
                        </div>
                        <span class="text-primary bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="22" height="22">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125V18.75m-7.5-10.5v10.5" />
                            </svg>
                        </span>
                    </div>
                    <div class="progress mt-2" style="height:4px">
                        <div class="progress-bar bg-primary"
                            style="width:{{ $total > 0 ? round(($stats['izin'] / $total) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small mb-1">Alfa</p>
                            <h3 class="fw-bold text-danger mb-0">{{ $stats['alfa'] }}</h3>
                            <p class="text-muted small mb-0">{{ $total > 0 ? round(($stats['alfa'] / $total) * 100) : 0 }}% dari total</p>
                        </div>
                        <span class="text-danger bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="22" height="22">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="progress mt-2" style="height:4px">
                        <div class="progress-bar bg-danger"
                            style="width:{{ $total > 0 ? round(($stats['alfa'] / $total) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Absensi Terbaru ──────────────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-semibold mb-0">Absensi Terbaru</h6>
                <a href="{{ route('mahasiswa.kehadiran.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            @if ($recentAbsensi->isEmpty())
                <p class="text-muted text-center py-3 mb-0 small">Belum ada data absensi.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentAbsensi as $item)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                                    <td>{{ $item->jam_masuk ?? '-' }}</td>
                                    <td>{{ $item->jam_pulang ?? '-' }}</td>
                                    <td>
                                        @if ($item->status == 'Hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif ($item->status == 'Sakit')
                                            <span class="badge bg-warning text-dark">Sakit</span>
                                        @elseif ($item->status == 'Izin')
                                            <span class="badge bg-primary">Izin</span>
                                        @elseif ($item->status == 'Alfa')
                                            <span class="badge bg-danger">Alfa</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $item->keterangan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
