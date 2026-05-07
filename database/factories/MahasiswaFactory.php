<?php

namespace Database\Factories;

use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    public function definition(): array
    {
        $mataKuliahIds = MataKuliah::pluck('id')->toArray();

        if (empty($mataKuliahIds)) {
            throw new \Exception('Tidak ada data mata kuliah');
        }

        $nim = date('Y') . $this->faker->unique()->numerify('#####');

        return [
            'nim'            => $nim,
            'nama'           => $this->faker->name(),
            'mata_kuliah_id' => $this->faker->randomElement($mataKuliahIds),
            'tempat_lahir'   => $this->faker->city(),
            'tanggal_lahir'  => $this->faker->dateTimeBetween('-23 years', '-18 years')->format('Y-m-d'),
            'jenis_kelamin'  => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'alamat'         => $this->faker->address(),
            'foto'           => null,
        ];
    }
}
