<?php

namespace App\Imports;

use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MahasiswaImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            Validator::make($row->toArray(), [
                'nim'            => 'required|unique:mahasiswa,nim',
                'nama'           => 'required',
                'mata_kuliah'    => 'required',
                'tempat_lahir'   => 'required',
                'tanggal_lahir'  => 'required',
                'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
                'alamat'         => 'required',
            ], [
                'nim.required'            => 'NIM harus diisi',
                'nim.unique'              => 'NIM sudah terdaftar',
                'nama.required'           => 'Nama Lengkap harus diisi',
                'mata_kuliah.required'    => 'Mata Kuliah harus diisi',
                'tempat_lahir.required'   => 'Tempat Lahir harus diisi',
                'tanggal_lahir.required'  => 'Tanggal Lahir harus diisi',
            ])->validate();

            $mataKuliah = MataKuliah::where('nama_mata_kuliah', $row['mata_kuliah'])->first();

            if (!$mataKuliah) {
                throw new \Exception("Mata Kuliah {$row['mata_kuliah']} tidak ditemukan");
            }

            Mahasiswa::create([
                'nim'            => $row['nim'],
                'nama'           => $row['nama'],
                'mata_kuliah_id' => $mataKuliah->id,
                'tempat_lahir'   => $row['tempat_lahir'],
                'tanggal_lahir'  => $row['tanggal_lahir'],
                'jenis_kelamin'  => $row['jenis_kelamin'],
                'alamat'         => $row['alamat'],
            ]);
        }
    }
}
