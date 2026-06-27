<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UsersTableSeeder::class,
            ServicesSeeder::class,
            RequestsSeeder::class,
            OpportunitiesSeeder::class,
            EventsSeeder::class,
            ActivityLogsSeeder::class,
        ]);
    }
}
