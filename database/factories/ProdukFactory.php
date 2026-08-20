<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    protected $model = Produk::class;

    public function definition(): array
    {
        return [
    'id_kategori_produk' => \App\Models\Kategori::inRandomOrder()->first()?->id,
    'nama_produk' => fake()->word(),
    'stok_produk' => fake()->numberBetween(1,100),
    'harga_produk' => fake()->numberBetween(10000,500000),
];
    }
}