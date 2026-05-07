@extends('layouts.admin')

@section('content')
    <h2 class="fw-bold mb-3">Rekap Absensi</h2>

    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table w-100">
                    <thead>
                        <tr>
                            <th class="ps-4">Mata Kuliah</th>
                            <th class="pe-4">Pilih Semester & Lihat Rekap</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (Auth::user()->dosen->mataKuliah as $item)
                            <tr>
                                <td class="td-primary ps-4">{{ $item->nama_mata_kuliah }}</td>
                                <td class="pe-4">
                                    <form action="{{ route('rekap-absensi.show', $item->id) }}" method="get"
                                        class="d-flex gap-2 align-items-center flex-wrap">
                                        <select name="tahun_ajaran_id" class="form-select form-select-sm" style="min-width:220px" required>
                                            <option value="" disabled selected>-- Pilih Semester --</option>
                                            @foreach ($tahunAjaran as $ta)
                                                <option value="{{ $ta->id }}">{{ $ta->label }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-primary" type="submit">Lihat Rekap</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-5">
                                    <i class="bx bx-spreadsheet d-block mb-2" style="font-size:2rem;color:#d1d5db"></i>
                                    <span class="text-muted small">Tidak ada mata kuliah yang dipegang.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
