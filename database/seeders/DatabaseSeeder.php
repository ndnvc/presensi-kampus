<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin
        $this->call(SuperAdminSeeder::class);

        // 2. Admin
        User::create([
            'name' => 'Admin Kampus',
            'email' => 'admin@kampus.ac.id',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // 3. Pengaturan kampus
        Pengaturan::create([
            'nama_kampus' => 'Universitas Contoh',
            'alamat' => 'Jl. Raya Pendidikan No. 1, Jakarta',
            'jam_masuk' => '07:00:00',
            'jam_pulang' => '17:00:00',
            'pimpinan' => 'Prof. Dr. H. Suharto, M.Pd.',
        ]);

        // 4. Tahun akademik: 2024/2025 (Ganjil & Genap) + 2025/2026 (Ganjil & Genap)
        $this->call(TahunAjaranSeeder::class);

        // 5. Hari libur nasional 2024–2026
        $this->call(HariLiburSeeder::class);

        // 6. Dosen (9 dosen, 1 per mata kuliah)
        $this->call(DosenSeeder::class);

        // 7. Mata kuliah: 9 matkul × 2 tahun akademik = 18 mata kuliah
        $this->call(MataKuliahSeeder::class);

        // 8. Mahasiswa: 17 per mata kuliah × 18 mata kuliah = 306 mahasiswa
        $this->call(MahasiswaSeeder::class);

        // 9. Akun login mahasiswa (email: nim@mahasiswa.ac.id, password: mahasiswa123)
        $this->call(MahasiswaUserSeeder::class);

        // 10. Absensi: semua hari kerja di 4 semester
        $this->call(AbsensiSeeder::class);
    }
}
