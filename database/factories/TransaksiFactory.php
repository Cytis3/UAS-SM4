<?php

namespace Database\Factories;

use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Transaksi>
 */
class TransaksiFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $menu = fake()->randomElement([
            [
                'kode'     => 'MNU001',
                'nama'     => 'Nasi Goreng Spesial',
                'kategori' => 'Makanan',
                'harga'    => 25000,
            ],
            [
                'kode'     => 'MNU002',
                'nama'     => 'Mie Goreng',
                'kategori' => 'Makanan',
                'harga'    => 22000,
            ],
            [
                'kode'     => 'MNU003',
                'nama'     => 'Ayam Geprek',
                'kategori' => 'Makanan',
                'harga'    => 30000,
            ],
            [
                'kode'     => 'MNU004',
                'nama'     => 'Ayam Bakar',
                'kategori' => 'Makanan',
                'harga'    => 35000,
            ],
            [
                'kode'     => 'MNU005',
                'nama'     => 'Es Teh Manis',
                'kategori' => 'Minuman',
                'harga'    => 8000,
            ],
            [
                'kode'     => 'MNU006',
                'nama'     => 'Jus Alpukat',
                'kategori' => 'Minuman',
                'harga'    => 18000,
            ],
            [
                'kode'     => 'MNU007',
                'nama'     => 'Kopi Susu',
                'kategori' => 'Minuman',
                'harga'    => 20000,
            ],
        ]);

        $jumlah = fake()->numberBetween(1, 5);

        return [
            'pesanans_id'   => Pesanan::inRandomOrder()->value('id'),
            'kode_menu'     => $menu['kode'],
            'nama_menu'     => $menu['nama'],
            'kategori_menu' => $menu['kategori'],
            'jumlah'        => $jumlah,
            'harga_satuan'  => $menu['harga'],
            'subtotal'      => $jumlah * $menu['harga'],
        ];
    }
}
