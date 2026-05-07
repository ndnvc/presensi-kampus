@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="text-dark fw-bold mb-0">{{ $title }}</h2>
        <a href="{{ route('mata-kuliah.create') }}" class="btn btn-sm btn-primary">
            <i class="bx bx-plus"></i> Tambah Mata Kuliah
        </a>
    </div>

    @if (session('success'))
        <div class="alert-banner alert-banner-success d-flex align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-check-circle"></i> {{ session('success') }}
            </div>
            <button type="button" class="btn-close" style="font-size:.65rem"
                onclick="this.closest('.alert-banner').remove()"></button>
        </div>
    @endif

    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table w-100">
                    <thead>
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Dosen Pengampu</th>
                            <th>Tahun Ajaran</th>
                            <th>Mahasiswa</th>
                            <th class="pe-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mataKuliah as $item)
                            <tr>
                                <td class="td-num ps-4">{{ $loop->iteration }}</td>
                                <td class="td-primary">{{ $item->nama_mata_kuliah }}</td>
                                <td>{{ $item->dosen->nama }}</td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1"
                                        style="font-size:.72rem;background:#f0f4ff;color:#4264d0">
                                        {{ $item->tahunAjaran->tahun_ajaran }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-semibold" style="color:#1a1f36">{{ $item->mahasiswa->count() }}</span>
                                    <span class="text-muted small"> mahasiswa</span>
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex gap-1 align-items-center">
                                        <a href="{{ route('mata-kuliah.edit', $item->id) }}" class="btn-icon btn-icon-edit"
                                            data-bs-toggle="tooltip" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <form action="{{ route('mata-kuliah.destroy', $item->id) }}" method="post" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-icon btn-icon-delete" type="submit"
                                                data-bs-toggle="tooltip" title="Hapus"
                                                onclick="return confirm('Hapus data mata kuliah ini?')">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bx bx-book-open d-block mb-2" style="font-size:2rem;color:#d1d5db"></i>
                                    <span class="text-muted small">Tidak ada data mata kuliah.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
