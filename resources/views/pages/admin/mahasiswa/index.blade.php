@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="text-dark fw-bold mb-0">{{ $title }}</h2>

        <div class="d-flex gap-2 flex-wrap justify-content-end">
            <button class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bx bx-import"></i> Import Excel
            </button>
            <div class="dropdown">
                <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Filter Mata Kuliah
                </button>
                <ul class="dropdown-menu">
                    @foreach ($mataKuliah as $itemMataKuliah)
                        <li>
                            <a href="{{ route('mahasiswa.filter', $itemMataKuliah->id) }}" class="dropdown-item">
                                {{ $itemMataKuliah->nama_mata_kuliah }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-sm btn-primary">
                <i class="bx bx-plus"></i> Tambah Mahasiswa
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-banner alert-banner-success d-flex align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-check-circle"></i> {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-sm" style="font-size:.65rem"
                onclick="this.closest('.alert-banner').remove()"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert-banner alert-banner-error d-flex align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-x-circle"></i> {{ session('error') }}
            </div>
            <button type="button" class="btn-close btn-close-sm" style="font-size:.65rem"
                onclick="this.closest('.alert-banner').remove()"></button>
        </div>
    @endif

    <form action="{{ route('mahasiswa.index') }}" method="GET" class="mb-4 d-flex flex-column flex-sm-row gap-2">
        <input type="text" name="search" class="form-control" placeholder="Cari nama atau NIM..."
            value="{{ request('search') }}">
        <div class="d-flex gap-2">
            <button class="btn btn-primary btn-sm" type="submit">Cari</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-light border">Reset</a>
        </div>
    </form>

    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table w-100">
                    <thead>
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Mata Kuliah</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Jenis Kelamin</th>
                            <th class="pe-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswa as $item)
                            <tr>
                                <td class="td-num ps-4">{{ $loop->iteration + $mahasiswa->firstItem() - 1 }}</td>
                                <td>{{ $item->mataKuliah->nama_mata_kuliah }}</td>
                                <td><span class="fw-mono" style="font-family:monospace;font-size:.82rem">{{ $item->nim }}</span></td>
                                <td class="td-primary">{{ $item->nama }}</td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1"
                                        style="font-size:.72rem;background:{{ $item->jenis_kelamin === 'Laki-laki' ? '#eff6ff' : '#fdf2f8' }};color:{{ $item->jenis_kelamin === 'Laki-laki' ? '#2563eb' : '#9d174d' }}">
                                        {{ $item->jenis_kelamin }}
                                    </span>
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex gap-1 align-items-center">
                                        <a href="{{ route('mahasiswa.show', $item->id) }}" class="btn-icon btn-icon-view"
                                            data-bs-toggle="tooltip" title="Detail">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <a href="{{ route('mahasiswa.edit', $item->id) }}" class="btn-icon btn-icon-edit"
                                            data-bs-toggle="tooltip" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <form action="{{ route('mahasiswa.destroy', $item->id) }}" method="post" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-icon btn-icon-delete" type="submit"
                                                data-bs-toggle="tooltip" title="Hapus"
                                                onclick="return confirm('Hapus data mahasiswa ini?')">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bx bx-user-x d-block mb-2" style="font-size:2rem;color:#d1d5db"></i>
                                    <span class="text-muted small">Tidak ada data mahasiswa.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($mahasiswa->hasPages())
                <div class="px-4 py-3 border-top" style="border-color:#f3f4f6!important">
                    {{ $mahasiswa->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="importModal">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius:16px;border:none">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Import Data Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('mahasiswa.import') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body pt-3">
                        <div class="mb-3">
                            <label for="file" class="form-label small fw-semibold text-muted">File Excel</label>
                            <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls" required>
                            <div class="form-text">Format: .xlsx, .xls</div>
                        </div>
                        <div class="alert-banner alert-banner-info mb-3" style="font-size:.82rem">
                            <p class="fw-semibold mb-1">Catatan</p>
                            <ul class="mb-0 ps-3">
                                <li>Pastikan format excel sesuai dengan template</li>
                                <li>Kolom wajib: NIM, Nama, Mata Kuliah, Tempat Lahir, Tanggal Lahir, Jenis Kelamin, Alamat</li>
                                <li>Nama mata kuliah harus sesuai dengan yang ada di sistem</li>
                            </ul>
                        </div>
                        <a download href="{{ asset('contoh-format-import-mahasiswa.xlsx') }}"
                            class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1">
                            <i class="bx bx-download"></i> Download Template
                        </a>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button class="btn btn-sm btn-light border" type="button" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-sm btn-primary" type="submit">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
