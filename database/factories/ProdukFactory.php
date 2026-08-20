<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    public function definition(): array
    {
        $products = [
            ['nama' => 'Sepatu Sneakers Canvas Custom', 'kategori_id' => 1, 'harga' => 150000],
            ['nama' => 'Sepatu Running Sport Nike', 'kategori_id' => 1, 'harga' => 350000],
            ['nama' => 'Sepatu Loafer Kulit Sintetis', 'kategori_id' => 1, 'harga' => 275000],
            ['nama' => 'Sepatu Casual Vans Old Skool', 'kategori_id' => 1, 'harga' => 299000],
            ['nama' => 'Baju Kaos Cotton Combed 30s', 'kategori_id' => 2, 'harga' => 75000],
            ['nama' => 'Baju Kemeja Flannel Kotak', 'kategori_id' => 2, 'harga' => 125000],
            ['nama' => 'Baju Polo Shirt Classic', 'kategori_id' => 2, 'harga' => 95000],
            ['nama' => 'Celana Chino Slim Fit Premium', 'kategori_id' => 3, 'harga' => 165000],
            ['nama' => 'Celana Jeans Denim Stretch', 'kategori_id' => 3, 'harga' => 185000],
            ['nama' => 'Celana Jogger Pants Casual', 'kategori_id' => 3, 'harga' => 110000],
            ['nama' => 'Tas Backpack Laptop 15 Inch', 'kategori_id' => 4, 'harga' => 210000],
            ['nama' => 'Tas Selempang Sling Bag Minimalis', 'kategori_id' => 4, 'harga' => 85000],
            ['nama' => 'Jaket Hoodie Fleece Warm', 'kategori_id' => 5, 'harga' => 175000],
            ['nama' => 'Jaket Denim Vintage Unisex', 'kategori_id' => 5, 'harga' => 240000],
            ['nama' => 'Jam Tangan Digital Sport Waterproof', 'kategori_id' => 6, 'harga' => 135000],
            ['nama' => 'Topi Snapback Classic Embroidery', 'kategori_id' => 6, 'harga' => 55000],
        ];

        $item = fake()->randomElement($products);

        return [
            'nama_produk' => $item['nama'],
            'id_kategori_produk' => $item['kategori_id'],
            'stok' => fake()->numberBetween(10, 80),
            'harga_produk' => $item['harga'],
            'foto_produk' => null,
        ];
    }
}
