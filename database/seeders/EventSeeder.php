<?php

namespace Database\Seeders;
use App\Models\event;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        event::create([
            'name' => 'Tech Conference',
            'description' => 'Annual tech event',
            'date' => '2026-05-01',
            'location' => 'Jerusalem',
            'category' => 'Technology',
        ]);
    }
}
