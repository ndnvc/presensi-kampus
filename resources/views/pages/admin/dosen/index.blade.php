@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="text-dark fw-bold mb-0">Dosen</h2>
        <a href="{{ route('dosen.create') }}" class="btn btn-sm btn-primary">
            <i class="bx bx-plus"></i> Tambah Dosen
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
                            <th>NIDN</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat, Tanggal Lahir</th>
                            <th class="pe-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dosen as $item)
                            <tr>
                                <td class="td-num ps-4">{{ $loop->iteration }}</td>
                                <td><span style="font-family:monospace;font-size:.82rem">{{ $item->nidn }}</span></td>
                                <td class="td-primary">{{ $item->nama }}</td>
                                <td class="text-muted">{{ $item->user->email }}</td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1"
                                        style="font-size:.72rem;background:{{ $item->jenis_kelamin === 'Laki-laki' ? '#eff6ff' : '#fdf2f8' }};color:{{ $item->jenis_kelamin === 'Laki-laki' ? '#2563eb' : '#9d174d' }}">
                                        {{ $item->jenis_kelamin }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir }}</td>
                                <td class="pe-4">
                                    <div class="d-flex gap-1 align-items-center">
                                        <a href="{{ route('dosen.edit', $item->id) }}" class="btn-icon btn-icon-edit"
                                            data-bs-toggle="tooltip" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <form action="{{ route('dosen.destroy', $item->id) }}" method="post" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-icon btn-icon-delete" type="submit"
                                                data-bs-toggle="tooltip" title="Hapus"
                                                onclick="return confirm('Hapus data dosen ini?')">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bx bx-user-x d-block mb-2" style="font-size:2rem;color:#d1d5db"></i>
                                    <span class="text-muted small">Tidak ada data dosen.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
