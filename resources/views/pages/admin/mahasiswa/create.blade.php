@extends('layouts.admin')

@section('content')
    <div class="card border-0">
        <div class="form-card-header">
            <a href="{{ route('mahasiswa.index') }}" class="back-btn">
                <i class="bx bx-arrow-back"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold" style="color:#1a1f36">{{ $title }}</h5>
                <p class="mb-0 text-muted" style="font-size:.78rem">Isi form di bawah untuk menambah mahasiswa baru</p>
            </div>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('mahasiswa.store') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <label for="mata_kuliah" class="form-label">Mata Kuliah</label>
                        <select name="mata_kuliah_id" id="mata_kuliah"
                            class="form-select @error('mata_kuliah_id') is-invalid @enderror">
                            <option value="" selected disabled>-- Pilih Mata Kuliah --</option>
                            @foreach ($mataKuliah as $mk)
                                <option value="{{ $mk->id }}" @selected(old('mata_kuliah_id') == $mk->id)>
                                    {{ $mk->nama_mata_kuliah }}
                                </option>
                            @endforeach
                        </select>
                        @error('mata_kuliah_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="nama" class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                            class="form-control @error('nama') is-invalid @enderror" placeholder="Nama lengkap">
                        @error('nama')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" name="nim" id="nim" value="{{ old('nim') }}"
                            class="form-control @error('nim') is-invalid @enderror" placeholder="Nomor Induk Mahasiswa">
                        @error('nim')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}"
                            class="form-control @error('tempat_lahir') is-invalid @enderror" placeholder="Kota kelahiran">
                        @error('tempat_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                            class="form-control @error('tanggal_lahir') is-invalid @enderror">
                        @error('tanggal_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin"
                            class="form-select @error('jenis_kelamin') is-invalid @enderror">
                            <option value="" selected disabled>-- Pilih --</option>
                            <option value="Laki-laki" @selected(old('jenis_kelamin') == 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected(old('jenis_kelamin') == 'Perempuan')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" name="alamat" id="alamat" value="{{ old('alamat') }}"
                            class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat lengkap">
                        @error('alamat')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="foto" class="form-label">Foto Mahasiswa <span class="fw-normal text-muted">(opsional)</span></label>
                        <input type="file" name="foto" id="foto"
                            class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                        @error('foto')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-12"><hr class="my-1"></div>
                    <div class="col-12">
                        <p class="fw-semibold text-secondary small mb-0">Akun Login Mahasiswa</p>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror" placeholder="email@mahasiswa.ac.id">
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">
                        <i class="bx bx-save"></i> Simpan Mahasiswa
                    </button>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
