@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="text-dark fw-bold mb-0">{{ $title }}</h1>
            <p class="text-secondary small mb-0">{{ now()->translatedFormat('l, d F Y') }} — Pilih mata kuliah untuk mulai</p>
        </div>
    </div>

    @if ($hariLibur)
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
            <i class="bx bx-calendar-x fs-5"></i>
            <div><strong>Hari Libur:</strong> {{ $hariLibur->keterangan }} — QR presensi tidak aktif hari ini.</div>
        </div>
    @endif

    @if ($mataKuliahList->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bx bx-book-open fs-1 mb-2 d-block"></i>
                Belum ada mata kuliah terdaftar.
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($mataKuliahList as $mk)
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('admin.absensi.show', $mk->id) }}"
                        class="card border-0 shadow-sm text-decoration-none h-100 {{ $hariLibur ? 'opacity-50 pe-none' : '' }}"
                        style="transition:.15s">
                        <div class="card-body d-flex align-items-start gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 flex-shrink-0"
                                style="width:48px;height:48px">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="#4264d0" width="22" height="22">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                                </svg>
                            </div>
                            <div class="overflow-hidden">
                                <p class="fw-semibold text-dark mb-0 text-truncate">{{ $mk->nama_mata_kuliah }}</p>
                                <p class="text-muted small mb-0">{{ $mk->dosen->nama ?? '—' }}</p>
                                <p class="text-muted small mb-0">{{ $mk->mahasiswa_count ?? $mk->mahasiswa()->count() }} mahasiswa</p>
                            </div>
                            <i class="bx bx-chevron-right text-muted ms-auto fs-5 flex-shrink-0 align-self-center"></i>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endsection
