<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaksi>
 */
class TransaksiFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        static $counter = 1;

        $jumlah = fake()->numberBetween(1, 5);

        // Ambil ID pelanggan dan menu yang sudah ada di DB
        $pelangganId = Pelanggan::inRandomOrder()->value('id');
        $menu        = Menu::inRandomOrder()->first();

        return [
            'pelanggan_id'      => $pelangganId,
            'menu_id'           => $menu?->id,
            'kode_struk'        => 'TRX' . str_pad($counter++, 5, '0', STR_PAD_LEFT),
            'jumlah'            => $jumlah,
            'total_harga'       => $jumlah * ($menu?->harga ?? 0),
            'tanggal_transaksi' => fake()->dateTimeBetween('-3 months', 'now'),
        ];
    }
}
