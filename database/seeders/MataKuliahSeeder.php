<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $namaMataKuliah = [
            'Pengantar Informatika',
            'Matematika Diskrit',
            'Pemrograman Dasar',
            'Basis Data',
            'Algoritma dan Struktur Data',
            'Kalkulus',
            'Sistem Operasi',
            'Jaringan Komputer',
            'Rekayasa Perangkat Lunak',
        ];

        $dosenIds = Dosen::orderBy('id')->pluck('id')->toArray();

        // Satu mata kuliah berlaku selama satu tahun akademik.
        // Gunakan semester Ganjil sebagai anchor per tahun akademik.
        $anchors = TahunAjaran::orderBy('tanggal_mulai')
            ->get()
            ->groupBy('tahun_ajaran')
            ->map(fn($sems) => $sems->firstWhere('semester', 'Ganjil') ?? $sems->first());

        $rows = [];
        foreach ($anchors as $ta) {
            foreach ($namaMataKuliah as $idx => $nama) {
                $rows[] = [
                    'nama_mata_kuliah' => $nama,
                    'tahun_ajaran_id'  => $ta->id,
                    'dosen_id'         => $dosenIds[$idx],
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
            }
        }

        MataKuliah::insert($rows);
    }
}
