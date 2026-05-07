<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MahasiswaExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected $mataKuliahId = null) {}

    public function collection()
    {
        $query = Mahasiswa::with('mataKuliah')->orderBy('nama');

        if ($this->mataKuliahId) {
            $query->where('mata_kuliah_id', $this->mataKuliahId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'NIM',
            'Nama Mahasiswa',
            'Mata Kuliah',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',
        ];
    }

    public function map($mahasiswa): array
    {
        return [
            $mahasiswa->nim,
            $mahasiswa->nama,
            $mahasiswa->mataKuliah->nama_mata_kuliah,
            $mahasiswa->tempat_lahir,
            $mahasiswa->tanggal_lahir,
            $mahasiswa->jenis_kelamin,
            $mahasiswa->alamat,
        ];
    }
}
