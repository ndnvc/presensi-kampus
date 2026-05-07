<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaUserSeeder extends Seeder
{
    public function run(): void
    {
        $hashedPassword = Hash::make('mahasiswa123');

        Mahasiswa::whereNull('user_id')->chunkById(50, function ($mahasiswas) use ($hashedPassword) {
            foreach ($mahasiswas as $mahasiswa) {
                $user = User::create([
                    'name'     => $mahasiswa->nama,
                    'email'    => $mahasiswa->nim . '@mahasiswa.ac.id',
                    'role'     => 'mahasiswa',
                    'password' => $hashedPassword,
                ]);

                $mahasiswa->update(['user_id' => $user->id]);
            }
        });
    }
}
