<?php 


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 20; $i++) {
            DB::table('mahasiswa')->insert([
                'nama' => $faker->name,
                'nim' => $faker->unique()->numberBetween(707010000000, 707019999999), 
                'jurusan' => $faker->randomElement(['Informatika', 'Sistem Informasi', 'Teknik Komputer']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}