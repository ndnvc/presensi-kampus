<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $dosens = [
            ['name' => 'Budi Santoso',   'email' => 'budi.santoso@kampus.ac.id',   'nidn' => '0101197801', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Jakarta',    'tanggal_lahir' => '1978-01-01', 'alamat' => 'Jl. Mawar No. 1, Jakarta'],
            ['name' => 'Siti Rahayu',    'email' => 'siti.rahayu@kampus.ac.id',    'nidn' => '1503198202', 'jenis_kelamin' => 'Perempuan',  'tempat_lahir' => 'Surabaya',   'tanggal_lahir' => '1982-03-15', 'alamat' => 'Jl. Melati No. 5, Surabaya'],
            ['name' => 'Ahmad Fauzi',    'email' => 'ahmad.fauzi@kampus.ac.id',    'nidn' => '2207198503', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Bandung',    'tanggal_lahir' => '1985-07-22', 'alamat' => 'Jl. Anggrek No. 12, Bandung'],
            ['name' => 'Dewi Kusuma',    'email' => 'dewi.kusuma@kampus.ac.id',    'nidn' => '1011198004', 'jenis_kelamin' => 'Perempuan',  'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '1980-11-10', 'alamat' => 'Jl. Dahlia No. 8, Yogyakarta'],
            ['name' => 'Hendra Wijaya',  'email' => 'hendra.wijaya@kampus.ac.id',  'nidn' => '3005197905', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Semarang',   'tanggal_lahir' => '1979-05-30', 'alamat' => 'Jl. Kenanga No. 3, Semarang'],
            ['name' => 'Rina Pertiwi',   'email' => 'rina.pertiwi@kampus.ac.id',   'nidn' => '2512198306', 'jenis_kelamin' => 'Perempuan',  'tempat_lahir' => 'Malang',     'tanggal_lahir' => '1983-12-25', 'alamat' => 'Jl. Cempaka No. 7, Malang'],
            ['name' => 'Joko Susilo',    'email' => 'joko.susilo@kampus.ac.id',    'nidn' => '1802197607', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Solo',       'tanggal_lahir' => '1976-02-18', 'alamat' => 'Jl. Flamboyan No. 15, Solo'],
            ['name' => 'Yuni Astuti',    'email' => 'yuni.astuti@kampus.ac.id',    'nidn' => '0109198608', 'jenis_kelamin' => 'Perempuan',  'tempat_lahir' => 'Medan',      'tanggal_lahir' => '1986-09-01', 'alamat' => 'Jl. Bougenville No. 20, Medan'],
            ['name' => 'Fahmi Hidayat',  'email' => 'fahmi.hidayat@kampus.ac.id',  'nidn' => '1404198809', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Makassar',   'tanggal_lahir' => '1988-04-14', 'alamat' => 'Jl. Teratai No. 9, Makassar'],
        ];

        foreach ($dosens as $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'role'     => 'dosen',
                'password' => Hash::make('dosen123'),
            ]);

            Dosen::create([
                'user_id'       => $user->id,
                'nidn'          => $data['nidn'],
                'nama'          => $data['name'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tempat_lahir'  => $data['tempat_lahir'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'alamat'        => $data['alamat'],
            ]);
        }
    }
}
