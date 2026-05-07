@extends('layouts.admin')

@section('content')
    <div class="card border-0" style="max-width:480px">
        <div class="form-card-header">
            <a href="{{ route('admin.hari-libur.index') }}" class="back-btn">
                <i class="bx bx-arrow-back"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold" style="color:#1a1f36">{{ $title }}</h5>
                <p class="mb-0 text-muted" style="font-size:.78rem">Perbarui data hari libur</p>
            </div>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.hari-libur.update', $hariLibur) }}" method="POST">
                @csrf @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                            id="tanggal" name="tanggal"
                            value="{{ old('tanggal', $hariLibur->tanggal->format('Y-m-d')) }}">
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" class="form-control @error('keterangan') is-invalid @enderror"
                            id="keterangan" name="keterangan"
                            value="{{ old('keterangan', $hariLibur->keterangan) }}"
                            placeholder="Contoh: Hari Raya Idul Fitri">
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.hari-libur.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
