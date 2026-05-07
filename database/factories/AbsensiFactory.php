<?php

namespace Database\Factories;

use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Absensi>
 */
class AbsensiFactory extends Factory
{
    public function definition(): array
    {
        $pengaturan = Pengaturan::first();
        $jamMasuk   = $pengaturan ? $pengaturan->jam_masuk : '07:00:00';
        $jamPulang  = $pengaturan ? $pengaturan->jam_pulang : '17:00:00';

        $jamMasukVariasi = Carbon::createFromFormat('H:i:s', $jamMasuk)
            ->addMinutes($this->faker->numberBetween(-15, 30))
            ->format('H:i:s');

        $jamPulangVariasi = Carbon::createFromFormat('H:i:s', $jamPulang)
            ->addMinutes($this->faker->numberBetween(-20, 15))
            ->format('H:i:s');

        $status = $this->faker->randomElement(['Hadir', 'Izin', 'Sakit', 'Alfa']);

        $keterangan = '';
        if ($status === 'Hadir') {
            if (Carbon::createFromFormat('H:i:s', $jamMasukVariasi) > Carbon::createFromFormat('H:i:s', $jamMasuk)) {
                $keterangan = 'Terlambat ' . Carbon::createFromFormat('H:i:s', $jamMasukVariasi)
                    ->diffInMinutes(Carbon::createFromFormat('H:i:s', $jamMasuk)) . ' menit';
            }
        } elseif ($status === 'Izin') {
            $keterangan = $this->faker->randomElement([
                'Acara keluarga',
                'Urusan pribadi',
                'Lomba',
                'Izin pulang lebih awal',
            ]);
        } elseif ($status === 'Sakit') {
            $keterangan = $this->faker->randomElement([
                'Demam',
                'Flu',
                'Sakit perut',
                'Sakit kepala',
                'Kontrol ke dokter',
            ]);
        }

        if ($status !== 'Hadir') {
            $jamMasukVariasi  = null;
            $jamPulangVariasi = null;
        }

        return [
            'mata_kuliah_id' => MataKuliah::inRandomOrder()->first()->id ?? MataKuliah::factory(),
            'mahasiswa_id'   => Mahasiswa::inRandomOrder()->first()->id ?? Mahasiswa::factory(),
            'tanggal'        => $this->faker->dateTimeBetween('2025-02-01', '2025-05-05')->format('Y-m-d'),
            'jam_masuk'      => $jamMasukVariasi,
            'jam_pulang'     => $jamPulangVariasi,
            'status'         => $status,
            'keterangan'     => $keterangan,
        ];
    }

    public function hadir(): static
    {
        return $this->state(function (array $attributes) {
            $pengaturan = Pengaturan::first();
            $jamMasuk   = $pengaturan ? $pengaturan->jam_masuk : '07:00:00';
            $jamPulang  = $pengaturan ? $pengaturan->jam_pulang : '17:00:00';

            $jamMasukVariasi = Carbon::createFromFormat('H:i:s', $jamMasuk)
                ->addMinutes($this->faker->numberBetween(-15, 30))
                ->format('H:i:s');

            $jamPulangVariasi = Carbon::createFromFormat('H:i:s', $jamPulang)
                ->addMinutes($this->faker->numberBetween(-20, 15))
                ->format('H:i:s');

            $keterangan = '';
            if (Carbon::createFromFormat('H:i:s', $jamMasukVariasi) > Carbon::createFromFormat('H:i:s', $jamMasuk)) {
                $keterangan = 'Terlambat ' . Carbon::createFromFormat('H:i:s', $jamMasukVariasi)
                    ->diffInMinutes(Carbon::createFromFormat('H:i:s', $jamMasuk)) . ' menit';
            }

            return [
                'jam_masuk'  => $jamMasukVariasi,
                'jam_pulang' => $jamPulangVariasi,
                'status'     => 'Hadir',
                'keterangan' => $keterangan,
            ];
        });
    }

    public function izin(): static
    {
        return $this->state(fn(array $attributes) => [
            'jam_masuk'  => null,
            'jam_pulang' => null,
            'status'     => 'Izin',
            'keterangan' => $this->faker->randomElement([
                'Acara keluarga',
                'Urusan pribadi',
                'Lomba',
                'Izin pulang lebih awal',
            ]),
        ]);
    }

    public function sakit(): static
    {
        return $this->state(fn(array $attributes) => [
            'jam_masuk'  => null,
            'jam_pulang' => null,
            'status'     => 'Sakit',
            'keterangan' => $this->faker->randomElement([
                'Demam',
                'Flu',
                'Sakit perut',
                'Sakit kepala',
                'Kontrol ke dokter',
            ]),
        ]);
    }

    public function alfa(): static
    {
        return $this->state(fn(array $attributes) => [
            'jam_masuk'  => null,
            'jam_pulang' => null,
            'status'     => 'Alfa',
            'keterangan' => '',
        ]);
    }
}
