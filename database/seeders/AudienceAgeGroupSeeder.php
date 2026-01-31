<?php

namespace Database\Seeders;

use App\Models\AudienceAgeGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AudienceAgeGroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            ['from' => 18, 'to' => 24],
            ['from' => 25, 'to' => 34],
            ['from' => 35, 'to' => 44],
            ['from' => 45, 'to' => 54],
            ['from' => 55, 'to' => 64],
            ['from' => 65, 'to' => null],
        ];

        foreach($groups as $group) {
            AudienceAgeGroup::create($group);
        }
    }
}
