<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create([
            'app_name' => env('APP_NAME'),
            'logo' => "images/logo.png",
            'app_version' => "1.0.0",
            'maintenance_mode' => 0,
        ]);
    }
}
