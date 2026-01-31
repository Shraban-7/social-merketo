<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            'Starter',
            'Premium',
            'Elite'
        ];

        foreach ($packages as $package) {

            $features = [
                fake()->text(40),
                fake()->text(40),
                fake()->text(40),
                fake()->text(40),
                fake()->text(40),
            ];

            Package::create([
                'name' => $package,
                'slug' => str_slug($package),
                'price' => 500 * rand(1, 3),
                'duration' => 30,
                'features' => json_encode($features)
            ]);
        }
    }
}
