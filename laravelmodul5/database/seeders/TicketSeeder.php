<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $borobudurId = DB::table('destinations')->where('name', 'Candi Borobudur')->value('id');

        DB::table('tickets')->insert([
            [
                'destination_id' => $borobudurId,
                'type' => 'Reguler Dewasa',
                'price' => 50000,
                'valid_until' => '2026-12-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'destination_id' => $borobudurId,
                'type' => 'Pelajar/Anak',
                'price' => 25000,
                'valid_until' => '2026-12-31',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}