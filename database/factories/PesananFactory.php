<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pesanan>
 */
class PesananFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        static $nomor = 1;

        return [
            'pelanggans_id' => Pelanggan::inRandomOrder()->value('id'),

            'no_pesanan' => 'PSN'.str_pad($nomor++, 4, '0', STR_PAD_LEFT),

            'no_meja' => fake()->numberBetween(1, 20),

            'tipe_pesanan' => fake()->randomElement([
                'Dine In',
                'Take Away',
                'Delivery',
            ]),

            'status' => fake()->randomElement([
                'Pending',
                'Diproses',
                'Selesai',
                'Dibatalkan',
            ]),

            'total_harga' => fake()->numberBetween(50000, 500000),

            'metode_bayar' => fake()->randomElement([
                'Cash',
                'QRIS',
                'Transfer',
                'Debit',
            ]),

            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
