<?php

namespace App\Exports;

use App\Models\MataKuliah;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiRekapExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected MataKuliah $mataKuliah,
        protected int $bulan,
        protected int $tahun
    ) {}

    public function collection()
    {
        $data = [];

        foreach ($this->mataKuliah->mahasiswa as $mahasiswa) {
            $data[] = [
                'nim'           => $mahasiswa->nim,
                'nama'          => $mahasiswa->nama,
                'jenis_kelamin' => $mahasiswa->jenis_kelamin,
                'hadir'         => $mahasiswa->absensi()->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)->where('status', 'Hadir')->count(),
                'sakit'         => $mahasiswa->absensi()->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)->where('status', 'Sakit')->count(),
                'izin'          => $mahasiswa->absensi()->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)->where('status', 'Izin')->count(),
                'alfa'          => $mahasiswa->absensi()->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)->where('status', 'Alfa')->count(),
            ];
        }

        $data[] = [
            'nim'           => '',
            'nama'          => '',
            'jenis_kelamin' => 'Total',
            'hadir'         => collect($data)->sum('hadir'),
            'sakit'         => collect($data)->sum('sakit'),
            'izin'          => collect($data)->sum('izin'),
            'alfa'          => collect($data)->sum('alfa'),
        ];

        return collect($data);
    }

    public function headings(): array
    {
        return ['NIM', 'Nama Mahasiswa', 'Jenis Kelamin', 'Total Hadir', 'Total Sakit', 'Total Izin', 'Total Alfa'];
    }

    public function title(): string
    {
        return 'Rekap Absensi ' . $this->mataKuliah->nama_mata_kuliah;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
            $this->mataKuliah->mahasiswa->count() + 2 => ['font' => ['bold' => true]],
        ];
    }
}
