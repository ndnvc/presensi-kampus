@extends('layouts.admin')

@section('content')
    <h2 class="text-dark fw-bold mb-3">{{ $title }}</h2>

    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table w-100">
                    <thead>
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Wali Kelas</th>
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
                                    <a href="{{ route('admin.kehadiran.show', $item->id) }}"
                                        class="btn-icon btn-icon-primary" style="width:auto;padding:0 10px;border-radius:8px;height:32px;font-size:.78rem;font-weight:600;gap:5px;display:inline-flex;align-items:center"
                                        data-bs-toggle="tooltip" title="Lihat Kehadiran">
                                        <i class="bx bx-file"></i>
                                        <span>Lihat</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bx bx-spreadsheet d-block mb-2" style="font-size:2rem;color:#d1d5db"></i>
                                    <span class="text-muted small">Tidak ada data kehadiran.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
