<?php

namespace App\Exports;

use App\Models\Absensi;
use App\Models\MataKuliah;
use App\Models\TahunAjaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapSemesterExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected MataKuliah $mataKuliah,
        protected TahunAjaran $tahunAjaran
    ) {}

    public function collection()
    {
        $rawStats = Absensi::where('mata_kuliah_id', $this->mataKuliah->id)
            ->whereBetween('tanggal', [$this->tahunAjaran->tanggal_mulai, $this->tahunAjaran->tanggal_selesai])
            ->selectRaw('mahasiswa_id, status, COUNT(*) as total')
            ->groupBy('mahasiswa_id', 'status')
            ->get()
            ->groupBy('mahasiswa_id');

        $rows = $this->mataKuliah->mahasiswa->map(function ($mahasiswa) use ($rawStats) {
            $stats = $rawStats->get($mahasiswa->id, collect());

            return [
                'nim'           => $mahasiswa->nim,
                'nama'          => $mahasiswa->nama,
                'jenis_kelamin' => $mahasiswa->jenis_kelamin,
                'hadir'         => $stats->where('status', 'Hadir')->sum('total'),
                'sakit'         => $stats->where('status', 'Sakit')->sum('total'),
                'izin'          => $stats->where('status', 'Izin')->sum('total'),
                'alfa'          => $stats->where('status', 'Alfa')->sum('total'),
            ];
        });

        $rows->push([
            'nim'           => '',
            'nama'          => 'TOTAL',
            'jenis_kelamin' => '',
            'hadir'         => $rows->sum('hadir'),
            'sakit'         => $rows->sum('sakit'),
            'izin'          => $rows->sum('izin'),
            'alfa'          => $rows->sum('alfa'),
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return ['NIM', 'Nama Mahasiswa', 'Jenis Kelamin', 'Total Hadir', 'Total Sakit', 'Total Izin', 'Total Alfa'];
    }

    public function title(): string
    {
        return 'Sem' . $this->tahunAjaran->semester . ' ' . $this->tahunAjaran->tahun_ajaran;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $this->mataKuliah->mahasiswa->count() + 2;

        return [
            1        => ['font' => ['bold' => true]],
            $lastRow => ['font' => ['bold' => true]],
        ];
    }
}
