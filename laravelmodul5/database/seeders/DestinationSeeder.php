<?php
// PASTIKAN INI ADALAH BARIS PERTAMA

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        DB::table('destinations')->insert([
            'name' => 'Candi Borobudur', 
            'location' => 'Magelang, Jawa Tengah',
            'description' => 'Situs warisan dunia UNESCO.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        for ($i = 0; $i < 4; $i++) {
            DB::table('destinations')->insert([
                'name' => $faker->unique()->city . ' Park',
                'location' => $faker->city,
                'description' => $faker->paragraph(2),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}