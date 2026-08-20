<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('produk')->truncate();
        DB::table('pelanggan')->truncate();
        DB::table('kategori')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('kategori')->insert([
            ['id' => 1, 'nama_kategori' => 'Sepatu', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nama_kategori' => 'Baju', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nama_kategori' => 'Celana', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nama_kategori' => 'Tas', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'nama_kategori' => 'Jaket', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'nama_kategori' => 'Aksesoris', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}