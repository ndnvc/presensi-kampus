<?php

namespace App\Exports;

use App\Models\MataKuliah;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SemuaMasalahExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(protected int $bulan, protected int $tahun) {}

    public function collection()
    {
        $allMataKuliah = MataKuliah::with(['mahasiswa' => function ($query) {
            $query->with(['absensi' => function ($q) {
                $q->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun);
            }]);
        }])->get();

        $data = collect();

        foreach ($allMataKuliah as $mk) {
            $mahasiswaBermasalah = $mk->mahasiswa->filter(function ($item) {
                $alfa  = $item->absensi->where('status', 'Alfa')->count();
                $sakit = $item->absensi->where('status', 'Sakit')->count();
                $izin  = $item->absensi->where('status', 'Izin')->count();

                return $alfa >= 3 || $sakit >= 5 || $izin >= 3;
            })->map(function ($item) use ($mk) {
                $hadir   = $item->absensi->where('status', 'Hadir')->count();
                $sakit   = $item->absensi->where('status', 'Sakit')->count();
                $izin    = $item->absensi->where('status', 'Izin')->count();
                $alfa    = $item->absensi->where('status', 'Alfa')->count();
                $masalah = [];
                if ($alfa >= 3) { $masalah[] = 'Alfa (' . $alfa . ')'; }
                if ($sakit >= 5) { $masalah[] = 'Sakit (' . $sakit . ')'; }
                if ($izin >= 3) { $masalah[] = 'Izin (' . $izin . ')'; }

                return [
                    'mata_kuliah'   => $mk->nama_mata_kuliah,
                    'nim'           => $item->nim,
                    'nama'          => $item->nama,
                    'jenis_kelamin' => $item->jenis_kelamin,
                    'hadir'         => $hadir,
                    'sakit'         => $sakit,
                    'izin'          => $izin,
                    'alfa'          => $alfa,
                    'masalah'       => implode(', ', $masalah),
                ];
            });

            $data = $data->merge($mahasiswaBermasalah);
        }

        return $data;
    }

    public function headings(): array
    {
        return ['Mata Kuliah', 'NIM', 'Nama Mahasiswa', 'Jenis Kelamin', 'Hadir', 'Sakit', 'Izin', 'Alfa', 'Keterangan Masalah'];
    }

    public function title(): string
    {
        return 'Semua Mahasiswa Bermasalah';
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
