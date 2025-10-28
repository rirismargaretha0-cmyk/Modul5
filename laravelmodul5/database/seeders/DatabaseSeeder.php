<?php

namespace Database\Seeders;

use Database\Seeders\DestinationSeeder;
use Database\Seeders\TicketSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DestinationSeeder::class,
            TicketSeeder::class,
        ]);
    }
}