<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelurahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kelurahan::insert([
        ['id' => 1, 'kecamatan_id' => 1, 'nama_kelurahan' => 'Air Hitam', 'created_at' => now(), 'updated_at' => now()],
        ['id' => 2, 'kecamatan_id' => 1, 'nama_kelurahan' => 'Sidodadi', 'created_at' => now(), 'updated_at' => now()],
        ['id' => 3, 'kecamatan_id' => 2, 'nama_kelurahan' => 'Pelita', 'created_at' => now(), 'updated_at' => now()],
        ['id' => 4, 'kecamatan_id' => 3, 'nama_kelurahan' => 'Lempake', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
