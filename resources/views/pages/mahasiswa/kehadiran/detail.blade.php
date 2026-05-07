@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('mahasiswa.kehadiran.index') }}" class="btn btn-sm btn-light">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" width="16" height="16">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        <h1 class="text-dark fw-bold mb-0">{{ $title }}</h1>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if ($absensiList->isEmpty())
                <p class="text-muted text-center py-3 mb-0 small">Tidak ada data absensi untuk tanggal ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mata Kuliah</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($absensiList as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $mahasiswa->mataKuliah->nama_mata_kuliah }}</td>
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
