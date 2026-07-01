<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServicesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\Service::create(['name' => 'Стрижка женская', 'description' => 'Модельная стрижка', 'price' => 1500, 'duration_minutes' => 60]);
    \App\Models\Service::create(['name' => 'Окрашивание', 'description' => 'Тонирование', 'price' => 3000, 'duration_minutes' => 120]);
    \App\Models\Service::create(['name' => 'Маникюр', 'description' => 'Комбинированный', 'price' => 1200, 'duration_minutes' => 90]);
}
}
