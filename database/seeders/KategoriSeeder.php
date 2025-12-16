<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        for ($i = 0; $i < 5; $i++) {
            Kategori::create([
                'nama_kategori' => $faker->words(2, true),
                'slug' => $faker->slug(),
                'deskripsi' => $faker->sentence(3),
            ]);
        }
    }
}
