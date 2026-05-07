@extends('layouts.admin')

@section('content')
    <h2 class="fw-bold mb-3">{{ $title }}</h2>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0">
        <div class="card-body">
            {{-- FORM 1: Pengaturan Umum Sekolah --}}
            <form action="{{ route('pengaturan.update') }}" enctype="multipart/form-data" method="post">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="nama_kampus" class="form-label">Nama Kampus</label>
                        <input type="text" name="nama_kampus" id="nama_kampus"
                            value="{{ old('nama_kampus', $pengaturan->nama_kampus) }}"
                            class="form-control @error('nama_kampus') is-invalid @enderror">
                        @error('nama_kampus')
                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="logo" class="form-label">Logo</label>
                        <input type="file" accept="image/*" name="logo" id="logo"
                            class="form-control @error('logo') is-invalid @enderror">
                        @error('logo')
                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                        @enderror
                        @if ($pengaturan->logo)
                            <div class="mt-2">
                                <p class="mb-1 fw-semibold">Logo saat ini:</p>
                                <img src="{{ asset('storage/' . $pengaturan->logo) }}" alt="Logo sekolah"
                                    class="img-fluid rounded" style="max-width: 150px;">
                            </div>
                        @endif
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat Kampus</label>
                        <input type="text" name="alamat" id="alamat" value="{{ old('alamat', $pengaturan->alamat) }}"
                            class="form-control @error('alamat') is-invalid @enderror">
                        @error('alamat')
                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="jam_masuk" class="form-label">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk"
                            value="{{ old('jam_masuk', $pengaturan->jam_masuk) }}"
                            class="form-control @error('jam_masuk') is-invalid @enderror">
                        @error('jam_masuk')
                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="jam_pulang" class="form-label">Jam Pulang</label>
                        <input type="time" name="jam_pulang" id="jam_pulang"
                            value="{{ old('jam_pulang', $pengaturan->jam_pulang) }}"
                            class="form-control @error('jam_pulang') is-invalid @enderror">
                        @error('jam_pulang')
                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="pimpinan" class="form-label">Pimpinan</label>
                        <input type="text" name="pimpinan" id="pimpinan"
                            value="{{ old('pimpinan', $pengaturan->pimpinan) }}"
                            class="form-control @error('pimpinan') is-invalid @enderror">
                        @error('pimpinan')
                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>

@endsection
