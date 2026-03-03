<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RaceSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create();
    for ($i = 0; $i < 10; $i++) {
        $this->db->table('race_results')->insert([
            'participane_name' => $faker->name(),
            'duration' => $faker->randomFloat(4, 0, 100),
            'status' => $faker->randomElement(['pending', 'running', 'finished']),
        ]);
    }
    }
}
