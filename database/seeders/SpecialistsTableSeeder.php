<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecialistsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\Specialist::create(['name' => 'Анна', 'photo_url' => 'https://randomuser.me/api/portraits/women/1.jpg']);
    \App\Models\Specialist::create(['name' => 'Мария', 'photo_url' => 'https://randomuser.me/api/portraits/women/2.jpg']);
}
}
