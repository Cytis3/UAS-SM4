<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pelanggan>
 */
class PelangganFactory extends Factory
{
    public function definition(): array
    {
        static $nomor = 1;

        return [
            'kode_pelanggan' => 'PLG' . str_pad($nomor++, 4, '0', STR_PAD_LEFT),
            'nama_pelanggan' => fake()->name(),
            'no_telpon'      => '08' . fake()->numerify('##########'),
            'tipe_pelanggan' => fake()->randomElement([
                'Umum',
                'Member',
                'VIP',
            ]),
            'status' => fake()->randomElement([
                'Aktif',
                'Nonaktif',
            ]),
        ];
    }
}
