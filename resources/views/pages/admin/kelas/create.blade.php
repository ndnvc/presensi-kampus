@extends('layouts.admin')

@section('content')
    <div class="card border-0" style="max-width:640px">
        <div class="form-card-header">
            <a href="{{ route('kelas.index') }}" class="back-btn">
                <i class="bx bx-arrow-back"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold" style="color:#1a1f36">{{ $title }}</h5>
                <p class="mb-0 text-muted" style="font-size:.78rem">Tambahkan kelas baru</p>
            </div>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('kelas.store') }}" method="post">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" id="tahun_ajaran"
                            class="form-select @error('tahun_ajaran_id') is-invalid @enderror">
                            <option value="" selected disabled>-- Pilih Tahun Ajaran --</option>
                            @foreach ($tahun_ajaran as $tahun)
                                <option value="{{ $tahun->id }}" @selected(old('tahun_ajaran_id') == $tahun->id)>
                                    {{ $tahun->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                        @error('tahun_ajaran_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="dosen_id" class="form-label">Dosen Wali</label>
                        <select name="dosen_id" id="dosen_id"
                            class="form-select @error('dosen_id') is-invalid @enderror">
                            <option value="" selected disabled>-- Pilih Dosen Wali --</option>
                            @foreach ($dosen as $dsn)
                                <option value="{{ $dsn->id }}" @selected(old('dosen_id') == $dsn->id)>
                                    {{ $dsn->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('dosen_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="nama_kelas" class="form-label">Nama Kelas</label>
                        <input type="text" name="nama_kelas" id="nama_kelas" value="{{ old('nama_kelas') }}"
                            class="form-control @error('nama_kelas') is-invalid @enderror"
                            placeholder="Contoh: TI-01">
                        @error('nama_kelas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">
                        <i class="bx bx-save"></i> Simpan Kelas
                    </button>
                    <a href="{{ route('kelas.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
