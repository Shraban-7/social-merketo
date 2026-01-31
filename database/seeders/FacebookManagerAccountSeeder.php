<?php

namespace Database\Seeders;

use App\Models\FacebookManagerAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FacebookManagerAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accountNames = [
            fake()->name(),
            fake()->name(),
            fake()->name(),
            fake()->name(),
            fake()->name(),
            fake()->name(),
            fake()->name(),
            fake()->name(),
            fake()->name(),
            fake()->name(),
        ];

        foreach($accountNames as $name) {
            FacebookManagerAccount::create([
                'name' => $name,
                'note' => fake()->text(30),
                // 'page_access_token' => md5($name)
            ]);
        }
    }
}
