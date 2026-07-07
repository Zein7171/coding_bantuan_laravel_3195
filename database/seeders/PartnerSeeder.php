<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

public function run(): void {
    $faker = Faker::create();
    foreach(range(1, 5) as $index) {
        Partner::create([
            'name' => $faker->company,
            'logo_url' => 'https://placehold.co/200x200'
        ]);
    }
}