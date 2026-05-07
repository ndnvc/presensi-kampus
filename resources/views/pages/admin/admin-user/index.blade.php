@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="text-dark fw-bold mb-0">Admin</h2>
        <a href="{{ route('admin-user.create') }}" class="btn btn-sm btn-primary">
            <i class="bx bx-plus"></i> Tambah Admin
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

    @if (session('error'))
        <div class="alert-banner alert-banner-danger d-flex align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-x-circle"></i> {{ session('error') }}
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
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="pe-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="td-num ps-4">{{ $loop->iteration }}</td>
                                <td class="td-primary">{{ $user->name }}</td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td>
                                    @if ($user->role === 'super_admin')
                                        <span class="badge rounded-pill px-2 py-1"
                                            style="font-size:.72rem;background:#fef3c7;color:#92400e">
                                            Super Admin
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-2 py-1"
                                            style="font-size:.72rem;background:#eff6ff;color:#1d4ed8">
                                            Admin
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex gap-1 align-items-center">
                                        <a href="{{ route('admin-user.edit', $user->id) }}" class="btn-icon btn-icon-edit"
                                            data-bs-toggle="tooltip" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('admin-user.destroy', $user->id) }}" method="post"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn-icon btn-icon-delete" type="submit"
                                                    data-bs-toggle="tooltip" title="Hapus"
                                                    onclick="return confirm('Hapus admin ini?')">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bx bx-user-x d-block mb-2" style="font-size:2rem;color:#d1d5db"></i>
                                    <span class="text-muted small">Tidak ada data admin.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
