@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('mahasiswa.index') }}" class="back-btn">
            <i class="bx bx-arrow-back"></i>
        </a>
        <div>
            <h2 class="fw-bold mb-0" style="color:#1a1f36">{{ $title }}</h2>
        </div>
        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-sm btn-light border ms-auto d-flex align-items-center gap-1">
            <i class="bx bx-edit"></i> Edit
        </a>
    </div>

    <div class="row g-3">
        <div class="col-md-8">
            <div class="card border-0">
                <div class="form-card-header">
                    <div class="d-flex align-items-center justify-content-center"
                        style="width:36px;height:36px;border-radius:10px;background:#f0f4ff;flex-shrink:0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="#4264d0" width="18" height="18">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <h6 class="mb-0 fw-bold" style="color:#1a1f36">Informasi Mahasiswa</h6>
                </div>
                <div class="card-body p-4">
                    @if ($mahasiswa->foto)
                        <div class="mb-4 d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/' . $mahasiswa->foto) }}" alt="Foto {{ $mahasiswa->nama }}"
                                class="rounded-circle" style="width:72px;height:72px;object-fit:cover">
                            <div>
                                <h6 class="mb-0 fw-bold" style="color:#1a1f36">{{ $mahasiswa->nama }}</h6>
                                <p class="mb-0 text-muted small">{{ $mahasiswa->nim }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="detail-list">
                        <div class="detail-item">
                            <span class="detail-key">Mata Kuliah</span>
                            <span class="detail-value">{{ $mahasiswa->mataKuliah->nama_mata_kuliah }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-key">NIM</span>
                            <span class="detail-value" style="font-family:monospace">{{ $mahasiswa->nim }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-key">Nama Lengkap</span>
                            <span class="detail-value">{{ $mahasiswa->nama }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-key">Jenis Kelamin</span>
                            <span class="detail-value">
                                <span class="badge rounded-pill px-2 py-1"
                                    style="font-size:.72rem;background:{{ $mahasiswa->jenis_kelamin === 'Laki-laki' ? '#eff6ff' : '#fdf2f8' }};color:{{ $mahasiswa->jenis_kelamin === 'Laki-laki' ? '#2563eb' : '#9d174d' }}">
                                    {{ $mahasiswa->jenis_kelamin }}
                                </span>
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-key">Tempat Lahir</span>
                            <span class="detail-value">{{ $mahasiswa->tempat_lahir }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-key">Tanggal Lahir</span>
                            <span class="detail-value">{{ \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-key">Alamat</span>
                            <span class="detail-value">{{ $mahasiswa->alamat }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0">
                <div class="form-card-header">
                    <div class="d-flex align-items-center justify-content-center"
                        style="width:36px;height:36px;border-radius:10px;background:#f0f4ff;flex-shrink:0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="#4264d0" width="18" height="18">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                        </svg>
                    </div>
                    <h6 class="mb-0 fw-bold" style="color:#1a1f36">QR Code Mahasiswa</h6>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="d-flex justify-content-center mb-4 p-3 rounded-3" style="background:#f8f9ff">
                        {!! $qrCode !!}
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('mahasiswa.qr-code.download', $mahasiswa->id) }}"
                            class="btn btn-primary d-flex justify-content-center align-items-center gap-1">
                            <i class="bx bx-download"></i> Download QR Code
                        </a>
                        <a href="{{ route('mahasiswa.kartu-mahasiswa.download', $mahasiswa->id) }}"
                            class="btn btn-light border d-flex justify-content-center align-items-center gap-1">
                            <i class="bx bx-user-pin"></i> Download Kartu
                            <span class="badge ms-1" style="background:#fef9c3;color:#854d0e;font-size:.68rem">Preview</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
