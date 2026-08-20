<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
{
    \App\Models\Pelanggan::factory(50)->create();
}
}
