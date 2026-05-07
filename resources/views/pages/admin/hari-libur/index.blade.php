@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="fw-bold mb-0">{{ $title }}</h2>
        <a href="{{ route('admin.hari-libur.create') }}" class="btn btn-sm btn-primary">
            <i class="bx bx-plus"></i> Tambah Hari Libur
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
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Keterangan</th>
                            <th class="pe-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hariLibur as $item)
                            <tr>
                                <td class="td-num ps-4">{{ $hariLibur->firstItem() + $loop->index }}</td>
                                <td class="td-primary">{{ $item->tanggal->translatedFormat('d F Y') }}</td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1"
                                        style="font-size:.72rem;background:#fef9c3;color:#854d0e">
                                        {{ $item->tanggal->translatedFormat('l') }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $item->keterangan }}</td>
                                <td class="pe-4">
                                    <div class="d-flex gap-1 align-items-center">
                                        <a href="{{ route('admin.hari-libur.edit', $item) }}" class="btn-icon btn-icon-edit"
                                            data-bs-toggle="tooltip" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.hari-libur.destroy', $item) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Hapus hari libur ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-icon btn-icon-delete" type="submit"
                                                data-bs-toggle="tooltip" title="Hapus">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bx bx-calendar-x d-block mb-2" style="font-size:2rem;color:#d1d5db"></i>
                                    <span class="text-muted small">Belum ada data hari libur.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($hariLibur->hasPages())
                <div class="px-4 py-3 border-top" style="border-color:#f3f4f6!important">
                    {{ $hariLibur->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
