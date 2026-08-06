<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $menus = [
            ['nama' => 'Nasi Goreng Spesial',  'harga' => 25000],
            ['nama' => 'Nasi Goreng Seafood',   'harga' => 30000],
            ['nama' => 'Mie Goreng',            'harga' => 22000],
            ['nama' => 'Mie Rebus',             'harga' => 20000],
            ['nama' => 'Ayam Geprek',           'harga' => 30000],
            ['nama' => 'Ayam Bakar',            'harga' => 35000],
            ['nama' => 'Soto Ayam',             'harga' => 20000],
            ['nama' => 'Bakso Spesial',         'harga' => 22000],
            ['nama' => 'Gado-Gado',             'harga' => 18000],
            ['nama' => 'Es Teh Manis',          'harga' => 8000],
            ['nama' => 'Es Jeruk',              'harga' => 10000],
            ['nama' => 'Jus Alpukat',           'harga' => 18000],
            ['nama' => 'Jus Mangga',            'harga' => 15000],
            ['nama' => 'Kopi Susu',             'harga' => 20000],
            ['nama' => 'Air Mineral',           'harga' => 5000],
        ];

        $item = fake()->randomElement($menus);

        return [
            'nama_menu' => $item['nama'],
            'harga'     => $item['harga'],
            'gambar'    => null,
        ];
    }
}
