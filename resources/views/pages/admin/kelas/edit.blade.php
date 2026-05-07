@extends('layouts.admin')

@section('content')
    <div class="card border-0" style="max-width:640px">
        <div class="form-card-header">
            <a href="{{ route('kelas.index') }}" class="back-btn">
                <i class="bx bx-arrow-back"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold" style="color:#1a1f36">{{ $title }}</h5>
                <p class="mb-0 text-muted" style="font-size:.78rem">Perbarui data kelas</p>
            </div>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('kelas.update', $kelas->id) }}" method="post">
                @csrf @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" id="tahun_ajaran"
                            class="form-select @error('tahun_ajaran_id') is-invalid @enderror">
                            <option value="" selected disabled>-- Pilih Tahun Ajaran --</option>
                            @foreach ($tahun_ajaran as $tahun)
                                <option value="{{ $tahun->id }}"
                                    @selected(old('tahun_ajaran_id', $tahun->id) == $tahun->id)>
                                    {{ $tahun->tahun_ajaran }}
                                </option>
                            @endforeach
                        </select>
                        @error('tahun_ajaran_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="wali_kelas" class="form-label">Wali Kelas</label>
                        <select name="wali_kelas_id" id="wali_kelas"
                            class="form-select @error('wali_kelas_id') is-invalid @enderror">
                            <option value="" selected disabled>-- Pilih Wali Kelas --</option>
                            @foreach ($wali_kelas as $walas)
                                <option value="{{ $walas->id }}"
                                    @selected(old('wali_kelas_id', $walas->id) == $walas->id)>
                                    {{ $walas->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('wali_kelas_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="nama_kelas" class="form-label">Nama Kelas</label>
                        <input type="text" name="nama_kelas" id="nama_kelas"
                            value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                            class="form-control @error('nama_kelas') is-invalid @enderror">
                        @error('nama_kelas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">
                        <i class="bx bx-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('kelas.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
