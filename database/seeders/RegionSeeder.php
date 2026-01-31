<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            'Dhaka',
            'Chittagong',
            'Barisal',
            'Khulna',
            'Rajshahi',
            'Rangpur',
            'Sylhet',
        ];

        foreach($regions as $region) {
            Region::create([
                'name' => $region
            ]);
        }
    }
}
