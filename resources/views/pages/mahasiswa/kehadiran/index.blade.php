@extends('layouts.admin')

@section('content')
    <h1 class="text-dark fw-bold mb-1">{{ $title }}</h1>
    <p class="text-secondary mb-4">{{ $mahasiswa->nama }} — {{ $mahasiswa->mataKuliah->nama_mata_kuliah }}</p>

    {{-- ── Filter Tahun Ajaran ──────────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('mahasiswa.kehadiran.index') }}" class="d-flex align-items-end gap-3 flex-wrap">
                <div>
                    <label class="form-label small fw-semibold text-secondary mb-1">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach ($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}" {{ $selectedTahunAjaran->id == $ta->id ? 'selected' : '' }}>
                                {{ $ta->label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Stat Cards ───────────────────────────────────────────────────────── --}}
    @php $total = array_sum($stats); @endphp
    <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <p class="text-secondary small mb-1">Hadir</p>
                    <h4 class="fw-bold text-success mb-0">{{ $stats['hadir'] }}
                        <small class="text-muted fs-6 fw-normal">pertemuan</small>
                    </h4>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <p class="text-secondary small mb-1">Sakit</p>
                    <h4 class="fw-bold text-warning mb-0">{{ $stats['sakit'] }}
                        <small class="text-muted fs-6 fw-normal">pertemuan</small>
                    </h4>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <p class="text-secondary small mb-1">Izin</p>
                    <h4 class="fw-bold text-primary mb-0">{{ $stats['izin'] }}
                        <small class="text-muted fs-6 fw-normal">pertemuan</small>
                    </h4>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <p class="text-secondary small mb-1">Alfa</p>
                    <h4 class="fw-bold text-danger mb-0">{{ $stats['alfa'] }}
                        <small class="text-muted fs-6 fw-normal">pertemuan</small>
                    </h4>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Tabel Riwayat ────────────────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if ($absensi->isEmpty())
                <p class="text-muted text-center py-3 mb-0 small">Tidak ada data absensi untuk periode ini.</p>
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
                            @foreach ($absensi as $item)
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
                <div class="mt-3">
                    {{ $absensi->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
