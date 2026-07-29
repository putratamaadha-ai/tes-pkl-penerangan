<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kecamatan::insert([
        ['id' => 1, 'nama_kecamatan' => 'Samarinda Ulu', 'created_at' => now(), 'updated_at' => now()],
        ['id' => 2, 'nama_kecamatan' => 'Samarinda Ilir', 'created_at' => now(), 'updated_at' => now()],
        ['id' => 3, 'nama_kecamatan' => 'Samarinda Utara', 'created_at' => now(), 'updated_at' => now()],
         ]);
    }
}
