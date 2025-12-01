<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;
use Faker\Factory;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $faker = Factory::create();

        for ($i = 1; $i <= 1000; $i++) {
            Task::create([
                'title' => $faker->unique()->sentence(3),           // Random title
                'description' => $faker->paragraph(2),    // Random description
                'priority' => $faker->randomElement(['low', 'medium', 'high']), // Random priority
            ]);
        }
    }
}
